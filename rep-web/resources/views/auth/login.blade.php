<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-medium text-sm text-slate-300">Email / Employee ID</label>
            <input id="email" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@rep.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <div class="flex justify-between items-center">
                <label for="password" class="block font-medium text-sm text-slate-300">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-purple-400 hover:text-purple-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <input id="password" class="block mt-2 w-full bg-slate-800/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:border-purple-500 focus:ring focus:ring-purple-500 focus:ring-opacity-50 transition p-3" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-white/10 bg-slate-800/50 text-purple-500 shadow-sm focus:ring-purple-500" name="remember">
                <span class="ms-2 text-sm text-slate-400">Keep me securely logged in</span>
            </label>
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full flex items-center justify-center px-8 py-3.5 text-base font-bold rounded-xl text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-lg shadow-purple-500/25 transition-all">
                Access Dashboard
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-slate-500">
            Don't have an account or need Admin privileges? <br><a href="{{ route('register') }}" class="text-purple-400 hover:text-purple-300 font-semibold mt-1 inline-block">Create System Admin Account</a>
        </div>
    </form>
</x-guest-layout>
