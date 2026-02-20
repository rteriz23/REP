<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'R.E.P') }} - Next-Gen ERP</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, #a855f7 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-mesh {
            background-color: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,0.3) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,0.3) 0, transparent 50%);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
		.orb-1 {
			position: absolute;
			top: 20%;
			left: 10%;
			width: 300px;
			height: 300px;
			background: radial-gradient(circle, rgba(168,85,247,0.4) 0%, rgba(0,0,0,0) 70%);
			z-index: 0;
			pointer-events: none;
		}
		.orb-2 {
			position: absolute;
			bottom: 10%;
			right: 5%;
			width: 400px;
			height: 400px;
			background: radial-gradient(circle, rgba(59,130,246,0.3) 0%, rgba(0,0,0,0) 70%);
			z-index: 0;
			pointer-events: none;
		}
    </style>
</head>
<body class="antialiased bg-slate-900 text-white min-h-screen relative overflow-x-hidden bg-mesh">
    
	<div class="orb-1"></div>
	<div class="orb-2"></div>

    <!-- Navigation -->
    <nav class="glass-panel fixed w-full z-50 top-0 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-purple-500/30">
                        R
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight text-white">R.E.P</span>
                </div>
                <div class="flex items-center gap-6">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition">Employee Login</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl font-semibold text-sm text-white transition-all backdrop-blur-md">Admin Setup</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative z-10 pt-40 pb-20 lg:pt-48 lg:pb-32 flex items-center min-h-screen">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                
                <!-- Text Content -->
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border-white/10 text-sm font-medium text-purple-300 mb-8">
                        <span class="flex h-2 w-2 rounded-full bg-purple-500"></span>
                        Resource Enterprise Planning v1.0
                    </div>
                    
                    <h1 class="text-5xl tracking-tight font-extrabold text-white sm:text-6xl md:text-7xl mb-6">
                        Manage Business,<br/>
                        <span class="text-gradient">Automate Future.</span>
                    </h1>
                    
                    <p class="mt-4 text-lg text-slate-400 sm:text-xl max-w-2xl mx-auto lg:mx-0 mb-10 leading-relaxed">
                        The fully-integrated master dashboard for your warehousing. Track inventory, process transactions, and sync instantly across all Android workforce devices. P.E.Y.E.K standard aesthetics.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all w-full sm:w-auto">
                                Enter Workspace &rarr;
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all w-full sm:w-auto">
                                Sign In to ERP
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- 3D / Floating Visual -->
                <div class="relative lg:h-[600px] flex items-center justify-center hidden md:flex">
                    <div class="glass-panel p-8 rounded-3xl border border-white/10 w-full max-w-lg floating relative z-10">
                        <!-- Mac-like Header -->
                        <div class="flex items-center gap-2 mb-6 pb-4 border-b border-white/10">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            <div class="ml-4 text-xs font-mono text-slate-400">rep.system / dashboard</div>
                        </div>

                        <div class="space-y-4">
                            <!-- Metric Card 1 -->
                            <div class="bg-white/5 rounded-2xl p-4 border border-white/5 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-slate-400">Total Stock</div>
                                        <div class="text-xl font-bold text-white">12,450 Units</div>
                                    </div>
                                </div>
                                <div class="text-green-400 text-sm font-bold">+12% &uarr;</div>
                            </div>

                            <!-- Metric Card 2 -->
                            <div class="bg-white/5 rounded-2xl p-4 border border-white/5 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-slate-400">Recent Dispatch</div>
                                        <div class="text-xl font-bold text-white">-400 Orders</div>
                                    </div>
                                </div>
                                <div class="text-blue-400 text-sm font-bold">Today</div>
                            </div>
							
							<!-- Interactive Graph Mock -->
							<div class="mt-6 pt-4 border-t border-white/10">
								<div class="flex items-end gap-2 h-24">
									<div class="w-1/6 bg-purple-500/40 rounded-t-sm h-[40%]"></div>
									<div class="w-1/6 bg-purple-500/60 rounded-t-sm h-[60%]"></div>
									<div class="w-1/6 bg-purple-500/30 rounded-t-sm h-[30%]"></div>
									<div class="w-1/6 bg-purple-500/80 rounded-t-sm h-[80%]"></div>
									<div class="w-1/6 bg-blue-500/50 rounded-t-sm h-[50%]"></div>
									<div class="w-1/6 bg-blue-500/90 shadow-[0_0_15px_rgba(59,130,246,0.5)] rounded-t-sm h-[100%]"></div>
								</div>
							</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>
