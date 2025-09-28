<?php

namespace App\Filament\Resources\IncomingLetterResource\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;

class RecipientsRelationManager extends RelationManager
{
    protected static string $relationship = 'recipients';
    protected static ?string $title       = 'Proses Disposisi';

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Penerima'),
                TextColumn::make('status_updated_at')->label('Tanggal')
                    ->dateTime()
                    ->placeholder('-'),

                // pivot status & notes kini valid
                TextColumn::make('pivot.status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'Diproses',
                        'success' => 'Selesai',
                        'danger'  => 'Ditolak',
                    ]),

                TextColumn::make('pivot.notes')
                    ->label('Catatan')
                    ->wrap()
                    ->limit(60)
                    ->placeholder('-'),
            ])
            ->actions([
                Tables\Actions\Action::make('updateStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(fn(Model $recipient) => auth()->id() === $recipient->id)
                    ->form([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'Diproses' => 'Diproses',
                                'Selesai'  => 'Selesai',
                                'Ditolak'  => 'Ditolak',
                            ])
                            ->required(),

                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(4),
                    ])
                    ->action(function (Model $recipient, array $data) {
                        $letterId = $this->getOwnerRecord()->id;

                        $pivot = \App\Models\IncomingLetterRecipient::where('incoming_letter_id', $letterId)
                            ->where('recipient_id', $recipient->id)
                            ->first();

                        $pivot->update([
                            'status' => $data['status'],
                            'notes' => $data['notes'],
                            'status_updated_at' => now(),
                        ]);
                    }),
            ])
            ->bulkActions([])
            ->defaultSort('name');
    }
}
