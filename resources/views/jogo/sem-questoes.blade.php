<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $atividade->nome }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-center">
                    <div class="text-5xl mb-4">📝</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sem questões disponíveis</h3>
                    <p class="text-gray-500 mb-6">Esta atividade ainda não possui questões cadastradas.</p>
                    <a href="{{ route('jogo.escolher') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                        Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
