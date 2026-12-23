<?php

namespace App\Filament\Resources\StudentAchievements\Tables;

use App\Models\StudentAchievement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentAchievementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_name')
                    ->label('Estudiante')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('career')
                    ->label('Carrera')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('achievement_type')
                    ->label('Reconocimiento')
                    ->formatStateUsing(fn (string $state): string => StudentAchievement::ACHIEVEMENT_TYPES[$state] ?? $state)
                    ->badge(),
                TextColumn::make('university')
                    ->label('Universidad')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('score')
                    ->label('Puntaje')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('cohort_year')
                    ->label('Año')
                    ->sortable(),
                TextColumn::make('is_published')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Publicado' : 'Borrador')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('is_demo')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Ejemplo' : 'Real')
                    ->color(fn (bool $state): string => $state ? 'warning' : 'info'),
                TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('is_published')
                    ->label('Estado')
                    ->options([
                        '1' => 'Publicado',
                        '0' => 'Borrador',
                    ]),
                SelectFilter::make('is_demo')
                    ->label('Tipo')
                    ->options([
                        '1' => 'Ejemplos',
                        '0' => 'Logros reales',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
