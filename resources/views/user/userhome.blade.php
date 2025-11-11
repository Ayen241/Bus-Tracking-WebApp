<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>
    

    <title>HomePage</title>
<div class="container">
    <div class="row">
        <!-- User details and image at the top -->
        {{-- <div class="col-md-3">
            <div class="user-details">
                @auth
                    <a href="{{ route('profile.Profile') }}">
                        <img src="data:image/png;base64,{{ Auth::user()->Picture }}" alt="User Image" class="img-fluid" style="max-width: 100px; max-height: 100px;">
                    </a>
                    <p><strong>Username:</strong> {{ Auth::user()->username }}</p> 
                    <p><strong>MatricNo:</strong> {{ Auth::user()->Matric_No }}</p>
                @endauth
            </div>
        </div> --}}

        <!-- 4 pictures in the middle with names -->
        <div class="pictures mt-4">
            <div class="picture">
                <a href="{{ route('user.pages.schedule') }}">
                    <img src="{{ asset('https://www.utep.edu/extendeduniversity/utepconnect/blog/january-2018/schedule-1.jpg') }}" alt="UTM Bus Image" class="utmbus-image">
                    <li> Bus Schedule</li>
                </a>
            </div>
            <div class="picture">
                <a href="{{ route('user.pages.map') }}">
                    <img src="{{ asset('https://media.kasperskycontenthub.com/wp-content/uploads/sites/103/2021/03/09182846/location-tracking-gps.jpg') }}" alt="UTM Bus Image" class="utmbus-image">
                    <li> Track Bus</li>
                </a>
            </div>
            <div class="picture">
                <a href="{{ route('user.pages.feedback') }}">
                    <img src="{{ asset('https://contenthub-static.grammarly.com/blog/wp-content/uploads/2022/12/Written_feedback_December_blog_header-760x391.png') }}" alt="UTM Bus Image" class="utmbus-image">
                    <li> Feedback</li>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Additional Styles for Home Page */

    body {
        background-color: #f8f9fa; /* Light gray background */
    }

    .container {
        margin-top: 20px;
    }

    .dynamic-picture {
        margin-bottom: 20px;
    }

    .pictures {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
    }

    .user-details {
            text-align: center;
            margin-top: 20px;
        }
        
    .picture {
        text-align: center;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 10px;
        transition: transform 0.3s ease-in-out;
    }

    .picture:hover {
        transform: scale(1.05);
    }

    .user-details {
        text-align: center;
        margin-top: 20px;
    }

    .user-details img {
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .picture a li {
        margin-top: 5px;
    }

    body {
        font-family: 'Arial', sans-serif;
    }

    body {
        margin-bottom: 40px;
    }
</style>

<script>
    // JavaScript for Home Page

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="notibar">
                <div class="noti">
                    {{ __("You're logged in as User!") }}
                </div>
            </div>
        </div>
    </div>


    
</x-app-layout>
