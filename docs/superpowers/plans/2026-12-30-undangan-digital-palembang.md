# Aplikasi Undangan Digital Budaya Palembang Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a complete, production-grade Laravel 12 digital invitation web application featuring Palembang cultural design heritage (5 distinct invitation templates), an Admin SaaS management & analytics dashboard (manual unique-code distribution, Excel import/export, PDF reports), and an interactive mobile-first recipient invitation experience with RSVP and guestbook.

**Architecture:** Modular Laravel 12 monolith running on PHP 8.4 and MySQL 8.4. Admin interfaces use clean SaaS Blade layouts styled with Tailwind CSS v4 (`@theme` Palembang Songket tokens) and Alpine.js; the 5 Palembang invitation themes are isolated into dedicated Blade template files backed by custom line-art SVG cultural ornament components, Vanilla JS/Alpine cover-opening transitions, and CSRF-protected JSON `fetch` + SweetAlert2 interactions for RSVP and guestbook submissions.

**Tech Stack:** Laravel 12, PHP 8.4, MySQL 8.4, Blade, Tailwind CSS v4, Vite, Alpine.js, SweetAlert2, `phpoffice/phpspreadsheet`, `barryvdh/laravel-dompdf`, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-30-undangan-digital-palembang-design.md`

## Global Constraints

- Runtime: PHP 8.4 (`C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe`), Laravel 12, MySQL 8.4 (`undangandigital` database).
- Styling: Tailwind CSS v4 CSS-first configuration (`@import "tailwindcss";` and `@theme` in `resources/css/app.css`, no deprecated v3 utilities).
- Color Palette: Maroon `#641E2B`, Gold `#C5A04F`, Cream `#F5EBD8`, Dark Brown `#382820`, Ivory `#FFFDF7`, Emerald `#174D3D`.
- Typography & Icons: `Cormorant Garamond` / `Playfair Display` + `Plus Jakarta Sans`; clean SVG line icons & custom Palembang cultural SVGs only (zero emojis or cheap clipart).
- Distribution Rule: No third-party WhatsApp API; every guest receives a non-sequential cryptographic unique code (`[PREFIX4]-[6_NON_AMBIGUOUS_ALPHANUM]`, never exposing DB IDs) for manual sharing by Admin (copy link, copy invitation message, manual sent-status toggle, optional client-side `wa.me` browser link).
- Security: Admin login + `role:admin` middleware on `/admin/*`; no login for recipients; `FormRequest` validation, CSRF protection, escaped output, and `throttle:15,1` on public POST endpoints.

## Review Focus

1. **Changing RSVP from `attending` (with `total_guests > 0`) to `not_attending` or `uncertain` while submitting a non-zero `total_guests` payload:** Backend must force `total_guests = 0` and update the single RSVP row in place so attendance totals are never inflated (pinned in Task 5).
2. **Submitting RSVP or guestbook message after Admin deactivates `invitation.is_active` or `event.is_active`:** POST endpoints must re-verify active state and reject with HTTP 403 rather than saving stale submissions (pinned in Task 5).
3. **Repeatedly refreshing `/invitation/{unique_code}` within the same browser session:** First open sets `opened_at` and records a view, while refreshes within 15 minutes in the same session do not increment `visit_count` or insert duplicate `invitation_views` rows; Admin preview never records views (pinned in Tasks 2 & 4).
4. **Importing `.xlsx`/`.csv` spreadsheets containing trailing blank rows, formatted WhatsApp numbers (`0812-3456-7890`), or uploading non-spreadsheet files:** Blank rows are skipped without failing valid rows, phone numbers are normalized cleanly, and non-spreadsheet uploads fail gracefully with validation errors (pinned in Task 3).
5. **Pasting raw `<iframe>` HTML snippets or unsafe URLs (`javascript:...` / `<script>`) into `google_maps_embed`:** Sanitizer extracts only a safe `https://` Google Maps embed URL (or stores `null` / fails validation) so rendered invitations never suffer broken markup or stored XSS (pinned in Task 2).

---

## File Structure Map

