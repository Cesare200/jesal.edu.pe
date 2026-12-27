<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Filament\ContentBuilder;
use App\Models\Announcement;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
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
                    ->helperText('Ejemplo: feria-de-ciencias-2027')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->maxLength(191),
                Select::make('category')
                    ->label('Tipo')
                    ->options(Announcement::CATEGORIES)
                    ->required()
                    ->default('noticia'),
                Textarea::make('excerpt')
                    ->label('Resumen')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->label('Contenido')
                    ->rows(10)
                    ->columnSpanFull(),
                ContentBuilder::make(),
                FileUpload::make('cover_image')
                    ->label('Imagen de portada')
                    ->image()
                    ->disk('public')
                    ->directory('announcements')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->columnSpanFull(),
                FileUpload::make('images')
                    ->label('Galería de imágenes')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public')
                    ->directory('announcements/gallery')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->maxFiles(10)
                    ->columnSpanFull(),
                DateTimePicker::make('published_at')
                    ->label('Fecha de publicación'),
                Toggle::make('is_featured')
                    ->label('Destacar en Inicio')
                    ->default(false),
                Toggle::make('is_published')
                    ->label('Publicar')
                    ->default(false),
                TextInput::make('meta_title')
                    ->label('Título SEO')
                    ->maxLength(191),
                Textarea::make('meta_description')
                    ->label('Descripción SEO')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }
}
