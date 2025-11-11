<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Driver Report') }}
        </h2>
    </x-slot>
@section('title', 'Report Page')

@section('content')


        <button class="back-button" onclick="history.back()">Back
        </button> 
    <div class="right">
<div class="report2">
    <div class="exclamation2">!</div>
</div>
<form id="reportForm" action="{{ route('submitReport') }}" method="POST" style="display: none;">
    @csrf
    <!-- Add any additional fields you need -->
    <input type="hidden" name="report" value="Reported">
    <input type="hidden" name="driver" value="Ali">
</form>
<button id="reportbutton" class="reportbutton" onclick="submitReportForm()">Report</button>
</div>

<script>
    function submitReportForm() {
        document.getElementById('reportForm').submit();
        showReport();
    }
    </script>
        
<div id="reportSuccess" class="report-success" style="display: none;">
    Report Successfully!
</div>

<script>
    function showReport() {
        var reportSuccess = document.getElementById('reportSuccess');
        reportSuccess.style.display = 'block';
        setTimeout(function() {
            reportSuccess.style.display = 'none';
        }, 3000);
    }
    </script>
    </x-app-layout>