- **Database & Models**
  - `database/migrations/0001_01_01_000000_create_users_table.php` (includes `role` column indexed, default `'admin'`)
  - `database/migrations/2026_12_30_000001_create_invitation_templates_table.php`
  - `database/migrations/2026_12_30_000002_create_events_table.php`
  - `database/migrations/2026_12_30_000003_create_event_galleries_table.php`
  - `database/migrations/2026_12_30_000004_create_guests_table.php`
  - `database/migrations/2026_12_30_000005_create_invitations_table.php`
  - `database/migrations/2026_12_30_000006_create_rsvps_table.php`
  - `database/migrations/2026_12_30_000007_create_guest_messages_table.php`
  - `database/migrations/2026_12_30_000008_create_invitation_views_table.php`
  - `app/Models/{User,InvitationTemplate,Event,EventGallery,Guest,Invitation,Rsvp,GuestMessage,InvitationView}.php`
  - `database/seeders/{TemplateSeeder,PalembangDemoSeeder,DatabaseSeeder}.php`
- **Services & Security**
  - `app/Http/Middleware/EnsureUserIsAdmin.php`
  - `app/Services/InvitationCodeGenerator.php`
  - `app/Services/MapsEmbedSanitizer.php`
  - `app/Services/GuestSpreadsheetService.php`
  - `app/Services/CalendarLinkService.php`
  - `app/Services/ReportExportService.php`
- **Controllers & FormRequests**
  - `app/Http/Controllers/Auth/LoginController.php`
  - `app/Http/Controllers/Admin/{DashboardController,EventController,TemplateController,GuestController,InvitationActionController,GuestMessageAdminController,ReportController}.php`
  - `app/Http/Controllers/PublicInvitationController.php`
  - `app/Http/Requests/Admin/{StoreEventRequest,UpdateEventRequest,StoreGuestRequest,UpdateGuestRequest,ImportGuestsRequest}.php`
  - `app/Http/Requests/Public/{SubmitRsvpRequest,SubmitGuestMessageRequest}.php`
- **Views & Frontend Assets**
  - `resources/css/app.css`, `resources/js/app.js`, `resources/js/invitation.js`
  - `resources/views/layouts/{admin,auth,invitation-base}.blade.php`
  - `resources/views/auth/login.blade.php`
  - `resources/views/admin/dashboard.blade.php`
  - `resources/views/admin/events/{index,create,edit,show}.blade.php`
  - `resources/views/admin/templates/index.blade.php`
  - `resources/views/admin/guests/{index,edit}.blade.php`
  - `resources/views/admin/reports/{index,pdf}.blade.php`
  - `resources/views/components/ornament/{songket-pattern,songket-corner,rumah-limas,ampera-bridge,palembang-carving,melati-divider}.blade.php`
  - `resources/views/invitation/{inactive,partials/rsvp-guestbook,partials/countdown-actions}.blade.php`
  - `resources/views/invitation/templates/{palembang-royal-songket,palembang-modern-heritage,sriwijaya-classic,ampera-elegant,songket-minimalist}.blade.php`

---

### Task 1: Foundation, MySQL Schema, Eloquent Models, Code Generator & Admin Auth RBAC

**Files:**
- Create: Laravel 12 project root (preserving `docs/`), `.env`, `app/Http/Middleware/EnsureUserIsAdmin.php`, `app/Services/InvitationCodeGenerator.php`, `app/Http/Controllers/Auth/LoginController.php`
- Create: All 8 domain migrations (`2026_12_30_000001`..`000008`) + modify `create_users_table` migration for `role`
- Create: `app/Models/{InvitationTemplate,Event,EventGallery,Guest,Invitation,Rsvp,GuestMessage,InvitationView}.php` & update `app/Models/User.php`
- Create: `database/seeders/TemplateSeeder.php`, `resources/views/layouts/auth.blade.php`, `resources/views/auth/login.blade.php`, `resources/css/app.css`, `resources/js/app.js`
- Modify: `bootstrap/app.php`, `routes/web.php`
- Test: `tests/Feature/AuthAndRbacTest.php`

