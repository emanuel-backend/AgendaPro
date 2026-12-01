<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>AgendaPro | Sua Agenda Inteligente</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gray-50">
        <nav class="absolute z-20 w-full px-6 py-6" aria-label="Navegação principal">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6">
                <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="AgendaPro, página inicial">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-2xl shadow-lg" aria-hidden="true">📅</span>
                    <span class="text-xl font-black tracking-tight text-white">AgendaPro</span>
                </a>

                <div class="flex items-center gap-3 sm:gap-5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="font-bold text-white hover:underline">Painel de Controle</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-white hover:underline">Entrar</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-white px-4 py-2 font-black text-indigo-700 shadow-xl transition-transform hover:scale-105 sm:px-6">
                            Começar Grátis
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <header class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-700 to-indigo-900 px-6 pb-20 pt-36 sm:pt-40">
            <div class="absolute -right-20 -top-20 h-96 w-96 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-20 -left-20 h-96 w-96 rounded-full bg-purple-500/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-7xl text-center">
                <p class="mb-5 text-sm font-bold uppercase tracking-[0.2em] text-indigo-200">Sua organização começa aqui</p>
                <h1 class="mb-6 text-4xl font-black leading-tight text-white sm:text-5xl md:text-7xl">
                    Organize seus contatos
                    <span class="block text-indigo-200">com inteligência.</span>
                </h1>
                <p class="mx-auto mb-10 max-w-2xl text-lg font-medium text-indigo-100 sm:text-xl">
                    Gerencie seus contatos pessoais e profissionais em uma agenda simples, visual e protegida.
                </p>
                <div class="flex flex-col justify-center gap-4 sm:flex-row">
                    @guest
                        <a href="{{ route('register') }}" class="rounded-2xl bg-white px-8 py-4 text-lg font-black text-indigo-700 shadow-2xl transition-transform hover:scale-105 active:scale-95 sm:px-10">
                            Criar Minha Agenda
                        </a>
                        <a href="#recursos" class="rounded-2xl border border-white/20 bg-indigo-500/30 px-8 py-4 text-lg font-bold text-white backdrop-blur-md transition-all hover:bg-indigo-500/50 sm:px-10">
                            Conhecer Recursos
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-2xl bg-white px-8 py-4 text-lg font-black text-indigo-700 shadow-2xl transition-transform hover:scale-105 active:scale-95">
                            Acessar Meu Painel
                        </a>
                    @endguest
                </div>
            </div>
        </header>

        <main>
            <section id="recursos" class="px-6 py-20 sm:py-24">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-14 text-center">
                        <h2 class="text-3xl font-black text-gray-800 sm:text-4xl">Tudo organizado em um só lugar</h2>
                        <p class="mt-4 text-lg text-gray-500">Recursos práticos para cuidar da sua agenda.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        <article class="group rounded-3xl border border-gray-100 bg-white p-8 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-100 text-3xl transition-transform group-hover:rotate-12" aria-hidden="true">🔒</div>
                            <h3 class="mb-3 text-xl font-bold text-gray-800">Acesso protegido</h3>
                            <p class="leading-relaxed text-gray-500">Sua agenda é vinculada à sua conta, com controle de acesso e aprovação de usuários.</p>
                        </article>

                        <article class="group rounded-3xl border border-gray-100 bg-white p-8 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-100 text-3xl transition-transform group-hover:rotate-12" aria-hidden="true">📸</div>
                            <h3 class="mb-3 text-xl font-bold text-gray-800">Contatos visuais</h3>
                            <p class="leading-relaxed text-gray-500">Adicione fotos e categorias para reconhecer seus contatos com facilidade.</p>
                        </article>

                        <article class="group rounded-3xl border border-gray-100 bg-white p-8 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl transition-transform group-hover:rotate-12" aria-hidden="true">📊</div>
                            <h3 class="mb-3 text-xl font-bold text-gray-800">Busca e estatísticas</h3>
                            <p class="leading-relaxed text-gray-500">Encontre contatos por nome ou e-mail e acompanhe o resumo da sua agenda.</p>
                        </article>
                    </div>
                </div>
            </section>

            @guest
                <section class="px-6 py-12 sm:py-20">
                    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2.5rem] bg-indigo-600 p-8 text-center text-white shadow-2xl sm:p-12">
                        <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-white/10" aria-hidden="true"></div>
                        <div class="relative">
                            <h2 class="mb-5 text-3xl font-black sm:text-4xl">Pronto para organizar sua agenda?</h2>
                            <p class="mb-8 text-lg text-indigo-100">Crie sua conta e mantenha seus contatos sempre à mão.</p>
                            <a href="{{ route('register') }}" class="inline-block rounded-2xl bg-white px-8 py-4 font-black text-indigo-600 shadow-xl transition-transform hover:scale-105 sm:px-12">
                                Começar Agora
                            </a>
                        </div>
                    </div>
                </section>
            @endguest
        </main>

        <footer class="px-6 py-10 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} AgendaPro. Desenvolvido com Laravel.
        </footer>
    </body>
</html>
