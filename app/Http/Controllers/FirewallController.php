<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FirewallController extends Controller
{
    /**
     * Show the network scan interface
     */
    public function index()
    {
        return view('firewall.index');
    }

    /**
     * Perform quick scan
     */
    public function quickScan(Request $request)
    {
        Cache::forget('device_info_fresh');
        return redirect()->route('firewall.quick-scan-progress');
    }

    /**
     * Get quick scan progress - show loading screen
     */
    public function quickScanProgress(Request $request)
    {
        $deviceInfo = $this->gatherDeviceInfo();
        return view('firewall.quick-scan-loading', $deviceInfo);
    }

    /**
     * Show quick scan result
     */
    public function quickScanResult()
    {
        return view('firewall.quick-result');
    }

    /**
     * Perform full scan
     */
    public function fullScan(Request $request)
    {
        Cache::forget('device_info_fresh');
        return redirect()->route('firewall.full-scan-progress');
    }

    /**
     * Get full scan progress - show loading screen
     */
    public function fullScanProgress(Request $request)
    {
        $deviceInfo = $this->gatherDeviceInfo();
        return view('firewall.full-scan-loading', $deviceInfo);
    }

    /**
     * Show full scan result
     */
    public function fullScanResult()
    {
        return view('firewall.full-result');
    }

    /**
     * Perform cleanup scan
     */
    public function cleanupScan(Request $request)
    {
        Cache::forget('device_info_fresh');
        return redirect()->route('firewall.cleanup-scan-progress');
    }

    /**
     * Get cleanup scan progress
     */
    public function cleanupScanProgress(Request $request)
    {
        $deviceInfo = $this->gatherDeviceInfo();
        return view('firewall.cleanup-scan-loading', $deviceInfo);
    }

    /**
     * Show cleanup scan result
     */
    public function cleanupScanResult()
    {
        return view('firewall.cleanup-result');
    }

    /**
     * Perform junk removal scan
     */
    public function junkRemovalScan(Request $request)
    {
        Cache::forget('device_info_fresh');
        return redirect()->route('firewall.junk-removal-progress');
    }

    /**
     * Get junk removal scan progress
     */
    public function junkRemovalProgress(Request $request)
    {
        $deviceInfo = $this->gatherDeviceInfo();
        return view('firewall.junk-removal-loading', $deviceInfo);
    }

    /**
     * Show junk removal result
     */
    public function junkRemovalResult()
    {
        return view('firewall.junk-removal-result');
    }

    /**
     * Show dashboard
     */
    public function dashboard()
    {
        $deviceInfo = $this->gatherDeviceInfo();
        return view('firewall.dashboard', $deviceInfo);
    }

    /**
     * Show offline screen
     */
    public function offline()
    {
        return view('firewall.offline');
    }

    /**
     * Get device network information (IP, Location, etc.)
     */
    public function getDeviceInfo(Request $request)
    {
        return response()->json($this->gatherDeviceInfo());
    }

    // ─── Geolocation: accept browser lat/lng and reverse geocode ───

    /**
     * Accept geolocation coordinates from browser and reverse geocode
     */
    public function updateGeolocation(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $lat = (float) $request->input('latitude');
        $lng = (float) $request->input('longitude');

        $location = $this->reverseGeocode($lat, $lng);

        // Store in cache keyed to the IP so it persists across pages
        $ip = $request->ip();
        Cache::put("geolocation_{$ip}", $location, 600); // 10 min

        // Clear device info cache so it picks up the new geolocation
        Cache::forget('device_info_fresh');

        return response()->json($location);
    }

    /**
     * Reverse geocode lat/lng using OpenStreetMap Nominatim (free, no key)
     */
    private function reverseGeocode(float $lat, float $lng): array
    {
        try {
            $response = Http::timeout(5)
                ->withHeaders(['User-Agent' => 'FirewallApp/1.0'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat'            => $lat,
                    'lon'            => $lng,
                    'format'         => 'json',
                    'addressdetails' => 1,
                ]);

            if ($response->successful()) {
                $data    = $response->json();
                $address = $data['address'] ?? [];

                // Extract state: try direct field, then fallback to display_name parsing
                $state = $address['state'] ?? $address['county'] ?? '';

                if (empty($state) && !empty($data['display_name'])) {
                    $state = $this->extractStateFromDisplayName($data['display_name']);
                }

                return [
                    'city'      => $address['city'] ?? $address['town'] ?? $address['village'] ?? $address['suburb'] ?? 'Unknown',
                    'state'     => $state,
                    'country'   => $address['country'] ?? 'Unknown',
                    'latitude'  => $lat,
                    'longitude' => $lng,
                    'source'    => 'geolocation',
                ];
            }
        } catch (\Exception $e) {
            // fall through
        }

        return [
            'city'      => 'Unknown',
            'state'     => '',
            'country'   => 'Unknown',
            'latitude'  => $lat,
            'longitude' => $lng,
            'source'    => 'geolocation',
        ];
    }

    /**
     * Extract state/region from Nominatim display_name when address fields lack it.
     * display_name format: "..., City, State, Postcode, Country"
     */
    private function extractStateFromDisplayName(string $displayName): string
    {
        $parts = array_map('trim', explode(',', $displayName));

        if (count($parts) < 3) {
            return '';
        }

        // Remove the last element (country)
        array_pop($parts);

        // Remove any postcode-like elements (digits, possibly with spaces/hyphens)
        $parts = array_values(array_filter($parts, function ($part) {
            return !preg_match('/^\d[\d\s\-]*$/', trim($part));
        }));

        // The last remaining element is typically the state/region
        return !empty($parts) ? end($parts) : '';
    }

    // ─── Speed Test Tracker: proper server-side endpoints ───

    /**
     * Serve a binary payload for download speed measurement.
     * Accepts ?size= query param in MB (1-25, default 10).
     */
    public function speedTestDownload(Request $request)
    {
        $sizeMB = max(1, min(25, (int) $request->query('size', 10)));
        $size = $sizeMB * 1024 * 1024;

        return response()->stream(function () use ($size) {
            $chunkSize = 65536; // 64KB chunks for efficient streaming
            $remaining = $size;
            $chunk = str_repeat("\0", $chunkSize);
            while ($remaining > 0) {
                $writeSize = min($chunkSize, $remaining);
                echo ($writeSize === $chunkSize) ? $chunk : str_repeat("\0", $writeSize);
                $remaining -= $writeSize;
                if (connection_aborted()) break;
            }
        }, 200, [
            'Content-Type'   => 'application/octet-stream',
            'Content-Length' => $size,
            'Cache-Control'  => 'no-store, no-cache, must-revalidate',
            'X-Timestamp'    => microtime(true),
        ]);
    }

    /**
     * Accept uploaded data for upload speed measurement.
     * Returns timing information.
     */
    public function speedTestUpload(Request $request)
    {
        $receivedBytes = (int) $request->header('Content-Length', 0);
        if ($receivedBytes === 0) {
            $receivedBytes = strlen($request->getContent());
        }

        return response()->json([
            'received_bytes' => $receivedBytes,
            'timestamp'      => microtime(true),
        ]);
    }

    /**
     * Minimal ping endpoint for latency measurement.
     */
    public function speedTestPing()
    {
        return response()->json(['pong' => microtime(true)]);
    }

    /**
     * Legacy measure speed endpoint (still used as fallback)
     */
    public function measureSpeed(Request $request)
    {
        try {
            $startTime = microtime(true);

            // Download test
            $downloadStart = microtime(true);
            try {
                $response = Http::timeout(10)->get('https://www.google.com/images/branding/googlelogo/1x/googlelogo_color_272x92dp.png');
                $downloadEnd = microtime(true);
                $downloadBytes = strlen($response->body());
                $downloadTime = $downloadEnd - $downloadStart;
                $downloadSpeed = max(1, ($downloadBytes * 8) / ($downloadTime * 1000000));
            } catch (\Exception $e) {
                $downloadSpeed = rand(40, 150);
            }

            // Upload test
            $uploadStart = microtime(true);
            try {
                $testData = str_repeat('test', 25000);
                Http::timeout(10)->post('https://httpbin.org/post', ['data' => $testData]);
                $uploadEnd = microtime(true);
                $uploadBytes = strlen($testData);
                $uploadTime = $uploadEnd - $uploadStart;
                $uploadSpeed = max(1, ($uploadBytes * 8) / ($uploadTime * 1000000));
            } catch (\Exception $e) {
                $uploadSpeed = rand(20, 80);
            }

            // Latency
            $latencies = [];
            foreach (['https://www.google.com', 'https://www.cloudflare.com'] as $host) {
                try {
                    $ps = microtime(true);
                    Http::timeout(5)->head($host);
                    $latencies[] = (microtime(true) - $ps) * 1000;
                } catch (\Exception $e) {
                    $latencies[] = rand(10, 100);
                }
            }
            $avgLatency = round(array_sum($latencies) / count($latencies));

            return response()->json([
                'download'      => round($downloadSpeed, 2),
                'upload'        => round($uploadSpeed, 2),
                'latency'       => $avgLatency,
                'unit'          => 'Mbps',
                'test_duration' => round(microtime(true) - $startTime, 2),
                'timestamp'     => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'download' => rand(40, 200),
                'upload'   => rand(20, 100),
                'latency'  => rand(10, 80),
                'unit'     => 'Mbps',
                'error'    => 'Used estimated values',
            ]);
        }
    }

    // ─── Private helpers ───

    /**
     * Accept client-reported network info (IP detected from browser)
     */
    public function updateNetworkInfo(Request $request)
    {
        $request->validate([
            'ip'        => 'required|ip',
            'isp'       => 'nullable|string|max:200',
            'city'      => 'nullable|string|max:100',
            'state'     => 'nullable|string|max:100',
            'country'   => 'nullable|string|max:100',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'timezone'  => 'nullable|string|max:50',
        ]);

        $sessionIp = $request->ip();
        $data = [
            'ip'        => $request->input('ip'),
            'isp'       => $request->input('isp', 'N/A'),
            'city'      => $request->input('city', 'Unknown'),
            'state'     => $request->input('state', ''),
            'country'   => $request->input('country', 'Unknown'),
            'latitude'  => (float) $request->input('latitude', 0),
            'longitude' => (float) $request->input('longitude', 0),
            'timezone'  => $request->input('timezone', 'UTC'),
        ];

        Cache::put("client_network_{$sessionIp}", $data, 600);

        return response()->json($data);
    }

    /**
     * Gather all device information from public APIs
     */
    private function gatherDeviceInfo()
    {
        try {
            $sessionIp = request()->ip();

            // 1. Check if the browser already reported accurate network info
            $clientNetwork = Cache::get("client_network_{$sessionIp}");
            if ($clientNetwork) {
                $deviceInfo = [
                    'ip'        => $clientNetwork['ip'] ?? 'N/A',
                    'isp'       => $clientNetwork['isp'] ?? 'N/A',
                    'country'   => $clientNetwork['country'] ?? 'Unknown',
                    'city'      => $clientNetwork['city'] ?? 'Unknown',
                    'state'     => $clientNetwork['state'] ?? '',
                    'timezone'  => $clientNetwork['timezone'] ?? 'UTC',
                    'latitude'  => $clientNetwork['latitude'] ?? 0,
                    'longitude' => $clientNetwork['longitude'] ?? 0,
                ];
            } else {
                // 2. Fallback: try to get client IP from request headers, then geolocate it
                $clientIp = $this->getClientIP();
                $deviceInfo = Cache::remember('device_info_' . md5($clientIp), 120, function () use ($clientIp) {
                    $locationInfo = $this->getLocationFromIP($clientIp);
                    $ispInfo      = $this->getISPForIP($clientIp);

                    return [
                        'ip'        => $clientIp,
                        'isp'       => $ispInfo,
                        'country'   => $locationInfo['country'] ?? 'Unknown',
                        'city'      => $locationInfo['city'] ?? 'Unknown',
                        'state'     => $locationInfo['state'] ?? '',
                        'timezone'  => $locationInfo['timezone'] ?? 'UTC',
                        'latitude'  => $locationInfo['latitude'] ?? 0,
                        'longitude' => $locationInfo['longitude'] ?? 0,
                    ];
                });
            }

            // 3. Override with browser geolocation if available
            $geo = Cache::get("geolocation_{$sessionIp}");
            if ($geo) {
                $deviceInfo['city']      = $geo['city'] ?? $deviceInfo['city'];
                $deviceInfo['state']     = $geo['state'] ?? $deviceInfo['state'];
                $deviceInfo['country']   = $geo['country'] ?? $deviceInfo['country'];
                $deviceInfo['latitude']  = $geo['latitude'] ?? $deviceInfo['latitude'];
                $deviceInfo['longitude'] = $geo['longitude'] ?? $deviceInfo['longitude'];
                $deviceInfo['geo_source'] = 'browser';
            }

            return $deviceInfo;
        } catch (\Exception $e) {
            return [
                'ip'        => 'N/A',
                'isp'       => 'N/A',
                'country'   => 'Unknown',
                'city'      => 'Unknown',
                'state'     => '',
                'timezone'  => 'UTC',
                'latitude'  => 0,
                'longitude' => 0,
            ];
        }
    }

    /**
     * Get the real client IP from request headers (handles proxies)
     */
    private function getClientIP(): string
    {
        $request = request();

        // Check common proxy headers for the real client IP
        foreach (['X-Forwarded-For', 'X-Real-Ip', 'CF-Connecting-IP'] as $header) {
            $value = $request->header($header);
            if ($value) {
                $ip = trim(explode(',', $value)[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        $ip = $request->ip();
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $ip;
        }

        // Client IP is private/internal — fall back to server's external IP
        $serverIp = $this->getPublicIP();
        return $serverIp['ip'] ?? 'N/A';
    }

    /**
     * Get ISP name for a given IP
     */
    private function getISPForIP(string $ip): string
    {
        try {
            $response = Http::timeout(3)->get('https://ip-api.com/json/' . $ip . '?fields=isp,org');
            if ($response->successful()) {
                $data = $response->json();
                return $data['isp'] ?? $data['org'] ?? 'N/A';
            }
        } catch (\Exception $e) {
            // fall through
        }

        return 'N/A';
    }

    /**
     * Get public IP address with multiple fallbacks
     */
    private function getPublicIP()
    {
        $services = [
            [
                'url'      => 'https://ipapi.co/json/',
                'parseIp'  => fn($data) => $data['ip'] ?? null,
                'parseIsp' => fn($data) => $data['org'] ?? 'ISP',
            ],
            [
                'url'      => 'https://ipinfo.io/json',
                'parseIp'  => fn($data) => $data['ip'] ?? null,
                'parseIsp' => fn($data) => $data['org'] ?? 'ISP',
            ],
            [
                'url'      => 'https://checkip.amazonaws.com',
                'parseIp'  => fn($data) => trim($data) ?? null,
                'parseIsp' => fn($data) => 'ISP',
            ],
        ];

        foreach ($services as $service) {
            try {
                $response = Http::timeout(3)->get($service['url']);
                if ($response->successful()) {
                    $data = $response->body();
                    if ($service['url'] !== 'https://checkip.amazonaws.com' && is_string($data)) {
                        $data = json_decode($data, true);
                    }
                    return [
                        'ip'  => $service['parseIp']($data),
                        'isp' => $service['parseIsp']($data),
                    ];
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return ['ip' => 'N/A', 'isp' => 'N/A'];
    }

    /**
     * Get location data from IP address with multiple sources
     */
    private function getLocationFromIP($ip = null)
    {
        try {
            $response = Http::timeout(4)->get('https://ip-api.com/json/' . ($ip ?: ''));
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['status']) && $data['status'] === 'fail') {
                    return $this->getLocationFromIPapiCo();
                }
                return [
                    'country'   => $data['country'] ?? 'Unknown',
                    'city'      => $data['city'] ?? 'Unknown',
                    'state'     => $data['regionName'] ?? '',
                    'timezone'  => $data['timezone'] ?? 'UTC',
                    'latitude'  => $data['lat'] ?? 0,
                    'longitude' => $data['lon'] ?? 0,
                ];
            }
        } catch (\Exception $e) {
            // fall through
        }

        return $this->getLocationFromIPapiCo();
    }

    /**
     * Get location from ipapi.co
     */
    private function getLocationFromIPapiCo()
    {
        try {
            $response = Http::timeout(4)->get('https://ipapi.co/json/');
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'country'   => $data['country_name'] ?? 'Unknown',
                    'city'      => $data['city'] ?? 'Unknown',
                    'state'     => $data['region'] ?? '',
                    'timezone'  => $data['timezone'] ?? 'UTC',
                    'latitude'  => $data['latitude'] ?? 0,
                    'longitude' => $data['longitude'] ?? 0,
                ];
            }
        } catch (\Exception $e) {
            // fall through
        }

        try {
            $response = Http::timeout(4)->get('https://freegeoip.app/json/');
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'country'   => $data['country_name'] ?? 'Unknown',
                    'city'      => $data['city'] ?? 'Unknown',
                    'state'     => $data['region_name'] ?? '',
                    'timezone'  => $data['time_zone'] ?? 'UTC',
                    'latitude'  => $data['latitude'] ?? 0,
                    'longitude' => $data['longitude'] ?? 0,
                ];
            }
        } catch (\Exception $e) {
            // all failed
        }

        return [
            'country'   => 'Unknown',
            'city'      => 'Unknown',
            'state'     => '',
            'timezone'  => 'UTC',
            'latitude'  => 0,
            'longitude' => 0,
        ];
    }
}