**Interfaces:**
- Produces:
  - Middleware alias `'role'` (`EnsureUserIsAdmin::class`, checks `$request->user()?->role === $role`, aborts 403 when authenticated with wrong role, redirects `/login` when guest).
  - `InvitationCodeGenerator::generate(string $guestName): string` returning unique `[PREFIX4]-[6_CHARS]` from alphabet `ABCDEFGHJKLMNPQRSTUVWXYZ23456789` verified unique against `invitations.unique_code`.
  - Eloquent models with typed relationships: `Event` (`belongsTo` `user`, `template`; `hasMany` `galleries`, `guests`, `invitations`, `rsvps`, `guestMessages`, `views`), `Guest` (`belongsTo` `event`; `hasOne` `invitation`), `Invitation` (`belongsTo` `event`, `guest`; `hasOne` `rsvp`; `hasMany` `guestMessages`, `views`), plus `TemplateSeeder` seeding the 5 Palembang templates (`palembang-royal-songket`, `palembang-modern-heritage`, `sriwijaya-classic`, `ampera-elegant`, `songket-minimalist`).

- [ ] **Step 1: Start local MySQL 8.4, create databases, scaffold Laravel 12 & install dependencies**

Start Laragon's `mysqld.exe` if port 3306 is not listening, create MySQL databases `undangandigital` and `undangandigital_test`, scaffold Laravel 12 while keeping `docs/`, initialize `git`, install Composer packages `phpoffice/phpspreadsheet` and `barryvdh/laravel-dompdf`, and install NPM packages `alpinejs` and `sweetalert2`. Configure `.env` for MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=undangandigital`) and `phpunit.xml` for isolated testing (`undangandigital_test` or SQLite/MySQL test DB).

- [ ] **Step 2: Write failing auth, RBAC, schema & unique-code tests in `tests/Feature/AuthAndRbacTest.php`**

```php
public function test_guest_cannot_access_admin_dashboard(): void
{
    $this->get('/admin/dashboard')->assertRedirect('/login');
}

public function test_non_admin_user_receives_403_on_admin_routes(): void
{
    $user = User::factory()->create(['role' => 'viewer']);
    $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
}

public function test_admin_can_login_and_logout(): void
{
    $admin = User::factory()->create(['email' => 'admin@palembang.id', 'role' => 'admin']);
    $this->post('/login', ['email' => 'admin@palembang.id', 'password' => 'password'])
        ->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($admin);
    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
}

public function test_invitation_code_generator_produces_unique_non_ambiguous_codes(): void
{
    $generator = app(\App\Services\InvitationCodeGenerator::class);
    $code = $generator->generate('Arif Budiman');
    $this->assertMatchesRegularExpression('/^ARIF-[A-HJ-NP-Z2-9]{6}$/', $code);
}
```

- [ ] **Step 3: Run test to verify it fails**

Run: `php artisan test --filter=AuthAndRbacTest`
Expected: FAIL (missing routes, middleware, and `InvitationCodeGenerator`).

- [ ] **Step 4: Implement migrations, Eloquent models, `TemplateSeeder`, `InvitationCodeGenerator`, `EnsureUserIsAdmin`, `LoginController`, Tailwind v4 `@theme` & Palembang login UI**

Configure `resources/css/app.css` with `@import "tailwindcss";` and `@theme` tokens (`--color-songket-maroon: #641E2B`, `--color-songket-gold: #C5A04F`, `--color-songket-cream: #F5EBD8`, `--color-songket-brown: #382820`, `--color-songket-ivory: #FFFDF7`, `--color-sriwijaya-emerald: #174D3D`, serif/sans font families). Implement all 9 migrations with foreign keys and indexes per Spec §5.C, models with `$fillable` and `casts()`, middleware registration in `bootstrap/app.php`, throttled `POST /login` (`throttle:5,1`), `POST /logout`, and placeholder `GET /admin/dashboard` protected by `['auth', 'role:admin']`.

- [ ] **Step 5: Run migrations and tests to verify they pass**

Run: `php artisan migrate:fresh --seed && php artisan test --filter=AuthAndRbacTest`
Expected: PASS (4 passed).

- [ ] **Step 6: Commit**

```bash
git add .
git commit -m "feat: scaffold Laravel 12, Palembang schema, models, and admin RBAC auth"
```

---

### Task 2: Admin SaaS Dashboard, Event Management, Cultural Settings & Template Preview

**Files:**
- Create: `app/Services/MapsEmbedSanitizer.php`
- Create: `app/Http/Requests/Admin/{StoreEventRequest,UpdateEventRequest}.php`
- Create: `app/Http/Controllers/Admin/{DashboardController,EventController,TemplateController}.php`
- Create: `resources/views/layouts/admin.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/events/{index,create,edit,show}.blade.php`, `resources/views/admin/templates/index.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminEventAndPreviewTest.php`

