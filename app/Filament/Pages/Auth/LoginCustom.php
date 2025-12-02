<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Illuminate\Validation\ValidationException;
use Filament\Actions\Action;
use App\Models\User;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class LoginCustom extends Login
{
    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()
            ->label('Masuk');
    }

    protected function getFormSchema(): array
    {
        return [
            $this->getLoginFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
        ];
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Nama / Email')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        $login_type = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        return [
            $login_type => $data['login'],
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        $data = $this->form->getState();
        $login = $data['login'] ?? '';
        
        // Cari user
        $user = User::where('email', $login)
            ->orWhere('name', $login)
            ->first();

        if ($user) {
            // User ditemukan, cek role
            if (!in_array($user->role, ['admin', 'superadmin'])) {
                throw ValidationException::withMessages([
                    'data.login' => 'Akses ditolak. Hanya administrator yang dapat masuk.',
                ]);
            }
        }

        // Jika user tidak ditemukan atau password salah
        throw ValidationException::withMessages([
            'data.login' => 'Nama / Email atau password salah.',
        ]);
    }

    // PERBAIKAN: Return type yang benar
    public function authenticate(): LoginResponse
    {
        $data = $this->form->getState();
        $login = $data['login'];
        
        // Cek role user sebelum authenticate
        $user = User::where('email', $login)
            ->orWhere('name', $login)
            ->first();

        if ($user && !in_array($user->role, ['admin', 'superadmin'])) {
            throw ValidationException::withMessages([
                'data.login' => 'Akses ditolak. Hanya administrator yang dapat masuk.',
            ]);
        }

        // Lanjutkan dengan authentication default dan return response
        return parent::authenticate();
    }
}