<?php

namespace App\Livewire;

use App\Models\WikiLabel;
use App\Models\Wiki;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Tables\Table;
use Livewire\Component;

class ListWikiLabels extends Component implements HasForms, HasTable, HasActions
{
    use InteractsWithTable;
    use InteractsWithForms;
    use InteractsWithActions;

    public function table(Table $table): Table
    {
        return $table
            ->query(WikiLabel::query())
            ->headerActions([
                // We gebruiken hier het volledige pad, ZONDER de import bovenin
                \Filament\Tables\Actions\CreateAction::make()
                    ->label('Nieuw Wiki Label')
                    ->model(WikiLabel::class)
                    ->form([
                        TextInput::make('label_name')
                            ->label('Naam')
                            ->required(),
                        Select::make('wiki_id')
                            ->label('Wiki')
                            ->options(Wiki::all()->pluck('wiki_name', 'id'))
                            ->required(),
                    ]),
            ])
            ->columns([
                TextColumn::make('label_name')->label('Label Naam')->searchable(),
                TextColumn::make('wiki.wiki_name')->label('Wiki'),
            ]);
    }

    public function render()
    {
        return view('livewire.list-wiki-labels');
    } 
}