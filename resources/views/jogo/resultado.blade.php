<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Resultado</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
                <div class="p-8 text-center">
                    {{-- Big emoji based on performance --}}
                    <div class="text-7xl mb-4">
                        @if($percentual >= 80)
                            🌟
                        @elseif($percentual >= 50)
                            😊
                        @else
                            💪
                        @endif
                    </div>

                    <h3 class="text-3xl font-bold text-gray-800 mb-2">
                        @if($percentual >= 80)
                            Parabéns, {{ $aluno->nome }}!
                        @elseif($percentual >= 50)
                            Bom trabalho, {{ $aluno->nome }}!
                        @else
                            Continue tentando, {{ $aluno->nome }}!
                        @endif
                    </h3>

                    <p class="text-gray-500 mb-6">{{ $atividade->nome }}</p>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <div class="bg-green-50 rounded-xl p-6">
                            <p class="text-4xl font-bold text-green-600">{{ $acertos }}</p>
                            <p class="text-sm text-gray-500">Acertos</p>
                        </div>
                        <div class="bg-red-50 rounded-xl p-6">
                            <p class="text-4xl font-bold text-red-600">{{ $erros }}</p>
                            <p class="text-sm text-gray-500">Erros</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-6">
                            <p class="text-4xl font-bold text-blue-600">{{ $percentual }}%</p>
                            <p class="text-sm text-gray-500">Aproveitamento</p>
                        </div>
                    </div>

                    {{-- Level badge (Psicogênese) --}}
                    @php
                        $nivelCores = [
                            'Garatuja' => 'bg-gray-100 text-gray-800',
                            'Pré-silábico' => 'bg-orange-100 text-orange-800',
                            'Silábico' => 'bg-blue-100 text-blue-800',
                            'Silábico-alfabético' => 'bg-purple-100 text-purple-800',
                            'Alfabético' => 'bg-yellow-100 text-yellow-800',
                        ];
                    @endphp
                    <div class="inline-block mb-8 px-6 py-3 rounded-full text-lg font-bold {{ $nivelCores[$nivel] ?? 'bg-gray-100 text-gray-800' }}">
                        📝 {{ $nivel }}
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-center gap-4">
                        <a href="{{ route('jogo.escolher') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                            Jogar Novamente
                        </a>
                        <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                            Voltar ao Início
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
