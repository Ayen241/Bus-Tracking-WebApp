<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="notibar">
                <div class="noti">
                    {{ __("You're logged in as Driver!") }}
                </div>
            </div>
        </div>
    </div>                
    <button class="back-button" onclick="goBack()">Back</button>
        <div class="right"> 
    <a href="{{ route('driver.pages.registerbus') }}"><button class="button register-button">Register</button></a>
    <a href="{{ route('driver.pages.report') }}" class="report">
        <div class="exclamation">!</div>
    </a>
    <a href="{{ route('driver.pages.feedback') }}">
        <div class="feedback">
            <i class="material-icons" style="font-size:200px">feedback</i>
        </div>
    </a>
    <button class="news-button"><a href="https://news.utm.my/">News & Update Info </button>
    </div>
</x-app-layout>
