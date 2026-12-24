<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Doctor Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3>{{ __("Upcoming Appointments") }}</h3>
                    <!-- Kalender -->
                    <div id="calendar-container" class="mt-4">
                        <div id="calendar"></div>
                    </div>
                    <!-- Verstecktes Element zum Speichern der Daten -->
                    <div id="appointments-data" data-appointments="{{ json_encode($appointments) }}"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FullCalendar CSS & JS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales-all.min.js'></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            // Daten aus dem versteckten Element abrufen
            var appointmentsData = document.getElementById('appointments-data').getAttribute('data-appointments');
            var appointments = JSON.parse(appointmentsData);

            var events = appointments.map(function(appointment) {
                return {
                    title: 'Appt with ' + appointment.patient.name,
                    start: appointment.appointment_time,
                    allDay: true,
                };
            });

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'en',
                events: events
            });

            calendar.render();
        });
    </script>
</x-app-layout>