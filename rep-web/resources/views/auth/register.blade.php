<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-slate-300">Full Name</label>
            <input id="name" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Admin Name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-slate-300">Corporate Email</label>
            <input id="email" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="admin@rep.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-slate-300">Password</label>
            <input id="password" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-slate-300">Confirm Password</label>
            <input id="password_confirmation" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all">
                Register Admin
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-slate-500">
            Already registered? <br><a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 font-semibold mt-1 inline-block">Return to Login</a>
        </div>
    </form>
</x-guest-layout>
