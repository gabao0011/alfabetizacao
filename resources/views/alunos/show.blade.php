<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $aluno->nome }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="bg-blue-50 rounded-lg p-4">
                            <p class="text-xl font-bold text-blue-600">{{ $aluno->nivelPsicogenese() }}</p>
                            <p class="text-sm text-gray-500">Nível Atual</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4">
                            <p class="text-3xl font-bold text-green-600">{{ $aluno->totalAcertos() }}</p>
                            <p class="text-sm text-gray-500">Acertos</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4">
                            <p class="text-3xl font-bold text-red-600">{{ $aluno->totalErros() }}</p>
                            <p class="text-sm text-gray-500">Erros</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($respostas->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Histórico de Respostas</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Atividade</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Questão</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resposta</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Resultado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($respostas as $resposta)
                                    <tr>
                                        <td class="px-4 py-3 text-sm">{{ $resposta->atividade->nome }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $resposta->questao->pergunta }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $resposta->resposta }}</td>
                                        <td class="px-4 py-3 text-sm text-center">
                                            @if($resposta->acertou)
                                                <span class="text-green-600 font-bold">Acertou</span>
                                            @else
                                                <span class="text-red-600 font-bold">Errou</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('alunos.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Voltar para lista</a>
            </div>
        </div>
    </div>
</x-app-layout>
