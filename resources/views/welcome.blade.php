<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ABC Alfabetização</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex flex-col items-center justify-center">
            <div class="text-center text-white mb-12">
                <h1 class="text-6xl font-bold mb-4">ABC Alfabetização</h1>
                <p class="text-xl text-white/80">Aprender a ler e escrever de forma divertida!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 px-4 max-w-4xl">
                <div class="bg-white/20 backdrop-blur rounded-xl p-6 text-white text-center">
                    <div class="text-4xl mb-3">🖼️</div>
                    <h3 class="font-bold text-lg">Associação</h3>
                    <p class="text-sm text-white/70">Imagem + Palavra</p>
                </div>
                <div class="bg-white/20 backdrop-blur rounded-xl p-6 text-white text-center">
                    <div class="text-4xl mb-3">🔤</div>
                    <h3 class="font-bold text-lg">Sons Iniciais</h3>
                    <p class="text-sm text-white/70">Identifique a letra</p>
                </div>
                <div class="bg-white/20 backdrop-blur rounded-xl p-6 text-white text-center">
                    <div class="text-4xl mb-3">🧩</div>
                    <h3 class="font-bold text-lg">Montar Palavras</h3>
                    <p class="text-sm text-white/70">Escreva corretamente</p>
                </div>
            </div>

            <div class="flex gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                            Ir para o Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                            Entrar
                        </a>
                        <a href="{{ route('register') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-full font-bold hover:bg-white/10 transition">
                            Cadastrar
                        </a>
                    @endauth
                @endif
            </div>

            <div class="mt-12 text-white/50 text-sm">
                Sistema de Alfabetização Interativa
            </div>
        </div>
    </body>
</html>
