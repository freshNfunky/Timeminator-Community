# Changelog

All notable changes to Timeminator Community are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

Unreleased changes live in the `[Unreleased]` section and move under a
version heading when a release is cut.

> **Status: 1.0.0 released on 2026-11-09.**
> Data model, config keys, permission codes and HTTP routes are now
> stable; breaking changes land only on a new major version. Pin an
> exact version in production and read the release notes before
> updating.

## [Unreleased]

## [1.0.2] — 2026-12-12

Patch release. Adds Polish and Russian as full UI languages, and restores the
real German umlauts that had regressed to ASCII.

### Added

- **Polish (`pl`) and Russian (`ru`) UI locales.** The interface is now
  available in four languages — German, English, Polish, Russian. Both new
  catalogs cover every key in the German base (`lang/de.php`); a still-missing
  key falls back to German. The language switcher (login, installer and the
  user menu) and the `?lang=` / `Accept-Language` detection pick up the new
  locales automatically. Dates, numbers and currency are not yet localized.
  Translations are machine-generated and pending native-speaker review.

### Internal

- `tests/LocaleCatalogCoverageTest.php` enforces that every supported locale
  stays in lockstep with `lang/de.php` — no missing or stray keys, and matching
  `:placeholder` / `%s` tokens.

### Fixed

- **Real German umlauts in `lang/de.php`.** The German base locale had regressed
  to ASCII transliteration (`Loeschen`, `Zurueck`, `gueltig`, `Oeffne`, …); 292
  strings now carry proper `ä`/`ö`/`ü`/`ß` again — labels, messages and the
  password-reset mail body. Restores the intent of #171, which had been lost.

## [1.0.1] — 2026-11-27

Patch release. Fixes Docker persistence so the "one container" story holds.

### Fixed

