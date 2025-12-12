<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-4">Pilih Layanan</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @foreach($services as $s)
                <a href="{{ route('bookings.create', ['service_id' => $s->id]) }}"
                   class="bg-white shadow rounded p-4 hover:shadow-lg transition">

                     @php
                    $images = [
                        'Deluxe Room' => 'https://plus.unsplash.com/premium_photo-1661962739798-0af59dc30d14?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NjF8fGhvdGVsJTIwRGVsdXhlJTIwUm9vbXxlbnwwfHwwfHx8MA%3D%3D',
                        'Superior Room' => 'https://images.unsplash.com/photo-1604371204849-43ee087a05d3?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjJ8fGhvdGVsJTIwU3VwZXJpb3IlMjBSb29tfGVufDB8fDB8fHww',
                        'Family Room' => 'https://images.unsplash.com/photo-1704040686510-b747ff423ebb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGZhbWlseSUyMFJvb218ZW58MHx8MHx8fDA%3D',
                        'Meeting Room' => 'https://images.unsplash.com/photo-1631246957572-0c49e4ee6ff4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjJ8fG1lZXRpbmclMjBSb29tfGVufDB8fDB8fHww',
                        'Spa' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fHNwYXxlbnwwfHwwfHx8MA%3D%3D',
                        'Booking Transport' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cmVudGFsJTIwbW9iaWx8ZW58MHx8MHx8fDA%3D',
                    ];
                @endphp


                <img src="{{ $images[$s->name] ?? 'https://i.ibb.co.com/4m1J3qL/default.jpg' }}"
                style="width: 40%; height: 250px; object-fit: cover; border-radius: 8px;">


                    <h3 class="font-bold mt-3 text-lg">{{ $s->name }}</h3>
                    <p class="text-sm text-gray-500">{{ ucfirst($s->type) }}</p>
                    <p class="font-semibold text-blue-600 mt-2">
                        Rp {{ number_format($s->price,0,',','.') }}
                    </p>
                </a>
            @endforeach

        </div>

    </div>
</x-app-layout>
