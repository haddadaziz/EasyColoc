<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Historique des dépenses</h2>
            <a href="{{ route('expenses.create') }}" class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-lg text-sm px-5 py-2.5 shadow-md transition">
                + Ajouter une dépense
            </a>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm mb-6 border border-gray-100">
            <form action="{{ route('expenses.index') }}" method="GET" class="flex flex-wrap items-end gap-4">

                <div class="flex-1 min-w-[200px]">
                    <label class="block mb-2 text-xs font-semibold text-gray-500 uppercase">Catégorie</label>
                    <select name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block mb-2 text-xs font-semibold text-gray-500 uppercase">Payé par</label>
                    <select name="user_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
                        <option value="">Tous les membres</option>
                        @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ request('user_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-lg text-sm px-5 py-2.5">
                        Filtrer
                    </button>

                    @if(request()->has('category_id') || request()->has('user_id'))
                    <a href="{{ route('expenses.index') }}" class="text-gray-600 bg-gray-100 hover:bg-gray-200 font-medium rounded-lg text-sm px-5 py-2.5">
                        Réinitialiser
                        </button>
                        @endif
                </div>
            </form>
        </div>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg border border-gray-200">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Titre</th>
                        <th class="px-6 py-3">Payé par</th>
                        <th class="px-6 py-3">Montant total</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr class="bg-white border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $expense->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $expense->title }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ $expense->user->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-indigo-600 font-bold">{{ number_format($expense->amount, 2) }} DH</td>
                        <td class="px-6 py-4 text-right">
                            {{-- Seul celui qui a créé la dépense ou l'owner de la coloc peut supprimer --}}
                            @if($expense->user_id === auth()->id())
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Es-tu sûr de vouloir supprimer cette dépense ? Cela annulera toutes les dettes liées.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline flex items-center justify-end">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                            @else
                            <span class="text-gray-400 text-xs italic">Non autorisé</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                            Aucune dépense enregistrée pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>