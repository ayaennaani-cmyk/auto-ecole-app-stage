<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-900">Mon Planning & Suivi</h1>
                <p class="text-slate-500 text-sm mt-1">Calendrier moderne de vos séances</p>
            </div>
        </div>
    </x-slot>

    <div class="mb-10 flex justify-between items-center">
        <div>
            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Calendrier des cours</h2>
            <p class="text-slate-500 mt-2">Suivez vos réservations en temps réel</p>
        </div>

    
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">

                <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Date</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Formation</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Moniteur</th>
                        <th class="px-8 py-5 text-left text-xs font-black text-slate-500 uppercase tracking-widest">Statut</th>
                        <th class="px-8 py-5 text-right text-xs font-black text-slate-500 uppercase tracking-widest">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-50">

                    @forelse($reservations ?? [] as $reservation)

                    <tr class="group hover:bg-slate-50/70 transition">

                        <!-- DATE -->
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">

                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex flex-col items-center justify-center shadow-sm group-hover:scale-105 transition">
                                    <span class="text-xs font-bold text-slate-500 uppercase">
                                        {{ \Carbon\Carbon::parse(optional($reservation->seance)->date)->translatedFormat('M') }}
                                    </span>
                                    <span class="text-lg font-black text-slate-800 leading-none">
                                        {{ \Carbon\Carbon::parse(optional($reservation->seance)->date)->format('d') }}
                                    </span>
                                </div>

                                <div>
                                    <div class="font-bold text-slate-800">
                                        {{ \Carbon\Carbon::parse(optional($reservation->seance)->heure_debut)->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse(optional($reservation->seance)->heure_fin)->format('H:i') }}
                                    </div>
                                    <div class="text-sm text-slate-400">
                                        {{ \Carbon\Carbon::parse(optional($reservation->seance)->date)->translatedFormat('l') }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <!-- FORMATION -->
                        <td class="px-8 py-6">
                            <span class="px-4 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                {{ optional(optional($reservation->seance)->formation)->nom ?? 'N/A' }}
                            </span>
                        </td>

                        <!-- MONITEUR -->
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold">
                                    {{ substr(optional(optional(optional($reservation->seance)->moniteur)->user)->name ?? '?', 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-slate-600">
                                    {{ optional(optional(optional($reservation->seance)->moniteur)->user)->name ?? 'N/A' }}
                                </span>
                            </div>
                        </td>

                        <!-- STATUS -->
                        <td class="px-8 py-6">

                            @if($reservation->statut === 'en_attente')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-700">
                                    ⏳ En attente
                                </span>

                            @elseif($reservation->statut === 'confirmee')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">
                                    ✅ Confirmée
                                </span>

                            @else
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700">
                                    ❌ Annulée
                                </span>
                            @endif

                        </td>

                        <!-- ACTION -->
                        <td class="px-8 py-6 text-right">

                            @if($reservation->statut === 'en_attente')
                            <form action="{{ route('candidat.reservations.destroy', $reservation) }}" method="POST"
                                  onsubmit="return confirm('Annuler cette réservation ?');">

                                @csrf @method('DELETE')

                                <button class="p-2 rounded-xl bg-slate-100 hover:bg-red-100 text-slate-500 hover:text-red-600 transition">
                                    🗑
                                </button>
                            </form>

                            @else
                                <span class="text-xs text-slate-400">Historique</span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="text-slate-400">
                                <div class="text-6xl mb-3">📅</div>
                                <h3 class="text-xl font-bold text-slate-700">Aucune réservation</h3>
                                <p class="mt-2">Commencez par réserver votre premier cours</p>

                                <a href="{{ route('candidat.reservations.create') }}"
                                   class="mt-5 inline-block px-6 py-2 bg-slate-900 text-white rounded-xl hover:bg-slate-800">
                                    Réserver maintenant
                                </a>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>