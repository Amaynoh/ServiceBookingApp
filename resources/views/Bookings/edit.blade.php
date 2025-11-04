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

@section('title', 'Modifier une Réservation')

@section('content')
<h1 class="text-2xl font-bold mb-4">Modifier la réservation</h1>

<form action="{{ route('bookings.update', $booking) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block font-medium">Service</label>
        <select name="service_id" class="w-full border-gray-300 rounded p-2">
            @foreach ($services as $service)
                <option value="{{ $service->id }}" {{ $booking->service_id == $service->id ? 'selected' : '' }}>
                    {{ $service->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-medium">Date</label>
            <input type="date" name="date" value="{{ old('date', $booking->date) }}" class="w-full border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Heure</label>
            <input type="time" name="time" value="{{ old('time', $booking->time) }}" class="w-full border-gray-300 rounded p-2">
        </div>
    </div>

    <div>
        <label class="block font-medium">Statut</label>
        <select name="status" class="w-full border-gray-300 rounded p-2">
            <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>En attente</option>
            <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
</form>
@endsection
</body>
</html>