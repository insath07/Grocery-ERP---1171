<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-3xl font-black text-slate-950">Welcome back</h2>
        <p class="mt-2 text-sm text-slate-500">Login securely to continue managing grocery operations.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="erp-label">Email address</label>
            <input id="email" class="erp-input" type="email" name="email" value="{{ old('email', 'admin@grocery.com') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="erp-label">Password</label>
            <input id="password" class="erp-input" type="password" name="password" required autocomplete="current-password" value="password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center text-sm font-semibold text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-blue-600 hover:text-blue-800" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button class="erp-btn w-full">Log in to ERP</button>
    </form>

    <div class="mt-6 rounded-3xl bg-slate-50 p-4 text-sm text-slate-600">
        <div class="font-black text-slate-900">Demo accounts</div>
        <div class="mt-2 grid gap-1">
            <div>Admin: <span class="font-semibold">admin@grocery.com</span></div>
            <div>Manager: <span class="font-semibold">manager@grocery.com</span></div>
            <div>Cashier: <span class="font-semibold">cashier@grocery.com</span></div>
            <div>Password: <span class="font-semibold">password</span></div>
        </div>
    </div>
</x-guest-layout>
