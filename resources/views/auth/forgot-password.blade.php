<x-guest-layout>
    <x-authentication-card title="Recuperar contraseña">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            {{ __('Escribe tu correo y te enviaremos un enlace para restablecer tu contraseña.') }}
        </div>

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="block">
                <x-label for="email" value="{{ __('Correo electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-5">
                <x-button class="w-full">
                    {{ __('Enviar enlace') }}
                </x-button>
            </div>
        </form>
        <a class="inline-block mt-5 text-sm text-a2blue hover:underline" href="{{ route('login') }}">Volver al inicio de sesión</a>
    </x-authentication-card>
</x-guest-layout>
