<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-xl">
                <h2 class="text-2xl font-black mb-6 uppercase">Modifier Utilisateur</h2>
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-600">Nom Complet</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full border-gray-200 rounded-xl" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-600">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="w-full border-gray-200 rounded-xl" required>
                    </div>
                    <div class="mb-6">
                        <label class="block font-bold mb-2 text-gray-600">Nouveau Mot de passe (Laisser vide si inchangé)</label>
                        <input type="password" name="password" class="w-full border-gray-200 rounded-xl">
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold">Mettre à jour</button>
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-bold">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>