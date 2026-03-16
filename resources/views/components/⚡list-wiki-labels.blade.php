<?php
namespace App\Livewire;

use App\Models\WikiLabel;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;

class ListWikiLabels extends Component implements HasForms, HasTable
{
    use InteractsWithTable, InteractsWithForms;

    public function table(Table $table): Table
    {
        return $table
            ->query(WikiLabel::where('label_active', 'ja'))
            ->columns([
                TextColumn::make('label_name')->label('Label Naam'),
                TextColumn::make('wiki.wiki_name')->label('Wiki Naam'),
                TextColumn::make('label_active')->label('Status'),
            ])
            ->headerActions([
                \Filament\Tables\Actions\Action::make('create')
                    ->label('Nieuw')
                    ->url(route('wiki.create'))
                    ->button(),
            ]);
    }

    public function render()
    {
        return view('livewire.list-wiki-labels');
    }
}