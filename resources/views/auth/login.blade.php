<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Bem-vindo!</h2>
        <p class="mt-2 text-gray-500 font-medium">Acesse sua agenda eletrônica</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label for="email" value="E-mail" class="ml-2 text-xs font-bold uppercase text-gray-400" />
            <x-text-input
                id="email"
                class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring-indigo-200"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="seu@email.com"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Senha" class="ml-2 text-xs font-bold uppercase text-gray-400" />
            <x-text-input
                id="password"
                class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring-indigo-200"
                type="password"
                name="password"
                placeholder="Sua senha"
                required
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm font-medium text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-indigo-600 transition-colors hover:text-indigo-900" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">
            Entrar no Sistema
        </button>

        <div class="border-t border-gray-100 pt-6 text-center">
            <p class="text-sm text-gray-500">Não tem uma conta?</p>
            <a href="{{ route('register') }}" class="mt-2 inline-block text-xs font-black uppercase tracking-wider text-indigo-600 hover:underline">
                Criar conta agora
            </a>
        </div>
    </form>
</x-guest-layout>
