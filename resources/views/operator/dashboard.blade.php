<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Operator Dashboard
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-3 p-2 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">User</th>
                        <th class="px-4 py-2">Service</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Time</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($bookings as $b)
                    <tr>
                        <td class="px-4 py-3">{{ $b->user->name }}</td>
                        <td class="px-4 py-3">{{ $b->service->name }}</td>
                        <td class="px-4 py-3">{{ $b->date }}</td>
                        <td class="px-4 py-3">{{ $b->time }}</td>
                        <td class="px-4 py-3">{{ ucfirst($b->status) }}</td>
                <td class="px-4 py-3">

                    {{-- Booking sudah dikonfirmasi Admin → Operator bisa mulai kerja --}}
                    @if($b->status == 'confirmed')
                        <form method="POST" action="{{ route('operator.bookings.start', $b->id) }}">
                            @csrf
                            <button
                                class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded shadow">
                                Mulai Kerjakan
                            </button>
                        </form>

                    {{-- Booking sedang diproses Operator --}}
                    @elseif($b->status == 'in_progress')
                        <form method="POST" action="{{ route('operator.bookings.finish', $b->id) }}">
                            @csrf
                            <button
                                class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded shadow">
                                Tandai Selesai
                            </button>
                        </form>

                    {{-- Booking sudah selesai --}}
                    @elseif($b->status == 'finished')
                        <span class="px-3 py-1 inline-block bg-green-100 text-green-700 rounded shadow">
                            Selesai
                        </span>

                    {{-- Status lain (pending/cancelled) --}}
                    @else
                        <span class="text-gray-400">-</span>
                    @endif

                </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</x-app-layout>
