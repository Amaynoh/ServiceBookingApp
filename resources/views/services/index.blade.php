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

@section('title', 'Liste des Services')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Liste des services</h1>
    <a href="{{ route('services.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajouter un service
    </a>
</div>

<div class="grid md:grid-cols-3 gap-6">
    @foreach ($services as $service)
        <div class="bg-white p-4 rounded shadow">
            @if($service->image)
                <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}" class="w-full h-40 object-cover rounded mb-3">
            @endif
            <h2 class="text-lg font-semibold">{{ $service->title }}</h2>
            <p class="text-sm text-gray-600 mb-2">{{ Str::limit($service->description, 100) }}</p>
            <p class="text-gray-800 font-semibold">{{ $service->price }} €</p>

            <div class="flex justify-between mt-3">
                <a href="{{ route('services.show', $service) }}" class="text-blue-600 hover:underline">Voir</a>
                <a href="{{ route('services.edit', $service) }}" class="text-yellow-600 hover:underline">Modifier</a>
                <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Supprimer ce service ?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
</body>
</html>