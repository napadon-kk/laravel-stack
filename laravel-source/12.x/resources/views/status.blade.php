<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel 12 Docker Status</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen p-8 relative overflow-x-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-x-1/2 -translate-y-1/2 animate-blob"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 translate-x-1/2 -translate-y-1/2 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-20 w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <header class="mb-12 text-center">
            <h1 class="text-5xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-600 mb-4">
                Laravel 12 Docker Environment
            </h1>
            <p class="text-xl text-slate-400 font-light">
                System Status & Configuration Check
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <!-- PHP Status -->
            <div class="glass rounded-2xl p-8 hover:bg-slate-800/50 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-blue-400 flex items-center gap-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        PHP Environment
                    </h2>
                    <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm font-medium">v{{ $phpVersion }}</span>
                </div>
                <div class="space-y-4">
                    <div class="bg-slate-950/50 rounded-xl p-4">
                        <h3 class="text-sm font-medium text-slate-400 mb-3 uppercase tracking-wider">Loaded Extensions</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($extensions as $ext)
                                <span class="px-2 py-1 bg-slate-800 rounded text-xs text-slate-300 hover:bg-blue-600/20 hover:text-blue-200 transition-colors cursor-default">
                                    {{ $ext }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Database Status -->
            <div class="glass rounded-2xl p-8 hover:bg-slate-800/50 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-purple-400 flex items-center gap-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        Database Support
                    </h2>
                </div>
                <div class="space-y-2">
                    @foreach($dbDrivers as $driver => $enabled)
                    <div class="flex items-center justify-between p-3 rounded-lg {{ $enabled ? 'bg-green-500/10 border border-green-500/20' : 'bg-red-500/10 border border-red-500/20' }}">
                        <span class="font-medium {{ $enabled ? 'text-green-400' : 'text-red-400' }}">{{ $driver }}</span>
                        @if($enabled)
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        @else
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- System Tools -->
        <div class="glass rounded-2xl p-8 hover:bg-slate-800/50 transition duration-300 mb-12">
            <h2 class="text-2xl font-semibold text-pink-400 mb-6 flex items-center gap-2">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                System Tools
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($systemTools as $tool => $version)
                <div class="p-4 bg-slate-950/30 rounded-xl border border-slate-800">
                    <div class="text-slate-400 text-sm mb-1 uppercase tracking-wide">{{ $tool }}</div>
                    <div class="text-white font-mono text-lg truncate" title="{{ $version }}">
                        {{ $version ?: 'Not Installed' }}
                    </div>
                    <div class="mt-2 h-1 rounded-full w-full {{ $version ? 'bg-gradient-to-r from-green-400 to-emerald-600' : 'bg-red-900' }}"></div>
                </div>
                @endforeach
            </div>
        </div>

        <footer class="text-center text-slate-500 text-sm">
            <p>Generated by Antigravity for Laravel 12 on Alpine Linux</p>
        </footer>
    </div>
</body>
</html>
