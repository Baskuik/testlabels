<head>
    @filamentStyles
    @vite('resources/css/app.css')
    @livewire(\App\Livewire\CreateWikiLabel::class)
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-4">Nieuw Label</h1>
    <form wire:submit="create">
        {{ $this->form }}
        <button type="submit" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded">
            Opslaan
        </button>
    </form>
    @filamentScripts
</body>