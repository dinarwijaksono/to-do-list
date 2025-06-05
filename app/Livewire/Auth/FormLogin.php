<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class FormLogin extends Component
{
    public $email;
    public $password;

    public function getRules()
    {
        return [
            'email' => 'required',
            'password' => 'required'
        ];
    }

    public function login()
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->addError('general', "Email atau password salah.");

            $this->password = '';

            Log::error('login gagal karena email tidak ada di database', [
                'email' => $this->email
            ]);

            return;
        }

        if (!Hash::check($this->password, $user->password)) {
            $this->addError('general', "Email atau password salah.");

            $this->password = '';

            Log::error('login gagal karena password salah', [
                'email' => $this->email
            ]);

            return;
        }

        Auth::login($user, true);

        Log::info('login sukses', [
            'email' => $this->email
        ]);

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.auth.form-login');
    }
}
