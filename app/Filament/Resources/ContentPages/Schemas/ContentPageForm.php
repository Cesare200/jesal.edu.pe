<?php

namespace App\Filament\Resources\ContentPages\Schemas;

use App\Filament\ContentBuilder;
use App\Models\ContentPage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContentPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(191),
                TextInput::make('slug')
                    ->label('Identificador de URL')
                    ->helperText('Ejemplo: vision-mision')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->maxLength(191),
                Select::make('category')
                    ->label('Sección')
                    ->options(ContentPage::CATEGORIES)
                    ->required()
                    ->default('nosotros'),
                Select::make('menu_group')
                    ->label('Grupo del menú')
                    ->options(ContentPage::MENU_GROUPS)
                    ->placeholder('Selecciona un grupo')
                    ->nullable(),
                Select::make('menu_subgroup')
                    ->label('Subgrupo del menú')
                    ->options(ContentPage::MENU_SUBGROUPS)
                    ->placeholder('Sin subgrupo')
                    ->nullable(),
                TextInput::make('menu_order')
                    ->label('Orden en el menú')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                Toggle::make('show_in_menu')
                    ->label('Mostrar en el menú')
                    ->default(false),
                Textarea::make('excerpt')
                    ->label('Resumen')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->label('Contenido')
                    ->rows(12)
                    ->columnSpanFull(),
                ContentBuilder::make(),
                FileUpload::make('attachment')
                    ->label('Imagen o documento')
                    ->disk('public')
                    ->directory('institutional-pages')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->maxSize(5120)
                    ->columnSpanFull(),
                TextInput::make('meta_title')
                    ->label('Título SEO')
                    ->maxLength(191),
                Textarea::make('meta_description')
                    ->label('Descripción SEO')
                    ->rows(2)
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Publicar')
                    ->default(false),
            ]);
    }
}
