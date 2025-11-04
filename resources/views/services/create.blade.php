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

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md rounded-xl p-6 mt-10">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Créer un Service</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1 text-gray-700">Titre</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="block font-semibold mb-1 text-gray-700">Description</label>
            <textarea name="description" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block font-semibold mb-1 text-gray-700">Durée (minutes)</label>
            <input type="number" name="duration" value="{{ old('duration') }}"
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="block font-semibold mb-1 text-gray-700">Prix (€)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="block font-semibold mb-1 text-gray-700">Image</label>
            <input type="file" name="image"
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>

        <div class="text-right">
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
</body>
</html>