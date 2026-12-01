<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Crie sua Conta</h2>
        <p class="mt-2 text-gray-500 font-medium">Comece a organizar sua agenda hoje</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label for="name" value="Nome Completo" class="ml-2 text-xs font-bold uppercase text-gray-400" />
            <x-text-input
                id="name"
                class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring-indigo-200"
                type="text"
                name="name"
                :value="old('name')"
                placeholder="Ex.: João Silva"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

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
                placeholder="Mínimo de 8 caracteres"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmar Senha" class="ml-2 text-xs font-bold uppercase text-gray-400" />
            <x-text-input
                id="password_confirmation"
                class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring-indigo-200"
                type="password"
                name="password_confirmation"
                placeholder="Repita sua senha"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">
            Finalizar Cadastro
        </button>

        <div class="border-t border-gray-100 pt-6 text-center">
            <p class="text-sm text-gray-500">Já possui uma conta?</p>
            <a href="{{ route('login') }}" class="mt-2 inline-block text-xs font-black uppercase tracking-wider text-indigo-600 hover:underline">
                Fazer Login
            </a>
        </div>
    </form>
</x-guest-layout>
