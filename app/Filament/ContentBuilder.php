<?php

namespace App\Filament;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class ContentBuilder
{
    public static function make(string $name = 'content_blocks'): Builder
    {
        return Builder::make($name)
            ->label('Constructor de contenido')
            ->blockPickerColumns(2)
            ->blockPickerWidth('md')
            ->collapsible()
            ->reorderableWithDragAndDrop()
            ->collapsed(false)
            ->blocks([
                Block::make('text')
                    ->label('Texto')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextInput::make('heading')
                            ->label('Título')
                            ->maxLength(191),
                        RichEditor::make('content')
                            ->label('Contenido')
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike'],
                                ['link'],
                                ['bulletList', 'orderedList'],
                            ])
                            ->required(),
                    ]),
                Block::make('image')
                    ->label('Imagen')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Imagen')
                            ->image()
                            ->disk('public')
                            ->directory('content-blocks/images')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->required(),
                        TextInput::make('caption')
                            ->label('Texto debajo de la imagen')
                            ->maxLength(191),
                        Select::make('width')
                            ->label('Ancho')
                            ->options([
                                'full' => 'Ancho completo',
                                'wide' => 'Ancho amplio',
                                'normal' => 'Tamaño normal',
                            ])
                            ->default('wide')
                            ->required(),
                    ]),
                Block::make('gallery')
                    ->label('Galería de imágenes')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->schema([
                        FileUpload::make('images')
                            ->label('Imágenes')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('content-blocks/gallery')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->maxFiles(20)
                            ->required(),
                        TextInput::make('title')
                            ->label('Título de la galería')
                            ->maxLength(191),
                    ]),
                Block::make('video')
                    ->label('Video')
                    ->icon(Heroicon::OutlinedVideoCamera)
                    ->schema([
                        TextInput::make('url')
                            ->label('URL de YouTube o Vimeo')
                            ->url()
                            ->required(),
                        TextInput::make('title')
                            ->label('Título')
                            ->maxLength(191),
                    ]),
                Block::make('document')
                    ->label('Documento descargable')
                    ->icon(Heroicon::OutlinedDocumentArrowDown)
                    ->schema([
                        TextInput::make('title')
                            ->label('Título del documento')
                            ->required()
                            ->maxLength(191),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3),
                        FileUpload::make('file')
                            ->label('Archivo')
                            ->disk('public')
                            ->directory('content-blocks/documents')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ])
                            ->maxSize(10240)
                            ->required(),
                    ]),
                Block::make('cta')
                    ->label('Botón o llamada a la acción')
                    ->icon(Heroicon::OutlinedCursorArrowRipple)
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(191),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3),
                        TextInput::make('button_text')
                            ->label('Texto del botón')
                            ->required()
                            ->maxLength(191),
                        TextInput::make('button_url')
                            ->label('Dirección del botón')
                            ->helperText('Puedes usar una ruta del sitio o una dirección HTTPS.')
                            ->required(),
                        Select::make('style')
                            ->label('Estilo')
                            ->options([
                                'primary' => 'Principal',
                                'whatsapp' => 'WhatsApp',
                                'outline' => 'Contorno',
                            ])
                            ->default('primary')
                            ->required(),
                    ]),
                Block::make('faq')
                    ->label('Preguntas frecuentes')
                    ->icon(Heroicon::OutlinedQuestionMarkCircle)
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->default('Preguntas frecuentes')
                            ->maxLength(191),
                        Repeater::make('items')
                            ->label('Preguntas')
                            ->reorderable()
                            ->collapsible()
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                            ->schema([
                                TextInput::make('question')
                                    ->label('Pregunta')
                                    ->required()
                                    ->maxLength(191),
                                Textarea::make('answer')
                                    ->label('Respuesta')
                                    ->rows(4)
                                    ->required(),
                            ])
                            ->required()
                            ->minItems(1),
                    ]),
            ]);
    }
}
