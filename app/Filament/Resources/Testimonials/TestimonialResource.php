<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Resources\Testimonials\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    // v4 mengharuskan ikon menggunakan tipe ini
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    // v4 mengharuskan label teks tetap menggunakan ?string
    protected static ?string $navigationLabel = 'Testimonials';
    protected static \UnitEnum|string|null $navigationGroup = 'Kelola Konten';
    protected static ?string $pluralLabel = 'Testimonials';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                // Di v4, Card digantikan oleh Section dan diambil dari namespace Schemas\Components
                \Filament\Schemas\Components\Section::make('Informasi Testimoni Alumni')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->label('Nama Alumni')
                            ->required()
                            ->columnSpanFull(), // Membuat input ini melebar penuh
                            
                        \Filament\Forms\Components\TextInput::make('role')
                            ->label('Jabatan / Tempat Kerja')
                            ->placeholder('Contoh: Assistant Cook - Carnival Cruise Line')
                            ->required()
                            ->columnSpanFull(), // Membuat input ini melebar penuh
                            
                        \Filament\Forms\Components\Textarea::make('content')
                            ->label('Isi Testimoni')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(), // Membuat textarea ini melebar penuh
                            
                        \Filament\Forms\Components\FileUpload::make('avatar')
                            ->label('Foto Alumni')
                            ->directory('avatars')
                            ->image()
                            ->avatar() 
                            ->imageEditor()
                            ->columnSpanFull(), // Membuat upload foto ini melebar penuh
                    ])
                    ->columns(1), // Mengatur agar section menjadi 1 kolom
            ])
            ->columns(1); // Mengatur layout form utama agar melebar secara penuh (full width)
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('avatar')
                    ->label('Foto')
                    ->circular(),
                    
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                    
                \Filament\Tables\Columns\TextColumn::make('role')
                    ->label('Jabatan')
                    ->searchable(),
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
                    // Aksi hapus massal juga menggunakan namespace \Filament\Actions
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}