<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-xl">
                <h2 class="text-2xl font-black mb-6 uppercase">Nouveau Utilisateur</h2>
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nom Complet</label>
                        <input type="text" name="name" class="w-full border-gray-200 rounded-xl" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Email</label>
                        <input type="email" name="email" class="w-full border-gray-200 rounded-xl" required>
                    </div>
                    <div class="mb-6">
                        <label class="block font-bold mb-2">Mot de passe</label>
                        <input type="password" name="password" class="w-full border-gray-200 rounded-xl" required>
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold">Enregistrer</button>
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-bold">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>