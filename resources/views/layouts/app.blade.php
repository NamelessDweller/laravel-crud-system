<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="delete-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
            <div class="bg-white rounded-lg shadow-lg max-w-sm w-full p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4" id="delete-modal-title">Confirm Deletion</h2>
                <p class="mb-4 text-gray-700" id="delete-modal-message">Are you sure you want to delete this item?</p>
                <div class="flex justify-end gap-2">
                    <button id="delete-modal-cancel" class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-100">Cancel</button>
                    <form id="delete-modal-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </body>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('delete-modal');
        const modalTitle = document.getElementById('delete-modal-title');
        const modalMessage = document.getElementById('delete-modal-message');
        const modalForm = document.getElementById('delete-modal-form');
        const modalCancel = document.getElementById('delete-modal-cancel');

        // Handle cancel button
        modalCancel.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        // Function to open modal
        window.confirmDelete = function(formAction, itemName = 'this item') {
            modalForm.action = formAction;
            modalMessage.textContent = `Are you sure you want to delete ${itemName}?`;
            modal.classList.remove('hidden');
        }
    });
    </script>
</html>
