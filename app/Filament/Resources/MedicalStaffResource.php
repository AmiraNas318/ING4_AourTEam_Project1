<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MedicalStaffResource\Pages;
use App\Models\MedicalStaff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class MedicalStaffResource extends Resource
{
    protected static ?string $model = MedicalStaff::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->required()->email()->unique(ignoreRecord: true),
            TextInput::make('position')->required()->maxLength(100),
            TextInput::make('phone')->tel()->maxLength(30),
            TextInput::make('password')
                ->password()
                ->required(fn ($context) => $context === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->rule('confirmed')
                ->label('Password'),
            TextInput::make('password_confirmation')
                ->password()
                ->dehydrated(false)
                ->required(fn ($context) => $context === 'create')
                ->label('Confirm Password'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->searchable(),
                TextColumn::make('email')->sortable()->searchable(),
                TextColumn::make('position')->sortable()->searchable(),
                TextColumn::make('phone')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->since()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListMedicalStaff::route('/'),
            'create' => Pages\CreateMedicalStaff::route('/create'),
            'edit' => Pages\EditMedicalStaff::route('/{record}/edit'),
        ];
    }
}
