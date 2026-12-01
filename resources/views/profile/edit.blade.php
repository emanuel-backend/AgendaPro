<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            ⚙️ {{ __('Profile Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-8">
                    <section class="p-8 bg-white shadow-xl rounded-3xl border border-gray-100 transition-all hover:shadow-2xl">
                        <div class="flex items-center mb-6">
                            <span class="text-3xl mr-3" aria-hidden="true">👤</span>
                            <h3 class="text-xl font-bold text-gray-800">{{ __('Account Information') }}</h3>
                        </div>
                        @include('profile.partials.update-profile-information-form')
                    </section>

                    <section class="p-8 bg-white shadow-xl rounded-3xl border border-gray-100 transition-all hover:shadow-2xl">
                        <div class="flex items-center mb-6">
                            <span class="text-3xl mr-3" aria-hidden="true">🔐</span>
                            <h3 class="text-xl font-bold text-gray-800">{{ __('Account Security') }}</h3>
                        </div>
                        @include('profile.partials.update-password-form')
                    </section>
                </div>

                <div class="space-y-8">
                    <section class="p-8 bg-indigo-900 shadow-xl rounded-3xl text-white">
                        <h3 class="text-xl font-bold mb-4">{{ __('Account Status') }}</h3>
                        <div class="flex flex-wrap items-center gap-4">
                            <div class="px-4 py-2 bg-white bg-opacity-20 rounded-xl font-bold uppercase tracking-widest text-xs">
                                {{ __('Role') }}:
                                {{ auth()->user()->role === 'admin' ? __('Administrator') : __('User') }}
                            </div>
                            <div class="px-4 py-2 rounded-xl font-bold uppercase tracking-widest text-xs {{ auth()->user()->active ? 'bg-green-500' : 'bg-orange-500' }}">
                                {{ auth()->user()->active ? __('Active') : __('Pending') }}
                            </div>
                        </div>
                        <p class="mt-6 text-indigo-200 text-sm italic">
                            {{ __('Member since: :date', ['date' => auth()->user()->created_at->format('d/m/Y')]) }}
                        </p>
                    </section>

                    <section class="p-8 bg-white shadow-xl rounded-3xl border-l-8 border-red-500 transition-all hover:shadow-2xl">
                        <div class="flex items-center mb-6">
                            <span class="text-3xl mr-3" aria-hidden="true">⚠️</span>
                            <h3 class="text-xl font-bold text-red-600">{{ __('Danger Zone') }}</h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-6">{{ __('Deleting your account will permanently remove your data and contacts.') }}</p>
                        @include('profile.partials.delete-user-form')
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