**Interfaces:**
- Consumes: `Event`, `EventGallery`, `InvitationTemplate`, `Invitation`, `Rsvp` models and `['auth', 'role:admin']` middleware from Task 1.
- Produces:
  - `MapsEmbedSanitizer::sanitize(?string $input): ?string` extracting `src` if an `<iframe>` is pasted and allowing only `https://www.google.com/maps/...` or `https://maps.google.com/...` URLs (returns `null` otherwise).
  - Admin routes: `GET /admin/dashboard`, `Route::resource('/admin/events', EventController::class)->names('admin.events')`, `DELETE /admin/events/{event}/galleries/{gallery}`, `GET /admin/templates` (`admin.templates.index`), and `GET /admin/events/{event}/preview` (`admin.events.preview`, accepts optional `?template={slug}` and passes `$isPreview = true` to the invitation renderer).

- [ ] **Step 1: Write failing tests in `tests/Feature/AdminEventAndPreviewTest.php`**

Include assertions for:
1. Dashboard displays exact real counts (total invitations, sent invitations, opened invitations, total RSVPs, attending guest pax sum, and active events).
2. Admin creates an `Event` across the 7 supported types (`wedding`, `birthday`, `official`, `seminar`, `graduation`, `thanksgiving`, `family`) with rundown JSON items, cover & gallery uploads (`UploadedFile::fake()->image(...)`), and Palembang cultural greeting + pantun.
3. `google_maps_embed` pasted as `<iframe src="https://www.google.com/maps/embed?pb=123"></iframe>` is stored cleanly as `https://www.google.com/maps/embed?pb=123`, while `<iframe src="javascript:alert(1)"></iframe>` or `<script>evil()</script>` is stripped to `null`.
4. `GET /admin/events/{event}/preview?template=sriwijaya-classic` returns 200 for Admin even when `event.is_active` is `false` and creates `0` rows in `invitation_views`.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=AdminEventAndPreviewTest`
Expected: FAIL.

- [ ] **Step 3: Implement `MapsEmbedSanitizer`, FormRequests, `DashboardController`, `EventController`, `TemplateController` & Admin SaaS Blade views**

Use `withCount` / `withSum` aggregates in `DashboardController` (zero N+1 queries in Blade). Build the clean SaaS sidebar/topbar layout (`layouts/admin.blade.php`) with refined Songket Maroon/Gold/Ivory accents, Alpine.js dynamic rundown repeater and Palembang Adat/Pantun preset helper buttons in `events/create` & `events/edit`, storage symlink handling for cover/gallery images, and `TemplateController` catalog with template switching & live preview triggers. Wire `admin.events.preview` to render a minimal preview view stub until Task 4 upgrades the 5 full templates.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=AdminEventAndPreviewTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add admin SaaS dashboard, event CRUD with Palembang culture settings, and theme preview"
```

---

### Task 3: Guest Management, Unique Links, Manual Delivery Workflow & Excel Import/Export

**Files:**
- Create: `app/Services/GuestSpreadsheetService.php`
- Create: `app/Http/Requests/Admin/{StoreGuestRequest,UpdateGuestRequest,ImportGuestsRequest}.php`
- Create: `app/Http/Controllers/Admin/{GuestController,InvitationActionController}.php`
- Create: `resources/views/admin/guests/{index,edit}.blade.php`
- Modify: `routes/web.php`, `resources/views/admin/events/show.blade.php`
- Test: `tests/Feature/AdminGuestAndImportTest.php`

**Interfaces:**
- Consumes: `Event`, `Guest`, `Invitation`, `InvitationCodeGenerator` from Task 1.
- Produces:
  - `GuestSpreadsheetService::import(Event $event, UploadedFile $file): array{imported:int, skipped:int}` supporting `.xlsx` and `.csv`, skipping blank rows, normalizing phone numbers (`08...` -> `628...` digits), and automatically creating `Guest` + `Invitation` records in a DB transaction.
  - `GuestSpreadsheetService::downloadTemplate(): StreamedResponse` and `GuestSpreadsheetService::exportGuests(Event $event): StreamedResponse` (includes guest details, unique code, personal invitation URL, delivery status, and RSVP status).
  - Routes under `admin.`: `GET/POST /admin/guests`, `GET/PUT/DELETE /admin/guests/{guest}`, `POST /admin/events/{event}/guests/import`, `GET /admin/guests/template-excel`, `GET /admin/events/{event}/guests/export`, `PATCH /admin/invitations/{invitation}/toggle-active`, `PATCH /admin/invitations/{invitation}/toggle-sent`, `PATCH /admin/invitations/{invitation}/regenerate-code`, `POST /admin/invitations/bulk-mark-sent`.

