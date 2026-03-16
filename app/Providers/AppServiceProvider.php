<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire; // <--- Importeer Livewire
use App\Livewire\ListWikiLabels; // <--- Importeer je component

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Hiermee dwingen we de registratie af
        Livewire::component('list-wiki-labels', ListWikiLabels::class);
    }
}