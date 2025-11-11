<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Feedback') }}
        </h2>
    </x-slot>
    <div class="content">

        <!-- Display feedbacks from the database -->
        @foreach($feedbacks as $feedback)
            <div class="feedback-box" onclick="showFeedback('{{ $feedback->id }}', '{{ $feedback->sender }}', '{{ $feedback->sent_on }}', '{{ $feedback->message }}')">
                <p>Feedback from {{ $feedback->sender }}</p>
                <span>Sent on: {{ $feedback->sent_on }}</span>
            </div>
        @endforeach

        <!-- Container for displaying the feedback details -->
        <div id="feedback-details-container" style="display: none;" onclick="closeFeedbackDetails()">
            <h2>Feedback Details</h2>
            <p><strong>Sender:</strong> <span id="feedback-sender"></span></p>
            <p><strong>Sent on:</strong> <span id="feedback-date"></span></p>
            <p><strong>Message:</strong></p>
            <p id="feedback-message"></p>

            <!-- Edit button and text box -->
            <button class="edit-button" onclick="toggleEditTextBox()">Edit</button>
            <textarea id="edit-text-box" style="display: none;"></textarea>
            <button class="save-button" onclick="saveEdit()">Save</button>

            <!-- Reply button and text box -->
            <button class="reply-button" onclick="toggleReplyTextBox()">Reply</button>
            <textarea id="reply-text-box" style="display: none;" placeholder="Type your reply here..."></textarea>
            <button class="send-button" onclick="sendReply()">Send</button>
        </div>

        <!-- Notification container -->
        <div id="notification" style="display: none;">Replied</div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>

    <script>
        function showFeedback(id, sender, date, message) {
            // Set the content of the feedback details container
            document.getElementById('feedback-sender').innerText = sender;
            document.getElementById('feedback-date').innerText = date;
            document.getElementById('feedback-message').innerText = message;

            // Store the feedback id for later use
            document.getElementById('feedback-details-container').dataset.feedbackId = id;

            // Toggle the display of the feedback details container
            var feedbackContainer = document.getElementById('feedback-details-container');
            feedbackContainer.style.display = feedbackContainer.style.display === 'none' ? 'block' : 'none';
        }

        function closeFeedbackDetails() {
            // Close the feedback details container when clicked outside
            document.getElementById('feedback-details-container').style.display = 'none';
        }

        function toggleEditTextBox() {
            var textBox = document.getElementById('edit-text-box');
            var feedbackMessage = document.getElementById('feedback-message');

            // Populate the edit text box with the current feedback message
            textBox.value = feedbackMessage.innerText;

            // Toggle the display of the edit text box
            textBox.style.display = textBox.style.display === 'none' ? 'block' : 'none';
            feedbackMessage.style.display = feedbackMessage.style.display === 'block' ? 'none' : 'block';
        }

        function saveEdit() {
            var editedMessage = document.getElementById('edit-text-box').value;
            var feedbackId = document.getElementById('feedback-details-container').dataset.feedbackId;

            // Update the displayed feedback message
            document.getElementById('feedback-message').innerText = editedMessage;

            // Save the edited feedback in the database (you'll need to implement this part using AJAX or a form submission)
            // Example: Send an AJAX request to update the feedback in the database
            // Note: This is a simplified example and might not work as is, you'll need to adapt it based on your backend.
            // You may want to use a JavaScript framework like Axios or jQuery for AJAX requests.

            // Replace this with your actual endpoint and method for updating feedback
            var updateFeedbackEndpoint = '/update-feedback/' + feedbackId;

            // Send an AJAX request to update the feedback
            fetch(updateFeedbackEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    // Add any other headers needed for your authentication or CSRF protection
                },
                body: JSON.stringify({ message: editedMessage }),
            })
            .then(response => {
                if (response.ok) {
                    // Successfully updated feedback
                    showNotification('Feedback Edited Successfully');
                } else {
                    // Handle error
                    console.error('Failed to update feedback');
                }
            })
            .catch(error => {
                // Handle network error
                console.error('Network error:', error);
            });

            // Hide the edit text box
            document.getElementById('edit-text-box').style.display = 'none';
        }

        function toggleReplyTextBox() {
            var textBox = document.getElementById('reply-text-box');
            textBox.style.display = textBox.style.display === 'none' ? 'block' : 'none';
        }

        function sendReply() {
            // Show the "Replied" notification
            var notification = document.getElementById('notification');
            notification.style.display = 'block';

            // Add the fade-in class to make the notification visible
            notification.classList.add('fade-in');

            // Hide the notification after 2 seconds
            setTimeout(function () {
                notification.classList.remove('fade-in');
                notification.style.display = 'none';
            }, 2000);
        }
    </script>
</x-app-layout>
