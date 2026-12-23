<?php

namespace App\Filament\Resources\StudentAchievements\Schemas;

use App\Models\StudentAchievement;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StudentAchievementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_name')
                    ->label('Estudiante'),
                TextEntry::make('career')
                    ->label('Carrera o logro'),
                TextEntry::make('university')
                    ->label('Universidad o institución'),
                TextEntry::make('achievement_type')
                    ->label('Reconocimiento')
                    ->formatStateUsing(fn (string $state): string => StudentAchievement::ACHIEVEMENT_TYPES[$state] ?? $state),
                TextEntry::make('score')
                    ->label('Nota o puntaje')
                    ->placeholder('No registrado'),
                TextEntry::make('cohort_year')
                    ->label('Año'),
                TextEntry::make('photo_url')
                    ->label('URL de imagen externa')
                    ->placeholder('Se utiliza una foto subida'),
                TextEntry::make('photo_path')
                    ->label('Foto subida')
                    ->placeholder('No hay foto subida'),
                TextEntry::make('is_published')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Publicado' : 'Borrador')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextEntry::make('show_on_home')
                    ->label('En carrusel de Inicio')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sí' : 'No'),
                TextEntry::make('is_demo')
                    ->label('Demostración')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sí' : 'No'),
                TextEntry::make('description')
                    ->label('Descripción')
                    ->placeholder('Sin descripción')
                    ->columnSpanFull(),
                TextEntry::make('published_at')
                    ->label('Fecha de publicación')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Sin programar'),
            ]);
    }
}
