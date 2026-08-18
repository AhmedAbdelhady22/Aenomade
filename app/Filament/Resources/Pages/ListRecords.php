<?php

namespace App\Filament\Resources\Pages;

use Filament\Resources\Pages\ListRecords as BaseListRecords;

abstract class ListRecords extends BaseListRecords
{
    protected function authorizeAccess(): void
    {
        static::getResource()::authorizeViewAny();
    }
}
