<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalhes - {{ $aluno->nome }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Student info --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    <div>
                        <p class="text-sm text-gray-500">Nome</p>
                        <p class="text-lg font-bold text-gray-800">{{ $aluno->nome }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Idade</p>
                        <p class="text-lg font-bold text-gray-800">{{ $aluno->idade ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nível Atual</p>
                        <p class="text-lg font-bold text-indigo-600">{{ $aluno->nivelPsicogenese() }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Aproveitamento</p>
                        <p class="text-lg font-bold text-green-600">{{ $aluno->percentualAcertos() }}%</p>
                    </div>
                </div>
            </div>

            {{-- Per activity breakdown --}}
            @if($porAtividade->count() > 0)
                <div class="bg-white rounded-xl shadow p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Desempenho por Atividade</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($porAtividade as $item)
                            @php
                                $pct = $item['total'] > 0 ? round(($item['acertos'] / $item['total']) * 100) : 0;
                            @endphp
                            <div class="border rounded-lg p-4">
                                <p class="font-medium text-gray-800">{{ $item['atividade']->nome }}</p>
                                <div class="flex justify-between text-sm text-gray-500 mt-2">
                                    <span class="text-green-600">{{ $item['acertos'] }} acertos</span>
                                    <span class="text-red-600">{{ $item['erros'] }} erros</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div class="h-2 rounded-full {{ $pct >= 70 ? 'bg-green-500' : ($pct >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                                <p class="text-xs text-right text-gray-400 mt-1">{{ $pct }}%</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Response history --}}
            @if($respostas->count() > 0)
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Histórico Completo</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Atividade</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Questão</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resposta</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Resultado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($respostas as $resposta)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $resposta->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $resposta->atividade->nome }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $resposta->questao->pergunta }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $resposta->resposta }}</td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        @if($resposta->acertou)
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Acertou</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Errou</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('professor.painel') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Voltar ao painel</a>
            </div>
        </div>
    </div>
</x-app-layout>
