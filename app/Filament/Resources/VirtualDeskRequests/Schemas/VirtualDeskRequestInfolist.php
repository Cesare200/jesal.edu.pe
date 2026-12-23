<?php

namespace App\Filament\Resources\VirtualDeskRequests\Schemas;

use App\Models\VirtualDeskRequest;
use App\VirtualDeskStatus;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VirtualDeskRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')
                    ->label('Código de expediente'),
                TextEntry::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (VirtualDeskStatus $state): string => $state->label()),
                TextEntry::make('full_name')
                    ->label('Solicitante'),
                TextEntry::make('email')
                    ->label('Correo electrónico'),
                TextEntry::make('phone')
                    ->label('Teléfono')
                    ->placeholder('No registrado'),
                TextEntry::make('subject')
                    ->label('Asunto')
                    ->columnSpanFull(),
                TextEntry::make('description')
                    ->label('Descripción')
                    ->columnSpanFull(),
                TextEntry::make('assigned_area')
                    ->label('Área asignada')
                    ->placeholder('Sin asignar'),
                TextEntry::make('assignedTo.name')
                    ->label('Responsable')
                    ->placeholder('Sin asignar'),
                TextEntry::make('received_at')
                    ->label('Fecha de recepción')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('resolved_at')
                    ->label('Fecha de atención')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Pendiente'),
                TextEntry::make('internal_notes')
                    ->label('Notas internas')
                    ->placeholder('Sin notas')
                    ->columnSpanFull(),
                TextEntry::make('document_path')
                    ->label('Documento adjunto')
                    ->formatStateUsing(fn (): string => 'Descargar PDF')
                    ->url(fn (VirtualDeskRequest $record): string => route(
                        'admin.virtual-desk.documents.download',
                        ['deskRequest' => $record],
                    )),
                RepeatableEntry::make('activities')
                    ->label('Historial de atención')
                    ->schema([
                        TextEntry::make('action')
                            ->label('Acción')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'submitted' => 'Expediente recibido',
                                'status_changed' => 'Estado actualizado',
                                'transferred' => 'Derivado a otra área',
                                default => 'Actualización',
                            }),
                        TextEntry::make('from_status')
                            ->label('Estado anterior')
                            ->formatStateUsing(fn (?VirtualDeskStatus $state): string => $state?->label() ?? '—'),
                        TextEntry::make('to_status')
                            ->label('Estado nuevo')
                            ->formatStateUsing(fn (?VirtualDeskStatus $state): string => $state?->label() ?? '—'),
                        TextEntry::make('from_area')
                            ->label('Área anterior')
                            ->placeholder('—'),
                        TextEntry::make('to_area')
                            ->label('Área nueva')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
