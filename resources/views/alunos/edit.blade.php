<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Aluno</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('alunos.update', $aluno) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <x-input-label for="nome" value="Nome do Aluno" />
                            <x-text-input id="nome" name="nome" type="text" class="block mt-1 w-full" :value="old('nome', $aluno->nome)" required autofocus />
                            <x-input-error :messages="$errors->get('nome')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="idade" value="Idade" />
                            <x-text-input id="idade" name="idade" type="number" class="block mt-1 w-full" :value="old('idade', $aluno->idade)" min="1" max="99" />
                            <x-input-error :messages="$errors->get('idade')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('alunos.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Cancelar</a>
                            <x-primary-button>Atualizar</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
