<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OutgoingLetterResource\Pages;
use App\Filament\Resources\OutgoingLetterResource\RelationManagers;
use App\Models\External;
use App\Models\LetterNumberRequest;
use App\Models\OutgoingLetter;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section as ComponentsSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OutgoingLetterResource extends Resource
{
    protected static ?string $model = OutgoingLetter::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-up';


    protected static ?string $navigationLabel = 'Surat Keluar';

    protected static ?string $label = 'Surat Keluar';
    protected static ?string $pluralLabel = 'Surat Keluar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->columns()
                    ->schema([
                        TextInput::make('letter_number')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->label('Nomor Surat Keluar')
                            ->readOnly(),
                        DatePicker::make('letter_date')
                            ->required()
                            ->label('Tanggal Surat')
                            ->readOnly(),
                        TextInput::make('subject')
                            ->required()
                            ->label('Perihal'),
                        Select::make('disposition_type')
                            ->label('Perlu Disposisi?')
                            ->options([
                                'Perlu Disposisi' => 'Perlu Disposisi',
                                'Tidak Perlu Disposisi' => 'Tidak Perlu Disposisi',
                            ])
                            ->required(),
                        FileUpload::make('final_attachment')
                            ->label('Surat Final (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('outgoing-letters')
                            ->required()
                            ->columnSpanFull(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn($query) =>
                auth()->user()->isSekretariat()
                    ? $query
                    : $query->where('internal_sender_id', auth()->id())
            )
            ->columns([
                TextColumn::make('letter_number')
                    ->label('Nomor Surat')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('letter_date')
                    ->label('Tanggal Surat')
                    ->dateTime('d M Y')
                    ->sortable(),

                TextColumn::make('internalSender.name')
                    ->label('Pengirim'),
                TextColumn::make('subject')
                    ->label('Perihal')
                    ->placeholder('Belum diisi'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Menunggu Kelengkapan' => 'warning',
                        'Diproses' => 'info',
                        'Selesai' => 'success',
                        'Ditolak' => 'danger',
                    })
                    ->label('Status Surat Keluar'),
            ])
            ->defaultSort('letter_date', 'desc')
            ->headerActions([
                Action::make('ajukanNomorSurat')
                    ->label('Ajukan Nomor Surat')
                    ->icon('heroicon-m-plus')
                    ->visible(fn() => !auth()->user()->isSekretariat())
                    ->form([
                        Hidden::make('user_id')->default(auth()->id()),
                        FileUpload::make('attachment')
                            ->label('File Draft Surat')
                            ->directory('draft')
                            ->required()
                            ->getUploadedFileNameForStorageUsing(fn($file) => now()->timestamp . '-' . $file->getClientOriginalName())
                            ->acceptedFileTypes(['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(5120)
                            ->helperText('Tipe file docx dengan ukuran maksimal 5 MB.'),
                    ])
                    ->action(function (array $data): void {
                        LetterNumberRequest::create([
                            'user_id' => $data['user_id'],
                            'attachment' => $data['attachment'],
                            // 'recipients' => $data['recipients'],
                            'status' => 'Pending',
                        ]);
                    })
                    ->successNotificationTitle('Pengajuan nomor surat berhasil diajukan.'),
                Action::make('lihatPengajuan')
                    ->label('Lihat Pengajuan Nomor Surat')
                    ->icon('heroicon-o-document')
                    ->url(route('filament.admin.resources.letter-number-requests.index'))
                    ->visible(fn() => !auth()->user()->isSekretariat()),

            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(
                        fn($record) => (auth()->id() === $record->internal_sender_id && $record->status === 'Menunggu Kelengkapan')
                    ),
                Action::make('ubahStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    // ->color('secondary')
                    ->requiresConfirmation()
                    ->visible(fn($record) => auth()->user()->isSekretariat())
                    ->form([
                        Select::make('status')
                            ->label('Status Surat Keluar')
                            ->options([
                                'Selesai' => 'Selesai',
                                'Diproses' => 'Diproses',
                                'Ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false)
                    ])
                    ->action(function ($record, $data) {
                        $record->status = $data['status'];
                        $record->save();
                    })
                    ->successNotificationTitle('Status berhasil diperbarui.'),
                Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->url(fn($record) => route('filament.admin.resources.outgoing-letters.view', $record))
                    ->visible(function ($record) {
                        return auth()->user()->isSekretariat()
                            || (auth()->id() === $record->internal_sender_id && $record->status !== 'Menunggu Kelengkapan');
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(fn() => auth()->user()->isSekretariat()),
                ]),
            ])
            ->recordUrl(null);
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
            'index' => Pages\ListOutgoingLetters::route('/'),
            'create' => Pages\CreateOutgoingLetter::route('/create'),
            'edit' => Pages\EditOutgoingLetter::route('/{record}/edit'),
            'view' => Pages\ViewOutgoingLetter::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationSort(): ?int
    {
        return 3; // Posisi ketiga setelah Surat Masuk
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                ComponentsSection::make()
                    ->schema([
                        Grid::make()
                            ->schema([
                                Fieldset::make('Informasi Surat')
                                    ->schema([
                                        TextEntry::make('letter_number')->label('Nomor Surat'),
                                        TextEntry::make('letter_date')->label('Tanggal Surat')
                                            ->date('d M Y'),
                                        TextEntry::make('subject')->label('Perihal')->placeholder('Belum diisi'),
                                        TextEntry::make('disposition_type')->label('')->placeholder('Disposisi Belum Ditentukan'),
                                    ]),
                                Fieldset::make('Dokumen Surat')
                                    ->schema([
                                        TextEntry::make('final_attachment')
                                            ->label('Surat Final (PDF)')
                                            ->url(fn($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->formatStateUsing(fn($state) => $state ? basename($state) : '—')
                                            ->placeholder('Belum diunggah'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
