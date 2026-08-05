<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight dark:text-white">
            {{ __('Mi perfil') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Accesos rápidos --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-cielo-300 hover:shadow-md dark:border-tinta-700 dark:bg-tinta-900">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cielo-50 text-cielo-600 dark:bg-tinta-800 dark:text-cielo-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="14" rx="2"></rect><path d="M8 7V5a4 4 0 0 1 8 0v2"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">Mis pedidos</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Historial de compras</p>
                    </div>
                </a>
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-lila-300 hover:shadow-md dark:border-tinta-700 dark:bg-tinta-900">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-lila-50 text-lila-600 dark:bg-tinta-800 dark:text-lila-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">Mis favoritos</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Lista de deseos</p>
                    </div>
                </a>
                <a href="{{ route('cart.index') }}" class="flex items-center gap-3 rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-menta-300 hover:shadow-md dark:border-tinta-700 dark:bg-tinta-900">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-menta-50 text-menta-600 dark:bg-tinta-800 dark:text-menta-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1.5"></circle><circle cx="18" cy="20" r="1.5"></circle><path d="M2 3h2.2l2.3 12.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.55L21 8H5.3"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">Mi carrito</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Productos seleccionados</p>
                    </div>
                </a>
            </div>

            {{-- Foto de perfil --}}
            <div class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 sm:p-8">
                <header class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Foto de perfil</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Sube una imagen para personalizar tu cuenta.</p>
                </header>

                <div class="flex flex-col items-center gap-5 sm:flex-row">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-full bg-gradient-to-br from-cielo-100 to-lila-100 dark:from-tinta-800 dark:to-tinta-800">
                        @if ($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-lg font-extrabold uppercase text-cielo-600 dark:text-cielo-300">
                                {{ mb_substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="flex-1 space-y-2">
                        @csrf
                        @method('patch')
                        <input type="file" name="avatar" accept="image/*"
                               class="block w-full rounded-2xl border border-dashed border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-cielo-100 file:px-4 file:py-2 file:text-sm file:font-bold file:text-cielo-800 hover:file:bg-cielo-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-300 dark:file:bg-cielo-950 dark:file:text-cielo-300">
                        <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-full bg-cielo-600 px-5 py-2 text-sm font-bold text-white transition hover:bg-cielo-700">
                                Subir foto
                            </button>
                            @if (session('status') === 'avatar-updated')
                                <span class="text-sm font-semibold text-menta-600 dark:text-menta-300">Foto actualizada.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Información de perfil --}}
            <div class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Contraseña --}}
            <div class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Eliminar cuenta --}}
            <div class="rounded-[24px] border border-rose-200/80 bg-white p-6 shadow-sm dark:border-rose-900/50 dark:bg-tinta-900 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
