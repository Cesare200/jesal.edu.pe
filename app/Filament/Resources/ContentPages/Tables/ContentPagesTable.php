<?php

namespace App\Filament\Resources\ContentPages\Tables;

use App\Models\ContentPage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContentPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Sección')
                    ->formatStateUsing(fn (string $state): string => ContentPage::CATEGORIES[$state] ?? $state)
                    ->badge(),
                TextColumn::make('menu_group')
                    ->label('Grupo del menú')
                    ->formatStateUsing(fn (?string $state): string => $state ? (ContentPage::MENU_GROUPS[$state] ?? $state) : 'Sin grupo')
                    ->badge(),
                TextColumn::make('menu_subgroup')
                    ->label('Subgrupo')
                    ->placeholder('—'),
                TextColumn::make('menu_order')
                    ->label('Orden')
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('URL')
                    ->searchable(),
                TextColumn::make('show_in_menu')
                    ->label('En menú')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sí' : 'No')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('is_published')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Publicada' : 'Borrador')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Sección')
                    ->options(ContentPage::CATEGORIES),
            ])
            ->defaultSort('title')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
