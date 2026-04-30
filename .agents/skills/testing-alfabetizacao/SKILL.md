# Testing ABC Alfabetização

## Local Setup

```bash
cd /home/ubuntu/repos/alfabetizacao
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# Configure SQLite in .env: DB_CONNECTION=sqlite
sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan serve --host=0.0.0.0 --port=8000 &
```

## Test Credentials

- **Professor**: professor@teste.com / password
- Seeder creates 3 students (Maria Silva, João Santos, Ana Oliveira) and 4 activities

## Key Testing Flows

### 1. Psicogênese Level Display
- Login as professor → Dashboard shows student cards with level names (Garatuja, Pré-silábico, etc.)
- Levels map: 1→Garatuja, 2→Pré-silábico, 3→Silábico, 4→Silábico-alfabético, 5→Alfabético
- Check on: Dashboard (`/dashboard`), Teacher Panel (`/professor/painel`), Student list (`/alunos`), Student selection (`/jogo/{id}/aluno`)

### 2. Sound Button (Sons Iniciais)
- Navigate: Jogar → "Qual começa com..." → Select student → Game page
- Sound button should appear ONLY on `sons_iniciais` type activities
- Button text extracts letter from question via regex (e.g., "Qual palavra começa com a letra B?" → button says `Ouvir o som da letra "B"`)
- Uses Web Speech API (SpeechSynthesis) with pt-BR language
- Verify button is ABSENT on Associação and Montar Palavras games

### 3. Level Progression
- Play a full game with 80%+ correct answers → level increments
- Level capped at 5 (Alfabético)
- Result page shows new level name with colored badge
- Fresh seeded students start at level 1 (Garatuja)

### 4. Sons Iniciais Correct Answers
Questions are randomized, but correct answers are:
- "letra B?" → bola
- "letra M?" → mapa
- "letra C?" → casa
- "letra P?" → pato
- "letra F?" → fada

## Known Limitations

- **Web Speech API audio**: May not produce audible output on headless VMs without audio devices. Verify via browser console that `speechSynthesis.speak()` is called without JS errors.
- **Voices availability**: `speechSynthesis.getVoices()` may return empty array on some environments. The code handles this gracefully by falling back to default voice.
- **No CI pipeline**: This repo has no GitHub Actions configured. Testing is manual/local only.

## Devin Secrets Needed

None — the app runs fully locally with SQLite and seeded data.
