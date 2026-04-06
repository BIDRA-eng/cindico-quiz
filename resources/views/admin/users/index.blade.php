<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-xl text-gray-800 uppercase tracking-tighter">
                CINDICO - Gestion des Utilisateurs 👥
            </h2>
            <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg">
                + Ajouter un Utilisateur
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="p-5 text-xs font-black text-gray-400 uppercase tracking-wider">ID</th>
                            <th class="p-5 text-xs font-black text-gray-400 uppercase tracking-wider">Nom Complet</th>
                            <th class="p-5 text-xs font-black text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="p-5 text-xs font-black text-gray-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-indigo-50 transition-colors">
                            <td class="p-5 text-gray-400 font-bold">#{{ $user->id }}</td>
                            <td class="p-5 font-black text-gray-800">{{ $user->name }}</td>
                            <td class="p-5 text-gray-600 font-medium">{{ $user->email }}</td>
                            <td class="p-5 text-right flex justify-end gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-50 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition">
                                    Modifier
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-50 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition">
                                        Supprimer
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>