- **Docker: config.php now persists in the data volume.** The installer wrote
  `config.php` to the web root, outside the `tm_data:/var/www/html/data` volume.
  Re-creating the container (or pulling a new image tag to update) dropped it
  while the SQLite database and settings survived, so the installer re-appeared
  as if nothing was installed. The installer now writes `config.php` into
  `data/` whenever that directory is writable (web-protected by
  `data/.htaccess`), and falls back to the web root otherwise so classic
  shared-hosting installs are unchanged. Existing installs keep their web-root
  `config.php` — it is read first. (#192)

## [1.0.0] — 2026-11-09

First official release. 153 commits since v0.9.1 (43 feat, 67 fix, 474 regression tests, 3076 assertions). Highlights:

- **Kalender-Overhaul with Pro-Parity**: sticky week header, click-and-drag in the hour grid with live preview, now-line, daily workload badges (green/yellow/red), target bracket, Gantt-stacked all-day absence pills.
- **Project-type hierarchy** (Customer / Internal / Grant) with strict cascade in entry dialog and project form; internal projects have no customer; grant projects re-label the client select to "Grant provider".
- **Six-role permission system** (Admin, Management, HR, Project Manager, Assistant, User) with granular catalogue, nav and route guards.
- **Employee + Company cockpits** with KPIs, donuts, stacked-area charts, absolute sentiment timeline.
- **Mood + Flow sentiment tracking** per day or week, with team + company aggregates and employee-by-week matrix.
- **Overtime compensation as time block** (time-based, separate from workload, does not count toward daily target).
- **Absence overlap guard**: cannot book two vacations on the same day.
- **Dashboard timer for internal processes** (hierarchy-free, type switcher: Project-time / Internal process).
- **i18n audit**: no hard-coded UI strings; DE/EN parity enforced by `I18nTest`.
- **CSP-strict throughout** (nonce-authorized inline scripts, no inline style attributes).

Migrations added in 1.0.0:

- `2026-11-09-01-sonderurlaub-category`
- `2026-11-09-02-absence-start-end-ts` (nullable start_ts/end_ts for overtime)
- `2026-11-09-03-absence-krankheit-dedup` + `-04-absence-sick-consolidate` (one sick category)
- `2026-11-09-05-process-entries-timer` (nullable end_ts/duration_min for running internal-process timer)

Full release notes: [v1.0.0](https://github.com/freshNfunky/Timeminator-Community/releases/tag/v1.0.0).

### Changed
- **Feiertagskalender: Region-basierte Auswahl**. Die statische DACH/US-
  Union der v0.9.0 wird durch eine Region-basierte Auswahl ersetzt
  (ISO 3166-2 Codes: `DE-BY`, `DE-NW`, `AT-ALL`, `CH-ZH`, `US-FED` …).
  Admin wählt genau einen Kalender im Dropdown in der "Externe Kalender"-
  Karte unter dem Wochenraster. Nur die in dieser Region gesetzlichen
  Feiertage erscheinen als Day-Head-Marker. `DE-ALL` liefert strikt die
  bundesweit gueltigen Tage (Grundlage für die kommende 40h-Soll-
  Reduktion in v1.1), nicht die Union aller Bundeslaender — wer
  Allerheiligen etc. will, muss das passende Bundesland waehlen.
  Pro-Teaser für Multi-Kalender + CalDAV + Baum-Auswahl bleibt in
  derselben Karte sichtbar. Entfernt: die "Naechste 90 Tage"-Liste
  unter dem Grid (war Fehlinterpretation der ursprünglichen Anforderung,
  verwies auf Pro-Issue #217).

### Added
- **Werktage-Konfiguration** (Admin → System). Checkbox-Reihe Mo–So,
  Default Mo–Fr; wird in `Settings['working_days']` persistiert und
  wirkt im Wochen-Grid (Nicht-Werktage werden dezent eingefärbt) und
  ab v1.1 auf die 40h-Soll-Berechnung. Use-Case: Einzelhandel
  (+ Samstag), Gastro (+ Sonntag), Teilzeit-Pattern.
- **Day-Column-Tinting** im Wochen-Kalender: Nicht-Werktage leicht
  grau (Light) / helles Blau (Dark), Feiertage soft rot in beiden
  Modi. Semi-transparent, so dass Heute-Ring und Events darüber
  lesbar bleiben. Feiertag-Tint hat Precedence über Wochenend-Tint.

### Pro-Sync
- Pro-Issue #217: Multi-Feiertagskalender + CalDAV + Baum-Auswahl
  (Baum-UI-Hinweis als Comment ergänzt).
- Pro-Issue #218: Werktage-Config + Day-Column-Tinting parity
  (inkl. optionalem per-User-Override für Teilzeit).

## [0.9.1] — 2026-10-15

> Hotfix release following the first click-through on v0.9.0. Addresses
> four user-reported scope issues (#122, #123, #124, scopes/intro
> clarification) + three UX polish items caught during the walkthrough.
> This is the last 0.9.x release — next is v1.0.0.

### Added
- **Projekt-Cockpit** (fixes #124). The v0.9.0 B.3 "Report" was a
  snapshot; v0.9.1 ships a real per-project cockpit at
  `project_show?id=<id>`, linked from the projects list and the
  dashboard planning tile. It shows:
  - Burn-up line chart (cumulative Ist hours over time) + optional
    horizontal Soll line + status-tinted path colour. Inline SVG,
    geometry computed server-side, no JS chart library.
  - KPI tiles: Soll / Ist / Rest / % / 4-week trend / status badge.
  - CSS-only toggle checkboxes (`:has()` selector) to show/hide
    individual lines — Ist, Soll, plus two Pro-locked toggles (Budget
    in €, Ideal line).
  - **Projekt-Health-Checks**-list: seven Pro-only automatic signals
    (open invoices, offer vs effort, date-shift log, budget burn,
    resource conflicts, portfolio heatmap, PDF export). Dashed
    border + "in Pro freischalten"-CTA makes the upsell obvious.
  - Last 10 time entries per project.
- The nav "Report" entry is renamed to "Portfolio" to clarify its
  role as a cross-project overview; project drill-down happens via
  the project list click.

### Changed
- **Sentiment-Tracking split in Mood + Flow** (fixes #122). The single
  1-5 score per day conflated two independent signals: how a person
  feels (Mood) vs how their work is going (Flow). An "innerlich
  gekündigt" developer can be privately cheerful and simultaneously
  stuck in a frustrating project — one scalar hid that pattern. The
  Sentiment service, DB and UI now carry both as independent nullable
  columns; at least one must be set to save an entry. The daily form
  shows two separate 5-smiley rows (Mood: 😞😕😐🙂😄, Flow: 🛑🐢😐🏃🚀),
  the personal and team sparklines render as two rows, team summary
  reports both averages. Portable + idempotent PHP migration renames
  the existing `score` to `mood` (same semantics), adds `flow INTEGER
  NULL`, and drops `NOT NULL` on `mood` via a SQLite table rebuild so
  flow-only entries work.
- **Inline edit forms for every list** (fixes #123). The "statisches
  Form-Panel neben der Liste"-pattern used in six views (Clients,
  Projects, Workpackages, Tasks, Admin → Users, Admin → Roles) is
  replaced by a single abstract partial `views/partials/list_editor.php`
  that expands the edit form **inline directly below the clicked row**
  so there is always a clear visual link between what you edit and
  what you see. The clicked row gets `.is-editing`, a brand-tinted
  highlight stripe appears on the edit row, and "neu" lives above the
  list instead of beside it. Each model has a per-form partial under
  `views/partials/forms/` so future changes to the pattern happen in
  one place, not six.
- **Nachweis-Sichten (scopes) now explains itself**. The edit form
  intro now says what it is (saved filter + rebooking profile for the
  Statistics page), where it shows up (dropdown there), and includes
  a collapsible example (Trägerwechsel Nordlicht → Aurora) so a
  first-time user doesn't need to guess.

### Changed
- **Sentiment-Tracking split in Mood + Flow** (fixes #122). The single
  1-5 score per day conflated two independent signals: how a person
  feels (Mood) vs how their work is going (Flow). An "innerlich
  gekündigt" developer can be privately cheerful and simultaneously
  stuck in a frustrating project — one scalar hid that pattern. The
  Sentiment service, DB and UI now carry both as independent nullable
  columns; at least one must be set to save an entry. The daily form
  shows two separate 5-smiley rows (Mood: 😞😕😐🙂😄, Flow: 🛑🐢😐🏃🚀),
  the personal and team sparklines render as two rows, team summary
  reports both averages. Portable + idempotent PHP migration renames
  the existing `score` to `mood` (same semantics), adds `flow INTEGER
  NULL`, and drops `NOT NULL` on `mood` via a SQLite table rebuild so
  flow-only entries work.

### Fixed
- **Sidepanel overlap on topbar + footer**. `.shell.has-aside` reserved
  the right 200 px, but `topbar` and `foot` live outside the shell —
  the fixed sidepanel (z-index 5) was covering the right-aligned
  userbox + the footer. Added `body:has(.sidepanel) .topbar, …foot
  { padding-right: 200px }` with the matching 1023 px breakpoint drop.
- **Projekt-Report empty-state is now actionable** (fixes "unnötig das
  suchen dem nutzer zu überlassen"). When there are no planned
  projects, the report page lists every active unplanned project with
  a direct "Soll setzen" button straight into its edit form (first 8,
  "and N more" link to the full list), or links to project creation
  when there are no active projects at all.

### Added
- **Feiertags-Liste im Wochen-Kalender**. The holiday overlay (B.1 /
  #110) only surfaced as tiny badges in each day's header, hard to
  discover. New card below the week grid lists every holiday in the
  current week + the next 90 days (date, weekday, name, scope) so the
  built-in data is actually visible.

## [0.9.0] — 2026-10-14

> This release's headline is the **Pro → Community feature-sync wave**:
> Password-Reset + Admin→Mail (SMTP) · Admin→Importe-Übersicht ·
> Admin→Scheduler/Cron · static holiday overlay (DACH + US) · simple
> project planning with Soll-Stunden · Projekt-Report Ist vs Plan.
> The retagged v0.9.0 also folds in the full English UI support
> (closes #95) and the post-v0.8.0 content that was already shipped
> under the earlier v0.9.0 label.

### Added
- **Projekt-Report: Ist vs Plan** (Pro-Sync B.3, #112). Third and final
  position of Phase B — with this merged the Pro-Sync-Welle for v0.9.0
  is complete.
  - New route `report_projects` + view `views/report/projects.php`.
    Lists every active project that has a `target_hours` set (from
    B.2), with the actual recorded time (sum of `duration_min` on
    `time_entries`), the delta in hours, the completion percentage,
    and a status badge: **ok** (< 80 %), **warn** (80-100 %),
    **over** (> 100 %).
  - Filter row: client dropdown + date range (from / to).
  - Inline-SVG bar chart below the table — one group per project,
    two bars (target grey, actual tinted by status). No JS chart
    library; all geometry computed server-side.
  - CSV export at `report_projects_export`, same columns as the
    table.
  - New nav entry **"Report"**, gated by `structure.manage`.
  - Dashboard planning tile from B.2 now links to the full report
    via a "Vollständiger Report" button.
  - Pro teaser line under the table: budget column in €, delay
    report, PDF export and heatmap stay in Pro — the line links
    to the existing `pro_budget` teaser.

- **Projekt-Soll-Stunden (simple project planning)** (Pro-Sync B.2, #111).
  Second position of Phase B.
  - New optional `projects.target_hours` column (DECIMAL / REAL,
    nullable). Set on the project edit form; appears as a "Soll (h)"
    column in the project list. German-friendly: the input accepts
    `120,5` as well as `120.5`.
  - New dashboard card **"Projekt-Planung"** that only renders when at
    least one active project has `target_hours` set. Shows
    Soll / Ist / Progress with a tri-color bar
    (ok < 80 % · warn 80-100 % · over > 100 %).
  - Pro-upsell line links to the existing `pro_budget` teaser: weekly /
    monthly / per-person breakdowns, Gantt and budget reports stay Pro.
  - Portable + idempotent PHP migration adds the column to existing
    installs; base schema carries it on fresh installs.
  - CSP stays strict: progress-bar widths are emitted in a single
    nonce-authorized `<style>` block, no inline `style=""`.

- **Static holiday overlay in the week calendar** (Pro-Sync B.1, #110).
  First position of Phase B (soft upsell).
  - New `src/Holidays.php` ships two built-in sets: DACH (DE + AT + CH
    union) for `de`-locale installs, US federal holidays for `en`.
    Picked by `I18n::current()`; unknown locales fall back to DACH.
  - The entries week calendar now shows a subtle holiday badge in each
    day's header column: name + a hover tooltip that spells out the
    scope (e.g. "AT · DE (regional) · CH (regional)").
  - Easter-relative holidays (Good Friday, Easter Monday, Ascension,
    Whit Monday, Corpus Christi) are computed by the anonymous
    Gregorian algorithm with an `easter_date()` fast path when
    `ext/calendar` is available. US nth-weekday rules
    (Thanksgiving, Memorial Day, Labor Day, MLK, Presidents, Columbus)
    use a shared helper, pinned by regression tests for 2024-2026.
  - Pure static data — **no external calendar sources**, no CalDAV, no
    iCal subscriptions. External sources stay a Pro feature; the
    existing teaser card under the calendar remains unchanged.

- **Admin → Scheduler / Cron (housekeeping jobs)** (Pro-Sync A.3, #109).
  Third position of the Pro → Community feature-sync wave.
  - New `src/Scheduler.php`: register jobs by name + interval + callable,
    track last-run / last-result / last-duration / last-error per job in
    a new `scheduler_runs` table.
  - Built-in jobs: `prune_expired_reset_tokens` (hourly) wires up
    A.1's `PasswordReset::prune()`; `prune_rollback_snapshots` (daily)
    removes the Updater's `data/backup_YYYYMMDD_*` directories older
    than 7 days.
  - **Admin → Scheduler** page under `admin.system`: status table with
    "Jetzt ausführen" per job, plus a web-cron panel showing the
    tokenized URL to hand to an external cron hitter and a
    "Regenerate token" button.
  - Public endpoint `index.php?r=cron_web_run&token=<TOKEN>`: constant-
    time token verify, runs due jobs, returns a JSON summary of what
    fired and what was skipped.
  - README picks up a "Scheduler (housekeeping jobs)" section describing
    both system-cron and external-service wiring.

- **Admin → Importe-Übersicht** (Pro-Sync A.2, #108). Second position of
  the Pro → Community feature-sync wave.
  - `import_batches` now carries a `user_id` (nullable; legacy rows stay
    unattributed) so the overview can show who imported what and when.
    `ctrl_imports_confirm` records the current user id on write.
  - The imports page gains a filter row (user / from / to) and a
    user column in the history table. A new "Details" button opens a
    sub-view that lists the time entries created by a given batch
    before an admin presses "Rückgängig".
  - New route `imports_show` + view `views/imports/show.php`.
  - Portable, idempotent PHP migration adds the column on existing
    installs; fresh installs pick it up from the base schema.

- **Password-Reset-Flow + Admin → Mail (SMTP) settings** (Pro-Sync A.1,
  #107). First position of the Pro → Community feature-sync wave.
  - Public routes `reset_request` + `reset_form`. The request page accepts
    a username or email, answers identically whether or not the account
    exists ("if the account exists, mail sent"), and silently caps the
    per-user rate at three requests per hour.
  - Tokens live in a new `password_reset_tokens` table; only the SHA-256
    digest of the token is stored, the plain token is shown once in the
    mail. Tokens are single-use, expire after one hour, and a successful
    reset invalidates every other outstanding token for the same user.
  - Login throttle guards the reset endpoint too, so an attacker cannot
    just shift probing from `/login` to `/reset_request`.
  - **Admin → System → Mail (SMTP)** card: configures From + From-Name +
    optional SMTP host/port/user/password + `none`/`STARTTLS`/`SSL`
    encryption. A new `Mail` service sends either via PHP `mail()`
    (sendmail) when no host is set, or via a native SMTP client over
    `stream_socket_client` with STARTTLS and `AUTH LOGIN`. One-click
    "Send test email" button in the admin UI.
  - New permission `admin.system` already covered this surface — no new
    permission introduced.

### Changed
- **i18n coverage: final wave of #95.** The remaining German-only screens
  are now bilingual too:
  - **Admin → System** page body (Version & Updates / Permission catalog /
    Appearance / Community banner & telemetry / Endpoints / Notifications):
    all `<h2>` headings, every button, every checkbox + radio label, every
    form field label.
  - **CSV import** (`imports/index.php`): title, preview card header +
    stats pill + delimiter copy + full column headers + OK/skip markers +
    "first 200 rows" hint + confirm/discard buttons + upload form + past-
    imports list + per-row delete.
  - **Statistics** (`stats/index.php` + `stats/scopes.php`): filter bar
    (Group by, Series, Scope, all users, Run) + three summary tiles +
    chart card headings; proof-views editor + saved-views list + reference
    IDs disclosure.
  - **Pro-teaser cards** — the four `<h2>` headings and the `Pro` pill
    label (card body mock data stays as-is: `pointer-events: none;
    opacity: .55; aria-hidden`).
  - **Controller titles** for `imports` and `scopes` finally pass the
    locale-aware `t()` key so `<title>` + `<h1>` stop reading
    "CSV-Import" / "Nachweis-Sichten" in English mode.
- `lang/{de,en}.php` grew from 286 → **356 keys**, parity still enforced
  at commit time.

With this, every nav route in the Community edition — `dashboard`,
`entries` (list + form + week calendar), `clients`, `projects`,
`workpackages`, `tasks`, `scopes`, `stats`, `sentiment`, `admin_users`,
`admin_roles`, `admin_system`, `imports`, and the four `pro_*` teasers —
renders completely in German or English based on the per-session locale.
#95 is now fully covered on the UI surface.

### Changed
- **i18n coverage expanded (waves 2–5 of #95).** Follow-up to #100 — the user-first
  views (layout, nav, login, installer, dashboard) were already bilingual;
  this round converts the rest of the day-to-day flows: entries list + form
  + week calendar + delete flow, the full structure CRUD (clients, projects,
  work packages, tasks), the cascading task picker, the users + roles admin
  screens, the sentiment page (recorder + personal + team views, incl. the
  five-smiley score labels resolved against the current locale), the
  update-available banner, the Pro-teaser upsell banner and the four Pro
  teasers' names + bullet copy, and the error page.
- **Controller flashes converted** across `entries`, `structure`, `users`,
  `roles`, `imports`, `banners`, `sentiment` and `admin/system` — every
  success / error flash the user can see while booking, editing or
  administering is now locale-aware.
- **Page titles converted** on every route handler that passed a hardcoded
  German label to `view()`.
- `lang/{de,en}.php` grew from 102 → **286 keys** in lockstep (parity-checked
  at build time).

Not yet translated and tracked as the last follow-up on #95: the Admin →
System page body (banner / telemetry / endpoints / updates sub-sections),
`imports/index.php` (CSV preview + confirm UI), `stats/index.php` +
`stats/scopes.php`, and the inert mock-content inside the four Pro-teaser
cards (dimmed, aria-hidden, non-interactive). The infrastructure handles
them — only the string-swap remains.

### Added
- **i18n scaffolding + English UI** (partial fix for #95) — the German-only UI
  is now a two-language setup (German default, English available). A small
  `I18n` class in `src/I18n.php` resolves the request's locale from (in order)
  `?lang=` query → session preference → `Accept-Language` → config default,
  reads catalogs from `lang/<code>.php` (`de` + `en`, 102 keys each, in
  lockstep), and exposes a terse `t('key', $default)` helper. Admin → System
  gets a locale toggle; login + installer get a small switcher at the bottom
  so first-time visitors can flip without logging in. Fully covered: layout
  (nav + topbar + footer + sidepanel aria), login, dashboard, installer. The
  remaining views (entries, structure, admin, stats, pro teasers) still
  render hardcoded German and are tracked as follow-up work on #95.
- **Team-Sentiment-Tracking** (fixes #92) — makes the landing-page promise
  ("team sentiment tracking") good instead of overclaim. Each user records a
  daily mood on a five-smiley scale (ganz schlecht … sehr gut) with an optional
  short note. Upserts per `(user_id, as_of)` so a repeated save on the same day
  updates rather than duplicates. The dedicated **Stimmung** page shows:
  - the recorder (pre-filled when today already has an entry),
  - a 60-day personal history as a colored sparkline + full list,
  - a team summary (window: 30 days) with average score, response count and
    distinct contributor count — no individual rows, no names, so a single
    response in a window is personal, not "team".

  Backing table `sentiment_entries` (new in `schema/{sqlite,mysql}.sql`;
  idempotent migration `2026-10-04-02-sentiment-entries.sql` for upgrades) with
  `UNIQUE (user_id, as_of)`, FK → `users` ON DELETE CASCADE, note capped at
  500 chars. New permissions `sentiment.record` (default: everyone) and
  `sentiment.view_team` (default: admin only), auto-granted via the data
  migration `2026-10-04-03-sentiment-permissions.php`. 8 tests cover score
  normalization, UPSERT, per-user history windowing, team aggregates and
  contributor counting.

### Changed
- **README rewritten as a landing document** (#24): a one-paragraph pitch, a
  "who is it for" section, a grouped feature tour with fresh demo screenshots
  (now including the week calendar), an honest Community-vs-Pro comparison table,
  and the mascot in the header. Quick start moved up; the reference sections
  (requirements, install, updating, security, privacy, data model, tech) kept and
  condensed. Corrects the stale "no CSV import UI yet" claim — CSV import with
  per-batch rollback now ships. README art moved under `docs/images/`.
- **Task picker is now cascading: Kunde → Projekt → Arbeitspaket → Aufgabe.**
  The single flat `<select name="task_id">` that crammed the whole hierarchy
  into `<optgroup>` labels (one gigantic list of every task with a prefix like
  "Kunde A / Projekt B / Arbeitspaket C") is replaced by four side-by-side
  selects that filter each other client-side. Changing a parent narrows the
  child options and clears a stale child selection. The last select is still
  the real form field (`name="task_id"`), so controllers and the submit flow
  don't change. Used on the dashboard quick-timer form and the manual-entry
  form (new + edit). Lives in `views/partials/task_picker.php` + a small
  `initTaskPickers` IIFE in `assets/app.js` (no inline JS — strict CSP stays
  strict).

### Added
- **Side-panel brand mark**: the FelixSchallerCOM wordmark sits above the
  rotating carousel, implemented as a `mask-image` so it renders light on
  the dark side-panel background without a second asset and without inline
  styles that would trip the strict CSP.

### Changed
- **Side-panel feed endpoint has a sensible default** so a fresh install serves
  HTML creatives out of the box, without needing a `banners` block in
  `config.php`. `Banners::endpoint()` now falls back to
  `https://assets.felixschaller.com/feed.json` (ad-blocker-neutral host) when
  the operator has not configured one; previously it fell back to an empty
  string, which silently kept the carousel on the bundled offline SVG set.
- **Side-panel is a full-height, 200 px fixed rail on the right viewport
  edge**: the main content column reserves the 200 px via `padding-right`
  instead of a grid column, and the aside itself is `position: fixed` from
  below the topbar to the viewport bottom. The visible creative stretches to
  fill the whole slot (no more fixed 1:2 aspect-ratio inside a short card),
  dots are overlaid at the bottom edge. Dead `.sp-head`/`.sp-label`/
  `.sp-toggle` CSS from the retired collapsible header is gone, along with a
  duplicated `.shell.has-aside`/`.sp-*` block left behind by the back-merge in
  #77.

> This release's headline is **full English UI support** (closes #95) — the
> German-only Community edition is now bilingual, user-switchable in session.
> It also folds in the post-v0.8.0 content whose entries lived under
> `Unreleased` and didn't make the v0.8.0 CHANGELOG cut: the landing-document
> README rewrite + hero art, light-mode screenshots, the Team-Sentiment
> page, the cascading task picker, and the four side-panel improvements
> (brand mark, default remote feed endpoint, 200 px full-height rail,
> 14 s rotation).

### Changed
- **i18n coverage: final wave of #95.** The remaining German-only screens
  are now bilingual too:
  - **Admin → System** page body (Version & Updates / Permission catalog /
    Appearance / Community banner & telemetry / Endpoints / Notifications):
    all `<h2>` headings, every button, every checkbox + radio label, every
    form field label.
  - **CSV import** (`imports/index.php`): title, preview card header +
    stats pill + delimiter copy + full column headers + OK/skip markers +
    "first 200 rows" hint + confirm/discard buttons + upload form + past-
    imports list + per-row delete.
  - **Statistics** (`stats/index.php` + `stats/scopes.php`): filter bar
    (Group by, Series, Scope, all users, Run) + three summary tiles +
    chart card headings; proof-views editor + saved-views list + reference
    IDs disclosure.
  - **Pro-teaser cards** — the four `<h2>` headings and the `Pro` pill
    label (card body mock data stays as-is: `pointer-events: none;
    opacity: .55; aria-hidden`).
  - **Controller titles** for `imports` and `scopes` finally pass the
    locale-aware `t()` key so `<title>` + `<h1>` stop reading
    "CSV-Import" / "Nachweis-Sichten" in English mode.
- `lang/{de,en}.php` grew from 286 → **356 keys**, parity still enforced
  at commit time.

With this, every nav route in the Community edition — `dashboard`,
`entries` (list + form + week calendar), `clients`, `projects`,
`workpackages`, `tasks`, `scopes`, `stats`, `sentiment`, `admin_users`,
`admin_roles`, `admin_system`, `imports`, and the four `pro_*` teasers —
renders completely in German or English based on the per-session locale.
#95 is now fully covered on the UI surface.

### Changed
- **i18n coverage expanded (waves 2–5 of #95).** Follow-up to #100 — the user-first
  views (layout, nav, login, installer, dashboard) were already bilingual;
  this round converts the rest of the day-to-day flows: entries list + form
  + week calendar + delete flow, the full structure CRUD (clients, projects,
  work packages, tasks), the cascading task picker, the users + roles admin
  screens, the sentiment page (recorder + personal + team views, incl. the
  five-smiley score labels resolved against the current locale), the
  update-available banner, the Pro-teaser upsell banner and the four Pro
  teasers' names + bullet copy, and the error page.
- **Controller flashes converted** across `entries`, `structure`, `users`,
  `roles`, `imports`, `banners`, `sentiment` and `admin/system` — every
  success / error flash the user can see while booking, editing or
  administering is now locale-aware.
- **Page titles converted** on every route handler that passed a hardcoded
  German label to `view()`.
- `lang/{de,en}.php` grew from 102 → **286 keys** in lockstep (parity-checked
  at build time).

Not yet translated and tracked as the last follow-up on #95: the Admin →
System page body (banner / telemetry / endpoints / updates sub-sections),
`imports/index.php` (CSV preview + confirm UI), `stats/index.php` +
`stats/scopes.php`, and the inert mock-content inside the four Pro-teaser
cards (dimmed, aria-hidden, non-interactive). The infrastructure handles
them — only the string-swap remains.

### Added
- **i18n scaffolding + English UI** (partial fix for #95) — the German-only UI
  is now a two-language setup (German default, English available). A small
  `I18n` class in `src/I18n.php` resolves the request's locale from (in order)
  `?lang=` query → session preference → `Accept-Language` → config default,
  reads catalogs from `lang/<code>.php` (`de` + `en`, 102 keys each, in
  lockstep), and exposes a terse `t('key', $default)` helper. Admin → System
  gets a locale toggle; login + installer get a small switcher at the bottom
  so first-time visitors can flip without logging in. Fully covered: layout
  (nav + topbar + footer + sidepanel aria), login, dashboard, installer. The
  remaining views (entries, structure, admin, stats, pro teasers) still
  render hardcoded German and are tracked as follow-up work on #95.
- **Team-Sentiment-Tracking** (fixes #92) — makes the landing-page promise
  ("team sentiment tracking") good instead of overclaim. Each user records a
  daily mood on a five-smiley scale (ganz schlecht … sehr gut) with an optional
  short note. Upserts per `(user_id, as_of)` so a repeated save on the same day
  updates rather than duplicates. The dedicated **Stimmung** page shows:
  - the recorder (pre-filled when today already has an entry),
  - a 60-day personal history as a colored sparkline + full list,
  - a team summary (window: 30 days) with average score, response count and
    distinct contributor count — no individual rows, no names, so a single
    response in a window is personal, not "team".

  Backing table `sentiment_entries` (new in `schema/{sqlite,mysql}.sql`;
  idempotent migration `2026-10-04-02-sentiment-entries.sql` for upgrades) with
  `UNIQUE (user_id, as_of)`, FK → `users` ON DELETE CASCADE, note capped at
  500 chars. New permissions `sentiment.record` (default: everyone) and
  `sentiment.view_team` (default: admin only), auto-granted via the data
  migration `2026-10-04-03-sentiment-permissions.php`. 8 tests cover score
  normalization, UPSERT, per-user history windowing, team aggregates and
  contributor counting.

### Changed
- **README rewritten as a landing document** (#24): a one-paragraph pitch, a
  "who is it for" section, a grouped feature tour with fresh demo screenshots
  (now including the week calendar), an honest Community-vs-Pro comparison table,
  and the mascot in the header. Quick start moved up; the reference sections
  (requirements, install, updating, security, privacy, data model, tech) kept and
  condensed. Corrects the stale "no CSV import UI yet" claim — CSV import with
  per-batch rollback now ships. README art moved under `docs/images/`.
- **Task picker is now cascading: Kunde → Projekt → Arbeitspaket → Aufgabe.**
  The single flat `<select name="task_id">` that crammed the whole hierarchy
  into `<optgroup>` labels (one gigantic list of every task with a prefix like
  "Kunde A / Projekt B / Arbeitspaket C") is replaced by four side-by-side
  selects that filter each other client-side. Changing a parent narrows the
  child options and clears a stale child selection. The last select is still
  the real form field (`name="task_id"`), so controllers and the submit flow
  don't change. Used on the dashboard quick-timer form and the manual-entry
  form (new + edit). Lives in `views/partials/task_picker.php` + a small
  `initTaskPickers` IIFE in `assets/app.js` (no inline JS — strict CSP stays
  strict).

### Added
- **Side-panel brand mark**: the FelixSchallerCOM wordmark sits above the
  rotating carousel, implemented as a `mask-image` so it renders light on
  the dark side-panel background without a second asset and without inline
  styles that would trip the strict CSP.

### Changed
- **Side-panel feed endpoint has a sensible default** so a fresh install serves
  HTML creatives out of the box, without needing a `banners` block in
  `config.php`. `Banners::endpoint()` now falls back to
  `https://assets.felixschaller.com/feed.json` (ad-blocker-neutral host) when
  the operator has not configured one; previously it fell back to an empty
  string, which silently kept the carousel on the bundled offline SVG set.
- **Side-panel is a full-height, 200 px fixed rail on the right viewport
  edge**: the main content column reserves the 200 px via `padding-right`
  instead of a grid column, and the aside itself is `position: fixed` from
  below the topbar to the viewport bottom. The visible creative stretches to
  fill the whole slot (no more fixed 1:2 aspect-ratio inside a short card),
  dots are overlaid at the bottom edge. Dead `.sp-head`/`.sp-label`/
  `.sp-toggle` CSS from the retired collapsible header is gone, along with a
  duplicated `.shell.has-aside`/`.sp-*` block left behind by the back-merge in
  #77.

## [0.6.0] — 2026-10-04

### Added
- Side-panel now also renders **HTML banners as sandboxed `<iframe>`s** (in
  addition to image/SVG), so creatives can be fluid (adapt to the slot) and carry
  their own clickable links. A feed item may have an `image` or an `iframe` URL;
  `iframe` URLs are validated against the same first-party allow-list, and the
  CSP gains `frame-src`/`child-src` for the banner host(s) (derived from
  `banners.allowed_hosts`, so HTML banners load without further config).
- **Arbeitspaket (Workpackage) layer** between projects and tasks
  (fixes #65). Hierarchy becomes **Kunde → Projekt → Arbeitspaket →
  Aufgabe**, matching Pro so CSV exports/imports stay portable between
  editions.
  - New `work_packages` table (SQLite + MySQL) + nullable
    `work_package_id` FKs on `tasks` and `time_entries` (denormalized
    for the same reason as `project_id`/`client_id`).
  - Idempotent migration (`schema/migrations/2026-10-04-01-work-
    packages.php`): CREATE TABLE IF NOT EXISTS, column-exists guards
    around ALTER TABLE for upgrading installs, and a transactional
    backfill that seeds a default "Allgemein" work package per project
    and remaps every existing task + time entry to it. Zero-touch for
    live installations.
  - New admin nav entry **Arbeitspakete** between Projekte and
    Aufgaben; CRUD view at `?r=workpackages` under
    `structure.manage`.
  - Task form grows an "Arbeitspaket" select; the entries form
    option-groups tasks by *Kunde / Projekt / Arbeitspaket* so the
    hierarchy is visible when picking.
  - CSV export adds `work_package_code` and `work_package_name`
    columns. CSV import still accepts files without these columns —
    tasks land in the project's default "Allgemein" WP (backwards
    compat for existing exports and third-party CSVs).
- **Pro-feature teaser pages.** Four new nav entries — Rechnungen,
  Angebote, Budget, Rollen Pro — open dimmed read-only mockups of the
  features that only exist in Timeminator Pro. Each page carries a
  sticky upsell banner on the right edge linking to `pro_url`. No data
  is written, nothing is sent; the mockups are seeded from the user's
  real clients / projects where available so the preview looks
  plausible. All inline positioning (budget progress bars) is emitted
  into nonce-authorized `<style>` blocks so the strict CSP stays strict.
- `LoginThrottle::retryAfterSeconds($username, $ip)` — precise upper
  bound in seconds until whichever locked bucket clears first; used to
  fill the `Retry-After` header.
- **Dockerfile + docker-compose.yml** for zero-infrastructure local
  evaluation and self-hosting. Image is `php:8.3-apache` with PDO
  (MySQL and SQLite), zip for the in-app updater and mod_rewrite
  enabled — the same shape as a typical PHP shared host. Two Compose
  profiles: `sqlite` (single service) and `mysql` (app + MariaDB).
  `data/` is persisted on a named volume. The project remains
  Composer-free at install time: `composer.json` and `vendor/` are
  excluded from the build context via `.dockerignore`. README gains a
  "Run it in Docker" section (fixes #19).
- **Update banner.** Admins see a small "new version available" panel
  under the top bar when the release manifest reports a newer version.
  Three actions: **Ignorieren** (dismiss for this session — comes back
  next login), **Ueberspringen** (skip this specific version until a
  newer one appears; persisted globally), **Update** (jump to
  Admin → System to apply). All buttons are forms with CSRF tokens; no
  inline JS. The banner respects `Updater::isDisabled()` and stays
  hidden for non-admins.
- **Opportunistic update check.** The layout partial triggers
  `Updater::opportunisticCheck()` once every 24 h per install (throttled
  by the cache timestamp). Silent on failure — a page never breaks
  because the release manifest is unreachable.
- **`.php` data migrations.** `Updater::runMigrations()` now picks up
  both `.sql` and `.php` files from `schema/migrations/<driver>/`. PHP
  migrations are `require`d in an isolated closure and receive access
  to `DB` and `Settings` — for backfills that cannot be expressed as
  one SQL statement. Applied migrations are tracked by basename in
  `Settings['applied_migrations']` as before, so an existing install is
  unaffected.
- **`docs/schema-migrations.md`.** Documents the migration naming
  convention (`YYYY-MM-DD-NN-slug.<ext>`), the additive-by-default
  policy, the `.php` migration flow and the pre-1.0 compatibility
  contract.
- **`referrer_or_default()` helper.** Same-origin-only redirect helper
  for the new dismiss/skip flow — keeps the admin on whatever page they
  were on instead of jumping to the dashboard.
- Community banner carousel with server-side feed loading, offline fallback and
  opt-outable telemetry (fixes #22). A slim, collapsible banner column on the
  right of the main layout rotates through FelixSchallerCOM services, tools and
  news:
  - Creatives are loaded **server-side** from a configurable subdomain
    (`banners.endpoint`, default `https://banners.felixschaller.com/feed.json`)
    through a first-party route (`index.php?r=banners`), so the strict default
    CSP (`connect-src 'self'`) needs no exception. The fetch is async and never
    blocks page rendering, and results are cached for `banners.cache_ttl`.
  - On any network failure the app falls back to the **bundled default set** in
    `assets/banners/default.json`, so the slot is never empty or broken on an
    isolated server.
  - Every creative is sanitized: links are accepted only as `https`
    `felixschaller.com` URLs and open with `rel="noopener noreferrer"`; images
    only as same-origin assets or `https` `felixschaller.com` URLs.
  - A small anonymized usage signal rides along with each feed refresh (app
    version, a random installation id stored in `data/settings.json`, a salted
    hash of it, and a truncated request IP). **No time-tracking data is ever
    sent.** Each field is switchable under `banners.telemetry` in `config.php`.
  - **Admin → System → Community-Banner & Telemetrie** adds runtime toggles:
    show/hide the column (`banner_visible`, default on), a master telemetry
    opt-out (`banner_telemetry`), and an endpoint override.
  - Set `banners['enabled'] => false` in `config.php` to remove the whole
    feature and its telemetry (the Pro edition ships it off).
  - Documented in `docs/BANNERS.md`.
  - Creatives are portrait "skyscraper" (300x600) SVGs with the real brand
    logos embedded. Bundled set covers the FelixSchallerCOM brand portfolio:
    AI Transformation ("AI Maturity Made Right"), Fractional & Interim
    Deep-Tech, the XIXUM AI-maturity assessment (xixum.ai), AF-AX
    ("the wing that never stalls", af-ax.com, logo + eVTOL-photo variant), and
    Timeminator Pro.
  - The feed link/image allow-list is configurable via `banners.allowed_hosts`
    (default `felixschaller.com`, `xixum.ai`, `af-ax.com`; subdomains included);
    foreign links/images are stripped. Images may be a same-origin asset, an
    `https` first-party URL, or an inline `data:image/*` URI, so remote
    creatives render under the strict default CSP without changes.
  - Default feed endpoint is `https://assets.felixschaller.com/feed.json`.

### Changed
- **Banner slot renamed to a side-panel** (ad-blocker-neutral: no "banner"
  anywhere in element classes, ids, or the fetch URL). Element ids /
  classes are now `#sidepanel` / `.sp-*`, the first-party fetch route is
  `?r=sidepanel`, and the live feed subdomain migrated from
  `banner.felixschaller.com` to `assets.felixschaller.com` so content-
  blocking filter lists stop disappearing the whole column. Config keys
  (`banners.*`) and the admin UI label ("Anzeige") are unchanged.
- **PromoFeed system retired.** The provisional `src/PromoFeed.php` +
  `views/partials/promo_sidebar.php` + `assets/promo-fallback.json`
  wiring (branch-only) is superseded by the `Banners` + `#sidepanel`
  carousel which supports both `image` creatives and sandboxed HTML
  `iframe` banners.
- **LoginThrottle now escalates the lockout window for repeat offenders**
  in a 24 h horizon: 15 min → 1 h → 4 h → 24 h. The first lockout stays
  at the baseline 15 min; every subsequent lockout inside the horizon
  climbs one rung. Message copy reflects the actual wait ("… in 1 Stunde
  erneut versuchen") (fixes #38).
- `ctrl_login` now returns **HTTP 429 Too Many Requests** with a
  `Retry-After: <seconds>` header when `LoginThrottle` refuses a login.
  The German error string in the page body stays unchanged, so the
  human path is identical; the change is for monitoring probes, health
  checks and retry scripts (fixes #37).
- `asset()` now appends a cache-busting `?v=<filemtime>` query string to
  every `assets/*` URL (CSS/JS/images) so browsers pick up a changed file
  immediately after a deploy — including a one-off hotfix via `scp`, not
  just a version bump. Falls back to `app_version()` when the file is not
  found on disk (#78).
- `.gitignore` now excludes runtime artifacts under `data/` (`settings.json`,
  `*.json`, `*.log`) so per-install state and logs stay out of the repo.
- `docs/ISSUES.md` and the README privacy section describe the banner carousel
  and its telemetry.

### Config
- New `banners` block in `config.sample.php` (`enabled`, `endpoint`,
  `cache_ttl`, `telemetry.*`, `hash_salt`). Pre-1.0: this is an additive,
  optional block; existing installs keep working with the Community defaults.

## [0.5.0] — 2026-09-29

Big rollup. All the work under `[Unreleased]` since 0.2.0 lands here in one
release. Highlights: dark mode, login brute-force protection, strict CSP,
CSV import + export, updater integrity + rollback, installer endpoint
control, PHPUnit suite, repo-hygiene docs.

### Added
- Dark mode via `prefers-color-scheme`, with a manual override hook
  (`data-theme="light|dark"` on the document root). Palette moved into
  CSS custom properties on `:root`; the canvas chart renderer reads
  `--panel`, `--ink`, `--muted`, `--line`, `--brand` from the theme so
  the charts follow (fixes #18).
- Login brute-force protection: rolling-window lockout per username
  (5 fails / 15 min) and per IP (20 fails / 15 min), with a progressive
  backoff (300 ms → 3 s) before the lockout trips. Failed attempts are
  logged to a new `login_attempts` table (fresh installs from the
  schema, existing v0.1/v0.2 installations from
  `schema/migrations/<driver>/`), old rows are pruned opportunistically,
  and a successful login clears its user's failure record. New
  `client_ip()` helper respects a `trusted_proxies` allow-list from
  config so `X-Forwarded-For` is only honoured behind a listed peer
  (fixes #7).
- Security response headers on every response: a strict
  Content-Security-Policy (`script-src 'self'`, `style-src 'self'
  'nonce-…'`, `style-src-attr 'none'` — no `'unsafe-inline'`),
  X-Content-Type-Options, X-Frame-Options, Referrer-Policy,
  Permissions-Policy and — under HTTPS — HSTS. Wired into `app_boot`
  and `install.php`. Overridable per-host via a `csp` key in
  `config.php` (fixes #8).
- Installer exposes the update-manifest URL and the registration
  endpoint as editable fields behind an "Erweitert" section (defaults
  pre-filled), plus check boxes to disable the update check and the
  registration outright. Admin → System gains a matching "Endpoints"
  form so the same overrides can be edited later without touching
  `config.php`; overrides live in `settings.json` (fixes #12).
- CSV / JSON export of time entries at `?r=entries_export`, honouring the
  existing filter bar and streaming stable columns (client and project
  codes included so the exported file round-trips back through the
  importer). Admins may pass `all=1` to export every user's entries
  (fixes #15).
- CSV import (Admin → Import): upload with an auto-detected `,`/`;`
  delimiter, a per-row preview showing which entries will be inserted
  and which are skipped (unknown client / project / task / user, or a
  bad timestamp), and confirm-to-write. Each import creates one
  `import_batches` row and tags every inserted `time_entries` row with
  its `batch_id`. Batches can be rolled back as a unit from the same
  screen. New permission `admin.imports` (fixes #16).
- Updater now verifies the SHA-256 of every downloaded release archive
  against a sibling `<zip>.sha256` or a `SHA256SUMS` asset from the
  release before extracting. A mismatch fails the update; a release
  that ships no checksum at all logs a warning by default and hard-
  fails when `require_release_checksum` is set in config (fixes #2).
- Updater now prunes stale files inside `src/`, `views/`, `assets/`
  and `schema/` that used to exist locally but are no longer part of
  the release. Top-level custom files and everything under `data/`,
  `config.php`, `.git`, `vendor/` and `.phpunit.cache/` stay untouched
  (fixes #3).
- Updater takes a full snapshot of every file it is about to overwrite
  or prune into `data/backup_<ts>/` and restores from it on any failure
  during the copy / prune / migration phase, so a half-written update
  never leaves the site broken. On success the backup manifest is kept
  in Settings, and `Updater::rollbackLast()` lets a future admin action
  restore the previous version (fixes #4).
- `SECURITY.md` with a private vulnerability-reporting policy, supported
  versions, response-time expectations, and scope (fixes #9).
- `CONTRIBUTING.md` restating the "no Composer, no build step" constraint,
  the coding conventions, and the branch model (fixes #10).
- GitHub issue templates (`bug_report.yml`, `feature_request.yml`) and
  `config.yml` routing security reports to the private-advisory flow
  (fixes #10).
- `PULL_REQUEST_TEMPLATE.md` with a manual smoke-test section and a
  release-readiness checklist (fixes #10).
- This `CHANGELOG.md`, following Keep a Changelog (fixes #11).
- GitHub Actions CI workflow: a `php -l` sweep across the codebase, the
  PHPUnit test suite on a matrix of PHP 8.1 / 8.2 / 8.3 / 8.4, and a smoke
  check that a fresh SQLite install boots the login screen and emits the
  security response headers (fixes #13).
- Initial PHPUnit test suite under `tests/`: `Stats` math (work-day
  boundary, track fallback, aggregate sums, day series), helpers (`h()`,
  `cfg()`, `client_ip()` proxy hardening) and `LoginThrottle` behaviour
  (per-user and per-IP lockouts, `clearForUser`, `prune()` horizon).
  Kept Composer-free — the phar is downloaded on demand, the app itself
  ships no `vendor/` (fixes #14).

### Changed
- README no longer claims that CSV imports are rollbackable — no import
  feature ships in this edition yet (fixes #6). The wiki
  [Data Model](https://github.com/freshNfunky/Timeminator-Community/wiki/Data-Model)
  page carries the same correction.
- `DB::applySqlFile` now uses a proper SQL statement splitter that
  respects single-, double- and backtick-quoted strings and both `--`
  and `#` line comments and `/* … */` block comments, so future
  migrations with non-trivial bodies apply correctly (fixes #5).
- Views no longer carry `onclick=` / `onsubmit=` / `onchange=` or
  `style=""` attributes; `app.js` no longer sets `element.style.foo`.
  A per-request CSP nonce authorizes one `<style>` block in the layout
  that assigns dynamic client / project colors to `.dot[data-color=…]`
  elements. This lets the default CSP drop `'unsafe-inline'` from both
  `script-src` and `style-src` (finishes #8).

### Fixed
- Administrators can now delete other users' time entries.
  `Repo::deleteEntry` previously enforced `user_id = current_user`,
  silently blocking admins for entries they did not own — inconsistent
  with edit, which already respected the admin bypass (fixes #1).

## [0.2.0] — 2026-09-28

### Added
- `CODE_OF_CONDUCT.md` (Contributor Covenant v2.1) with a private
  enforcement contact.
- Public GitHub repository at
  <https://github.com/freshNfunky/Timeminator-Community>.
- Branch protection on `main` (linear history, PR required) and `develop`
  (PR required).
- Community wiki with installation, updating, security, data-model, Nginx,
  FAQ, troubleshooting, and Community-vs-Pro pages, in English and German.

## [0.1.0] — 2026-09-26

### Added
- First public edition. Self-hosted, project-based time tracking with a
  live start/stop timer and manual bookings.
- Data model: clients → projects → tasks → time entries, with
  denormalized `client_id` / `project_id` on entries for history stability.
- Statistics: hours per project and client, time series (day / week /
  month), two-group comparison, and a saved, fully generic "proof" view
  with an optional cutover date.
- Web installer (`install.php`) that verifies requirements, provisions the
  schema, seeds default roles, and creates the first admin.
- In-app updater against GitHub Releases, preserving `config.php` and
  `data/` across updates.
- One code base for MySQL / MariaDB and SQLite.
- Login with role-based permissions (admin, user, custom roles).
- CSRF tokens, prepared statements, bcrypt password hashing, `.htaccess`
  rules denying `config.php`, `data/`, and schema files from the web.
- Nginx sample configuration under `docs/nginx.conf.sample`.

### Note
- The initial commit message reads "v1.0.0" — the actual release line is
  0.x. This is a cosmetic mislabel; the on-disk `VERSION` file is the
  source of truth.

[Unreleased]: https://github.com/freshNfunky/Timeminator-Community/compare/v0.6.0...HEAD
[0.6.0]: https://github.com/freshNfunky/Timeminator-Community/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/freshNfunky/Timeminator-Community/compare/v0.2.0...v0.5.0
[0.2.0]: https://github.com/freshNfunky/Timeminator-Community/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/freshNfunky/Timeminator-Community/releases/tag/v0.1.0
