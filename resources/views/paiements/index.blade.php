<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-black text-slate-900">💳 Paiements Dashboard</h1>
                <p class="text-slate-500 text-sm mt-1">Gestion intelligente des paiements</p>
            </div>
        </div>
    </x-slot>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-black p-6 rounded-3xl shadow-xl">
            <p class="text-sm opacity-80">Total Paiements</p>
            <h2 class="text-3xl font-black mt-2">{{ $paiements->count() }}</h2>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-black p-6 rounded-3xl shadow-xl">
            <p class="text-sm opacity-80">Payés</p>
            <h2 class="text-3xl font-black mt-2">
                {{ $paiements->where('statut','paye')->count() }}
            </h2>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-pink-600 text-black p-6 rounded-3xl shadow-xl">
            <p class="text-sm opacity-80">Non payés</p>
            <h2 class="text-3xl font-black mt-2">
                {{ $paiements->where('statut','!=','paye')->count() }}
            </h2>
        </div>

    </div>

    <!-- ACTION BAR -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">

        <h2 class="text-2xl font-black text-slate-900">Liste des paiements</h2>

        <div class="flex gap-3">

            <a href="{{ route(auth()->user()->role->value . '.paiements.exportPdf') }}"
               target="_blank"
               class="px-5 py-2 bg-red-500 text-white rounded-2xl font-bold shadow hover:scale-105 transition">
                📄 PDF
            </a>

            <a href="{{ route(auth()->user()->role->value . '.paiements.create') }}"
               class="px-5 py-2 bg-emerald-500 text-white rounded-2xl font-bold shadow hover:scale-105 transition">
                ➕ Ajouter
            </a>

        </div>
    </div>

    <!-- FILTER -->
    <form class="mb-6 flex flex-wrap gap-3 items-center">

        <input type="date"
               name="date"
               value="{{ request('date') }}"
               class="px-4 py-2 rounded-2xl border border-slate-200 shadow-sm">

        <button class="px-5 py-2 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700">
            🔍 Filtrer
        </button>

        <a href="{{ url()->current() }}"
           class="px-5 py-2 bg-slate-400 text-white rounded-2xl font-bold hover:bg-slate-500">
            Reset
        </a>

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">

        <table class="min-w-full">

            <thead class="bg-slate-50">
                <tr>
                    <th class="p-4 text-left text-xs font-black text-slate-500">Candidat</th>
                    <th class="p-4 text-left text-xs font-black text-slate-500">Formation</th>
                    <th class="p-4 text-left text-xs font-black text-slate-500">Montant</th>
                    <th class="p-4 text-left text-xs font-black text-slate-500">Date</th>
                    <th class="p-4 text-left text-xs font-black text-slate-500">Statut</th>
                    <th class="p-4 text-right text-xs font-black text-slate-500">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($paiements as $paiement)

                <tr class="border-b hover:bg-slate-50 transition">

                    <!-- USER -->
                    <td class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white flex items-center justify-center font-bold">
                            {{ substr(optional(optional($paiement->candidat)->user)->name ?? '?', 0, 1) }}
                        </div>
                        <span class="font-medium text-slate-700">
                            {{ optional(optional($paiement->candidat)->user)->name ?? 'N/A' }}
                        </span>
                    </td>

                    <!-- FORMATION -->
                    <td class="p-4 text-slate-600">
                        {{ optional($paiement->formation)->nom ?? 'N/A' }}
                    </td>

                    <!-- AMOUNT -->
                    <td class="p-4 font-black text-slate-900">
                        {{ number_format($paiement->montant, 2) }} DH
                    </td>

                    <!-- DATE -->
                    <td class="p-4 text-slate-600 text-sm">
                        {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-4">

                        @if($paiement->statut === 'paye')
                            <span class="px-3 py-1 text-xs bg-emerald-100 text-emerald-700 rounded-full font-bold">
                                Payé
                            </span>

                        @elseif($paiement->statut === 'partiel')
                            <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full font-bold">
                                Partiel
                            </span>

                        @else
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full font-bold">
                                Non payé
                            </span>
                        @endif

                    </td>

                    <!-- ACTION -->
                    <td class="p-4 text-right">

                        <a href="{{ route(auth()->user()->role->value . '.paiements.edit', $paiement) }}"
                           class="text-blue-600 font-bold hover:underline mr-3">
                            ✏️
                        </a>

                        <form action="{{ route(auth()->user()->role->value . '.paiements.destroy', $paiement) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Supprimer ?');">

                            @csrf @method('DELETE')

                            <button class="text-red-500 font-bold hover:underline">
                                🗑️
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center py-16 text-slate-400">
                        <div class="text-5xl mb-2">💳</div>
                        Aucun paiement
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $paiements->withQueryString()->links() }}
    </div>

</x-app-layout>