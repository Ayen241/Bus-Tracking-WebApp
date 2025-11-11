<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Driver Feedback') }}
        </h2>
    </x-slot>

@section('title', 'feedback Page')

@section('content')
            <button class="back-button" onclick="history.back()">Back
        </button>
   
    <div class="right">
<div class="box1">
    @php
        $feedback1 = DB::table('driverfeedback')->find(1); // Assuming ID 1
    @endphp

    <p>Name: {{ $feedback1->studname }}</p>
    <p>Feedback: {{ $feedback1->feedback }}</p>
</div>

<div class="box2">
    @php
        $feedback2 = DB::table('driverfeedback')->find(2); // Assuming ID 2
    @endphp

    <p>Name: {{ $feedback2->studname }}</p>
    <p>Feedback: {{ $feedback2->feedback }}</p>
</div>
</div>
</div>

<!-- Remaining content -->
@endsection
</x-app-layout>