<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class WebauthnManager extends Component
{
    // Función para eliminar un dispositivo biométrico de la base de datos
    public function deleteCredential($id)
    {
        Auth::user()->webAuthnCredentials()->where('id', $id)->delete();
    }

    public function render()
    {
        // Le pasamos a la vista todas las llaves (caras/huellas) que el usuario ya tiene guardadas
        return view('livewire.profile.webauthn-manager', [
            'credentials' => Auth::user()->webAuthnCredentials
        ]);
    }
}