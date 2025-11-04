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

@section('title', 'Détails de la Réservation')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Détails de la réservation</h1>

    <p class="mb-2"><span class="font-semibold">Service :</span> {{ $booking->service->title }}</p>
    <p class="mb-2"><span class="font-semibold">Date :</span> {{ $booking->date }}</p>
    <p class="mb-2"><span class="font-semibold">Heure :</span> {{ $booking->time }}</p>
    <p class="mb-4">
        <span class="font-semibold">Statut :</span>
        <span class="px-2 py-1 rounded text-sm
            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
            {{ ucfirst($booking->status) }}
        </span>
    </p>

    <div class="flex gap-4 mt-6">
        <a href="{{ route('bookings.edit', $booking) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</a>
        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Supprimer cette réservation ?')">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Supprimer</button>
        </form>
        <a href="{{ route('bookings.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Retour</a>
    </div>
</div>
@endsection
</body>
</html>