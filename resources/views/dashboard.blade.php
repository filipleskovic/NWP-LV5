<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col gap-4">
                    {{ __("You're logged in!") }}

                    <a href="{{ url('/tasks') }}" 
                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Go to Tasks
                    </a>

                    @if(Auth::user()->role === 'Professor')
                        <a href="{{ url('/professor/tasks') }}"
                           class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            My Tasks
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
