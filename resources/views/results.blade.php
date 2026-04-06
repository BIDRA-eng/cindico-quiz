<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes Résultats Personnels 📈
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="p-4 text-sm font-bold text-gray-600">Quiz</th>
                                <th class="p-4 text-sm font-bold text-gray-600 text-center">Score</th>
                                <th class="p-4 text-sm font-bold text-gray-600 text-right">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $res)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4 font-bold text-gray-800">{{ $res->quiz->title }}</td>
                                    <td class="p-4 text-center">
                                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-black">
                                            {{ $res->score }} / {{ $res->total_questions }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right text-sm text-gray-500">
                                        {{ $res->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($results->isEmpty())
                    <div class="text-center py-10">
                        <p class="text-gray-500 mb-4 font-bold">Vous n'avez pas encore passé de quiz.</p>
                        <a href="/" class="text-indigo-600 underline font-black">Commencer maintenant !</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>