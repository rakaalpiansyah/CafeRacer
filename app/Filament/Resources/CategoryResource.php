<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag'; // Saya ganti icon menu jadi Tag biar keren
    protected static ?string $navigationLabel = 'Kategori Menu'; // Label di menu admin

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. Input Nama Kategori
                Forms\Components\TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required() // Wajib diisi
                    ->placeholder('Contoh: Minuman Kopi'),

                // 2. Upload Icon/Gambar Kategori
                Forms\Components\FileUpload::make('icon')
                    ->label('Icon Kategori')
                    ->image() // Hanya boleh file gambar
                    ->directory('categories') // Disimpan di folder 'categories'
                    ->nullable(), // Boleh kosong
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Menampilkan Gambar Icon
                Tables\Columns\ImageColumn::make('icon')
                    ->label('Icon')
                    ->circular(), // Biar bentuknya bulat

                // 2. Menampilkan Nama
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable() // Bisa dicari di kolom pencarian
                    ->sortable(),  // Bisa diurutkan A-Z
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(), // Tambahkan tombol hapus
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}