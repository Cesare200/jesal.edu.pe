<?php

namespace App\Filament\Resources\VirtualDeskRequests\Pages;

use App\Filament\Resources\VirtualDeskRequests\VirtualDeskRequestResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewVirtualDeskRequest extends ViewRecord
{
    protected static string $resource = VirtualDeskRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadDocument')
                ->label('Descargar PDF')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->url(fn (): string => route(
                    'admin.virtual-desk.documents.download',
                    ['deskRequest' => $this->getRecord()],
                )),
            EditAction::make(),
        ];
    }
}
