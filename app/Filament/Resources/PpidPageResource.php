<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpidPageResource\Pages;
use App\Models\PpidPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PpidPageResource extends Resource
{
    protected static ?string $model = PpidPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'PPID';

    protected static ?string $navigationLabel = 'Halaman PPID';

    protected static ?string $modelLabel = 'Halaman PPID';

    protected static ?string $pluralModelLabel = 'Halaman PPID';

    protected static ?int $navigationSort = 1;

    // Halaman fixed (profil & visi-misi): tidak bisa ditambah / dihapus
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul Halaman')
                ->required()
                ->maxLength(255),

            Forms\Components\RichEditor::make('content')
                ->label('Isi Halaman')
                ->helperText('Foto / struktur organisasi bisa disisipkan lewat tombol lampiran (attach file) di toolbar.')
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('ppid')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Halaman')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->badge(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpidPages::route('/'),
            'edit' => Pages\EditPpidPage::route('/{record}/edit'),
        ];
    }
}