<?php
// resources/views/dashboard.blade.php
?>

@extends('layouts.app')

@section('content')
<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white min-h-screen border-r p-4">
        <div class="mb-6">
            <img src="{{ asset('images/logo_aoi.png') }}" alt="Logo" class="h-10">
            <h1 class="text-xl font-bold mt-2">E-Recruitment</h1>
        </div>
        <nav class="space-y-2">
            <a href="#" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                <i class="fas fa-home"></i><span>Home</span>
            </a>
            <div>
                <h2 class="font-semibold mt-4">Admin</h2>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Staff</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Operator</a>
            </div>
            <div>
                <h2 class="font-semibold mt-4">FPTK</h2>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Open</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Closed</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Hold</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">User</a>
            </div>
            <div>
                <h2 class="font-semibold mt-4">Posting</h2>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Loker</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Info</a>
            </div>
            <div>
                <h2 class="font-semibold mt-4">Psikotest</h2>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Test</a>
                <a href="#" class="block ml-4 text-gray-600 hover:text-blue-600">Hasil</a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 bg-gray-100">
        <div class="flex justify-between items-center mb-6">
            <input type="text" placeholder="Search" class="border p-2 rounded w-1/3">
            <div class="flex items-center space-x-4">
                <i class="fas fa-bell"></i>
                <div class="w-8 h-8 rounded-full border"></div>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">FPTK</h3>
                <p class="text-2xl font-bold">{{ $summary['fptk'] }} <span class="text-yellow-500 text-sm ml-1">Open</span></p>
            </div>
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">Posting</h3>
                <p class="text-2xl font-bold">{{ $summary['posting'] }} <span class="text-yellow-500 text-sm ml-1">Open</span></p>
            </div>
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">Operator</h3>
                <p class="text-2xl font-bold">{{ $summary['operator'] }} <span class="text-yellow-500 text-sm ml-1">Process</span></p>
            </div>
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">Staff</h3>
                <p class="text-2xl font-bold">{{ $summary['staff'] }} <span class="text-yellow-500 text-sm ml-1">Process</span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold mb-2">Data Proses Pelamar</h3>
                <canvas id="barChart"></canvas>
            </div>
            <div class="bg-purple-100 shadow p-4 rounded">
                <h3 class="font-semibold mb-2">Persentase Pelamar</h3>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    fetch("{{ route('chart.data') }}")
        .then(res => res.json())
        .then(data => {
            const ctxBar = document.getElementById('barChart').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: data.barChart.labels,
                    datasets: [
                        {
                            label: 'Data A',
                            backgroundColor: '#8B5CF6',
                            data: data.barChart.dataA
                        },
                        {
                            label: 'Data B',
                            backgroundColor: '#A78BFA',
                            data: data.barChart.dataB
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            const ctxPie = document.getElementById('pieChart').getContext('2d');
            new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: data.pieChart.labels,
                    datasets: [{
                        backgroundColor: ['#3B82F6', '#F59E0B', '#EF4444', '#8B5CF6', '#10B981'],
                        data: data.pieChart.data
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        });
</script>
@endsection
