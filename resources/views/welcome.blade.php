<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Wiki Labels</title>
    @filamentStyles
    @vite('resources/css/app.css')
    {{-- Hier GEEN livewire aanroep zetten --}}
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-4">Wiki Labels Overzicht</h1>
    
    @livewire('list-wiki-labels')

    @filamentScripts
</body>
</html>