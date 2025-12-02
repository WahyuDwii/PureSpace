<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Login as BaseAuth;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Actions\Action; // IMPORT YANG BENAR

class Login extends BaseAuth
{
    public function getTitle(): string|Htmlable
    {
        return 'Masuk ke PureSpace';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Dashboard Admin PureSpace';
    }

    public function getSubheading(): string|Htmlable
    {
        return 'Masuk ke Dashboard Admin PureSpace';
    }

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Masuk')
            ->submit('authenticate');
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'email' => $data['email'],
            'password' => $data['password'],
        ];
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email')
            ->required()
            ->email()
            ->autocomplete('email')
            ->autofocus()
            ->placeholder('email@example.com')
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata Sandi')
            ->password()
            ->required()
            ->autocomplete('current-password')
            ->placeholder('········')
            ->extraInputAttributes(['tabindex' => 2]);
    }

    protected function getFormSchema(): array
    {
        return [
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
        ];
    }

    protected function hasRemember(): bool
    {
        return true;
    }

    protected function getRememberFormComponent(): Component
    {
        return \Filament\Forms\Components\Checkbox::make('remember')
            ->label('Ingat saya');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema($this->getFormSchema())
            ->statePath('data');
    }
}