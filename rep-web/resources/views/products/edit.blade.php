<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-white tracking-tight">
            {{ __('Edit Product: ') }} <span class="text-purple-400 font-mono">{{ $product->sku }}</span>
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-panel overflow-hidden shadow-2xl sm:rounded-3xl border-white/10">
                <div class="p-8 bg-white/5 border-b border-white/10">
                    
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Name & SKU -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div>
                                <label for="name" class="block font-medium text-sm text-slate-300 mb-2">Product Name</label>
                                <input id="name" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="text" name="name" :value="old('name', $product->name)" required autofocus />
                                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                            </div>
                            
                            <div>
                                <label for="sku" class="block font-medium text-sm text-slate-300 mb-2">SKU (Barcode/ID)</label>
                                <input id="sku" class="block w-full bg-slate-900 border border-white/5 rounded-xl text-slate-500 cursor-not-allowed transition p-3 font-mono" type="text" name="sku" :value="old('sku', $product->sku)" readonly />
                                <p class="text-xs text-slate-500 mt-2">SKU cannot be changed after creation.</p>
                                <x-input-error :messages="$errors->get('sku')" class="mt-2 text-red-400" />
                            </div>
                        </div>

                        <!-- Price & Stock -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div>
                                <label for="price" class="block font-medium text-sm text-slate-300 mb-2">Unit Price (Rp)</label>
                                <input id="price" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="number" step="1" name="price" :value="old('price', $product->price)" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2 text-red-400" />
                            </div>
                            
                            <div>
                                <label for="stock" class="block font-medium text-sm text-slate-300 mb-2">Current Stock Qty</label>
                                <input id="stock" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="number" name="stock" :value="old('stock', $product->stock)" required />
                                <x-input-error :messages="$errors->get('stock')" class="mt-2 text-red-400" />
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-8">
                            <label for="description" class="block font-medium text-sm text-slate-300 mb-2">Description (Optional)</label>
                            <textarea id="description" name="description" rows="5" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3">{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2 text-red-400" />
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t border-white/10">
                            <a href="{{ route('products.index') }}" class="text-sm font-bold text-slate-400 hover:text-white mr-6 transition-colors">Cancel</a>
                            <button type="submit" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all">
                                {{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
