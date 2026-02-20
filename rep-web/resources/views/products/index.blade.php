<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-3xl text-white tracking-tight">
                {{ __('Core Inventory') }}
            </h2>
            <a href="{{ route('products.create') }}" class="inline-flex items-center px-6 py-3 bg-white/10 border border-white/20 rounded-xl font-bold text-sm text-white hover:bg-white/20 shadow-lg transition-all backdrop-blur-md">
                + Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filters & Search -->
            <div class="glass-panel p-5 mb-8 rounded-2xl shadow-lg border-white/10 flex flex-col sm:flex-row gap-4 justify-between items-center">
                <form method="GET" action="{{ route('products.index') }}" class="w-full relative flex flex-col sm:flex-row items-center gap-4">
                    <div class="relative w-full sm:max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." class="block w-full pl-12 pr-4 py-3 bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition sm:text-sm">
                    </div>
                    
                    <select name="sort" onchange="this.form.submit()" class="block w-full sm:max-w-xs pl-4 pr-10 py-3 bg-slate-800/50 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition sm:text-sm">
                        <option value="" class="bg-slate-800">Latest First</option>
                        <option value="stock_low" class="bg-slate-800" {{ request('sort') === 'stock_low' ? 'selected' : '' }}>Stock (Low to High)</option>
                        <option value="stock_high" class="bg-slate-800" {{ request('sort') === 'stock_high' ? 'selected' : '' }}>Stock (High to Low)</option>
                        <option value="price_high" class="bg-slate-800" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price (Highest)</option>
                        <option value="price_low" class="bg-slate-800" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price (Lowest)</option>
                    </select>

                    <button type="submit" class="hidden sm:block px-6 py-3 bg-purple-600/30 text-purple-300 hover:bg-purple-600/50 border border-purple-500/50 rounded-xl text-sm font-bold transition-all">Filter</button>

                    @if(request('search') || request('sort'))
                        <a href="{{ route('products.index') }}" class="text-sm text-red-400 hover:text-red-300 font-bold ml-2">Clear</a>
                    @endif
                </form>
            </div>

            <!-- Table -->
            <div class="glass-panel overflow-hidden shadow-2xl sm:rounded-3xl border-white/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10">
                        <thead class="bg-white/5">
                            <tr>
                                <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">SKU</th>
                                <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Product Info</th>
                                <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Price</th>
                                <th scope="col" class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Stock</th>
                                <th scope="col" class="relative px-8 py-5"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 bg-transparent">
                            @forelse ($products as $product)
                                <tr class="hover:bg-white/5 transition-colors duration-150">
                                    <td class="px-8 py-5 whitespace-nowrap text-sm font-bold text-purple-300 font-mono">
                                        {{ $product->sku }}
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-sm font-bold text-white">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-500 truncate max-w-xs mt-1">{{ Str::limit($product->description, 50) }}</div>
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-sm text-blue-300 font-bold">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-center">
                                        @if($product->stock <= 5)
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                                                Low: {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                                {{ $product->stock }} Units
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('products.edit', $product) }}" class="inline-block px-4 py-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 hover:text-blue-300 rounded-lg transition-colors mr-3">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this product permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-block px-4 py-2 bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 rounded-lg transition-colors">Del</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center">
                                        <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-500">
                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <p class="text-xl font-bold text-white mb-2">No inventory found.</p>
                                        @if(request('search'))
                                            <p class="text-slate-400 mb-6">Try adjusting your search or filters.</p>
                                            <a href="{{ route('products.index') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-xl text-white font-bold transition-all">Clear Filters</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($products->hasPages())
                    <div class="px-8 py-5 border-t border-white/10 bg-white/5">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
