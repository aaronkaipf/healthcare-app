<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Appointment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1>Book Appointment</h1>
                    <p>Booking an appointment with Dr. {{ $doctor->name }} on {{ $date }}</p>
                    <form action="{{ route('patient.store-appointment') }}" method="POST">
                        @csrf
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                        <input type="hidden" name="appointment_time" value="{{ $date }}">
                        <button type="submit" class="btn btn-primary">Confirm Appointment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
