<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;

class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Full Name')
                    ->required(),
                
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required(),
                
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(),
                
                TextInput::make('passwordConfirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->required(),
            ]);
    }
}
