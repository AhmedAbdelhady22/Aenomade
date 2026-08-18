<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Enums\BudgetRange;
use App\Enums\BusinessStage;
use App\Enums\LeadStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(40),
                TextInput::make('whatsapp')
                    ->maxLength(40),
                TextInput::make('company')
                    ->maxLength(120),
                TextInput::make('website')
                    ->url()
                    ->maxLength(255),
                Select::make('industry_id')
                    ->relationship('industry', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('business_stage')
                    ->options(BusinessStage::class),
                Select::make('budget_range')
                    ->options(BudgetRange::class),
                Select::make('status')
                    ->options(LeadStatus::class)
                    ->required(),
                TextInput::make('source')
                    ->maxLength(60),
                TagsInput::make('goals')
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
