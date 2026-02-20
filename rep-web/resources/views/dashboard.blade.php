<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-white tracking-tight">
            {{ __('ERP Overview') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                
                <div class="glass-panel rounded-2xl overflow-hidden shadow-lg border-l-4 border-l-purple-500">
                    <div class="p-6">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">Total Products</div>
                        <div class="text-4xl font-extrabold text-white">{{ number_format($totalProducts) }}</div>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl overflow-hidden shadow-lg border-l-4 border-l-blue-500">
                    <div class="p-6">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">Total Stock</div>
                        <div class="text-4xl font-extrabold text-white">{{ number_format($totalStock) }}</div>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl overflow-hidden shadow-lg border-l-4 border-l-red-500 bg-red-900/10">
                    <div class="p-6">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">Low Stock Alerts</div>
                        <div class="text-4xl font-extrabold text-red-400">{{ number_format($lowStockCount) }}</div>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl overflow-hidden shadow-lg border-l-4 border-l-emerald-500">
                    <div class="p-6">
                        <div class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">System Users</div>
                        <div class="text-4xl font-extrabold text-white">{{ number_format($totalUsers) }}</div>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Transactions -->
                <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl">
                    <div class="px-8 py-6 border-b border-white/10 flex justify-between items-center bg-white/5">
                        <h3 class="text-xl font-bold text-white">Recent Transactions</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-purple-400 hover:text-purple-300 font-semibold transition">View All &rarr;</a>
                    </div>
                    <div class="p-0">
                        <ul class="divide-y divide-white/5">
                            @forelse($recentTransactions as $tx)
                                <li class="p-6 hover:bg-white/5 transition-colors flex justify-between items-center">
                                    <div>
                                        <p class="text-base font-bold text-white flex items-center gap-2">
                                            @if($tx->type === 'incoming') 
                                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-500/20 text-green-400 text-xs">+</span>
                                                <span class="text-slate-300">IN {{ $tx->quantity }}</span>
                                            @else 
                                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 text-xs">-</span>
                                                <span class="text-slate-300">OUT {{ $tx->quantity }}</span>
                                            @endif
                                            <span class="text-slate-500">·</span> {{ $tx->product->name ?? 'Unknown' }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-2 font-medium">Logged by {{ $tx->user->name ?? 'Sys' }} | {{ $tx->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="text-base font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400 hidden sm:block">
                                        Rp {{ number_format($tx->total_price, 0, ',', '.') }}
                                    </div>
                                </li>
                            @empty
                                <li class="p-8 text-center text-slate-400 italic">No recent transactions recorded.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl h-fit">
                    <div class="px-8 py-6 border-b border-white/10 bg-white/5">
                        <h3 class="text-xl font-bold text-white">Quick Actions</h3>
                    </div>
                    <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <a href="{{ route('products.create') }}" class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-white/20 rounded-2xl hover:border-purple-400 hover:bg-purple-500/10 transition-all group">
                            <div class="w-14 h-14 rounded-xl bg-purple-500/20 flex flex-col items-center justify-center text-purple-400 group-hover:bg-purple-500 group-hover:text-white transition-all mb-4">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <span class="text-sm font-bold text-white">Add New Product</span>
                        </a>

                        <a href="{{ route('transactions.create') }}" class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-white/20 rounded-2xl hover:border-blue-400 hover:bg-blue-500/10 transition-all group">
                            <div class="w-14 h-14 rounded-xl bg-blue-500/20 flex flex-col items-center justify-center text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-all mb-4">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <span class="text-sm font-bold text-white">Log Transaction</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
