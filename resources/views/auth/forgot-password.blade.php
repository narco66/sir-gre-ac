<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <p class="text-xs uppercase tracking-wide text-slate-500">Assistance</p>
            <h1 class="mt-2 text-2xl sm:text-3xl font-display text-slate-900">Mot de passe oublié</h1>
            <p class="mt-2 text-sm text-slate-600">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="pt-2 space-y-3">
                <x-primary-button class="w-full justify-center">
                    {{ __('Email Password Reset Link') }}
                </x-primary-button>
                <a class="block text-center text-sm text-slate-600 hover:text-ceeac-blue focus-ring rounded" href="{{ route('login') }}">
                    Retour à la connexion
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
