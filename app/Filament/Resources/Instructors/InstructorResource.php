<?php

namespace App\Filament\Resources\Instructors;

use App\Filament\Resources\Instructors\Pages;
use App\Models\Instructor;
use Filament\Resources\Resource;

class InstructorResource extends Resource
{
    protected static ?string $model = Instructor::class;

    // Menggunakan tipe BackedEnum|string|null sesuai standar Filament v4+
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';
    protected static \UnitEnum|string|null $navigationGroup = 'Kelola Konten';
    protected static ?string $navigationLabel = 'Instruktur';
    
    protected static ?string $pluralLabel = 'Instruktur';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Instruktur & Mentor')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->label('Nama & Gelar Instruktur')
                            ->placeholder('Contoh: I Made Sudarma, S.Par.')
                            ->required()
                            ->columnSpanFull(),
                            
                        \Filament\Forms\Components\Select::make('subject')
                            ->label('Mata Kuliah yang Diajar')
                            ->options([
                                'Culinary' => 'Culinary',
                                'Restaurant' => 'Restaurant',
                                'Bar' => 'Bar',
                                'Housekeeping' => 'Housekeeping',
                                'Bahasa Inggris' => 'Bahasa Inggris',
                                'Deportment' => 'Deportment',

                                
                            ])
                            ->required()
                            ->columnSpanFull(),
                            
                        \Filament\Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Pengalaman')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                            
                        \Filament\Forms\Components\FileUpload::make('photo')
                            ->label('Foto Profil Instruktur')
                            ->directory('instructors')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ])
            ->columns(1);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular(),
                    
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                    
                \Filament\Tables\Columns\TextColumn::make('subject')
                    ->label('Mata Kuliah')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                            'Culinary' => 'Culinary',
                            'Restaurant' => 'Restaurant',
                            'Bar' => 'Bar',
                            'Housekeeping' => 'Housekeeping',
                            'Bahasa Inggris' => 'Bahasa Inggris',
                            'Deportment' => 'Deportment',
                        default => 'gray',
                    })
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(50),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('subject')
                    ->label('Filter Mata Kuliah')
                    ->options([
                        'Culinary' => 'Culinary',
                        'Restaurant' => 'Restaurant',
                        'Bar' => 'Bar',
                        'Housekeeping' => 'Housekeeping',
                        'Bahasa Inggris' => 'Bahasa Inggris',
                        'Deportment' => 'Deportment',
                    ]),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInstructors::route('/'),
            'create' => Pages\CreateInstructor::route('/create'),
            'edit' => Pages\EditInstructor::route('/{record}/edit'),
        ];
    }
}