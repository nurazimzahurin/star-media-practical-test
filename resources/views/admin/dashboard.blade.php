@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto p-4 space-y-8">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Consent Acceptance Last 7 Days</h2>
        <canvas id="consentChart" class="w-full h-64"></canvas>
    </div>

    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4">User Consents</h2>
        <table class="min-w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">#</th>
                    <th class="border px-4 py-2">GUID</th>
                    <th class="border px-4 py-2">Version</th>
                    <th class="border px-4 py-2">Accepted At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consents as $index => $consent)
                    <tr>
                        <td class="border px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border px-4 py-2">{{ $consent->guid }}</td>
                        <td class="border px-4 py-2">{{ $consent->version }}</td>
                        <td class="border px-4 py-2">{{ $consent->accepted_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('consentChart').getContext('2d');
const labels = {!! json_encode($graphData->pluck('date') ?? []) !!};
const counts = {!! json_encode($graphData->pluck('count') ?? []) !!};

const chartData = {
    labels: labels.length ? labels : ['No Data'],
    datasets: [{
        label: 'Accepted Consents',
        data: counts.length ? counts : [0],
        backgroundColor: 'rgba(37, 99, 235, 0.5)',
        borderColor: 'rgba(37, 99, 235, 1)',
        borderWidth: 1,
        fill: true,
        tension: 0.3
    }]
};

new Chart(ctx, {
    type: 'line',
    data: chartData,
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, precision: 0, stepSize: 1 }
        }
    }
});
</script>
@endsection
