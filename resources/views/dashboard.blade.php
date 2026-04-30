<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bem-vindo, {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Quick Actions --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="{{ route('jogo.escolher') }}" class="bg-gradient-to-br from-green-400 to-green-600 rounded-xl shadow-lg p-6 text-white hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="text-4xl mb-3">🎮</div>
                    <h3 class="text-lg font-bold">Jogar</h3>
                    <p class="text-green-100 text-sm mt-1">Escolha uma atividade e comece a aprender!</p>
                </a>

                @if(Auth::user()->isProfessor())
                    <a href="{{ route('alunos.index') }}" class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl shadow-lg p-6 text-white hover:shadow-xl transition transform hover:-translate-y-1">
                        <div class="text-4xl mb-3">👨‍🎓</div>
                        <h3 class="text-lg font-bold">Meus Alunos</h3>
                        <p class="text-blue-100 text-sm mt-1">Cadastre e gerencie seus alunos</p>
                    </a>

                    <a href="{{ route('professor.painel') }}" class="bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl shadow-lg p-6 text-white hover:shadow-xl transition transform hover:-translate-y-1">
                        <div class="text-4xl mb-3">📊</div>
                        <h3 class="text-lg font-bold">Painel do Professor</h3>
                        <p class="text-purple-100 text-sm mt-1">Acompanhe o progresso dos alunos</p>
                    </a>
                @endif
            </div>

            {{-- Professor: Overview of students --}}
            @if(Auth::user()->isProfessor() && isset($alunos) && $alunos->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Resumo dos Alunos</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach($alunos as $aluno)
                                <div class="border rounded-lg p-4">
                                    <p class="font-medium text-gray-800">{{ $aluno->nome }}</p>
                                    <p class="text-sm text-gray-500">{{ $aluno->nivelPsicogenese() }}</p>
                                    <p class="text-sm text-gray-400">{{ $aluno->respostas_count }} respostas</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- Available activities --}}
            @if(isset($atividades) && $atividades->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Atividades Disponíveis</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($atividades as $atividade)
                                <div class="border rounded-lg p-4 hover:bg-gray-50">
                                    <p class="font-medium text-gray-800">{{ $atividade->nome }}</p>
                                    <span class="inline-block mt-1 text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full">
                                        {{ str_replace('_', ' ', ucfirst($atividade->tipo)) }}
                                    </span>
                                    <p class="text-sm text-gray-500 mt-2">Nível {{ $atividade->nivel }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
