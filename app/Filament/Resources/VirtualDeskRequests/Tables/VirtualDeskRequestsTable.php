<?php

namespace App\Filament\Resources\VirtualDeskRequests\Tables;

use App\VirtualDeskStatus;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VirtualDeskRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Expediente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Solicitante')
                    ->searchable(),
                TextColumn::make('subject')
                    ->label('Asunto')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (VirtualDeskStatus $state): string => $state->label())
                    ->color(fn (VirtualDeskStatus $state): string => match ($state) {
                        VirtualDeskStatus::Received => 'warning',
                        VirtualDeskStatus::InProgress, VirtualDeskStatus::Derived => 'info',
                        VirtualDeskStatus::Attended, VirtualDeskStatus::Archived => 'success',
                        VirtualDeskStatus::Observed, VirtualDeskStatus::Rejected => 'danger',
                    }),
                TextColumn::make('assigned_area')
                    ->label('Área')
                    ->placeholder('Sin asignar'),
                TextColumn::make('received_at')
                    ->label('Recibido')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(VirtualDeskStatus::options()),
            ])
            ->defaultSort('received_at', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
