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

                    {{-- Sound button for Sons Iniciais --}}
                    @if($atividade->tipo === 'sons_iniciais')
                        @php
                            preg_match('/letra\s+([A-ZÀ-Ú])/iu', $questao->pergunta, $matches);
                            $letra = $matches[1] ?? '';
                        @endphp
                        <div class="text-center mb-4">
                            <button type="button" id="btn-som"
                                onclick="reproduzirSom('{{ $letra }}')"
                                class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-8 py-4 rounded-2xl text-xl font-bold hover:from-blue-600 hover:to-cyan-600 transition transform hover:scale-105 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.536 8.464a5 5 0 010 7.072M17.95 6.05a8 8 0 010 11.9M6.5 8.788V15.21a1 1 0 001.632.772l3.603-2.895a1 1 0 000-1.545L8.132 8.016A1 1 0 006.5 8.788z" />
                                </svg>
                                🔊 Ouvir o som da letra "{{ $letra }}"
                            </button>
                        </div>
                        <script>
                            function reproduzirSom(letra) {
                                const btn = document.getElementById('btn-som');
                                btn.classList.add('animate-pulse');

                                const utterance = new SpeechSynthesisUtterance(letra);
                                utterance.lang = 'pt-BR';
                                utterance.rate = 0.7;
                                utterance.pitch = 1.1;
                                utterance.volume = 1;

                                const voices = speechSynthesis.getVoices();
                                const ptVoice = voices.find(v => v.lang.startsWith('pt'));
                                if (ptVoice) {
                                    utterance.voice = ptVoice;
                                }

                                utterance.onend = () => btn.classList.remove('animate-pulse');
                                speechSynthesis.cancel();
                                speechSynthesis.speak(utterance);
                            }

                            if (speechSynthesis.onvoiceschanged !== undefined) {
                                speechSynthesis.onvoiceschanged = () => {};
                            }
                            speechSynthesis.getVoices();
                        </script>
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
