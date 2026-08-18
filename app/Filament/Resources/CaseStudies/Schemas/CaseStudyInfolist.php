<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CaseStudyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('industry.name')
                    ->label('Industry')
                    ->placeholder('-'),
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('client_name'),
                TextEntry::make('challenge')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('diagnosis')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('strategy')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('execution')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('results')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('lessons')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('visual_work')
                    ->listWithLineBreaks()
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('is_featured')
                    ->boolean(),
                IconEntry::make('is_demo')
                    ->boolean(),
                IconEntry::make('is_published')
                    ->boolean(),
                TextEntry::make('published_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('meta_title')
                    ->placeholder('-'),
                TextEntry::make('meta_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
