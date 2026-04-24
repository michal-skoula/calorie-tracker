# Calorie Tracker — Technical Specification

## Stack
- **Backend:** Laravel, PostgreSQL
- **AI:** OpenRouter (configurable model)
- **Frontend:** Laravel Blade/Livewire (web), thin iOS client later
- **Auth:** Laravel Sanctum (token)

---

## Database Schema

**users**
- id, name, email, password, daily_calorie_goal, daily_protein_goal, created_at

**meals**
- id, user_id, description (nullable), image_path, calories, protein, carbs, fat, logged_at, created_at

**workouts**
- id, user_id, name, calories_burned, logged_at, created_at

**ai_analysis_log** (debug/audit)
- id, meal_id, model_used, prompt, raw_response, created_at

---

## API Endpoints

### Meals
- `POST   /api/meals`       — submit image (base64) + optional description
- `GET    /api/meals/{id}`  — single meal entry
- `GET    /api/days/{date}` — full day summary
- `DELETE /api/meals/{id}`  — remove entry

### Workouts
- `POST   /api/workouts`    — name, calories_burned, logged_at
- `DELETE /api/workouts/{id}`

### Day Summary
`GET /api/days/{date}` returns: meals[], workouts[], total calories eaten, total calories burned, net calories, protein/carbs/fat totals, remaining vs goal.

---

## Meal Analysis Flow

1. Client sends `POST /api/meals` with `image` (base64), optional `description`
2. Laravel job dispatches to OpenRouter with vision-capable model
3. Prompt instructs model to return strict JSON with fields: `calories`, `protein`, `carbs`, `fat`, `confidence` (high/medium/low), `notes`
4. Response validated, saved to `meals`, raw response logged to `ai_analysis_log`
5. Returns the created meal entry

---

## OpenRouter Integration

Uses `openai-php/client` with overridden base URI and API key:

`OpenAI::factory()->withApiKey(config('services.openrouter.api_key'))->withBaseUri('https://openrouter.ai/api/v1')->make()`

Bound in a service provider so it's injectable across jobs and controllers.

**config/services.php:** `openrouter.api_key` from `OPENROUTER_API_KEY`, `openrouter.model` from `OPENROUTER_MODEL`

---

## Web Frontend (Blade/Livewire)

**Default view:**
- Donut chart: remaining calories (grey) vs consumed (filled), net of workouts
- Workout bar: today's burned calories, tap to add
- Meals list
- FAB: add meal → camera/upload → optional description → submit

**Secondary views:**
- Single meal detail (macros, image, AI notes)
- History by day

---

## iOS Client (later)
- Hits the same REST API
- Sanctum token in Keychain
- Native camera → base64 → `POST /api/meals`

---

## Environment
- `OPENROUTER_API_KEY`
- `OPENROUTER_MODEL` (default: `google/gemini-flash-1.5`)
- `DAILY_CALORIE_DEFAULT` (default: 2000)
- `DAILY_PROTEIN_DEFAULT` (default: 150)

---

## Out of Scope (v1)
- Sodium / micronutrients
- Apple Health sync
- Barcode scanning
- Meal reference DB (v2 — built from `ai_analysis_log`)
