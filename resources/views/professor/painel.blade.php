<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Painel do Professor</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Summary cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Total de Alunos</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $alunos->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Total de Respostas</p>
                    <p class="text-3xl font-bold text-green-600">{{ $alunos->sum('respostas_count') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Atividades Disponíveis</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $atividades->count() }}</p>
                </div>
            </div>

            {{-- Students table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Progresso dos Alunos</h3>

                    @if($alunos->isEmpty())
                        <p class="text-gray-500 text-center py-4">Nenhum aluno cadastrado ainda.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aluno</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nível</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Respostas</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acertos</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Erros</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aproveitamento</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($alunos as $aluno)
                                    @php
                                        $total = $aluno->respostas_count;
                                        $percentual = $total > 0 ? round(($aluno->acertos_count / $total) * 100) : 0;
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $aluno->nome }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">{{ $aluno->nivelPsicogenese() }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center text-gray-500">{{ $total }}</td>
                                        <td class="px-6 py-4 text-center text-green-600 font-medium">{{ $aluno->acertos_count }}</td>
                                        <td class="px-6 py-4 text-center text-red-600 font-medium">{{ $aluno->erros_count }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center">
                                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                    <div class="h-2 rounded-full {{ $percentual >= 70 ? 'bg-green-500' : ($percentual >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                                         style="width: {{ $percentual }}%"></div>
                                                </div>
                                                <span class="text-sm">{{ $percentual }}%</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('professor.detalhe-aluno', $aluno) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">
                                                Ver detalhes
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
