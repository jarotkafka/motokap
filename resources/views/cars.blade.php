@extends('layout')

@section('content')
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Used Cars for Sale</h1>
            <p class="text-gray-600">Find your perfect car from our extensive collection</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($cars as $car)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow transform hover:-translate-y-1">
                <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                    <img src="{{ asset('images/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-48 object-cover">
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded">
                            {{ $car->year }}
                        </span>
                        <span class="text-sm text-gray-500">{{ ucfirst($car->type) }}</span>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $car->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $car->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-blue-600">
                            Rp {{ number_format($car->price, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('vehicle.detail', $car->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-colors">
                            Detail Mobil
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
