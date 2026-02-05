# Notes

## To run the application composer docker up

```bash
docker-compose up -d
./vendor/bin/sail php artisan migrate:refresh --seed
```

## Open Translation Management Service.postman_collection.json in postman (Mark sure to login and update the bearer-token)

## Install laravel pint for psr-12 standard implementation

```bash
composer require laravel/pint --dev
```

## Install VSCode laravel pint extention to run laravel pint onsave https://marketplace.visualstudio.com/items?itemName=open-southeners.laravel-pint

## Install laravel sail with postgres

```bash
composer require laravel/sail --dev
php artisan sail:install
```

## Install SacLaravel Sanctum

```bash
php artisan install:api
```

## Design Choices

1. Database Architecture: Normalized "Key-Content" Split
   Instead of a single "flat" table, I chose a three-table structure: translation_keys, locales, and translations.

Choice: Decouple the "Key Identity" from the "Localized Content."

Reasoning: In a flat table, the string auth.login.welcome would be duplicated 100,000 times for 100k records. By storing it once in translation_keys and referencing it by an integer ID, we significantly reduce the database footprint and memory usage.

Scalability: This makes adding a new language (Locale) a simple matter of adding rows to the translations table without altering the schema or duplicating key strings.

2. Performance: Query Builder vs. Eloquent
   Choice: Use Eloquent for CRUD (Read/Write) but use Query Builder (DB::table) for the JSON Export and massive searches.

Reasoning: Eloquent’s Model hydration is expensive. Instantiating 100,000 Model objects in a single request would consume gigabytes of RAM and easily exceed the 500ms limit. The Query Builder with pluck() or cursor() interacts directly with the PDO result set, hitting the <200ms target consistently.

3. Search Strategy: Full-Text Indexing
   Choice: Implement FULLTEXT indexes on the content column rather than standard B-Tree indexes or LIKE queries.

Reasoning: \* LIKE '%term%' results in a full table scan, which is a performance killer at 100k+ rows.

A Full-Text index creates an inverted index, allowing for sub-10ms searches even on massive text datasets.

4. API Security & Design
   Choice: Laravel Sanctum + Form Requests.

Reasoning: \* Sanctum: Lightweight token-based auth is perfect for API-driven services without the overhead of Passport/OAuth2.

Form Requests: Moves validation logic out of the controller, adhering to the Single Responsibility Principle (SOLID).

5. Scalability: Batch Seeding
   Choice: Batch inserts via the Query Builder in the Seeder.

Reasoning: Individual Eloquent create() calls fire model events and separate SQL queries. Batching 5,000 records at a time reduces 100,000 round-trips to just 20, making the scalability test runnable in seconds rather than minutes.
