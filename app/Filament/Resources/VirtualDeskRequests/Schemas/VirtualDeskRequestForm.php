<?php

namespace App\Filament\Resources\VirtualDeskRequests\Schemas;

use App\Models\User;
use App\VirtualDeskStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class VirtualDeskRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Código de expediente')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('full_name')
                    ->label('Solicitante')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('subject')
                    ->label('Asunto')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Descripción de la solicitud')
                    ->disabled()
                    ->dehydrated(false)
                    ->rows(5)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Estado')
                    ->options(VirtualDeskStatus::options())
                    ->required()
                    ->native(false),
                TextInput::make('assigned_area')
                    ->label('Área / oficina asignada')
                    ->maxLength(191)
                    ->required(fn (Get $get): bool => $get->enum('status', VirtualDeskStatus::class) === VirtualDeskStatus::Derived),
                Select::make('assigned_to')
                    ->label('Responsable')
                    ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->nullable(),
                Textarea::make('internal_notes')
                    ->label('Notas internas')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
