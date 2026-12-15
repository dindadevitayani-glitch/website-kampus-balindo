<?php

namespace App\Filament\Resources\Fasilitas;

use App\Filament\Resources\Fasilitas\Pages;
use App\Models\Fasilitas;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class FasilitasResource extends Resource
{
    protected static ?string $model = Fasilitas::class;

    // v4 mengharuskan ikon menggunakan tipe ini
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-office-2';

    // v4 mengharuskan label teks tetap menggunakan ?string
    protected static ?string $navigationLabel = 'Fasilitas Kampus';
    protected static \UnitEnum|string|null $navigationGroup = 'Kelola Konten';
    protected static ?string $pluralLabel = 'Fasilitas Kampus';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                // Di v4, Card digantikan oleh Section dan diambil dari namespace Schemas\Components
                \Filament\Schemas\Components\Section::make('Informasi Fasilitas Kampus')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('judul')
                            ->label('Nama Fasilitas')
                            ->placeholder('Contoh: Simulasi Kabin')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                            
                        \Filament\Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi Singkat')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                            
                        \Filament\Forms\Components\FileUpload::make('gambar')
                            ->label('Foto Fasilitas')
                            ->directory('fasilitas')
                            ->image()
                            ->imageEditor()
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('gambar')
                    ->label('Foto'),
                    
                \Filament\Tables\Columns\TextColumn::make('judul')
                    ->label('Nama Fasilitas')
                    ->searchable(),
                    
                \Filament\Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Di v5, BulkActionGroup diambil langsung dari \Filament\Actions
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFasilitas::route('/'),
            'create' => Pages\CreateFasilitas::route('/create'),
            'edit' => Pages\EditFasilitas::route('/{record}/edit'),
        ];
    }
}