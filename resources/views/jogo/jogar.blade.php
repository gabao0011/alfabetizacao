<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $atividade->nome }}
            </h2>
            <span class="text-sm text-gray-500">{{ $aluno->nome }} | Questão {{ $atual }} de {{ $total }}</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            {{-- Progress bar --}}
            <div class="w-full bg-gray-200 rounded-full h-3 mb-8">
                <div class="bg-indigo-600 h-3 rounded-full transition-all duration-500" style="width: {{ ($atual / $total) * 100 }}%"></div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
                <div class="p-8">
                    {{-- Image/emoji --}}
                    @if($questao->imagem)
                        <div class="text-center mb-6">
                            <span class="text-8xl">{{ $questao->imagem }}</span>
                        </div>
                    @endif

                    {{-- Question --}}
                    <h3 class="text-2xl font-bold text-center text-gray-800 mb-8">
                        {{ $questao->pergunta }}
                    </h3>

                    {{-- Options --}}
                    <form method="POST" action="{{ route('jogo.responder') }}">
                        @csrf
                        <input type="hidden" name="questao_id" value="{{ $questao->id }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($questao->opcoes as $opcao)
                                <button type="submit" name="resposta" value="{{ $opcao }}"
                                    class="p-6 text-lg font-medium border-2 border-gray-200 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    {{ $opcao }}
                                </button>
                            @endforeach
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
