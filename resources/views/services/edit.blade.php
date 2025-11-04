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

@section('title', 'Modifier un Service')

@section('content')
<h1 class="text-2xl font-bold mb-4">Modifier le service</h1>

<form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block font-medium">Titre</label>
        <input type="text" name="title" value="{{ old('title', $service->title) }}" class="w-full border-gray-300 rounded p-2">
        @error('title') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Description</label>
        <textarea name="description" class="w-full border-gray-300 rounded p-2">{{ old('description', $service->description) }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-medium">Durée (min)</label>
            <input type="number" name="duration" value="{{ old('duration', $service->duration) }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Prix (€)</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $service->price) }}" class="w-full border-gray-300 rounded p-2">
        </div>
    </div>

    <div>
        <label class="block font-medium">Image actuelle</label>
        @if ($service->image)
            <img src="{{ asset('storage/'.$service->image) }}" class="w-40 h-40 object-cover rounded mb-2">
        @else
            <p class="text-gray-500 text-sm">Aucune image</p>
        @endif

        <label class="block font-medium">Changer l’image</label>
        <input type="file" name="image" class="w-full border-gray-300 rounded p-2">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
</form>
@endsection
</body>
</html>