- [ ] **Step 1: Write failing tests in `tests/Feature/AdminGuestAndImportTest.php`**

Include assertions for:
1. Creating a guest automatically creates an `Invitation` with `unique_code` matching `/^[A-Z]{2,4}-[A-HJ-NP-Z2-9]{6}$/` (not equal to `$guest->id`), default `delivery_status = 'pending'`, and `is_active = true`.
2. Toggling `toggle-active`, `toggle-sent` (sets `delivery_status = 'sent'` and `sent_at`), `bulk-mark-sent`, and `regenerate-code` updates state properly.
3. Uploading a real `.xlsx` generated in-test via `PhpSpreadsheet` with 2 valid rows + 2 blank trailing rows imports 2 guests with unique invitation codes and skips 2 rows (`imported: 2, skipped: 2`), normalizing `0812-3456-7890` to `6281234567890`.
4. Uploading a fake `.txt`/`.exe` disguised file to `import` fails validation cleanly (HTTP 302/422) without throwing a 500 exception.
5. `GET /admin/events/{event}/guests/export` streams a valid `.xlsx` containing the guest's personal `/invitation/{unique_code}` URL.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=AdminGuestAndImportTest`
Expected: FAIL.

- [ ] **Step 3: Implement `GuestSpreadsheetService`, controllers, FormRequests & Guest Management UI**

Build the Guest Management UI (`admin/guests/index.blade.php` and integrated tab in `admin/events/show.blade.php`) with filters (event, guest category, delivery status, RSVP status, search), one-click **Salin Link**, **Salin Pesan Undangan Personal** (copies formatted Bahasa Indonesia invitation note with guest name & personal URL + SweetAlert2 toast), manual **Tandai Terkirim** toggle & bulk action, active/inactive link switch, optional `wa.me` browser shortcut when WhatsApp number is present, and modal for Excel Import + Template Download.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=AdminGuestAndImportTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add guest management, unique link controls, manual delivery tools, and Excel import/export"
```

---

### Task 4: Palembang Cultural SVG Components & 5 Distinct Public Invitation Templates

**Files:**
- Create: `app/Services/CalendarLinkService.php`
- Create: `app/Http/Controllers/PublicInvitationController.php` (display + `.ics` download)
- Create: `resources/views/components/ornament/{songket-pattern,songket-corner,rumah-limas,ampera-bridge,palembang-carving,melati-divider}.blade.php`
- Create: `resources/views/layouts/invitation-base.blade.php`, `resources/views/invitation/inactive.blade.php`
- Create: `resources/views/invitation/partials/{countdown-actions,rsvp-guestbook,cultural-quote,rundown-gallery}.blade.php`
- Create: `resources/views/invitation/templates/{palembang-royal-songket,palembang-modern-heritage,sriwijaya-classic,ampera-elegant,songket-minimalist}.blade.php`
- Create: `resources/js/invitation.js`
- Modify: `routes/web.php`, `app/Http/Controllers/Admin/EventController.php` (connect `preview` to real template views), `vite.config.js`
- Test: `tests/Feature/PublicInvitationDisplayTest.php`

**Interfaces:**
- Consumes: `Event`, `Invitation`, `InvitationTemplate`, `InvitationView`, `Rsvp`, `GuestMessage` from Tasks 1–3.
- Produces:
  - Public routes: `GET /invitation/{code}` (`invitation.show`) and `GET /invitation/{code}/calendar.ics` (`invitation.ics`).
  - `CalendarLinkService::googleCalendarUrl(Event $event): string` and `CalendarLinkService::icsContent(Event $event): string`.
  - Session-debounced visit tracking (`session("viewed_invitation_{$invitation->id}")` with 15-minute timestamp window): sets `opened_at` if null, updates `last_opened_at`, increments `visit_count`, and inserts `InvitationView`.

- [ ] **Step 1: Write failing tests in `tests/Feature/PublicInvitationDisplayTest.php`**

Include assertions for:
1. Visiting `/invitation/{unique_code}` displays the recipient's personal name, event title, organizer, location, rundown items, dress code, and renders the specific layout signature for each of the 5 templates (`data-template="palembang-royal-songket"`, `palembang-modern-heritage`, `sriwijaya-classic`, `ampera-elegant`, `songket-minimalist`).
2. Palembang greeting and pantun render when `enable_palembang_adat` is `true` and are omitted when `false`.
3. Opening an active invitation sets `opened_at`, increments `visit_count` to `1`, and logs 1 `InvitationView`; a second GET within the same session within 15 minutes keeps `visit_count` at `1`.
4. Deactivating `invitation.is_active = false` (or `event.is_active = false`) causes `/invitation/{unique_code}` to return HTTP 403 with the polite inactive invitation view.
5. `GET /invitation/{unique_code}/calendar.ics` returns `200` with `BEGIN:VCALENDAR` and the event summary.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=PublicInvitationDisplayTest`
Expected: FAIL.

