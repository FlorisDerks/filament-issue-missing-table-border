<?php

namespace App\Filament\Resources\SplitUsers;

use App\Filament\Resources\SplitUsers\Pages\{
    CreateSplitUsers,
    EditSplitUsers,
    ListSplitUsers
};
use App\Filament\Resources\SplitUsers\Schemas\SplitUsersForm;
use App\Filament\Resources\SplitUsers\Tables\SplitUsersTable;
use App\Models\{
    SplitUsers,
    User
};
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SplitUsersResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'split users';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SplitUsersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SplitUsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSplitUsers::route('/'),
            'create' => CreateSplitUsers::route('/create'),
            'edit' => EditSplitUsers::route('/{record}/edit'),
        ];
    }
}
