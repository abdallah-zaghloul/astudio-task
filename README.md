# Astudio Task

## MVP Demo

[![MVP demo](https://img.youtube.com/vi/epSOnWAcm7o/0.jpg)](https://www.youtube.com/watch?v=epSOnWAcm7o)

## Github

<https://github.com/abdallah-zaghloul/astudio-task>

## Requirements

- PHP: starting from version v8.3.13 (recommended latest)
- Composer: starting from version 2.8.2 (recommended latest)
- NPM: starting from version 10.9.0 (recommended latest)
- Sqlite: starting from version 3.45.1 (recommended latest)

## Getting Started 🚀

- `composer install`
- `php artisan env:decrypt --key={key}` generate `.env`
- key: `base64:9b1RPoR6gtgI3PWldhHByWZU1RqEj1LyNLfgu/7McQg=`
- customize `.env`
- `php artisan migrate:fresh --seed` migrate DB & seed testing data
- static seeding data like test user founded at:
  - `modules/Main/database/seeders/DatabaseSeeder`
  - `modules/Project/database/seeders/ProjectDatabaseSeeder`
  - test user:
    - email: `3bdallahzaghloul@gmail.com`
    - password: `Password-1234`
- run the server:
  - Docker: `php artisan sail up -d` customize `docker-compose.yml`
  - DevContainers: `php artisan serve --host=0.0.0.0`
  - Local: `php artisan serve`

---

## Architecture ("/modules" dir)

### Available Modules

- `Main`: App Module (Mediator: shared things like Auth, OTP, Emails ...etc )
- `Project`: Encapsulate Project Related Logic

### Module Structure

![Structure](docs/architecture.png)

- `app/` (App Implementation)
  - `Data/` (DTO Classes): replaces (Request, Resources, Transformers, Presenters, Validator)
  - `Enums/` (Enum Classes)
  - `Traits/` (Reusable non-business logic)
  - `Http/` (Http Handling):
    - `Http/Controllers` (Response Handling)
    - `Http/Middleware` (Auth Handling)
  - `Models/` (Repository Data Layer)
    - `Models/{model}` (Active Record Pattern Model)
    - `Models/Scopes` (Query Layer)
  - `Services/` (Business logic)
  - `Providers/` (Dependency Management Boot & Reg Macros Functionality)
- `config/` (Configuration Handling)
- `database/` (DB)
  - `database/factories` (fake data)
  - `database/seeders` (seed data)
  - `database/migrations` (schema history)

- `resource/` (Client logic)
  - `resources/css` (assets)
  - `resources/js` (assets)
  - `resources/lang` (localization translation)
  - `resources/view` (frontend layouts)

- `routes/` (Route Handling)
  - `routes/api` (API stateless)
  - `routes/web` (stateful web sessions)
  - `routes/console` (CLI)

- `tests/` (Tests)
  - Tests/Feature (Feature Test)
  - Tests/Unit (Unit Test)

### How Modules Communicate?

- Modules Communicate to each others using `Main` App Module (Mediator)
- example: any shared thing located there

### Enable/Disable Modules

- `php artisan module:disable/enable {moduleName}`
- available modules `modules_statuses.json`  
  ![Modules](docs/modules.png)

---

### Bootstrap app

- check `bootstrap/`

---

### Why this Modular Architecture ?

- simple: no complication of MicroService
- scale-able: can be migrated to microServices
- clean: no spaghetti code of Monolith
- easy: to know the scope for onboarding developer
- reusable: every module can be a package
- extendable: you can add new module like E-commerce and utilize the current Main Auth,Emails, OTP ...etc
- maintainability : you can enable/disable any module
- handle packages: every module has  
   `composer.json module.json package.json vite.config.js`  
  it add/utilize the whole project packages `php artisan module:update {moduleName}`

### Repository-Service Pattern

- Repository (DB logic)
- Service (Business logic)
- Laravel ORM (Active Record Pattern) not DataMapper Like `Prisma`:  
  once it have all Database CRUD methods like (find, create, update, delete ...etc)  
  so it should be used as Repository (because Repository will be useless)  
  and separate Complex Queries at (`Scopes`)

---

### Applicable Enhancement

- Entity-Attribute-Value:
  - Implement it Using JSONB (Binary no processing)  
    to save performance from complex query and multiple joins
  - Using NoSQL like MongoDB (Embedded Documents no lookups)
- Use PostgreSQL instead of Sqlite: (current non production task scope)
  - Supporting UUID built-in Binary Data Type
  - Supporting JSONB (for Entity-Attribute Value)
  - Can Scale Out (Horizontal) like MongoDB Using Distributed PostgreSQL  
    `(PostgreSQL: Yugabyte, CockroachDB)` (<https://www.yugabyte.com/>)
- Separate `Auth` Logic from `Main` Module: (Not Needed Right Now)
- implement Caching

### Packages Used

- <https://laravelmodules.com/docs/12/getting-started/introduction>
- <https://spatie.be/docs/laravel-query-builder/v6/introduction>
- <https://spatie.be/docs/laravel-data/v4/introduction>

## Response Shape

```
{
  "message": string,
  "type": string,
  "{type}": mixed,
}

{
    "message": "Failed operation",
    "type": "error",
    "error": {
        "name": [
            "The name field must be a string."
        ]
    }
}

{
    "message": "Successful operation",
    "type": "user",
    "user": {
        "name": "Abdallah Zaghloul",
        "email": "3bdallahzaghloul@gmail.com",
        "created_at": "2025-03-08T22:03:31+00:00",
        "updated_at": "2025-03-10T00:44:56+00:00",
        "deleted_at": null,
        "email_verified_at": null
    }
}
```

available Status/Http codes:

- 200: Success (default)
- 204: No Content
- 422: Unprocessable Entity (validation)
- 401: Unauthorized
- 404: Not Found
- 500: Internal Server Error
