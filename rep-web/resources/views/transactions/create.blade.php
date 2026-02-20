<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-white tracking-tight">
            {{ __('Record Stock Transfer') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-panel overflow-hidden shadow-2xl sm:rounded-3xl border-white/10">
                <div class="p-8 bg-white/5 border-b border-white/10">

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-8 bg-red-500/10 border border-red-500/30 text-red-400 px-6 py-4 rounded-xl">
                            <ul class="list-disc pl-5 text-sm font-medium">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('transactions.store') }}">
                        @csrf
                        
                        <!-- Product Selection -->
                        <div class="mb-8">
                            <label for="product_id" class="block font-medium text-sm text-slate-300 mb-2">Select Product Asset</label>
                            <select id="product_id" name="product_id" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" required>
                                <option value="" disabled selected class="bg-slate-800 text-slate-500">-- Choose an asset --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" class="bg-slate-800" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        [{{ $product->sku }}] {{ $product->name }} &nbsp; (In Stock: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Type & Quantity -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div>
                                <label for="type" class="block font-medium text-sm text-slate-300 mb-2">Transfer Flow</label>
                                <select id="type" name="type" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" required>
                                    <option value="incoming" class="bg-slate-800" {{ old('type') === 'incoming' ? 'selected' : '' }}>Restock (Incoming +)</option>
                                    <option value="outgoing" class="bg-slate-800" {{ old('type') === 'outgoing' ? 'selected' : '' }}>Dispatch (Outgoing -)</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="quantity" class="block font-medium text-sm text-slate-300 mb-2">Quantity</label>
                                <input id="quantity" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3 font-mono" type="number" name="quantity" min="1" :value="old('quantity', 1)" required />
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-8">
                            <label for="notes" class="block font-medium text-sm text-slate-300 mb-2">Operations Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="4" class="block w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" placeholder="PO Number, Logistics Reference, etc...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t border-white/10">
                            <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-slate-400 hover:text-white mr-6 transition-colors">Cancel Transfer</a>
                            <button type="submit" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all">
                                {{ __('Authorize Transfer') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
