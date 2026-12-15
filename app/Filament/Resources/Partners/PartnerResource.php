<?php

namespace App\Filament\Resources\Partners;

use App\Filament\Resources\Partners\Pages\CreatePartner;
use App\Filament\Resources\Partners\Pages\EditPartner;
use App\Filament\Resources\Partners\Pages\ListPartners;
use App\Filament\Resources\Partners\Tables\PartnersTable;
use App\Models\Partner;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static \UnitEnum|string|null $navigationGroup = 'Kelola Konten';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Partner')
                    ->description('Masukkan detail informasi dan logo partner di sini.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Partner')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Carnival Cruise Line')
                            ->columnSpanFull(),

                        FileUpload::make('logo')
                            ->label('Logo Partner')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('partners')
                            ->visibility('public')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ])
            ->columns(1); 
    }

    public static function table(Table $table): Table
    {
        return PartnersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartners::route('/'),
            'create' => CreatePartner::route('/create'), // Diperbaiki di sini
            'edit' => EditPartner::route('/{record}/edit'),
        ];
    }
}