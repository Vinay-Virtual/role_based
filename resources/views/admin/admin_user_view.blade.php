<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View User') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <div>
                        <span class="font-semibold">Name:</span> {{ $user->name }}
                    </div>
                    <div>
                        <span class="font-semibold">Email:</span> {{ $user->email }}
                    </div>
                    <div>
                        <span class="font-semibold">Phone:</span> {{ $user->phone ?: 'N/A' }}
                    </div>
                    <div>
                        <span class="font-semibold">Address:</span> {{ $user->address ?: 'N/A' }}
                    </div>
                    <div>
                        <span class="font-semibold">Status:</span>
                        {{ $user->status == '1' ? 'Active' : 'Inactive' }}
                    </div>

                    <div class="pt-4">
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white text-sm font-medium hover:bg-gray-700">
                            Back to User List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
