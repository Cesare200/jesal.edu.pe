<?php

namespace App\Filament\Resources\StudentAchievements\Schemas;

use App\Models\StudentAchievement;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class StudentAchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_name')
                    ->label('Nombre del estudiante')
                    ->required()
                    ->helperText('Publica nombres, fotos y puntajes solo con autorización institucional y familiar.')
                    ->maxLength(191),
                TextInput::make('career')
                    ->label('Carrera o logro')
                    ->required()
                    ->maxLength(191),
                TextInput::make('university')
                    ->label('Universidad o institución')
                    ->required()
                    ->maxLength(191),
                Select::make('achievement_type')
                    ->label('Reconocimiento')
                    ->options(StudentAchievement::ACHIEVEMENT_TYPES)
                    ->required()
                    ->default('ingresante'),
                TextInput::make('score')
                    ->label('Nota o puntaje')
                    ->helperText('Ejemplo: 18.75 / 20 o 1,580 puntos.')
                    ->maxLength(80),
                TextInput::make('cohort_year')
                    ->label('Año')
                    ->numeric()
                    ->integer()
                    ->minValue(2000)
                    ->maxValue(2100)
                    ->required()
                    ->default((int) now()->format('Y')),
                FileUpload::make('photo_path')
                    ->label('Foto del estudiante')
                    ->image()
                    ->disk('public')
                    ->directory('student-achievements')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->helperText('JPG, PNG o WebP; máximo 5 MB.')
                    ->required(fn (Get $get): bool => blank($get('photo_url'))),
                TextInput::make('photo_url')
                    ->label('URL de imagen externa')
                    ->url()
                    ->maxLength(2000)
                    ->helperText('Usa una URL pública de imagen. Puedes dejarla vacía si subes una foto.')
                    ->required(fn (Get $get): bool => blank($get('photo_path'))),
                TextInput::make('photo_alt')
                    ->label('Texto alternativo de la foto')
                    ->maxLength(191)
                    ->helperText('Describe brevemente la imagen para accesibilidad.'),
                Textarea::make('description')
                    ->label('Descripción adicional')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Orden en el carrusel')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(65535)
                    ->default(0),
                DateTimePicker::make('published_at')
                    ->label('Fecha de publicación'),
                Toggle::make('show_on_home')
                    ->label('Mostrar en el carrusel de Inicio')
                    ->default(true),
                Toggle::make('is_published')
                    ->label('Publicar')
                    ->default(false),
                Toggle::make('is_demo')
                    ->label('Es un ejemplo de demostración')
                    ->helperText('Los ejemplos se mostrarán identificados como demostración.')
                    ->default(false),
            ]);
    }
}
