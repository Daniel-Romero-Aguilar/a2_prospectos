<x-guest-layout>
    <x-authentication-card title="Iniciar sesión">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="Correo electrónico" />
                <div class="relative mt-2">
                    <svg aria-hidden="true" class="absolute left-4 top-4 text-a2blue size-5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/>
                    </svg>
                    <x-input id="email" class="block w-full pl-12" type="email" name="email" :value="old('email')" placeholder="nombre@empresa.com" required autofocus autocomplete="username" />
                </div>
            </div>

            <div class="mt-5" x-data="{ visible: false }">
                <x-label for="password" value="Contraseña" />
                <div class="relative mt-2">
                    <svg aria-hidden="true" class="absolute left-4 top-4 text-a2blue size-5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="4" y="10" width="16" height="12" rx="3"/><path d="M7 10V7a5 5 0 0 1 10 0v3m-5 5v3"/>
                    </svg>
                    <x-input id="password" class="block w-full px-12" type="password" x-bind:type="visible ? 'text' : 'password'" name="password" placeholder="Tu contraseña" required autocomplete="current-password" />
                    <button type="button" class="absolute inset-y-0 right-0 px-4 text-gray" x-on:click="visible = !visible" x-bind:aria-label="visible ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M2 12Q12 -4 22 12Q12 28 2 12Z"/><circle cx="12" cy="12" r="3"/><path x-show="visible" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 mt-5 text-sm">
                <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                    <x-checkbox id="remember_me" name="remember" /> Recordarme
                </label>
                @if (Route::has('password.request'))
                    <a class="text-a2blue !text-sm hover:underline" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <x-button class="w-full mt-8 min-h-[50px]">
                Iniciar sesión
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 12h16m-7-7 7 7-7 7"/>
                </svg>
            </x-button>
        </form>
    </x-authentication-card>
</x-guest-layout>
