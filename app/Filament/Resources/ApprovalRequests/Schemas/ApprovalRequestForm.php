<?php

namespace App\Filament\Resources\ApprovalRequests\Schemas;

use App\Enums\StatusEnum;
use App\Models\ApprovalRequest;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ApprovalRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->disabled(fn (?ApprovalRequest $record): bool => $record !== null && $record->status !== StatusEnum::Pending),
                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull()
                    ->required()
                    ->rows(4)
                    ->disabled(fn (?ApprovalRequest $record): bool => $record !== null && $record->status !== StatusEnum::Pending),
            ]);
    }
}
