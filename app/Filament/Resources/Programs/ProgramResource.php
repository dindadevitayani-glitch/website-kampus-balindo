<?php

namespace App\Filament\Resources\Programs;

use App\Filament\Resources\Programs\Pages;
use App\Models\Program;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    // v4/v5 mengharuskan ikon menggunakan tipe ini
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    // Label teks tetap menggunakan ?string
    protected static ?string $navigationLabel = 'Program';
    protected static \UnitEnum|string|null $navigationGroup = 'Kelola Konten';
    protected static ?string $pluralLabel = 'Program Pelatihan';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                // Di v4/v5, Section diambil dari namespace Schemas\Components
                \Filament\Schemas\Components\Section::make('Informasi Program Pendidikan')
                    ->schema([
                        \Filament\Forms\Components\Select::make('category')
                            ->label('Kategori Section')
                            ->options([
                                '1_tahun' => 'Program 1 Tahun (Reguler Cruise Line)',
                                '2_tahun' => 'Program 2 Tahun (Advanced Hospitality)',
                            ])
                            ->required()
                            ->native(false),

                        \Filament\Forms\Components\TextInput::make('badge_label')
                            ->label('Label Badge Kartu')
                            ->placeholder('Contoh: Program 1 Tahun / SPA Program')
                            ->required()
                            ->maxLength(50),

                        \Filament\Forms\Components\TextInput::make('title')
                            ->label('Nama Jurusan / Program')
                            ->placeholder('Contoh: Dining Room & Cabin Steward')
                            ->required()
                            ->maxLength(255),

                        \Filament\Forms\Components\TextInput::make('price')
                            ->label('Biaya Pendidikan (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        \Filament\Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),

                        \Filament\Forms\Components\FileUpload::make('image')
                            ->label('Foto Program')
                            ->directory('programs')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),

                        \Filament\Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),

                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image')
                    ->label('Foto'),

                \Filament\Tables\Columns\TextColumn::make('title')
                    ->label('Nama Program')
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '1_tahun' => 'Program 1 Tahun',
                        '2_tahun' => 'Program 2 Tahun',
                        default => $state,
                    }),
                    

                \Filament\Tables\Columns\TextColumn::make('price')
                    ->label('Biaya')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                \Filament\Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                \Filament\Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('category')
                    ->label('Filter Kategori')
                    ->options([
                        '1_tahun' => 'Program 1 Tahun',
                        '2_tahun' => 'Program 2 Tahun',
                    ]),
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
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}