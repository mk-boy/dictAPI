# API Справочника Организаций

REST API приложения для справочника Организаций, Зданий и Деятельности.

## 🔑 API Ключ для тестирования

**API ключ:** `your-static-api-key-here`

Этот ключ используется для доступа ко всем API endpoints. Используйте его в заголовке `X-API-Key` или как query параметр `api_key`.

**Важно:** В продакшене необходимо изменить API ключ на более безопасный!

### Изменение API ключа

Чтобы изменить API ключ, отредактируйте файл `config/app.php`:

```php
'api_key' => env('API_KEY', 'your-new-secure-api-key'),
```

Или задайте переменную окружения в `.env`:
```
API_KEY=your-new-secure-api-key
```

## Описание

API приложение для управления справочником организаций с возможностью:
- Поиска организаций по различным критериям
- Управления иерархией видов деятельности (до 3 уровней вложенности)
- Поиска организаций по геолокации (радиус или прямоугольная область)
- Получения информации о зданиях и организациях

## Функционал

### Организации
- Получение списка всех организаций
- Получение организации по ID
- Поиск организаций по названию
- Поиск организаций по зданию
- Поиск организаций по виду деятельности
- Поиск организаций по геолокации (радиус или прямоугольная область)
- Иерархический поиск организаций по виду деятельности

### Здания
- Получение списка всех зданий
- Получение здания по ID
- Получение всех организаций в здании

### Деятельность
- Иерархическая структура (до 3 уровней)
- Поддержка древовидной структуры
- Поиск всех организаций с дочерними видами деятельности

## Технологии

- **Framework**: Laravel 12
- **PHP**: 8.2+
- **База данных**: PostgreSQL 16
- **Документация**: Swagger UI
- **Контейнеризация**: Docker

## Установка и запуск (Docker)

### Требования
- Docker
- Docker Compose

### База данных

Приложение использует PostgreSQL 16. При запуске через Docker Compose база данных автоматически создается и настраивается.

**Хранение данных:** Данные PostgreSQL сохраняются в Docker volume `postgres_data`, который будет создан автоматически при первом запуске.

**Для очистки данных:**
```bash
docker-compose down -v
```

**Для подключения к базе данных извне:**
```bash
docker exec -it dictapi_postgres psql -U dictapi -d dictapi
```

### Установка и запуск

1. Клонируйте репозиторий:
```bash
git clone <repository-url>
cd dictAPI
```

2. Соберите и запустите Docker контейнеры:
```bash
docker-compose up -d --build
```

3. Приложение будет доступно по адресу: `http://localhost:8000`

4. API документация (Swagger UI): `http://localhost:8000/api/documentation`

### API Ключ для тестирования

**API ключ по умолчанию:** `your-static-api-key-here`

Этот ключ используется для доступа ко всем API endpoints.

### Аутентификация

Все API запросы требуют API ключ. Используйте заголовок:
```
X-API-Key: your-static-api-key-here
```

Или передайте как query параметр:
```
?api_key=your-static-api-key-here
```

**Важно:** В продакшене необходимо изменить API ключ на более безопасный!

## Установка без Docker

### Требования
- PHP 8.2+
- Composer
- PostgreSQL 16+
- PHP расширение pdo_pgsql

### Шаги установки

1. Установите зависимости:
```bash
composer install
```

2. Настройте окружение:
```bash
cp .env.example .env
php artisan key:generate
```

3. Настройте подключение к PostgreSQL в файле `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dictapi
DB_USERNAME=dictapi
DB_PASSWORD=your_password
```

4. Создайте базу данных:
```bash
createdb dictapi
```

5. Запустите миграции и seeders:
```bash
php artisan migrate
php artisan db:seed
```

6. Сгенерируйте Swagger документацию:
```bash
php artisan l5-swagger:generate
```

7. Запустите сервер разработки:
```bash
php artisan serve
```

Приложение будет доступно по адресу: `http://localhost:8000`

## API Endpoints

### Organizations
- `GET /api/organizations` - Получить все организации с фильтрами
  - `?name={query}` - Поиск по названию
  - `?activity_id={id}` - Фильтр по виду деятельности (с иерархией)
  - `?building_id={id}` - Фильтр по зданию
  - `?latitude={lat}&longitude={lon}&radius={meters}` - Поиск по радиусу
  - `?lat1={lat}&lon1={lon}&lat2={lat}&lon2={lon}` - Поиск по прямоугольнику
  - `?page={n}&per_page={n}` - Пагинация
- `GET /api/organizations/{id}` - Получить организацию по ID

### Buildings
- `GET /api/buildings` - Получить все здания (с пагинацией)
- `GET /api/buildings/{id}` - Получить здание по ID
- `GET /api/buildings/{id}/organizations` - Получить организации в здании (с пагинацией)

## Примеры использования API

### Получение всех организаций
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  http://localhost:8000/api/organizations
```

### Поиск организаций по названию
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/organizations?name=Рога"
```

### Поиск по виду деятельности (с иерархией)
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/organizations?activity_id=1"
```

### Поиск организаций по радиусу
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/organizations?latitude=55.7558&longitude=37.6173&radius=5000"
```

### Поиск организаций по прямоугольной области
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/organizations?lat1=55.7&lon1=37.6&lat2=55.8&lon2=37.7"
```

### Комбинированные фильтры с пагинацией
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/organizations?name=Рога&activity_id=1&page=1&per_page=10"
```

### Получить организации в здании
```bash
curl -H "X-API-Key: your-static-api-key-here" \
  "http://localhost:8000/api/buildings/1/organizations"
```

## Структура базы данных (PostgreSQL)

### buildings
- id (BIGSERIAL PRIMARY KEY)
- address (VARCHAR)
- latitude (DECIMAL 10,8)
- longitude (DECIMAL 11,8)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### activities
- id (BIGSERIAL PRIMARY KEY)
- name (VARCHAR)
- parent_id (BIGINT, nullable, foreign key to activities.id)
- level (INTEGER, 1-3)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### organizations
- id (BIGSERIAL PRIMARY KEY)
- name (VARCHAR)
- building_id (BIGINT, foreign key to buildings.id)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### organization_phones
- id (BIGSERIAL PRIMARY KEY)
- organization_id (BIGINT, foreign key to organizations.id)
- phone (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### activity_organization (pivot table)
- id (BIGSERIAL PRIMARY KEY)
- activity_id (BIGINT, foreign key to activities.id)
- organization_id (BIGINT, foreign key to organizations.id)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

## Тестовые данные

Приложение поставляется с тестовыми данными:
- 5 зданий
- 8 видов деятельности (иерархическая структура)
- 6 организаций

## Документация API

После запуска приложения, документация доступна по адресу:
- Swagger UI: `http://localhost:8000/api/documentation`

## Лицензия

MIT License
