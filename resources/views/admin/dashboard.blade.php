<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="mb-4 text-2xl font-bold">Selamat, Log in sebagai Admin</h1>
                    
                    <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-4">
                        <div class="p-4 bg-blue-100 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800">Total Users</h3>
                            <p class="text-2xl font-bold text-blue-600">{{ $totalUsers }}</p>
                        </div>
                        <div class="p-4 bg-green-100 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800">Admin</h3>
                            <p class="text-2xl font-bold text-green-600">{{ $totalAdmin }}</p>
                        </div>
                        <div class="p-4 bg-yellow-100 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-800">Guru</h3>
                            <p class="text-2xl font-bold text-yellow-600">{{ $totalGuru }}</p>
                        </div>
                        <div class="p-4 bg-purple-100 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800">Murid</h3>
                            <p class="text-2xl font-bold text-purple-600">{{ $totalMurid }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <a href="{{ route('admin.users') }}" 
                           class="px-4 py-2 font-bold text-black bg-blue-500 rounded hover:bg-blue-700">
                            Kelola Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>