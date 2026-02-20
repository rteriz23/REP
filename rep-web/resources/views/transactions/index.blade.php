<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-3xl text-white tracking-tight">
                {{ __('Stock Movements') }}
            </h2>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center px-6 py-3 bg-white/10 border border-white/20 rounded-xl font-bold text-sm text-white hover:bg-white/20 shadow-lg transition-all backdrop-blur-md">
                + Log Transfer
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="glass-panel overflow-hidden shadow-2xl sm:rounded-3xl border-white/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10">
                        <thead class="bg-white/5">
                            <tr>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Timeline</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Flow</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Product Scope</th>
                                <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Magnitude</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Calculated Value</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Authorized By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 bg-transparent">
                            @forelse ($transactions as $tx)
                                <tr class="hover:bg-white/5 transition-colors duration-150">
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <div class="text-sm font-bold text-white">{{ $tx->created_at->format('d M, Y') }}</div>
                                        <div class="text-xs text-slate-500 mt-1">{{ $tx->created_at->format('H:i A') }}</div>
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        @if($tx->type === 'incoming')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                                Restock &rarr;
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                                &larr; Dispatch
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <div class="text-sm font-bold text-white">{{ $tx->product->name ?? 'Deleted Asset' }}</div>
                                        @if($tx->notes)
                                            <div class="text-xs text-slate-500 italic mt-1">&quot;{{ Str::limit($tx->notes, 30) }}&quot;</div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-center text-xl font-extrabold font-mono">
                                        @if($tx->type === 'incoming')
                                            <span class="text-emerald-400">+{{ $tx->quantity }}</span>
                                        @else
                                            <span class="text-red-400">-{{ $tx->quantity }}</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-sm text-purple-300 font-bold">
                                        Rp {{ number_format($tx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-purple-500/30 text-purple-300 flex items-center justify-center text-xs font-bold">
                                                {{ substr($tx->user->name ?? 'S', 0, 1) }}
                                            </div>
                                            <span class="text-sm font-bold text-slate-300">{{ $tx->user->name ?? 'System' }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center">
                                        <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-500">
                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-xl font-bold text-white mb-2">No logistics recorded yet.</p>
                                        <p class="text-slate-400">Perform a restock or dispatch to generate logs.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($transactions->hasPages())
                    <div class="px-8 py-5 border-t border-white/10 bg-white/5">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
