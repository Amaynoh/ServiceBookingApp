<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body>
    @extends('app')

@section('title', $service->title)

@section('content')
<div class="bg-white rounded shadow p-6">
    @if($service->image)
        <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}" class="w-full h-64 object-cover rounded mb-4">
    @endif

    <h1 class="text-3xl font-bold mb-2">{{ $service->title }}</h1>
    <p class="text-gray-700 mb-4">{{ $service->description }}</p>

    <p class="text-gray-900 font-semibold mb-1">Durée : {{ $service->duration }} min</p>
    <p class="text-gray-900 font-semibold mb-1">Prix : {{ $service->price }} €</p>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('services.edit', $service) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</a>
        <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Supprimer ce service ?')">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Supprimer</button>
        </form>
        <a href="{{ route('services.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Retour</a>
    </div>
</div>
@endsection
</body>
</html>