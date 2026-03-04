<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex flex-col md:flex-row gap-6 items-center justify-between bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-indigo-100 rounded-lg text-indigo-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Ma Réputation</p>
                        <p class="text-2xl font-black {{ auth()->user()->reputation_score >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ auth()->user()->reputation_score }} Points
                        </p>
                    </div>
                </div>

                <div class="w-full md:w-auto">
                    @if($colocation)
                        @php 
                            $role = $colocation->users()->where('user_id', auth()->id())->first()->pivot->role;
                        @endphp

                        @if($role === 'owner')
                            <form action="{{ route('colocation.cancel') }}" method="POST" onsubmit="return confirm('Annuler la coloc ? Vous récupérerez toutes les dettes impayées.')">
                                @csrf
                                <button class="w-full md:w-auto bg-red-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-red-700 transition shadow-md">
                                    Annuler la Colocation
                                </button>
                            </form>
                        @else
                            <form action="{{ route('colocation.leave') }}" method="POST" onsubmit="return confirm('Quitter la coloc ? Un malus de -1 sera appliqué si vous avez des dettes.')">
                                @csrf
                                <button class="w-full md:w-auto bg-orange-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-orange-600 transition shadow-md">
                                    Quitter la Colocation
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            {{-- 1. Cartes de résumé --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Je dois au total</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($totalDu, 2) }} DH</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">On me doit au total</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($totalRecevoir, 2) }} DH</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-indigo-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Balance globale</p>
                    <p class="text-2xl font-bold {{ ($totalRecevoir - $totalDu) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($totalRecevoir - $totalDu, 2) }} DH
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- 2. Liste : Ce que je dois --}}
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Détails de mes dettes</h3>
                    <div class="space-y-3">
                        @forelse($mesDettes as $dette)
                            <div class="flex justify-between items-center p-4 bg-red-50 rounded-lg">
                                <div>
                                    <span class="text-xs font-bold text-red-400 uppercase tracking-widest">{{ $dette->expense->category->name ?? 'Dépense' }}</span>
                                    <p class="font-bold text-gray-900">{{ $dette->expense->title }}</p>
                                    <p class="text-xs text-gray-500">Payé par {{ $dette->expense->user->name }}</p>
                                </div>
                                <span class="font-black text-red-700">{{ number_format($dette->amount_due, 2) }} DH</span>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-4 italic">Aucune dette, tu es un bon colocataire ! ✨</p>
                        @endforelse
                    </div>
                </div>

                {{-- 3. Liste : On me doit --}}
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Remboursements à recevoir</h3>
                    <div class="space-y-3">
                        @forelse($onMeDoit as $creance)
                            <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $creance->expense->title }}</p>
                                    <p class="text-xs text-gray-500">Dû par <span class="font-bold underline">{{ $creance->user->name }}</span></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-black text-green-700">{{ number_format($creance->amount_due, 2) }} DH</p>
                                    <form action="{{ route('settlements.pay', $creance) }}" method="POST">
                                        @csrf
                                        <button class="text-[10px] bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700 uppercase font-bold transition">
                                            Valider Reçu
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-4 italic">Personne ne te doit rien.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>