<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Gestion de la Colocation</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">Membres actuels</h2>
                        <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            {{ $colocation->name }}
                        </span>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @foreach($colocation->users as $member)
                        <li class="p-6 flex items-center justify-between hover:bg-gray-50 transition duration-150">
                            <div class="flex items-center">
                                <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-900">{{ $member->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $member->email }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $member->pivot->role === 'owner' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ strtoupper($member->pivot->role) }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="space-y-6">
                @if(auth()->user()->colocations()->first()->pivot->role === 'owner')
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Inviter un colocataire</h3>
                    <p class="text-sm text-gray-500 mb-6">Entrez l'adresse email de la personne que vous souhaitez ajouter.</p>
                    
                    <form action="{{ route('colocation.invite') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Email de l'invité</label>
                            <input type="email" name="email" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition" 
                                placeholder="nom@exemple.com">
                        </div>
                        <button type="submit" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 font-bold rounded-lg text-sm px-5 py-3 shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                            Envoyer l'invitation
                        </button>
                    </form>
                </div>
                @else
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                    <p class="text-sm text-blue-800 font-medium italic">Seul l'Owner peut inviter de nouveaux membres.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>