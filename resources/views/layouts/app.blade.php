<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    @vite('resources/css/app.css') {{-- atau link CSS lainnya --}}
</head>
<body>
    @yield('content')
</body>
</html>
                <p class="text-2xl font-bold">{{ $summary['posting'] ?? 0 }} <span class="text-yellow-500 text-sm ml-1">Open</span></p>
            </div>
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">Psikotest</h3>
                <p class="text-2xl font-bold">{{ $summary['psikotest'] ?? 0 }} <span class="text-yellow-500 text-sm ml-1">Open</span></p>
            </div>
            <div class="bg-white shadow p-4 rounded">
                <h3 class="font-semibold">Total</h3>
                <p class="text-2xl font-bold">{{ $summary['total'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Additional content can go here -->
    </main>