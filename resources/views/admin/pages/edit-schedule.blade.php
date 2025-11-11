<!-- resources/views/buses/edit-schedule.blade.php -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bus Schedule') }}
        </h2>
    </x-slot>
    <div class="container" style="margin-left:250px;">
        <h2>Edit Bus Schedule</h2>

        <form action="{{ route('bus.update-schedule', $bus->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="schedule">New Schedule</label>
                <input type="text" name="schedule" id="schedule" class="form-control" value="{{ $bus->schedule }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Schedule</button>
        </form>
    </div>
</x-app-layout>