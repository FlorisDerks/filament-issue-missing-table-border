<?php

namespace App\Filament\Resources\SplitUsers\Tables;

use Filament\Actions\{
    BulkActionGroup,
    DeleteBulkAction,
    EditAction
};
use Filament\Tables\Columns\{
    Layout\Split,
    TextColumn
};
use Filament\Tables\Table;

class SplitUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('name')
                        ->searchable(),
                    TextColumn::make('email')
                        ->label('Email address')
                        ->searchable(),
                    TextColumn::make('email_verified_at')
                        ->dateTime()
                        ->sortable(),
                    TextColumn::make('created_at')
                        ->dateTime()
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('updated_at')
                        ->dateTime()
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),
                ]),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

