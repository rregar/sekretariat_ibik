<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncomingLetterResource\Pages;
use App\Filament\Resources\IncomingLetterResource\RelationManagers;
use App\Filament\Resources\IncomingLetterResource\RelationManagers\RecipientsRelationManager;
use App\Models\External;
use App\Models\IncomingLetter;
use App\Models\LetterNumberRequest;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section as ComponentsSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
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

class IncomingLetterResource extends Resource
{
    protected static ?string $model = IncomingLetter::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static ?string $navigationLabel = 'Surat Masuk';

    protected static ?string $label = 'Surat Masuk';
    protected static ?string $pluralLabel = 'Surat Masuk';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ComponentsSection::make()
                    ->schema([
                        TextInput::make('agenda_number')
                            ->required()
                            ->readOnly()
                            ->default(fn() => str_pad(IncomingLetter::max('id') + 1, 5, '0', STR_PAD_LEFT))
                            ->unique(ignoreRecord: true)
                            ->label('Nomor Agenda'),
                        TextInput::make('letter_number')
                            ->required()
                            ->label('Nomor Surat'),
                        DatePicker::make('letter_date')
                            ->required()
                            ->label('Tanggal Surat'),
                        Select::make('sender_type')
                            ->label('Jenis Pengirim')
                            ->options([
                                'Internal' => 'Internal',
                                'External' => 'External',
                            ])
                            ->reactive(),
                        Select::make('internal_sender_id')
                            ->label('Asal Surat')
                            ->options(User::pluck('name', 'id'))
                            ->searchable()
                            ->hidden(fn($get) => $get('sender_type') !== 'Internal'),

                        Select::make('external_sender_id')
                            ->label('Asal Surat')
                            ->live()
                            ->options(fn() => External::pluck('institution', 'id'))
                            ->searchable()
                            ->hidden(fn($get) => $get('sender_type') !== 'External')
                            ->createOptionForm([
                                TextInput::make('institution')
                                    ->label('Institusi'),
                                TextInput::make('contact_info')
                                    ->label('Kontak')
                                    ->helperText('Bisa berupa nomor telepon atau email'),
                                Textarea::make('address')
                                    ->autosize()
                                    ->label('Alamat'),
                            ])
                            ->createOptionUsing(function (array $data) {
                                return External::create([
                                    'institution'   => $data['institution'],
                                    'contact_info'  => $data['contact_info'] ?? null,
                                    'address'       => $data['address'] ?? null,
                                ]);
                            }),
                        Select::make('recipients')
                            ->multiple()
                            ->label('Ditujukan Kepada')
                            ->relationship(
                                name: 'recipients',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn($query) => $query
                                    ->orderByRaw("CASE WHEN name = 'Rektor' THEN 0 WHEN name = 'Wakil Rektor I' THEN 1 WHEN name = 'Wakil Rektor II' THEN 2 WHEN name = 'Wakil Rektor III' THEN 3 ELSE 4 END")
                                    ->orderBy('name'),
                            )
                            ->searchable()
                            ->required()
                            ->preload(),
                        TextInput::make('subject')
                            ->required()
                            ->label('Perihal'),
                        DatePicker::make('received_date')
                            ->required()
                            ->label('Tanggal Terima'),
                        Select::make('recipient')
                            ->required()
                            ->label('Penerima')
                            ->options([
                                'Ricka' => 'Ricka',
                                'Erwin' => 'Erwin',
                            ]),
                        Select::make('classification_letter')
                            ->label('Klasifikasi Surat')
                            ->options([
                                'Akademik' => 'Akademik',
                                'Keuangan' => 'Keuangan',
                                'Kemahasiswaan' => 'Kemahasiswaan',
                                'Umum' => 'Umum',
                            ])
                            ->required(),
                        Select::make('category_letter')
                            ->label('Sifat Surat')
                            ->options([
                                'Rahasia' => 'Rahasia',
                                'Segera' => 'Segera',
                                'Penting' => 'Penting',
                                'Biasa' => 'Biasa',
                            ])
                            ->required(),
                        FileUpload::make('attachment')
                            ->directory('surat_masuk')
                            ->getUploadedFileNameForStorageUsing(fn($file) => now()->timestamp . '-' . $file->getClientOriginalName())
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(5120)
                            ->label('File Arsip')
                            ->helperText('Tipe file pdf dan docx dengan ukuran maksimal 5 MB.'),
                        Textarea::make('resume')
                            ->label('Resume Disposisi')
                            ->autosize()
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn($query) =>
                auth()->user()->isSekretariat()
                    ? $query
                    : $query->whereHas('recipients', fn($q) => $q->where('users.id', auth()->id()))

            )
            ->columns([
                TextColumn::make('sender_name')
                    ->label('Pengirim')
                    ->wrap(),
                TextColumn::make('subject')
                    ->label('Perihal')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'Diproses',
                        'danger' => 'Ditolak',
                        'success' => 'Selesai',
                    ]),
                TextColumn::make('letter_date')
                    ->label('Tanggal Buat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('agenda_number', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Menunggu Persetujuan' => 'Menunggu Persetujuan',
                        'Tidak Disetujui' => 'Tidak Disetujui',
                        'Selesai dan Terdistribusi' => 'Selesai dan Terdistribusi',
                    ]),
            ])
            ->actions([
                // Tables\Actions\EditAction::make()->visible(fn() => auth()->user()->isSekretariat()),
                Action::make('view')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->url(fn($record) => route('filament.admin.resources.incoming-letters.view', ['record' => $record]))
                    ->openUrlInNewTab(false),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(fn() => auth()->user()->isSekretariat()),
                ]),
            ]);
        // ->recordUrl(fn($record) => auth()->user()->isSekretariat()
        //     ? route('filament.admin.resources.incoming-letters.edit', $record)
        //     : null);
    }

    public static function getRelations(): array
    {
        return [
            RecipientsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIncomingLetters::route('/'),
            'create' => Pages\CreateIncomingLetter::route('/create'),
            'edit' => Pages\EditIncomingLetter::route('/{record}/edit'),
            'view' => Pages\ViewIncomingLetter::route('/{record}/view'),

        ];
    }

    public static function canCreate(): bool
    {
        return auth()->user()->isSekretariat();
    }

    public static function getNavigationSort(): ?int
    {
        return 2; // Posisi kedua setelah Dashboard
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Fieldset::make('Informasi Surat')
                                    ->schema([
                                        TextEntry::make('agenda_number')->label('Nomor Agenda'),
                                        TextEntry::make('letter_number')->label('Nomor Surat'),
                                        TextEntry::make('letter_date')->date('d M Y')->label('Tanggal Surat'),
                                        TextEntry::make('sender_name')->label('Pengirim'),
                                        TextEntry::make('subject')->label('Perihal')->columnSpanFull(),
                                        TextEntry::make('status')
                                            ->badge()
                                            ->colors([
                                                'warning' => 'Diproses',
                                                'danger'  => 'Ditolak',
                                                'success' => 'Selesai',
                                            ]),
                                        TextEntry::make('classification_letter')->label('Klasifikasi'),
                                        TextEntry::make('category_letter')->label('Sifat Surat'),
                                        TextEntry::make('resume')->label('Resume Disposisi')->columnSpanFull(),
                                    ]),
                                Fieldset::make('Lampiran')
                                    ->schema([
                                        TextEntry::make('attachment')
                                            ->label('File Arsip')
                                            ->url(fn($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->formatStateUsing(fn($state) => $state ? basename($state) : '—'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
