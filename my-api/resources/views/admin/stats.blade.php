@extends('layout.admin')

@section('page_title', 'Global Analytics')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        @foreach([
            ['Platform Reach', $stats['total_users'], 'Total Registered Users', 'bg-blue-600'],
            ['Premium Tier', $stats['pro_users'], 'Active Pro Members', 'bg-green-500'],
            ['Inventory Size', $stats['total_items'], 'Items Being Tracked', 'bg-orange-400'],
            ['User Feedback', $stats['total_messages'], 'Total Support Inquiries', 'bg-purple-500']
        ] as $card)
        <div class="bg-white p-6 lg:p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ $card[0] }}</p>
            <h3 class="text-3xl lg:text-4xl font-black {{ $card[0] == 'Premium Tier' ? 'text-blue-600' : 'text-slate-900' }} tracking-tight">
                {{ number_format($card[1]) }}
            </h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">{{ $card[2] }}</p>
            <div class="mt-4 h-1 w-12 {{ $card[3] }} rounded-full"></div>
        </div>
        @endforeach
    </div>

    <div class="bg-white p-6 lg:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <div class="mb-6">
            <h3 class="text-xl font-black text-slate-800 tracking-tight">Growth Analytics</h3>
            <p class="text-[10px] text-blue-600 font-black uppercase tracking-widest mt-1">User Registrations (Last 7 Days)</p>
        </div>
        <div class="h-[300px] w-full">
            <canvas id="growthChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
        <div class="bg-white p-6 lg:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <h3 class="text-lg font-black text-slate-800 mb-6">User Segmentation</h3>
            <div class="h-[250px] relative">
                <canvas id="userTypeChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 lg:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <h3 class="text-lg font-black text-slate-800 mb-6">Platform Distribution</h3>
            <div class="h-[250px]">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 p-8 lg:p-12 rounded-[2.5rem] text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h4 class="text-xl lg:text-2xl font-black mb-2 tracking-tight">Conversion Rate: {{ round(($stats['pro_users'] / max($stats['total_users'], 1)) * 100, 1) }}%</h4>
                <p class="text-slate-400 text-sm max-w-sm">Pro users contribute to the platform's premium growth.</p>
            </div>
            <a href="{{ route('admin.users') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-600/20">
                Manage User Growth
            </a>
        </div>
        <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const gGradient = growthCtx.createLinearGradient(0, 0, 0, 300);
        gGradient.addColorStop(0, 'rgba(37, 99, 235, 0.1)');
        gGradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($days) !!},
                datasets: [{
                    data: {!! json_encode($userCounts) !!},
                    borderColor: '#2563eb',
                    borderWidth: 3,
                    backgroundColor: gGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#2563eb'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

    
        new Chart(document.getElementById('userTypeChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pro', 'Free'],
                datasets: [{
                    data: [{{ $stats['pro_users'] }}, {{ $stats['total_users'] - $stats['pro_users'] }}],
                    backgroundColor: ['#2563eb', '#f1f5f9'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '75%', plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('activityChart'), {
            type: 'bar',
            data: {
                labels: ['Items', 'Tickets'],
                datasets: [{
                    data: [{{ $stats['total_items'] }}, {{ $stats['total_messages'] }}],
                    backgroundColor: ['#f97316', '#a855f7'],
                    borderRadius: 10,
                    barThickness: 45
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
    });
</script>
@endsection