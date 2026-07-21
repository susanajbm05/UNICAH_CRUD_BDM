<?php

namespace App\Filament\Resources\ProductImages;

use App\Filament\Resources\ProductImages\Pages\CreateProductImages;
use App\Filament\Resources\ProductImages\Pages\EditProductImages;
use App\Filament\Resources\ProductImages\Pages\ListProductImages;
use App\Filament\Resources\ProductImages\Pages\ViewProductImages;
use App\Filament\Resources\ProductImages\Schemas\ProductImagesForm;
use App\Filament\Resources\ProductImages\Schemas\ProductImagesInfolist;
use App\Filament\Resources\ProductImages\Tables\ProductImagesTable;
use App\Models\ProductImages;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductImagesResource extends Resource
{
    protected static ?string $model = ProductImages::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProductImagesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductImagesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductImagesTable::configure($table);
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
            'index' => ListProductImages::route('/'),
            'create' => CreateProductImages::route('/create'),
            'view' => ViewProductImages::route('/{record}'),
            'edit' => EditProductImages::route('/{record}/edit'),
        ];
    }
}
