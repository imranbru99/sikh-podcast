<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KathaEpisodeResource\Pages;
use App\Models\KathaEpisode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KathaEpisodeResource extends Resource
{
    protected static ?string $model = KathaEpisode::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationLabel = 'Katha';

    protected static ?string $modelLabel = 'Sikh Podcast';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('katha_title')->label('Katha')->required()->maxLength(180),
                Forms\Components\TextInput::make('speaker_name')->label('Speaker')->required()->maxLength(180),
                Forms\Components\TextInput::make('ang_or_sakhi')->label('Ang or sakhi')->required()->maxLength(180),
                Forms\Components\DatePicker::make('heard_on')->label('Heard'),
                Forms\Components\TextInput::make('paused_minute')->label('Minute')->numeric(),
                Forms\Components\Toggle::make('finished')->label('Finished'),
                Forms\Components\Textarea::make('takeaway')->label('Takeaway')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('katha_title')->label('Katha')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('speaker_name')->label('Speaker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('ang_or_sakhi')->label('Ang or sakhi')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('heard_on')->label('Heard')->date()->sortable(),
                Tables\Columns\TextColumn::make('paused_minute')->label('Minute')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('finished')->label('Finished')->boolean(),
                Tables\Columns\TextColumn::make('takeaway')->label('Takeaway')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
