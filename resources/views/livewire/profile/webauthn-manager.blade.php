<div>
    {{-- Lista de dispositivos ya registrados --}}
    @if ($credentials->count() > 0)
        <div class="mt-4 mb-6 space-y-3">
            @foreach ($credentials as $credential)
                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="flex items-center">
                        <i class="fas fa-id-badge text-blue-500 mr-3 text-xl"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Face ID Registrado</p>
                            <p class="text-xs text-gray-500">Añadido el {{ $credential->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <button wire:click="deleteCredential('{{ $credential->id }}')" 
                            class="text-red-500 hover:text-red-700 text-sm font-medium transition">
                        Eliminar
                    </button>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-500 mb-6">Aún no has registrado tu Face ID en tu cuenta de la clínica.</p>
    @endif

    {{-- Botón para registrar uno nuevo --}}
    <div class="flex items-center gap-4">
        <button type="button" onclick="window.registrarFaceID()" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition shadow-sm">
            Registrar Face ID
        </button>
    </div>

    {{-- Cargamos la librería JS de forma limpia --}}
    <script src="/vendor/webauthn/webauthn.js"></script>

    {{-- Usamos la directiva de Livewire para proteger el script en la vista --}}
    @script
    <script>
        window.registrarFaceID = function() {
            // Verificamos si la librería cargó correctamente
            if (typeof WebAuthn === 'undefined') {
                alert("Error técnico: La librería de Face ID no se cargó correctamente. Presiona F12 y revisa la consola para ver detalles.");
                return;
            }

            // Llamamos a la API de Face ID del navegador
            new WebAuthn().register()
                .then(response => {
                    alert('¡Face ID vinculado con éxito!');
                    window.location.reload(); 
                })
                .catch(error => {
                    console.error("Error de WebAuthn:", error);
                    alert('El registro fue cancelado o la cámara no está disponible.');
                });
        }
    </script>
    @endscript
</div>