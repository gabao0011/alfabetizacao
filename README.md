# ABC Alfabetização

Sistema interativo de alfabetização para crianças, desenvolvido com Laravel, Livewire e Tailwind CSS.

## Funcionalidades

### Login/Cadastro
- **Professor**: Cadastra alunos, acompanha progresso, gerencia atividades
- **Responsável**: Acompanha o progresso do aluno
- **Aluno**: Acessa os jogos e atividades

### Atividades Disponíveis
- **Associação Imagem + Palavra**: A criança vê um emoji/imagem e escolhe a palavra correta
- **Sons Iniciais**: Identifica palavras que começam com determinada letra
- **Montar Palavras**: Escolhe a grafia correta de uma palavra

### Painel do Professor
- Visão geral de todos os alunos
- Progresso individual com acertos, erros e percentual
- Histórico completo de respostas por atividade

### Tela de Resultado
- Acertos e erros
- Percentual de aproveitamento
- Nível de evolução (Iniciante / Intermediário / Avançado)

## Tecnologias

- **Backend**: Laravel 10
- **Frontend**: Blade + Tailwind CSS
- **Componentes dinâmicos**: Livewire
- **Banco de dados**: SQLite (desenvolvimento) / MySQL (produção)

## Instalação

```bash
# Clonar repositório
git clone https://github.com/gabao0011/alfabetizacao.git
cd alfabetizacao

# Instalar dependências
composer install
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Configurar banco (SQLite)
touch database/database.sqlite
# Editar .env: DB_CONNECTION=sqlite

# Executar migrations e seed
php artisan migrate --seed

# Build dos assets
npm run build

# Iniciar servidor
php artisan serve
```

## Credenciais de Teste

| Usuário | Email | Senha | Role |
|---------|-------|-------|------|
| Professor Demo | professor@teste.com | password | professor |
| Responsável Demo | responsavel@teste.com | password | responsavel |

## Estrutura do Banco

- **users**: Usuários do sistema (professor, responsável, aluno)
- **alunos**: Perfis dos alunos vinculados a um professor
- **atividades**: Atividades/jogos disponíveis
- **questoes**: Questões dentro de cada atividade
- **respostas**: Respostas dos alunos (histórico)
