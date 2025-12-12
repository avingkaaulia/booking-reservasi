<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Reservasi Saya
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Reservasi Saya</h2>

            <a href="{{ route('bookings.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded">
                + Booking Baru

            <a href="{{ route('bookings.calendar') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded ml-2">
           Lihat Kalender
            </a>
        </div>
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                
                {{-- HEADER --}}
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Layanan</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Catatan</th>
                        <th class="px-4 py-2 text-center">Aksi</th> {{-- tambahan header --}}
                    </tr>
                </thead>

                {{-- BODY --}}
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($bookings as $b)
                        <tr>
                            <td class="px-4 py-3">{{ $b->service->name }}</td>
                            <td class="px-4 py-3">{{ $b->date }}</td>
                            <td class="px-4 py-3">{{ $b->time }}</td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-white 
                                    {{ $b->status=='pending'?'bg-yellow-500':($b->status=='confirmed'?'bg-green-600':'bg-red-600') }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-3">{{ $b->note }}</td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3 text-center">
                                @if($b->payment_status == 'unpaid')
                                    <a href="{{ route('bookings.pay.form', $b->id) }}"
                                    class="inline-block bg-yellow-500 hover:bg-red-500 text-white font-semibold px-4 py-2 rounded shadow">
                                        Bayar
                                    </a>
                                @else
                                    <span class="inline-block bg-green-600 text-white font-semibold px-4 py-2 rounded shadow">
                                        Sudah Dibayar
                                    </span>
                                @endif
                            </td>


                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</x-app-layout>
