<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ERP System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen flex flex-col justify-center items-center px-6">

    <h1 class="text-4xl font-bold mb-4 text-center">
        Enterprise Resource Planning System
    </h1>

    <p class="text-gray-600 text-lg mb-8 text-center max-w-xl">
        A smart ERP solution to manage employees, inventory, sales, invoices, reports, and payments in one integrated platform.
    </p>

    <div class="flex gap-4">
        @auth
            <a href="{{ route('dashboard') }}"
               class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">
                Go to Dashboard
            </a>
        @else
            <a href="{{ route('login') }}"
               class="bg-green-600 text-white px-6 py-2 rounded shadow hover:bg-green-700">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">
                Register
            </a>
        @endauth
    </div>

</div>

</body>
</html>
