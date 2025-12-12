<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Buat Reservasi Baru
        </h2>
    </x-slot>

    @php
        $selected = request('service_id');
    @endphp

    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">

        <h2 class="text-2xl font-bold mb-4">Buat Reservasi</h2>

        <form method="POST" action="{{ route('bookings.store') }}">
            @csrf

            <label class="block mb-1">Layanan</label>
            <select name="service_id" 
                    required 
                    class="w-full border rounded p-2 mb-3">
                <option value="">Pilih Layanan...</option>

                @foreach($services as $s)
                    <option value="{{ $s->id }}" {{ $selected == $s->id ? 'selected' : '' }}>
                        {{ $s->name }} ({{ $s->type }}) - 
                        Rp {{ number_format($s->price,0,',','.') }}
                    </option>
                @endforeach
            </select>

            <label class="block mb-1">Tanggal</label>
            <input type="date" name="date" 
                   required 
                   class="w-full border rounded p-2 mb-3">

            <label class="block mb-1">Waktu</label>
            <input type="time" name="time" 
                   required 
                   class="w-full border rounded p-2 mb-3">

            <label class="block mb-1">Catatan</label>
            <textarea name="note" 
                      rows="3"
                      class="w-full border rounded p-2 mb-3"></textarea>

            <button type="submit" 
                    class="bg-indigo-600 text-white px-4 py-2 rounded">
                Simpan Reservasi
            </button>
        </form>

    </div>

</x-app-layout>
