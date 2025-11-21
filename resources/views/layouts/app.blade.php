<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ERP System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-gray-900 text-white p-5">

        <h2 class="text-xl font-bold mb-6">ERP SYSTEM</h2>

        {{-- Role Badge --}}
        @if(auth()->check() && auth()->user()->hasRole('Super Admin'))
            <span class="mb-4 inline-block bg-green-600 text-white px-3 py-1 rounded text-xs">
                SUPER ADMIN
            </span>
        @endif

        <ul class="space-y-2 mt-4">

            <li>
                <a href="/dashboard" class="block p-2 hover:bg-gray-700 rounded">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/departments" class="block p-2 hover:bg-gray-700 rounded">
                    Departments
                </a>
            </li>

            <li>
                <a href="/designations" class="block p-2 hover:bg-gray-700 rounded">
                    Designations
                </a>
            </li>

            <li>
                <a href="/employees" class="block p-2 hover:bg-gray-700 rounded">
                    Employees
                </a>
            </li>

            {{-- Inventory should go to /products --}}
            <li>
                <a href="/products" class="block p-2 hover:bg-gray-700 rounded">
                    Inventory
                </a>
            </li>

            <li>
                <a href="/stock" class="block p-2 hover:bg-gray-700 rounded">
                    Stock
                </a>
            </li>

            <li>
                <a href="/sales" class="block p-2 hover:bg-gray-700 rounded">
                    Sales
                </a>
            </li>

            <li>
                <a href="/reports/sales" class="block p-2 hover:bg-gray-700 rounded">
                    Sales Reports
                </a>
            </li>

            <li>
                <a href="/orders" class="block p-2 hover:bg-gray-700 rounded">
                    Orders
                </a>
            </li>

        </ul>

        {{-- Logout Button --}}
        @if(auth()->check())
            <form method="POST" action="{{ route('logout') }}" class="mt-10">
                @csrf
                <button type="submit"
                        class="w-full px-5 py-2 rounded-full bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                    Logout
                </button>
            </form>
        @endif

    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">
        @yield('content')
    </div>

</div>

</body>
</html>
