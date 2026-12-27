<?php

namespace App\Filament\Resources\VirtualDeskRequests;

use App\Filament\Resources\VirtualDeskRequests\Pages\EditVirtualDeskRequest;
use App\Filament\Resources\VirtualDeskRequests\Pages\ListVirtualDeskRequests;
use App\Filament\Resources\VirtualDeskRequests\Pages\ViewVirtualDeskRequest;
use App\Filament\Resources\VirtualDeskRequests\Schemas\VirtualDeskRequestForm;
use App\Filament\Resources\VirtualDeskRequests\Schemas\VirtualDeskRequestInfolist;
use App\Filament\Resources\VirtualDeskRequests\Tables\VirtualDeskRequestsTable;
use App\Models\VirtualDeskRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VirtualDeskRequestResource extends Resource
{
    protected static ?string $model = VirtualDeskRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Mesa de partes';

    protected static string|UnitEnum|null $navigationGroup = 'Atención institucional';

    protected static ?int $navigationSort = 40;

    protected static ?string $modelLabel = 'expediente';

    protected static ?string $pluralModelLabel = 'Expedientes';

    public static function form(Schema $schema): Schema
    {
        return VirtualDeskRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VirtualDeskRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VirtualDeskRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVirtualDeskRequests::route('/'),
            'view' => ViewVirtualDeskRequest::route('/{record}'),
            'edit' => EditVirtualDeskRequest::route('/{record}/edit'),
        ];
    }
}