- [ ] **Step 3: Implement Palembang SVG ornaments, `CalendarLinkService`, `PublicInvitationController` & all 5 distinct Blade templates**

Craft clean, geometric/architectural custom line-art SVGs for Songket Lepus pattern/corners, Rumah Limas roof silhouette, Jembatan Ampera twin towers, Palembang lacquer carving, and Melati blossom dividers. Build the 5 templates with genuinely distinct structural layouts, color harmonies, typography hierarchy, and smooth cover-opening transitions (`royal curtain split`, `editorial slide-up veil`, `Sriwijaya heritage archway reveal`, `Ampera envelope flap lift`, `minimalist fade drift`), mobile-first responsive spacing, live JS countdown timer, Google Maps iframe/button, Google Calendar + `.ics` buttons, and organizer WhatsApp contact button.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=PublicInvitationDisplayTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: build Palembang cultural SVG ornaments and 5 distinct public invitation templates"
```

---

### Task 5: Interactive Public RSVP, Guestbook Messages & Admin Message Moderation

**Files:**
- Create: `app/Http/Requests/Public/{SubmitRsvpRequest,SubmitGuestMessageRequest}.php`
- Create: `app/Http/Controllers/Admin/GuestMessageAdminController.php`
- Modify: `app/Http/Controllers/PublicInvitationController.php`, `resources/views/invitation/partials/rsvp-guestbook.blade.php`, `resources/js/invitation.js`, `resources/views/admin/events/show.blade.php`, `routes/web.php`
- Test: `tests/Feature/PublicRsvpAndGuestbookTest.php`

**Interfaces:**
- Consumes: `Invitation`, `Rsvp`, `GuestMessage` models and `invitation.show` views from Task 4.
- Produces:
  - `POST /invitation/{code}/rsvp` (`invitation.rsvp`, `throttle:15,1`) accepting `{guest_name, status: attending|not_attending|uncertain, total_guests?, message?}`, returning JSON `{ok: true, message: string, rsvp: array, guest_message?: array}`.
  - `POST /invitation/{code}/messages` (`invitation.messages.store`, `throttle:15,1`) accepting `{sender_name, message}`, returning JSON `{ok: true, message: string, guest_message: array}`.
  - Admin moderation routes: `PATCH /admin/messages/{guestMessage}/toggle` and `DELETE /admin/messages/{guestMessage}`.

- [ ] **Step 1: Write failing tests in `tests/Feature/PublicRsvpAndGuestbookTest.php`**

Include assertions for:
1. Submitting `attending` RSVP with `total_guests = 3` and `message = 'Selamat berbahagia!'` creates 1 `Rsvp` (`status = attending`, `total_guests = 3`, `confirmed_at != null`) and 1 visible `GuestMessage`.
2. Re-submitting RSVP for the same `unique_code` with `status = 'not_attending'` and `total_guests = 4` updates the existing `Rsvp` row in place (count of `rsvps` remains `1`) and forces `total_guests` to `0`.
3. Submitting RSVP or Guestbook message when `invitation.is_active = false` or `event.is_active = false` returns HTTP 403 and writes nothing to DB.
4. Attempting to pass a spoofed `invitation_id` or `event_id` in the POST body cannot overwrite another guest's RSVP (always bound strictly to `{code}`).
5. Submitting `<script>alert('xss')</script>` in a guestbook message renders escaped HTML entities on `/invitation/{code}`.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=PublicRsvpAndGuestbookTest`
Expected: FAIL.

