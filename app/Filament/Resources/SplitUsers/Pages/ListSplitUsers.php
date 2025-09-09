<?php

namespace App\Filament\Resources\SplitUsers\Pages;

use App\Filament\Resources\SplitUsers\SplitUsersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSplitUsers extends ListRecords
{
    protected static string $resource = SplitUsersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
