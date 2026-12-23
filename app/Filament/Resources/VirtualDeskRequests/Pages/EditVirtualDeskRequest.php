<?php

namespace App\Filament\Resources\VirtualDeskRequests\Pages;

use App\Filament\Resources\VirtualDeskRequests\VirtualDeskRequestResource;
use App\Models\VirtualDeskRequest;
use App\VirtualDeskStatus;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVirtualDeskRequest extends EditRecord
{
    protected static string $resource = VirtualDeskRequestResource::class;

    private ?string $originalStatus = null;

    private ?string $originalArea = null;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        /** @var VirtualDeskRequest $record */
        $record = $this->getRecord();
        $this->originalStatus = $record->status->value;
        $this->originalArea = $record->assigned_area;
    }

    protected function afterSave(): void
    {
        /** @var VirtualDeskRequest $record */
        $record = $this->getRecord();
        $newStatus = $record->status->value;
        $newArea = $record->assigned_area;

        if ($this->originalStatus === $newStatus && $this->originalArea === $newArea) {
            return;
        }

        $record->activities()->create([
            'user_id' => auth()->id(),
            'action' => $this->originalArea !== $newArea ? 'transferred' : 'status_changed',
            'from_status' => $this->originalStatus,
            'to_status' => $newStatus,
            'from_area' => $this->originalArea,
            'to_area' => $newArea,
        ]);

        if ($this->originalStatus !== $newStatus) {
            $record->updateQuietly([
                'resolved_at' => in_array($record->status, [
                    VirtualDeskStatus::Attended,
                    VirtualDeskStatus::Rejected,
                    VirtualDeskStatus::Archived,
                ], true) ? now() : null,
            ]);
        }
    }
}
