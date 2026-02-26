<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Ajouter une dépense commune</h2>

        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf
            <div class="grid gap-6 mb-6">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Titre de la dépense</label>
                    <input type="text" name="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" placeholder="Ex: Courses Carrefour" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Montant (DH)</label>
                        <input type="number" step="0.01" name="amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Catégorie</label>
                        <select name="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                            <option value="Alimentation">Alimentation</option>
                            <option value="Loyer">Loyer</option>
                            <option value="Factures">Factures (Eau/Elec)</option>
                            <option value="Internet">Internet</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Date</label>
                    <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                </div>
                <select name="paid_by" required>
                    @foreach($colocation->users as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm w-full px-5 py-2.5 text-center">
                Enregistrer la dépense
            </button>
        </form>
    </div>
</x-app-layout>