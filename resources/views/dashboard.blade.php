@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-4 gap-6 mb-12">

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm uppercase text-gray-500">Employees</h2>
        <p class="text-2xl font-bold">{{ \App\Models\HR\Employee::count() }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm uppercase text-gray-500">Products</h2>
        <p class="text-2xl font-bold">{{ \App\Models\Inventory\Product::count() }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm uppercase text-gray-500">Customers</h2>
        <p class="text-2xl font-bold">{{ \App\Models\Sales\Customer::count() }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm uppercase text-gray-500">Total Sales</h2>
        <p class="text-2xl font-bold">
            ₹{{ \App\Models\Sales\Sale::sum('total') }}
        </p>
    </div>

</div>

<h2 class="text-xl font-bold mb-4">Sales Analytics</h2>

<div class="bg-white p-6 shadow rounded">
    <canvas id="salesChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Today', 'This Month', 'Total Revenue'],
            datasets: [{
                label: 'Revenue (₹)',
                data: [
                    {{ \App\Models\Sales\Sale::whereDate('created_at', today())->sum('total') }},
                    {{ \App\Models\Sales\Sale::whereMonth('created_at', now()->month)->sum('total') }},
                    {{ \App\Models\Sales\Sale::sum('total') }}
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
{{ auth()->user()->getRoleNames()->first() }}

@endsection
