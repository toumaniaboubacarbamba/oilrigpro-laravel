<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        TextInput::make('title')
                            ->label('Titre du projet')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Adresse (slug)')
                            ->helperText("Laissez vide : l'adresse est créée à partir du titre.")
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('category')
                            ->label('Catégorie')
                            ->helperText('Ex. : Energy, Refining, Pipelines…')
                            ->maxLength(255),
                        DatePicker::make('project_date')
                            ->label('Date du projet'),
                        TextInput::make('client')
                            ->label('Client')
                            ->maxLength(255),
                        TextInput::make('location')
                            ->label('Lieu')
                            ->maxLength(255),
                        TextInput::make('service')
                            ->label('Service concerné')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Images')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image principale')
                            ->image()
                            ->disk('public')
                            ->directory('projects')
                            ->visibility('public')
                            ->maxSize(5120),
                        FileUpload::make('gallery')
                            ->label('Galerie de photos')
                            ->helperText('Vous pouvez ajouter plusieurs photos et les réordonner par glisser-déposer.')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->disk('public')
                            ->directory('projects/gallery')
                            ->visibility('public')
                            ->maxFiles(30)
                            ->maxSize(5120)
                            ->panelLayout('grid'),
                    ]),

                Section::make('Description')
                    ->schema([
                        Textarea::make('description')
                            ->label('Description du projet')
                            ->helperText('Séparez les paragraphes par une ligne vide.')
                            ->rows(10)
                            ->columnSpanFull(),
                        TagsInput::make('strengths')
                            ->label('Points forts')
                            ->helperText('Tapez un point fort puis appuyez sur Entrée.')
                            ->columnSpanFull(),
                        Textarea::make('quote')
                            ->label('Citation (facultatif)')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('quote_author')
                            ->label('Auteur de la citation'),
                    ])
                    ->columns(2),

                Section::make('Publication')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publié sur le site')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label("Ordre d'affichage")
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
