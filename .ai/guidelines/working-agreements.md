### Working Agreements

The global working agreements (no commits, no `.env`, no Pint, package age, plans and docs) live in `~/.claude/CLAUDE.md`. These are the ones specific to this stack.

#### Opt-in Features

- **Admin invitations and Cloudflare Turnstile are built only when the user asks.** When they do, follow `~/Projects/claude-settings/templates/laravel/features/<name>.md` (`admin-invitations.md`, `turnstile.md`), which describes how the user's other projects built them, so every project behaves the same. Don't suggest either unprompted.

#### Linting & Type Checking

- **Run `yarn lint` and fix everything it reports, import order included.** `yarn lint` is `eslint resources --fix`; fix by hand whatever it cannot fix itself.
- **Stop if lint touches files outside your change.** `--fix` runs over all of `resources/`, so in a project with lint debt it can rewrite files you never opened. If `git status` shows files changed by lint that are not part of the task, stop and tell the user which files before going further. Do not revert or commit them on your own.
	- Why: one run in an older project rewrote about 123 unrelated files, and the churn buried the real diff.
- **Run `yarn typecheck` (`vue-tsc --noEmit`) before and after your change** and compare the output (ignoring line numbers), so any error your change adds stands out.

#### Backend

- **Don't add Action classes for small logic.** If the logic is a single call or 3–5 lines, write it directly in the controller method. Create an Action only when the logic is substantial or used in more than one place.
	- Why: an Action for something trivial, such as a single `$model->delete()`, adds a layer of indirection with no benefit.
- **Prefer collections over loops.** Use `Illuminate\Support\Collection` methods or pipelines instead of `foreach`.

#### Frontend

- **`@ryegaspar/wirevue` provides the form, datatable, filter and icon helpers.** Import from the package root as named exports: `import { useForm, useDatatable, useFilters } from '@ryegaspar/wirevue'`. The root has no default export, so `import useForm from '@ryegaspar/wirevue'` is wrong. The per-module subpaths (`/form`, `/datatable`, `/filters`) still resolve, but use the root everywhere.
	- Never work around a package bug in the app. Fix it in the wirevue repo, then run `npm test && npm run build && npm version patch && npm publish` there, and `yarn add @ryegaspar/wirevue@^<new>` here. To try a change before publishing, run `npm pack`, `yarn add` the tarball, then switch back to the registry version.
- **Adding a FontAwesome icon:** add its camelCase name to the `include` array of the `icons({ ... })` plugin in `vite.config.ts`. Use `'faUserPen'` for solid, and `'far:faBell'` or `'fab:faApple'` for regular and brands. The plugin is imported as `import icons, { starterIcons } from '@ryegaspar/wirevue/icons/vite'`. In templates, use kebab-case, for example `icon="fa-user-pen"`.
	- Why: there is no generated file to keep in sync. On every dev start and build, the plugin serves the `virtual:wirevue/icons` module from memory, and the entry files import it so the icons get registered with `library.add()`. Unknown names fail the build. `virtual:wirevue/icons` is a module id, not a package name, so it has no `@ryegaspar` scope.
- **Declare shapes as type aliases** (`export type X = { ... }`), not interfaces. Use `interface` only when declaration merging or module augmentation requires it.
- **Multi-attribute tag formatting.** When an HTML/Vue template tag has multiple attributes (or one long attribute plus a directive):
	- Put the first attribute on the same line as the tag name.
	- Put each following attribute on its own line, aligned under the first attribute (indent with the file's tabs to the tag's level, then spaces to line up with the first attribute).
	- Put the closing `>` or `/>` on its own line, aligned with the tag's opening `<`.
	- Once the opening tag spans two or more lines, its content (text or an inner tag) goes on a new line after the `>`, indented one level, and the closing tag goes on its own line after it. Never write `>Email</label>`. ESLint enforces the attribute layout but not this part.
	- A tag whose opening fits on one line (a single short attribute, or none) is written whole on one line, content included.

```vue
<label for="email"
	   class="text-sm font-bold"
>
	Email
</label>
<label for="something">Something</label>

<Logo :height="36"
	  color="var(--p-primary-500)"
/>
```

#### Testing

- **Split Json controller tests into one file per operation.** Put them in `tests/Feature/<Area>/Json/<Model>/` as `CreateTest.php`, `UpdateTest.php`, `DeleteTest.php` and `IndexTest.php`, plus one file for each extra operation (for example `PublishTest.php` or `SettleTest.php`). Never combine them into a single `<Model>Test.php`.
	- Each file starts with `declare(strict_types=1);` and imports only what it uses. Validation tests go in `CreateTest` (and `UpdateTest` for update-only rules).
- **Access tests come first in a file.** A test that checks who may reach the endpoint at all (a guest gets 401 or is redirected to sign-in, a customer is refused an admin route, any middleware or guard check) is the first `test()` in its file, after any `beforeEach`, before the behaviour tests.
	- Why: the access boundary is the first thing a reader checks for, and in a fixed place a missing one stands out.
- **Shared test helpers live in `tests/Helpers/<Topic>.php`.** Pest loads every test file into one process and helpers are global functions, so the same name declared in two files is a fatal redeclaration once the whole suite runs. `tests/Pest.php` holds only the base test case and the shared `beforeEach`, and requires every `tests/Helpers/*.php`. Put a helper more than one file uses (`actingAsAdmin()`, `bootAdminFortify()`, `fakeHaveIBeenPwned()`) in the matching topic file, or a new topic file if none fits.
	- A helper only one test file uses (a payload builder, say) stays in that file, with a name unique to it: `validAnnouncementParams` in `CreateTest`, `validAnnouncementUpdateParams` in `UpdateTest`.
- **Don't test enums or static data.** Do not write tests that only check the contents of an enum or other static data: case lists, label or description maps, or shipped content arrays. Test the code that uses the data instead (requests, collections, controllers, resolvers). If a consumer would break on a bad key, assert that in the consumer's test. Test a resolver's behaviour against fixture input, not the shipped content.
	- Why: these classes only declare data, so a test just repeats the source file. It fails on every intended copy edit and never catches a real bug.
- **Test engines against fixture config, not shipped values.** When a config file holds values meant to be retuned without a deploy (thresholds, tiers, limits), tests for the code that reads it must not hardcode the shipped numbers. Set fixture values in a `beforeEach` (`config()->set('tiers.requirements', …)`) so the tests check the engine's behaviour: targeting the next tier, requiring every row to be met, and the boundaries. Separately, add one integrity test that loads the shipped file directly (`require config_path('tiers.php')`, which skips the fixture) and asserts that each expected row exists with the right keys and types. This guards the file's shape without pinning its values.
	- Why: a test that asserts `->toBe(5)` against the live config breaks on a config-only retune even though the engine is correct.
