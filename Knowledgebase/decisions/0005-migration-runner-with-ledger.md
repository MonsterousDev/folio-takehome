# Migration runner records applied SQL in schema_migrations

After `schema.sql` on a fresh database, `seed.php` runs numbered SQL files under `migrations/` in sorted order and records each filename in `schema_migrations`. Every `docker compose up` wipes and re-seeds, so the ledger mainly enforces ordering and documents what ran; a production deploy would skip already-applied files using the same runner.

Initial schema changes for readable ID and scheduled publishing live in one file, `migrations/001_document_features.sql`, rather than splitting per feature.
