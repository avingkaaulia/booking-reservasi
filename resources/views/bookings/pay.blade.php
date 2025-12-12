<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Bayar Reservasi</h2>
    </x-slot>

    <div class="max-w-md mx-auto p-6 bg-white shadow rounded">
        <h3 class="text-lg font-bold mb-3">Layanan: {{ $booking->service->name }}</h3>
        <p class="mb-3">Tanggal: {{ $booking->date }} | Waktu: {{ $booking->time }}</p>
        <p class="mb-3 font-semibold">Harga: Rp {{ number_format($booking->service->price,0,',','.') }}</p>

        <form method="POST" action="{{ route('bookings.pay', $booking->id) }}">
            @csrf
            <label class="block mb-1">Jumlah Bayar</label>
            <input type="number" name="payment_amount" 
                   value="{{ $booking->service->price }}" 
                   required class="w-full border rounded p-2 mb-3">

            <button type="submit" 
           class="inline-block bg-yellow-500 hover:bg-yellow-500 text-white font-semibold px-4 py-2 rounded shadow">
    Bayar Sekarang
</button>

        </form>
    </div>
</x-app-layout>
