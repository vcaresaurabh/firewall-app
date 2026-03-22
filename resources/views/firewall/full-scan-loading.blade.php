@extends('layout')

@section('content')
<div class="w-full h-screen bg-white flex flex-col overflow-hidden">
    <!-- Main scrollable content -->
    <div class="flex-1 overflow-y-auto">
        <div class="w-full max-w-2xl mx-auto px-6 py-6">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-slate-900">Full Network Scan</h2>
                <p class="text-sm text-slate-500 mt-1">Deep comprehensive security analysis</p>
            </div>

            <!-- Main Container -->
            <div class="space-y-5">
                <!-- Progress Section -->
                <div class="bg-slate-50 rounded-lg p-5 border border-slate-200">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs font-semibold text-slate-600 uppercase">Scan Progress</span>
                        <span class="text-2xl font-bold text-purple-600"><span id="progress">0</span>%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                        <div id="progressBar" class="h-full bg-purple-500 w-0 transition-all duration-300 rounded-full"></div>
                    </div>
                    <div class="flex justify-between mt-3 text-xs text-slate-600">
                        <span><span id="elapsed">0</span>s elapsed</span>
                        <span>ETA <span id="eta">45</span>s</span>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200 text-center">
                        <p class="text-xs text-slate-600 font-semibold mb-1">Files Scanned</p>
                        <p class="text-2xl font-bold text-slate-900" id="filesCount">0</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200 text-center">
                        <p class="text-xs text-slate-600 font-semibold mb-1">Threats</p>
                        <p class="text-2xl font-bold text-slate-900">0</p>
                    </div>
                </div>

                <!-- Device Network Information -->
                <div class="bg-slate-50 rounded-lg p-5 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-3">Network Details</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white rounded-lg p-3 border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">IP Address</p>
                            <p class="text-sm font-bold text-slate-900 truncate" id="deviceIp">{{ $ip ?? 'Loading...' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">ISP</p>
                            <p class="text-sm font-bold text-slate-900 truncate" id="deviceIsp">{{ $isp ?? 'Loading...' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-slate-200 col-span-2">
                            <p class="text-xs text-slate-500 mb-1">Location</p>
                            <p class="text-sm font-bold text-slate-900" id="deviceLocation">{{ $city ?? 'Loading...' }}{{ $state ? ', ' . $state : '' }}, {{ $country ?? 'Loading...' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Internet Speed Section -->
                <div class="bg-slate-50 rounded-lg p-5 border border-slate-200">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-semibold text-slate-600 uppercase">Internet Speed</p>
                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full animate-pulse" id="speedStatus">Testing...</span>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-white rounded-lg p-3 border border-slate-200 text-center">
                            <p class="text-xs text-slate-500 mb-1">Download</p>
                            <p class="text-xl font-bold text-slate-900" id="speedDownload">--</p>
                            <p class="text-xs text-slate-500">Mbps</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-slate-200 text-center">
                            <p class="text-xs text-slate-500 mb-1">Upload</p>
                            <p class="text-xl font-bold text-slate-900" id="speedUpload">--</p>
                            <p class="text-xs text-slate-500">Mbps</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-slate-200 text-center">
                            <p class="text-xs text-slate-500 mb-1">Latency</p>
                            <p class="text-xl font-bold text-slate-900" id="speedLatency">--</p>
                            <p class="text-xs text-slate-500">ms</p>
                        </div>
                    </div>
                </div>

                <!-- Terminal Log -->
                <div class="bg-slate-900 rounded-lg p-4 font-mono text-xs text-slate-100 space-y-1 border border-slate-800">
                    <div class="text-slate-400">$ <span class="text-green-400">firewall</span> --full-scan --deep</div>
                    <div class="text-slate-400">› Initializing network analysis...</div>
                    <div class="text-purple-400">█ <span class="animate-pulse">Processing...</span></div>
                </div>

                <!-- Info Text -->
                <p class="text-xs text-slate-500 text-center py-4">Performing comprehensive security analysis...</p>
            </div>
        </div>
    </div>
</div>

<script>
    let progress = 0;
    let elapsed = 0;
    let filesScanned = 0;
    let speedTestCompleted = false;

    // Auto-run speed test on page load
    async function autoRunSpeedTest() {
        try {
            const response = await fetch('{{ route('api.measure-speed') }}');
            const data = await response.json();
            
            document.getElementById('speedDownload').textContent = data.download;
            document.getElementById('speedUpload').textContent = data.upload;
            document.getElementById('speedLatency').textContent = data.latency;
            document.getElementById('speedStatus').textContent = 'Complete';
            document.getElementById('speedStatus').classList.remove('animate-pulse');
            speedTestCompleted = true;
        } catch (error) {
            console.error('Speed test failed:', error);
            document.getElementById('speedStatus').textContent = 'Error';
            document.getElementById('speedStatus').classList.remove('animate-pulse');
        }
    }

    // Fetch device info on page load
    async function updateDeviceInfo() {
        try {
            const response = await fetch('{{ route('api.device-info') }}');
            const data = await response.json();
            
            if (data.ip !== 'N/A') {
                document.getElementById('deviceIp').textContent = data.ip;
                document.getElementById('deviceIsp').textContent = data.isp;
                const location = (data.city && data.city !== 'Unknown' ? data.city : '') + 
                                (data.state && data.state !== '' ? ', ' + data.state : '') + 
                                (data.country && data.country !== 'Unknown' ? ', ' + data.country : '');
                document.getElementById('deviceLocation').textContent = location || 'Location Unknown';
            }
        } catch (error) {
            console.log('Could not fetch device info:', error);
        }
    }

    // Simulate full scan progress
    setInterval(() => {
        if (progress < 100) {
            progress += Math.random() * 8;
            if (progress > 100) progress = 100;
            
            document.getElementById('progress').textContent = Math.floor(progress);
            document.getElementById('progressBar').style.width = progress + '%';
            
            filesScanned = Math.floor(progress * 245);
            document.getElementById('filesCount').textContent = filesScanned.toLocaleString();
        }
    }, 400);

    setInterval(() => {
        elapsed++;
        const remaining = Math.max(45 - elapsed, 0);
        document.getElementById('elapsed').textContent = elapsed;
        document.getElementById('eta').textContent = remaining;
        
        if (progress >= 100 && elapsed > 3) {
            setTimeout(() => {
                window.location.href = '{{ route('firewall.full-result') }}';
            }, 1000);
        }
    }, 1000);

    // Initialize on page load
    window.addEventListener('load', () => {
        updateDeviceInfo();
        autoRunSpeedTest();
    });
</script>
@endsection
        if (speedTestRunning) return;
        
        speedTestRunning = true;
        const btn = event.target;
        btn.disabled = true;
        btn.textContent = 'Testing...';
        btn.classList.add('opacity-50', 'cursor-not-allowed');

        try {
            const response = await fetch('{{ route('api.measure-speed') }}');
            const data = await response.json();
            
            document.getElementById('speedDownload').textContent = data.download;
            document.getElementById('speedUpload').textContent = data.upload;
            document.getElementById('speedLatency').textContent = data.latency;
        } catch (error) {
            console.error('Speed test failed:', error);
            document.getElementById('speedDownload').textContent = 'Error';
            document.getElementById('speedUpload').textContent = 'Error';
            document.getElementById('speedLatency').textContent = 'Error';
        } finally {
            speedTestRunning = false;
            btn.disabled = false;
            btn.textContent = 'Start Speed Test';
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    // Fetch device info on page load
    async function updateDeviceInfo() {
        try {
            const response = await fetch('{{ route('api.device-info') }}');
            const data = await response.json();
            
            if (data.ip !== 'N/A') {
                document.getElementById('deviceIp').textContent = data.ip;
                document.getElementById('deviceIsp').textContent = data.isp;
                document.getElementById('deviceLocation').textContent = (data.city ? data.city + ', ' : '') + (data.country || 'Unknown');
                document.getElementById('deviceTimezone').textContent = data.timezone;
            }
        } catch (error) {
            console.log('Could not fetch device info:', error);
        }
    }

    // Update device info when page loads
    window.addEventListener('load', updateDeviceInfo);
</script>
@endsection
