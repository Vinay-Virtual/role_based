<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Delete User') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium text-red-600">Are you sure you want to delete this user?</p>
                    <div class="mt-4 space-y-2">
                        <p><span class="font-semibold">Name:</span> {{ $user->name }}</p>
                        <p><span class="font-semibold">Email:</span> {{ $user->email }}</p>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-white text-sm font-medium hover:bg-red-700">
                                Yes, Delete
                            </button>
                        </form>

                        <a href="{{ route('admin.users') }}" class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white text-sm font-medium hover:bg-gray-700">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
