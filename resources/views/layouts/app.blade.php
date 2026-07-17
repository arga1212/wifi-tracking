<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-active { background-color: rgba(59, 130, 246, 0.1); border-right: 3px solid #3b82f6; color: #3b82f6; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <aside class="bg-white border-r border-gray-200 w-64 flex-shrink-0 flex flex-col transition-all duration-300"
            :class="{ 'w-64': sidebarOpen, 'w-0 overflow-hidden': !sidebarOpen }">
            <!-- Logo -->
            <div class="h-16 flex items-center px-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wifi text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-gray-800 text-lg">AssetTrack</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('dashboard') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-pie w-5 mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('monitoring.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('monitoring.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-satellite-dish w-5 mr-3"></i>
                    Monitoring
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen</p>
                </div>

                <a href="{{ route('devices.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('devices.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-microchip w-5 mr-3"></i>
                    Devices
                </a>
                <a href="{{ route('locations.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('locations.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-building w-5 mr-3"></i>
                    Lokasi
                </a>
                <a href="{{ route('access-points.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('access-points.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-tower-broadcast w-5 mr-3"></i>
                    Access Points
                </a>
                <a href="{{ route('categories.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('categories.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    Kategori
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Riwayat</p>
                </div>

                <a href="{{ route('history.movements') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('history.movements') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-route w-5 mr-3"></i>
                    Perpindahan
                </a>
                <a href="{{ route('history.mqtt-logs') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('history.mqtt-logs') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-list-check w-5 mr-3"></i>
                    MQTT Logs
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Sistem</p>
                </div>

                <a href="{{ route('settings.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('settings.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    Pengaturan
                </a>
                <a href="{{ route('profile.show') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('profile.*') ? 'sidebar-active' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-user w-5 mr-3"></i>
                    Profil
                </a>
            </nav>
            <div class="p-3 border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center px-3 py-2.5 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50">
                        <i class="fas fa-arrow-right-from-bracket w-5 mr-3"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500" id="current-time"></span>
                    @php
                        $mqttStatus = $mqttConnectionStatus ?? 'disconnected';
                        $mqttMeta = match ($mqttStatus) {
                            'connected' => ['dot' => 'bg-green-500 animate-pulse', 'text' => 'text-green-700', 'label' => 'MQTT Terhubung'],
                            'connecting' => ['dot' => 'bg-yellow-500 animate-pulse', 'text' => 'text-yellow-700', 'label' => 'Menghubungkan MQTT'],
                            default => ['dot' => 'bg-red-500', 'text' => 'text-red-600', 'label' => 'MQTT Tidak Terhubung'],
                        };
                    @endphp
                    <div class="flex items-center space-x-2" title="Status listener MQTT">
                        <span class="inline-block w-2 h-2 rounded-full {{ $mqttMeta['dot'] }}"></span>
                        <span class="text-sm {{ $mqttMeta['text'] }}">{{ $mqttMeta['label'] }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm"
                         x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm"
                         x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleString('id-ID', {
                weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>
    @if(env('REVERB_APP_KEY'))
        <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
        <script>
            (() => {
                const scheme = "{{ env('REVERB_SCHEME', 'http') }}";
                Pusher.logToConsole = true; // Enable logging for debugging
                const pusher = new Pusher("{{ env('REVERB_APP_KEY') }}", {
                    cluster: 'mt1',
                    wsHost: "{{ env('REVERB_HOST', 'localhost') }}",
                    wsPort: {{ env('REVERB_PORT', 8080) }},
                    wssPort: {{ env('REVERB_PORT', 8080) }},
                    forceTLS: scheme === 'https',
                    enabledTransports: ['ws', 'wss'],
                });

                pusher.connection.bind('connected', function() {
                    console.log('✅ Connected to Reverb WebSocket server!');
                });

                pusher.connection.bind('error', function(err) {
                    console.error('❌ Reverb connection error:', err);
                });

                const channel = pusher.subscribe('devices');
                channel.bind('App\\Events\\DeviceLocationUpdated', (device) => {
                    console.log('📡 Received device update:', device);
                    window.dispatchEvent(new CustomEvent('device-location-updated', { detail: device }));
                });
            })();

            </script>
    @endif
    @stack('scripts')
</body>
</html>
