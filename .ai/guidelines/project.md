### Project Rules

#### Launch State

- **The app has no production data yet.** Change an existing migration in place instead of adding a new one, and rebuild the local database with `php artisan migrate:fresh --seed`.
	- Why: nothing deployed depends on the migration history, so a migration that only patches an unreleased table is noise.
	- Once the app is live with real data, replace this rule: every schema change becomes a new migration.

#### Guidelines

- **Edit `.ai/guidelines/*.md`, never `AGENTS.md`.** Boost rebuilds `AGENTS.md` from these files on `boost:install` and `boost:update` (which also runs after every `composer update`). `CLAUDE.md` holds the working agreements and imports `AGENTS.md` with `@AGENTS.md`; `config/boost.php` sends Claude Code's guidelines to `AGENTS.md`, so Boost never rewrites `CLAUDE.md`.
