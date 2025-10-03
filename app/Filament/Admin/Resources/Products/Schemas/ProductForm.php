<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use App\Enums\ProductStatusEnum;
use App\Models\Category;
use App\Models\Product;
use Dom\Text;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Filament\Tables\CategoriesTable;


class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Product Name')->required()->maxLength(255)->minLength(3),
                TextInput::make('price')->label('Price')->required()->numeric()->prefix('Rp')->minValue(0)->step(0.01),
                Select::make('status')
                    ->options(ProductStatusEnum::class)
                    ->required(),
                Select::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload()
                    ->nullable(),
                ModalTableSelect::make('category_id')
                    ->relationship('category', 'name')
                    ->tableConfiguration(CategoriesTable::class)
                    ->nullable(),


                // Select::make('category_id')
                //     ->relationship('category', 'name')
                //     ->nullable(),
            ]);
    }
}
