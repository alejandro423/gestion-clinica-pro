<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            {{-- Dejamos el slot del logo vacío para que se centre bien --}}
        </x-slot>

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-[#0A2342]">Clínica Santa Teresa</h1>
            <h2 class="text-xl text-gray-600 mt-2">Iniciar Sesión</h2>
        </div>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error for="email" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error for="password" class="mt-2" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Recuérdame') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif

                <x-button class="ms-4" style="background-color: #4FBDBA; color: white;">
                    {{ __('Iniciar Sesión') }}
                </x-button>
            </div>

            {{-- ================= INICIO BOTÓN FACE ID ================= --}}
            <div class="mt-6 border-t pt-6">
                <div class="text-center mb-3">
                    <span class="text-sm text-gray-500">¿Ya registraste tu dispositivo?</span>
                </div>
                <button type="button" onclick="loginBiometrico()" class="w-full flex justify-center items-center px-4 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition shadow-sm">
                    <i class="fas fa-fingerprint mr-2"></i> Entrar con Face ID / Huella
                </button>
            </div>
            
            {{-- Cargamos el script de biometría de forma limpia --}}
            <script src="/vendor/webauthn/webauthn.js"></script>
            <script>
                function loginBiometrico() {
                    let email = document.getElementById('email').value;
                    
                    if (!email) {
                        alert('Por favor, escribe tu email primero para buscar tus credenciales biométricas.');
                        return;
                    }

                    // Intentamos loguear con biometría
                    new WebAuthn().login({ email: email })
                        .then(response => {
                            // Si funciona, redirigimos al dashboard
                            window.location.href = "{{ route('dashboard') }}"; 
                        })
                        .catch(error => {
                            console.error("Error WebAuthn:", error);
                            alert('No se pudo validar tu identidad. Asegúrate de tener un dispositivo registrado en tu perfil.');
                        });
                }
            </script>
            {{-- ================= FIN BOTÓN FACE ID ================= --}}

        </form>

        <div class="text-center mt-6 border-t pt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md" href="{{ route('register') }}">
                ¿No tienes una cuenta? Regístrate aquí
            </a>
        </div>
    </x-authentication-card>
</x-guest-layout>