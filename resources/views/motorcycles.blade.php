@extends('layout')

@section('content')
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Used Motorcycles for Sale</h1>
            <p class="text-gray-600">Discover your ideal motorcycle from our premium collection</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($motorcycles as $motorcycle)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow transform hover:-translate-y-1">
                <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                    <img src="{{ asset('images/' . $motorcycle->image) }}" alt="{{ $motorcycle->name }}" class="w-full h-48 object-cover">
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded">
                            {{ $motorcycle->year }}
                        </span>
                        <span class="text-sm text-gray-500">{{ ucfirst($motorcycle->type) }}</span>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $motorcycle->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $motorcycle->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-green-600">
                            Rp {{ number_format($motorcycle->price, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('vehicle.detail', $motorcycle->id) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-colors">
                            Detail Motor
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
