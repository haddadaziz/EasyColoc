<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow mt-10 border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Ajouter une dépense commune
        </h2>

        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf
            <div class="grid gap-6 mb-6">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Titre de la dépense</label>
                    <input type="text" name="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" placeholder="Ex: Courses Carrefour" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Montant (DH)</label>
                        <input type="number" step="0.01" name="amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" placeholder="0.00" required>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Catégorie</label>
                        <select name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required>
                            <option value="" disabled selected>Choisir...</option>
                            @foreach($colocation->categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('categories.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 block">+ Gérer les catégories</a>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Date de la facture</label>
                    <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required>
                </div>

                <div>
                    <label for="paid_by" class="block mb-2 text-sm font-medium text-gray-900">Qui a payé ?</label>
                    <select id="paid_by" name="paid_by" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required>
                        <option value="" disabled selected>Sélectionner le membre</option>
                        @foreach($colocation->users as $member)
                            <option value="{{ $member->id }}" {{ auth()->id() == $member->id ? 'selected' : '' }}>
                                {{ $member->name }} {{ auth()->id() == $member->id ? '(Moi)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" class="text-white bg-green-600 hover:bg-green-700 font-bold rounded-lg text-sm w-full px-5 py-3 text-center shadow-lg transition duration-200">
                Enregistrer la dépense
            </button>
        </form>
    </div>
</x-app-layout>