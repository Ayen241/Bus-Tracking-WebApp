<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Feedback') }}
        </h2>
    </x-slot>
    <title>HomePage</title>
    <div class="container" >
        <div class="row">
            <!-- User details and image at the top -->
            <div class="col-md-3">
                <form method="post" action="{{ route('feedback.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="content">Your Feedback:</label>
                        <textarea name="content" id="content" class="form-control" style="background-color: #fff; height: 200px;" required></textarea>
                    </div>
                    <button  type="submit" class="btn btn-primary">Submit Feedback</button>
                </form>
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

        .user-details {
            text-align: center;
            margin-top: 20px;
        }

        .user-details img {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card {
            margin-top: 20px;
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
</x-app-layout>
