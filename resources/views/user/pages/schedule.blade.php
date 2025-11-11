<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bus Schedule') }}
        </h2>
    </x-slot>
    
    <h2>Bus Schedule</h2>

    {{-- Dropdown menu for selecting a bus --}}
    <form action="{{ route('viewschedule.index') }}" method="get" class="mb-3">
        <label for="busSelect">Select Bus:</label>
        <select name="busSelect" id="busSelect" class="form-control">
            <option value="">All Buses</option>
            @foreach($buses as $bus)
                <option value="{{ $bus->id }}">{{ $bus->bus_number }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">View Schedule</button>
    </form>

    <div class="schedule-segments">
        @foreach($schedules as $bus)
            <div class="schedule-segment" onclick="viewSchedule({{ $bus->id }})">
                <h4>{{ $bus->bus_number }}</h4>
                <p>Driver Registration: {{ $bus->driverReg }}</p>
                <p>Time Registered: {{ $bus->timeReg }}</p>
                <p>Date Registered: {{ $bus->dateReg }}</p>
                <p>Schedule: {{ $bus->schedule }}</p>
                <p>Time Out: {{ $bus->timeOut }}</p>
            </div>
        @endforeach
    </div>
</div>

<style>
    /* Custom Styles for the Segments */
    .schedule-segments {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .schedule-segment {
        border: 1px solid #ddd;
        padding: 20px;
        cursor: pointer;
    }

    /* Add hover effect if desired */
    .schedule-segment:hover {
        background-color: #f2f2f2;
    }
</style>

<script>
    function viewSchedule(busId) {
        // Implement the logic to view the schedule for the selected bus
        console.log("View schedule for Bus ID: " + busId);
    }
</script>
    
   
</x-app-layout>