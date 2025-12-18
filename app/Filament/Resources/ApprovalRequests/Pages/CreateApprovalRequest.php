<?php

namespace App\Filament\Resources\ApprovalRequests\Pages;

use App\Enums\StatusEnum;
use App\Filament\Resources\ApprovalRequests\ApprovalRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateApprovalRequest extends CreateRecord
{
    protected static string $resource = ApprovalRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = StatusEnum::Pending;

        return $data;
    }
}
