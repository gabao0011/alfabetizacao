<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Escolher Atividade</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @php
                $tipoInfo = [
                    'associacao' => ['emoji' => '🖼️', 'titulo' => 'Associação Imagem + Palavra', 'cor' => 'from-yellow-400 to-orange-500', 'desc' => 'Associe a imagem à palavra correta'],
                    'sons_iniciais' => ['emoji' => '🔤', 'titulo' => 'Sons Iniciais', 'cor' => 'from-blue-400 to-cyan-500', 'desc' => 'Identifique o som inicial da palavra'],
                    'montar_palavras' => ['emoji' => '🧩', 'titulo' => 'Montar Palavras', 'cor' => 'from-pink-400 to-purple-500', 'desc' => 'Monte a palavra correta'],
                ];
            @endphp

            @if($atividades->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 text-lg">Nenhuma atividade disponível no momento.</p>
                    <p class="text-gray-400 text-sm mt-2">O professor precisa criar atividades primeiro.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($tipoInfo as $tipo => $info)
                        @if(isset($atividades[$tipo]))
                            <div class="bg-gradient-to-br {{ $info['cor'] }} rounded-xl shadow-lg overflow-hidden">
                                <div class="p-6 text-white">
                                    <div class="text-5xl mb-4 text-center">{{ $info['emoji'] }}</div>
                                    <h3 class="text-xl font-bold text-center mb-2">{{ $info['titulo'] }}</h3>
                                    <p class="text-center text-white/80 text-sm mb-4">{{ $info['desc'] }}</p>

                                    <div class="space-y-2">
                                        @foreach($atividades[$tipo] as $atividade)
                                            <a href="{{ route('jogo.escolher-aluno', $atividade) }}"
                                               class="block bg-white/20 hover:bg-white/30 rounded-lg p-3 text-center transition">
                                                <span class="font-medium">{{ $atividade->nome }}</span>
                                                <span class="block text-xs text-white/70">Nível {{ $atividade->nivel }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
