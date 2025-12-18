<?php

namespace App\Filament\Resources\ApprovalRequests\Tables;

use App\Enums\StatusEnum;
use App\Models\ApprovalRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApprovalRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->limit(50)
                    ->tooltip(fn (ApprovalRequest $record): string => $record->description),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (StatusEnum $state): string => match ($state) {
                        StatusEnum::Pending => 'gray',
                        StatusEnum::Approved => 'success',
                        StatusEnum::Rejected => 'danger',
                    })
                    ->formatStateUsing(fn (StatusEnum $state): string => $state->value),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('decided_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—'),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ApprovalRequest $record): bool => $record->status === StatusEnum::Pending)
                    ->form([
                        Textarea::make('decision_note')
                            ->label('Decision Note')
                            ->placeholder('Optional note about this approval')
                            ->maxLength(1000)
                            ->rows(3),
                    ])
                    ->action(function (ApprovalRequest $record, array $data): void {
                        $record->approve($data['decision_note'] ?? null);

                        Notification::make()
                            ->title('Request approved')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (ApprovalRequest $record): bool => $record->status === StatusEnum::Pending)
                    ->form([
                        Textarea::make('decision_note')
                            ->label('Decision Note')
                            ->placeholder('Optional note about this rejection')
                            ->maxLength(1000)
                            ->rows(3),
                    ])
                    ->action(function (ApprovalRequest $record, array $data): void {
                        $record->reject($data['decision_note'] ?? null);

                        Notification::make()
                            ->title('Request rejected')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
