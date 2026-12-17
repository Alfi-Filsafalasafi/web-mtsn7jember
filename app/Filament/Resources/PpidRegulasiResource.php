<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpidRegulasiResource\Pages;
use App\Models\PpidRegulasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PpidRegulasiResource extends Resource
{
    protected static ?string $model = PpidRegulasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationGroup = 'PPID';

    protected static ?string $navigationLabel = 'Regulasi PPID';

    protected static ?string $modelLabel = 'Regulasi';

    protected static ?string $pluralModelLabel = 'Regulasi PPID';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul Regulasi')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Singkat')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('file')
                ->label('File PDF')
                ->disk('public')
                ->directory('ppid/regulasi')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(10240) // 10 MB
                ->downloadable()
                ->openable()
                ->required()
                ->helperText('Format PDF, maksimal 10 MB.')
                ->columnSpanFull(),

            Forms\Components\DatePicker::make('published_at')
                ->label('Tanggal Terbit')
                ->native(false)
                ->displayFormat('d M Y'),

            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('file')
                    ->label('File')
                    ->formatStateUsing(fn () => 'Lihat PDF')
                    ->url(fn (PpidRegulasi $record) => asset('storage/' . $record->file), true)
                    ->color('primary'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpidRegulasis::route('/'),
            'create' => Pages\CreatePpidRegulasi::route('/create'),
            'edit' => Pages\EditPpidRegulasi::route('/{record}/edit'),
        ];
    }
}