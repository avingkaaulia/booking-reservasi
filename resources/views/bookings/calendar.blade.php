<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kalender Jadwal</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6">
        <div id="calendar"></div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Ambil data dari controller (JSON STRING → Object)
            const events = JSON.parse(`{!! $events !!}`);

            const calendar = new FullCalendar.Calendar(
                document.getElementById('calendar'),
                {
                    initialView: 'dayGridMonth',
                    events: events
                }
            );

            calendar.render();
        });
    </script>
</x-app-layout>
