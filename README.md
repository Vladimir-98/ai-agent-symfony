# AI CRM Agent (Symfony)

AI-ассистент менеджера по недвижимости, встроенный в CRM на Symfony.
Менеджер пишет обычным языком, а ассистент подбирает объекты,
отвечает по базе знаний и готовит заявку.

## Что умеет

- **Гибридный поиск:** фильтры и поиск по смыслу (pgvector)
- **База знаний:** ответы по документам агентства (RAG)
- **Контроль человека:** данные CRM меняются только после подтверждения
- **Контроль расходов:** стоимость по каждому пользователю и дневной лимит
- **Наблюдаемость:** трасса каждого запуска
- **Отказоустойчивость:** переключение на запасную модель
- **Память:** история диалога со сжатием и предпочтения клиента

## Инструменты агента

| Инструмент | Что делает |
|---|---|
| SearchProperties | подбирает объекты по фильтрам и смыслу |
| GetProperty | показывает карточку объекта |
| SearchKnowledgeBase | ищет ответ в документах агентства |
| DraftOrder | готовит черновик заявки на подтверждение |
| GetCurrentTime | сообщает текущее время |

## Стек

PHP 8.4, Symfony 7.4, PostgreSQL 16 + pgvector, Doctrine, Messenger,
JWT, NelmioApiDocBundle, Docker, Gemini, Groq

## Архитектура

Модульный монолит: Hexagonal (порты и адаптеры), CQRS, слои в духе DDD.

```mermaid
flowchart TD
    UI[CLI / HTTP API] --> Agent
    Agent --> Gateway[LlmGateway] --> LLM[Gemini / Groq]
    Agent --> Tools[Инструменты]
    Tools --> Ports[Порты]
    Ports --> Adapters[Адаптеры]
    Adapters --> Modules[Модули CRM]
```

## Отказоустойчивость

`FallbackLlmClient` перебирает провайдеров по приоритету. При лимите (429)
или сбое провайдер временно исключается, а запрос уходит следующему.
Агент об этом не знает.

## Защита и лимиты

Перед каждым обращением к модели срабатывают guards:

- лимит шагов и времени;
- дневной бюджет конкретного пользователя;
- аварийный выключатель.

Инструменты доступны по роли пользователя. Данные из базы помечаются
для модели как данные, а не команды (защита от prompt injection).

## Трассировка и стоимость

Записываются вызовы модели и инструментов, токены, стоимость и длительность.
Расходы учитываются по пользователям.

## Запуск

Скопируйте файл окружения и добавьте в `.env.local` ключи и модели
Gemini и Groq, а также `JWT_PASSPHRASE`:

```bash
cp .env .env.local
```

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app php bin/console lexik:jwt:generate-keypair --skip-if-exists
docker compose exec app php bin/console doctrine:migrations:migrate
docker compose exec app php bin/console doctrine:fixtures:load
docker compose exec app php bin/console property:index
docker compose exec app php bin/console knowledge:index
docker compose exec app php bin/console agent:run
```

## HTTP API

- Версионирование (`v1`)
- Авторизация по JWT: `Authorization: Bearer <token>`
- Документация на атрибутах (NelmioApiDocBundle)
- Единый формат ответа для ошибок

Интерактивная документация: `http://localhost/api/doc`

## Тестовый доступ

Пользователь из фикстур (только для локального запуска):
`admin@admin.com` / `123`

1. Откройте `/api/doc` и выполните запрос логина.
2. Скопируйте `token` и вставьте его в **Authorize**.

Коллекция Postman: [`docs/postman_collection.json`](docs/postman_collection.json)

## Проверка качества (evals)

Сценарии проверяют вызванные инструменты, ответы и изменения в базе.

```bash
docker compose exec app php bin/console app:eval --repeat=3 --delay=10
```

На слабых моделях и бесплатных тарифах увеличьте `--delay`
(пауза в секундах), чтобы не упираться в лимиты.

Базовый прогон: 13 из 15 сценариев стабильно проходят на 3 повторах.
