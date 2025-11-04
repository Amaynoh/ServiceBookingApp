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

@section('title', 'Liste des réservations')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Réservations</h1>
    <a href="{{ route('bookings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Nouvelle réservation
    </a>
</div>

<table class="min-w-full bg-white border rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Service</th>
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-left">Heure</th>
            <th class="p-3 text-left">Statut</th>
            <th class="p-3 text-right">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bookings as $booking)
            <tr class="border-t">
                <td class="p-3">{{ $booking->service->title }}</td>
                <td class="p-3">{{ $booking->date }}</td>
                <td class="p-3">{{ $booking->time }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-sm
                        {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 hover:underline">Voir</a>
                    <a href="{{ route('bookings.edit', $booking) }}" class="text-yellow-600 hover:underline">Modifier</a>
                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette réservation ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
</body>
</html>