<?php

namespace App\Filament\Admin\Resources\Products\Tables;

use App\Filament\Admin\Resources\Products\ProductResource;
use App\Filament\Admin\Resources\Category\CategoryResource;
use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;

use Filament\Tables\Filters\SelectFilter;

class ProductsTable
{
    public static function configure(Table $table): Table
    {

        return $table
            ->columns([
                TextColumn::make('name')->label('Product Name')->searchable()->sortable()->url(fn(Product $record): string => ProductResource::getUrl('edit', ['record' => $record])),
                TextColumn::make('price')->label('Price')->money('idr', true)->sortable(),
                // TextColumn::make('description')->label('Description')->limit(50),
                TextColumn::make('status')->sortable()->searchable()->badge(),
                TextColumn::make('category.name')->sortable()->searchable()->url(fn(Product $record): string => $record->category ? ProductResource::getUrl('edit', ['record' => $record->category]) : '#'),
                TextColumn::make('tags.name')->counts('tags'),
                TextColumn::make('created_at')->since(),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('category')->relationship('category', 'name')->label('Category'),
                SelectFilter::make('tags')->relationship('tags', 'name')->label('Tags'),

            ])
            // ->filters([
            //     SelectFilter::make('category')->relationship('category', 'name')->label('Category'),
            //     SelectFilter::make('tags')->relationship('tags', 'name')->label('Tags'),
            //     SelectFilter::make('status')->options([
            //         'available' => 'Available',
            //         'unavailable' => 'Unavailable',
            //     ])->label('Status'),
            //     SelectFilter::make('price')->options([
            //         '0-100' => '0 - 100',
            //         '101-500' => '101 - 500',
            //         '501-1000' => '501 - 1000',
            //         '1001-above' => '1001 and above',
            //     ])->label('Price Range')
            // ],layout : FiltersLayout::AboveContent)

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
