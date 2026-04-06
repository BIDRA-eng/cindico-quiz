<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Classement Top 10 🏆
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-100">
                            <th class="py-4 px-2 text-indigo-600 uppercase text-sm font-black">Rang</th>
                            <th class="py-4 px-2 text-gray-600 uppercase text-sm font-black">Joueur</th>
                            <th class="py-4 px-2 text-right text-gray-600 uppercase text-sm font-black">Score Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topPlayers as $index => $player)
                            <tr class="border-b border-gray-50 hover:bg-indigo-50 transition">
                                <td class="py-4 px-2 font-black text-xl">
                                    @if($index == 0) 🥇 
                                    @elseif($index == 1) 🥈 
                                    @elseif($index == 2) 🥉 
                                    @else #{{ $index + 1 }} 
                                    @endif
                                </td>
                                <td class="py-4 px-2 font-bold text-gray-700">
                                    {{ $player->name }}
                                    @if($player->email === 'aymane@gmail.com')
                                        <span class="ml-2 bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded">Admin</span>
                                    @endif
                                </td>
                                <td class="py-4 px-2 text-right font-black text-indigo-600 text-lg">
                                    {{ $player->scores_sum_score ?? 0 }} pts
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($topPlayers->isEmpty())
                    <p class="text-center py-10 text-gray-500 font-bold italic">Aucun score enregistré pour le moment.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>