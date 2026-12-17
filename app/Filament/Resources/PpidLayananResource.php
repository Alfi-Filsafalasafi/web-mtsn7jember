<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpidLayananResource\Pages;
use App\Models\PpidLayanan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PpidLayananResource extends Resource
{
    protected static ?string $model = PpidLayanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'PPID';

    protected static ?string $navigationLabel = 'Jam dan Biaya Layanan';

    protected static ?string $modelLabel = 'Layanan';

    protected static ?string $pluralModelLabel = 'Jam dan Biaya Layanan';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Layanan')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Forms\Components\Select::make('kategori')
                ->label('Kategori')
                ->options(PpidLayanan::KATEGORI)
                ->default('Umum')
                ->required()
                ->native(false)
                ->columnSpanFull(),

            Forms\Components\TextInput::make('hari')
                ->label('Hari')
                ->required()
                ->maxLength(255)
                ->placeholder('Senin - Jumat')
                ->columnSpanFull(),

            Forms\Components\TimePicker::make('jam_buka')
                ->label('Jam Buka')
                ->seconds(false),

            Forms\Components\TimePicker::make('jam_tutup')
                ->label('Jam Tutup')
                ->seconds(false),

            Forms\Components\TextInput::make('biaya')
                ->label('Biaya')
                ->required()
                ->default('Gratis')
                ->maxLength(255)
                ->helperText('Teks bebas, contoh: Gratis, atau Rp 500/lembar.'),

            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu.'),

            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(3)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Layanan')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('hari')
                    ->label('Hari'),
                Tables\Columns\TextColumn::make('jam_layanan')
                    ->label('Jam'),
                Tables\Columns\TextColumn::make('biaya')
                    ->label('Biaya'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(PpidLayanan::KATEGORI),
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
            'index' => Pages\ListPpidLayanans::route('/'),
            'create' => Pages\CreatePpidLayanan::route('/create'),
            'edit' => Pages\EditPpidLayanan::route('/{record}/edit'),
        ];
    }
}