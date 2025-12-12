<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Admin Dashboard
            </h2>

            {{-- Tombol Download PDF --}}
            <a href="{{ route('admin.report.bookings') }}"
               class="px-4 py-2 bg-red-600 text-white rounded shadow hover:bg-red-700">
                Download Laporan PDF
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="p-4 bg-white shadow rounded text-center">
                <div class="text-sm text-gray-500">Total Booking</div>
                <div class="text-2xl font-bold">{{ $total }}</div>
            </div>

            <div class="p-4 bg-yellow-100 shadow rounded text-center">
                <div class="text-sm text-gray-600">Pending</div>
                <div class="text-2xl font-bold">{{ $pending }}</div>
            </div>

            <div class="p-4 bg-green-100 shadow rounded text-center">
                <div class="text-sm text-gray-600">Confirmed</div>
                <div class="text-2xl font-bold">{{ $confirmed }}</div>
            </div>

        </div>

        <div class="bg-white shadow rounded">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">User</th>
                        <th class="px-4 py-2">Service</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Time</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Action</th>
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
                            @if($b->status == 'pending')

                                <form method="POST" action="{{ route('admin.bookings.confirm', $b->id) }}" class="inline-block">
                                    @csrf
                                    <button class="bg-green-600 text-white px-2 py-1 rounded">
                                        Confirm
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.bookings.cancel', $b->id) }}" class="inline-block">
                                    @csrf
                                    <button class="bg-red-600 text-white px-2 py-1 rounded">
                                        Cancel
                                    </button>
                                </form>

                            @else
                                <span class="text-gray-500">—</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</x-app-layout>
