<!-- resources/views/admin/pages/schedule/index.blade.php -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bus Schedule') }}
        </h2>
    </x-slot>

    <div class="container" style="margin-left:250px;">
        <h2>Bus Schedule</h2>

        <ul>
            @foreach($buses as $bus)
                <li>
                    {{ $bus->bus_number }} - {{ $bus->schedule }}
                    
                    <a href="{{ route('admin.pages.edit-schedule', $bus->id) }}">Edit Schedule</a>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
