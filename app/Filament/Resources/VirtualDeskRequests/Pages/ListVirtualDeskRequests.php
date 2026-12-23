<?php

namespace App\Filament\Resources\VirtualDeskRequests\Pages;

use App\Filament\Resources\VirtualDeskRequests\VirtualDeskRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListVirtualDeskRequests extends ListRecords
{
    protected static string $resource = VirtualDeskRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