- [ ] **Step 3: Implement RSVP & Guestbook endpoints, SweetAlert2 AJAX interactions & Admin moderation**

Implement `SubmitRsvpRequest` and `SubmitGuestMessageRequest`, strict `{code}` binding with active-state guard, `Rsvp::updateOrCreate(['invitation_id' => $invitation->id], ...)` with forced `total_guests = $status === 'attending' ? $validated['total_guests'] : 0`, dynamic `fetch` submission in `resources/js/invitation.js` with Songket-styled SweetAlert2 confirmation dialogs and live prepending of new guestbook cards without reload, plus Admin message visibility/delete controls.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=PublicRsvpAndGuestbookTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: implement AJAX RSVP, guestbook wishes, SweetAlert2 notifications, and moderation"
```

---

### Task 6: Attendance Reports, Excel & PDF Exports, Rich Palembang Demo Seeder & Final Build Verification

**Files:**
- Create: `app/Services/ReportExportService.php`
- Create: `app/Http/Controllers/Admin/ReportController.php`
- Create: `resources/views/admin/reports/{index,pdf}.blade.php`
- Create: `database/seeders/PalembangDemoSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`, `routes/web.php`, `resources/views/welcome.blade.php` (branded Palembang landing page linking to sample public invitation & Admin login)
- Test: `tests/Feature/AdminReportAndExportTest.php`

**Interfaces:**
- Consumes: All models and services from Tasks 1–5.
- Produces:
  - `GET /admin/reports` (`admin.reports.index`, filterable by `?event_id=`), `GET /admin/reports/export/excel` (`admin.reports.excel`), and `GET /admin/reports/export/pdf` (`admin.reports.pdf`).
  - `PalembangDemoSeeder` seeding Admin credentials (`admin@sriwijayainvite.id` / `password`), realistic Palembang events (e.g. *Resepsi Adat Palembang Raden & Nyimas*, *Malam Penganugerahan & Syukuran Sriwijaya*, *Seminar Heritage Bumi Sriwijaya*) across distinct Palembang templates, complete with sample guests, memorable demo codes (e.g. `ARIF-001PLG`, `SITI-002PLG`), RSVPs, views, and guestbook wishes.

- [ ] **Step 1: Write failing tests in `tests/Feature/AdminReportAndExportTest.php`**

Include assertions for:
1. `GET /admin/reports?event_id={id}` calculates exact totals: total recipients, total opened, total RSVP confirmations, total guests attending (`SUM(total_guests)` for `attending`), total not attending, and lists only unconfirmed recipients in the "Belum Konfirmasi" section.
2. `GET /admin/reports/export/excel?event_id={id}` returns HTTP 200 with `.xlsx` content-type and valid `PhpSpreadsheet` workbook containing summary & recipient rows.
3. `GET /admin/reports/export/pdf?event_id={id}` returns HTTP 200 with `application/pdf` content-type starting with `%PDF`.
4. Running `php artisan db:seed` populates the Admin user, all 5 templates, demo Palembang events, guests, invitations, RSVPs, and guestbook messages cleanly.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=AdminReportAndExportTest`
Expected: FAIL.

- [ ] **Step 3: Implement `ReportExportService`, `ReportController`, Palembang PDF/Web report views, `PalembangDemoSeeder` & landing page**

Build `ReportController` and `ReportExportService` (using `PhpSpreadsheet` styled header rows for `.xlsx` and `Barryvdh\DomPDF\Facade\Pdf` for clean print-safe Palembang report PDFs), create an elegant Palembang heritage landing page at `/` showcasing the platform and quick demo links, and wire `PalembangDemoSeeder` into `DatabaseSeeder`.

- [ ] **Step 4: Run full test suite, fresh seed & production Vite asset build**

Run: `php artisan migrate:fresh --seed && php artisan test && npm run build`
Expected: All Feature & Unit tests PASS, seeder succeeds, and Vite builds production CSS/JS cleanly with zero warnings/errors.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: add attendance reports, Excel/PDF exports, Palembang demo seeder, and landing page"
```

