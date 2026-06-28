<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use App\Models\Brand;
class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', Str::slug($state));
                    }),

                TextInput::make('slug')
                    ->required()
                    ->unique(Brand::class, 'slug')
                    ->disabled()
                    ->dehydrated() // IMPORTANT: still send to DB
                    ->maxLength(255),

                FileUpload::make('image')
                    ->image(),

                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
