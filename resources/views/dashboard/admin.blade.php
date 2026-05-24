<x-app-layout>

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 p-6">

    <!-- HEADER -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                Console d'Administration
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Gestion complète de la plateforme auto-école
            </p>
        </div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

   

</div>
      
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <!-- Card 1 -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-xl transition">
            <p class="text-xs font-semibold text-slate-500 uppercase">Candidats</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">
                {{ $stats['total_candidats'] ?? 0 }}
            </h3>
            <div class="mt-4 text-xs text-slate-400">+12% ce mois</div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-xl transition">
            <p class="text-xs font-semibold text-slate-500 uppercase">Staff</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">
                {{ $stats['total_staff'] ?? 0 }}
            </h3>
            <div class="mt-4 text-xs text-slate-400">Stable</div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-xl transition">
            <p class="text-xs font-semibold text-slate-500 uppercase">Réservations</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">
                {{ $stats['total_reservations'] ?? 0 }}
            </h3>
            <div class="mt-4 text-xs text-slate-400">+8% ce mois</div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-xl transition">
            <p class="text-xs font-semibold text-slate-500 uppercase">Revenus</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ number_format($stats['revenus'] ?? 0, 0) }} DH
            </h3>
            <div class="mt-4 text-xs text-slate-400">+15% croissance</div>
        </div>

    </div>

    <!-- CHARTS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- REVENUE -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                Revenus des 6 derniers mois
            </h3>

            <div class="h-80">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- RESERVATIONS -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Réservations par Formation
            </h3>

            <div class="h-80 flex justify-center">
                <canvas id="reservationsChart"></canvas>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== REVENUE CHART =====
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');

    let gradient = ctxRevenue.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(59,130,246,0.4)');
    gradient.addColorStop(1, 'rgba(59,130,246,0)');

    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($labelsRevenus ?? []) !!},
            datasets: [{
                data: {!! json_encode($dataRevenus ?? []) !!},
                borderColor: '#3B82F6',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // ===== RESERVATIONS CHART =====
    const ctxRes = document.getElementById('reservationsChart').getContext('2d');

    new Chart(ctxRes, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($labelsFormations ?? []) !!},
            datasets: [{
                data: {!! json_encode($dataFormations ?? []) !!},
                backgroundColor: ['#3B82F6','#10B981','#F59E0B','#8B5CF6','#EC4899']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%'
        }
    });

});
</script>
@endpush

</x-app-layout>