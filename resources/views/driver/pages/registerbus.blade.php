
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Register Bus') }}
        </h2>
    </x-slot>



<button class="back-button" onclick="history.back()">Back
</button>
    <div class="right">
<div class="dropdown">
    <button id="dropdownButton" class="dropbtn" onclick="toggleDropdown()">Choose Your Bus</button>
    <div id="dropdownContent" class="dropdown-content">
        <a href="#" onclick="selectOption('D1')">Bus D1</a>
        <a href="#" onclick="selectOption('D2')">Bus D2</a>
        <a href="#" onclick="selectOption('E1')">Bus E1</a>
        <a href="#" onclick="selectOption('E2 ')">Bus E2</a>
        <a href="#" onclick="selectOption('F1')">Bus F1</a>
        <a href="#" onclick="selectOption('F2 ')">Bus F2</a>
    </div>  
</div>
<button id="saveButton" class="saveButton" onclick="saveToDatabase()">Register</button>
</div>

<script>
    function toggleDropdown() {
        var dropdownContent = document.getElementById('dropdownContent');
        dropdownContent.style.display = (dropdownContent.style.display === 'block') ? 'none' : 'block';
    }

    function selectOption(option) {
        var dropdownButton = document.getElementById('dropdownButton');
        dropdownButton.textContent = 'Bus Selected: ' + option;
        toggleDropdown(); 
    }

    function saveToDatabase() {
        var selectedOption = document.getElementById('dropdownButton').textContent.replace('Bus Selected: ', '');

        if (selectedOption.trim() === 'Choose Your Bus') {
            alert('Please select a bus to register.');
            return;
        }

        fetch('/save-to-database', {
            method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
            body: JSON.stringify({ busregister: selectedOption }),
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Data saved to the database:', data);
            alert('Data saved to the database successfully!');
        })
        .catch(error => {
            console.error('Error during fetch:', error.message);
            alert('Failed to save data to the database.');
        });
    }
</script>

</div>
</x-app-layout>