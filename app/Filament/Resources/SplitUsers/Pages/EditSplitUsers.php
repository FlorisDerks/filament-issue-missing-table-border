<?php

namespace App\Filament\Resources\SplitUsers\Pages;

use App\Filament\Resources\SplitUsers\SplitUsersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSplitUsers extends EditRecord
{
    protected static string $resource = SplitUsersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
