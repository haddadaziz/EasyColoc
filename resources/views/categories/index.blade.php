<x-app-layout>
    <div class="max-w-2xl mx-auto p-6 mt-10">
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Catégories de dépenses</h2>
                <a href="{{ route('expenses.create') }}" class="text-sm text-indigo-600 hover:underline">
                    ← Retour au formulaire
                </a>
            </div>

            <form action="{{ route('categories.store') }}" method="POST" class="flex gap-3 mb-10">
                @csrf
                <div class="flex-1">
                    <input type="text" name="name" placeholder="Nom de la catégorie (ex: Alimentation)" 
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5" required>
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">
                    Ajouter
                </button>
            </form>

            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Mes catégories</h3>
                @forelse($categories as $category)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200 group">
                        <span class="font-medium text-gray-700">{{ $category->name }}</span>
                        
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ? Cela n\'effacera pas les dépenses liées.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="text-center py-6 bg-yellow-50 rounded-lg border border-yellow-100">
                        <p class="text-yellow-700 text-sm">Vous n'avez pas encore de catégories. Ajoutez-en une pour commencer !</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>