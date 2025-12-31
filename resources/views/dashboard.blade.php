<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            User Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Appointments -->
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">My Appointments</h3>
                <p class="text-gray-600 mt-2">View & manage your appointments</p>
                <a href="{{ route('my.appointments') }}" class="text-blue-600 mt-3 inline-block">
                    View
                </a>
            </div>

            <!-- Book Appointment -->
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">Book Appointment</h3>
                <p class="text-gray-600 mt-2">Book a new appointment</p>
                <a href="{{ route('appointment.form') }}" class="text-blue-600 mt-3 inline-block">
                    Book
                </a>
            </div>

            <!-- Profile -->
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">My Profile</h3>
                <p class="text-gray-600 mt-2">Edit your profile</p>
                <a href="{{ route('profile.edit') }}" class="text-blue-600 mt-3 inline-block">
                    Edit
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
