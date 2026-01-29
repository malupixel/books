# Yii2 + AngularJS — Books Library

Prosta aplikacja z listą książek: Yii2 (REST API) + AngularJS 1.8 + Bootstrap 5. API obsługuje dodawanie i listę książek, a frontend udostępnia tabelę oraz formularz dodawania.

## Wymagania
- Docker + docker compose

## Uruchomienie
```bash
docker compose up -d --build
```

Migracje:
```bash
docker compose exec backend-php php yii migrate
```

Opcjonalny seed (pierwsze 10 rekordów z publicznego JSON):
```bash
docker compose exec backend-php php yii seed/books
```

Aplikacja: http://localhost:8080

## API
Base URL: `http://localhost:8080/api`

- `GET /api/books` — lista książek (JSON array)
  - opcjonalnie: `page` (1-based), `perPage` (1..100)
- `POST /api/books` — dodaje książkę (multipart/form-data + upload okładki)
- (opcjonalnie) `GET /api/books/{id}` — szczegóły
- `GET /api/books/image/{name}` — zwraca obraz okładki (404 gdy brak)

Przykłady:
```bash
curl -s http://localhost:8080/api/books
```

```bash
curl -s "http://localhost:8080/api/books?page=1&perPage=10"
```

```bash
curl -X POST http://localhost:8080/api/books \
  -F "author=Homer" \
  -F "country=Greece" \
  -F "language=Greek" \
  -F "link=https://en.wikipedia.org/wiki/Odyssey" \
  -F "pages=300" \
  -F "title=The Odyssey" \
  -F "year=1997" \
  -F "image=@/path/to/odyssey.jpg"
```

Walidacja zwraca `422` oraz listę błędów w polu `errors`.

Zakres walidacji `year`: `-3000..2100` (dla książek z datami p.n.e.).

### Uploady obrazów
- Backend zapisuje okładki poza webrootem w `backend/storage/image`.
- W bazie przechowywana jest ścieżka `image/{nazwa}`.
- Obrazy są serwowane wyłącznie przez API: `GET /api/books/image/{nazwa}`.

## Frontend
Frontend jest serwowany przez nginx jako statyczne pliki i komunikuje się z backendem przez `/api` na tym samym origin.

## Struktura repo
```
/
  backend/         Yii2 app (REST API)
  frontend/        AngularJS app
  docker/          Dockerfile + nginx config
  docker-compose.yml
```

## Zmienne środowiskowe
Przykład w `.env.example` (używane przez backend):
- `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`
- `COOKIE_VALIDATION_KEY`
