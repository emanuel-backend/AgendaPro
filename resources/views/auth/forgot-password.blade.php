<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Recuperar Senha</h2>
        <p class="mt-2 text-gray-500 font-medium">Enviaremos um link para redefinir sua senha</p>
    </div>

    <div class="mb-6 text-sm leading-relaxed text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label for="email" value="Seu E-mail" class="ml-2 text-xs font-bold uppercase text-gray-400" />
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

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">
            Enviar Link de Recuperação
        </button>

        <div class="border-t border-gray-100 pt-6 text-center">
            <a href="{{ route('login') }}" class="inline-block text-xs font-black uppercase tracking-wider text-indigo-600 hover:underline">
                Voltar para o Login
            </a>
        </div>
    </form>
</x-guest-layout>
