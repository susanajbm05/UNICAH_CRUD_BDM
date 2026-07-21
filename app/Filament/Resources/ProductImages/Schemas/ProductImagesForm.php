<?php

namespace App\Filament\Resources\ProductImages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductImagesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('product_id')
                    ->required()
                    ->numeric(),
                TextInput::make('image')
                    ->required(),
            ]);
    }
}
