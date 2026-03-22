@extends('layout')

@section('content')
<div class="w-full h-screen bg-white flex flex-col overflow-hidden">
    <!-- Header -->
    <div class="w-full bg-white border-b border-slate-200 px-8 py-5 flex items-center justify-between flex-shrink-0">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Network Guard</h1>
            <p class="text-xs text-slate-500 mt-1">Security Management Dashboard</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="flex items-center space-x-2 bg-green-50 border border-green-200 rounded-lg px-4 py-2">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-semibold text-green-700">Active</span>
            </div>
            <button onclick="closeApplication()" class="w-10 h-10 flex items-center justify-center rounded-lg bg-slate-100 border border-slate-200 hover:bg-red-50 hover:border-red-300 text-slate-600 hover:text-red-600 transition-all">✕</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">
        <div class="p-8 space-y-6">
            <!-- Network Status Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- IP & Location -->
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-4">Network Location</p>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Public IP</p>
                            <p class="text-lg font-bold text-slate-900 break-all" id="dashboardIp">{{ $ip ?? '--' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Location</p>
                            <p class="text-base font-bold text-slate-900" id="dashboardLocation">{{ $city ?? 'Unknown' }}{{ $state && $state !== '' ? ', ' . $state : '' }}, {{ $country ?? 'Unknown' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">ISP</p>
                            <p class="text-sm font-bold text-slate-900" id="dashboardIsp">{{ $isp ?? '--' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Speed Test Results -->
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-4">Internet Speed</p>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Download</p>
                            <p class="text-2xl font-bold text-slate-900" id="dashboardDownload">--</p>
                            <p class="text-xs text-slate-500">Mbps</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Upload</p>
                            <p class="text-2xl font-bold text-slate-900" id="dashboardUpload">--</p>
                            <p class="text-xs text-slate-500">Mbps</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Latency</p>
                            <p class="text-2xl font-bold text-slate-900" id="dashboardLatency">--</p>
                            <p class="text-xs text-slate-500">ms</p>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-4">System Status</p>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Firewall</span>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Active</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Threats</span>
                            <span class="text-2xl font-bold text-slate-900">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Last Scan</span>
                            <span class="text-sm font-bold text-slate-900">Now</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-5 text-center">
                    <p class="text-xs text-slate-500 mb-2">Firewall Rules</p>
                    <p class="text-3xl font-bold text-slate-900">2,847</p>
                </div>
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-5 text-center">
                    <p class="text-xs text-slate-500 mb-2">Active Connections</p>
                    <p class="text-3xl font-bold text-slate-900">156</p>
                </div>
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-5 text-center">
                    <p class="text-xs text-slate-500 mb-2">Uptime</p>
                    <p class="text-3xl font-bold text-green-600">98.7%</p>
                </div>
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-5 text-center">
                    <p class="text-xs text-slate-500 mb-2">Security Score</p>
                    <p class="text-3xl font-bold text-blue-600">98</p>
                </div>
            </div>

            <!-- System Resources -->
            <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                <p class="text-xs font-semibold text-slate-600 uppercase mb-4">System Resources</p>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-slate-700">Memory Usage</span>
                            <span class="text-sm font-bold text-slate-900">68%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500" style="width: 68%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-slate-700">Storage Usage</span>
                            <span class="text-sm font-bold text-slate-900">42%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-purple-500" style="width: 42%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-slate-700">Network Load</span>
                            <span class="text-sm font-bold text-slate-900">55%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500" style="width: 55%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-4">Recent Connections</p>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 pb-3 border-b border-slate-200">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900">192.168.1.100</p>
                                <p class="text-xs text-slate-500">—:443 (HTTPS)</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 pb-3 border-b border-slate-200">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900">10.0.0.5</p>
                                <p class="text-xs text-slate-500">—:8080 (HTTP)</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900">VPN Connected</p>
                                <p class="text-xs text-slate-500">Encrypted tunnel</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-lg border border-slate-200 p-6">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-4">Quick Actions</p>
                    <div class="space-y-2">
                        <button class="w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-900 hover:bg-slate-100 transition-all text-left">
                            Run Full Scan
                        </button>
                        <button class="w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-900 hover:bg-slate-100 transition-all text-left">
                            Run Quick Scan
                        </button>
                        <button class="w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-900 hover:bg-slate-100 transition-all text-left">
                            Refresh Network Stats
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch all network stats on page load
    async function loadDashboardStats() {
        try {
            const response = await fetch('{{ route('api.device-info') }}');
            const data = await response.json();
            
            if (data.ip && data.ip !== 'N/A') {
                document.getElementById('dashboardIp').textContent = data.ip;
                document.getElementById('dashboardIsp').textContent = data.isp;
                
                const location = (data.city && data.city !== 'Unknown' ? data.city : '') + 
                                (data.state && data.state !== '' ? ', ' + data.state : '') + 
                                (data.country && data.country !== 'Unknown' ? ', ' + data.country : '');
                document.getElementById('dashboardLocation').textContent = location || 'Location Unknown';
            }
        } catch (error) {
            console.log('Could not fetch device info:', error);
        }

        try {
            const response = await fetch('{{ route('api.measure-speed') }}');
            const data = await response.json();
            
            document.getElementById('dashboardDownload').textContent = Math.round(data.download);
            document.getElementById('dashboardUpload').textContent = Math.round(data.upload);
            document.getElementById('dashboardLatency').textContent = data.latency;
        } catch (error) {
            console.log('Could not fetch speed stats:', error);
        }
    }

    function closeApplication() {
        window.location.href = '{{ route('firewall.offline') }}';
    }

    // Load stats on page load
    window.addEventListener('load', loadDashboardStats);
</script>
@endsection
