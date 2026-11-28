# Worker Registry — Change Overview

This document explains the change introduced by commit `46c4e7a` (`1. Konfiguracja projektu`) compared with the earlier worker-registry work. It is written as a code-tour: start with a browser request, follow it through Laravel routing and middleware, then see how controllers use models and how models map to the database.

The application is a Laravel 12 worker registry. It currently supports:

- registration, login, logout, password reset, and email verification;
- three roles: administrator, supervisor, and employee;
- role-specific dashboards;
- administrator user management;
- recording employee working hours;
- monthly work-history filtering and totals;
- comments attached to work entries.

## 1. The application in one picture

```text
Browser
  |
  v
routes/web.php
  |
  +--> auth / verified / role middleware
  |
  v
Controller
  |
  +--> FormRequest or Request validation
  |
  +--> Eloquent Model and relationships
  |
  v
Database tables
  |
  v
Blade view or redirect + session message
```

Laravel's front controller is `public/index.php`. It boots the application defined in `bootstrap/app.php`, where the custom `role` middleware alias is registered. Web routes are declared in [`routes/web.php`](../routes/web.php).

## 2. Main domain objects and database tables

### `User` → `users`

The [`User` model](../app/Models/User.php) represents everybody who can log in. The `users` table is created by [`0001_01_01_000000_create_users_table.php`](../database/migrations/0001_01_01_000000_create_users_table.php).

Important columns:

| Column | Purpose |
| --- | --- |
| `id` | Primary key |
| `name` | User's display name |
| `email` | Login and verification address; unique |
| `email_verified_at` | Becomes non-null after verification |
| `password` | Hashed password |
| `role` | `admin`, `supervisor`, or `employee`; defaults to `employee` |
| timestamps | Creation and update times |

The model declares role constants so the rest of the application does not need to repeat raw role strings:

```php
User::ROLE_ADMIN
User::ROLE_SUPERVISOR
User::ROLE_EMPLOYEE
```

It also implements `MustVerifyEmail`. That is important because the `verified` middleware will not allow an authenticated user into the main application until `email_verified_at` has been set.

### `WorkEntry` → `work_entries`

The [`WorkEntry` model](../app/Models/WorkEntry.php) represents one employee's hours for one date. Its table is created by [`2026_10_24_154932_create_work_entries_table.php`](../database/migrations/2026_10_24_154932_create_work_entries_table.php).

Important columns and constraints:

| Column | Purpose |
| --- | --- |
| `user_id` | Employee whose hours are recorded; foreign key to `users` |
| `work_date` | Date worked |
| `hours` | Decimal number of hours |
| `created_by` | User who entered the record; foreign key to `users` |
| `(user_id, work_date)` | Database-level unique constraint preventing duplicate daily entries |

The model exposes three relationships:

- `employee()` — the employee associated through `user_id`;
- `creator()` — the administrator or supervisor associated through `created_by`;
- `comments()` — comments belonging to this work entry.

### `WorkEntryComment` → `work_entry_comments`

The [`WorkEntryComment` model](../app/Models/WorkEntryComment.php) stores discussion attached to a work entry. Its table is created by [`2026_10_24_155450_create_work_entry_comments_table.php`](../database/migrations/2026_10_24_155450_create_work_entry_comments_table.php).

Each comment has:

- `work_entry_id` — the entry being discussed;
- `user_id` — the author;
- `content` — the comment text.

Both foreign keys use cascading deletes. Deleting a work entry deletes its comments; deleting a user also deletes comments authored by that user.

## 3. Authentication and email verification journey

### Registration

`Auth::routes(['verify' => true])` in [`routes/web.php`](../routes/web.php) adds Laravel UI's authentication routes, including registration and verification routes.

The registration form posts to Laravel UI's registration endpoint. [`RegisterController`](../app/Http/Controllers/Auth/RegisterController.php) then:

1. validates the name, email, and password;
2. requires a unique email;
3. requires a password of at least eight characters and confirmation;
4. restricts the name to letters, spaces, apostrophes, and hyphens;
5. calls `User::create(...)`;
6. redirects toward `/home`.

The `User` model's `fillable` list permits `name`, `email`, `password`, and `role` to be assigned through `User::create`. If registration does not provide a role, the database default makes the account an employee.

### Password storage

There are two protections in the current code:

- registration and administrator-created users explicitly call `Hash::make(...)`;
- the `User` model casts `password` as `hashed`, so assigning a plain password during an update is also hashed by Eloquent.

The password column is never exposed because `password` and `remember_token` are in the model's `hidden` list.

### Verification email

After registration, Laravel's verification flow sends a notification. [`VerificationController`](../app/Http/Controllers/Auth/VerificationController.php) uses the `VerifiesEmails` trait supplied by `laravel/ui`.

The vendor file [`VerifiesEmails.php`](../vendor/laravel/ui/auth-backend/VerifiesEmails.php) is installed dependency code and is ignored by Git. Its `resend` method at lines 89–93 calls:

```php
$request->user()->sendEmailVerificationNotification();
```

It then returns either a JSON `202` response or redirects back with the `resent` session flag. The application-specific verification screen is [`resources/views/auth/verify.blade.php`](../resources/views/auth/verify.blade.php).

The verification controller protects its actions with:

- `auth` — the user must be logged in;
- `signed` — the verification link must have a valid signature;
- `throttle:6,1` — verification actions are rate-limited.

### Why `/home` may not open immediately

All application routes inside the main group use both `auth` and `verified` middleware:

```php
Route::middleware(['auth', 'verified'])->group(function () {
    // dashboards and application features
});
```

Therefore the journey is:

```text
register
  -> user is authenticated
  -> email verification screen
  -> user clicks signed email link
  -> email_verified_at is saved
  -> /home redirects to the role dashboard
```

## 4. User journey: `/home` to the correct dashboard

The `/home` route calls [`HomeController::index`](../app/Http/Controllers/HomeController.php). It reads the authenticated user's `role` and redirects to one of three named routes:

| Role | Route | Controller action |
| --- | --- | --- |
| `admin` | `/admin` | `HomeController::admin` |
| `supervisor` | `/supervisor` | `HomeController::supervisor` |
| `employee` | `/employee` | `HomeController::employee` |

The dashboard routes are protected twice:

1. the outer `auth` and `verified` middleware group;
2. the route-specific `role` middleware.

The custom role middleware is [`EnsureUserHasRole`](../app/Http/Middleware/EnsureUserHasRole.php). It gets the authenticated user from the request and calls `User::hasRole(...)`. A missing user is sent to login; a logged-in user with the wrong role receives HTTP 403.

### Administrator dashboard

`HomeController::admin` accepts an optional `search` value, queries users by name or email, orders them newest-first, and paginates them. It then passes the user list and work-entry statistics to [`adminLte/dashboard.blade.php`](../resources/views/adminLte/dashboard.blade.php).

The dashboard can show:

- the user list;
- role counts;
- current-month hours and entry count;
- the five latest work entries;
- links to create, view, edit, or delete users;
- links to work-entry history.

### Supervisor dashboard

`HomeController::supervisor` shows current-month work-entry totals and the latest five entries. Supervisors can create work entries and view all work entries, but cannot use administrator-only user CRUD routes.

### Employee dashboard

`HomeController::employee` adds `where('user_id', auth()->id())` to its work-entry queries. The employee therefore sees statistics and latest entries for their own account only.

## 5. User CRUD journey: route → controller → model → database

Administrator user management is defined in the `role:admin` route group in [`routes/web.php`](../routes/web.php).

### Create a user

```text
POST /admin/users
  -> auth + verified + role:admin
  -> UserController::store
  -> Request::validate(...)
  -> User::create(...)
  -> INSERT INTO users
  -> redirect to dashboard.admin with session status
```

[`UserController::store`](../app/Http/Controllers/UserController.php) validates:

- name format and uniqueness;
- email format and uniqueness;
- password confirmation and minimum length;
- role restricted to employee or supervisor.

The controller hashes the password and creates the row. The role restriction intentionally prevents this form from creating another administrator.

The form is rendered as part of [`adminLte/dashboard.blade.php`](../resources/views/adminLte/dashboard.blade.php). Laravel's CSRF token protects the POST request, and validation errors are returned to the form through the normal redirect-back flow.

### Show a user

```text
GET /admin/users/{user}
  -> implicit route model binding
  -> UserController::show(User $user)
  -> SELECT ... FROM users WHERE id = ?
  -> adminLte/show.blade.php
```

Laravel sees `{user}` and the `User $user` type hint, loads the row automatically, and returns 404 if it does not exist. The controller passes that model to [`adminLte/show.blade.php`](../resources/views/adminLte/show.blade.php).

### Edit a user

The GET route uses the same implicit model binding and renders [`adminLte/edit.blade.php`](../resources/views/adminLte/edit.blade.php). The form submits a PUT request to `/admin/users/{user}`.

`UserController::update`:

1. validates name and email uniqueness while ignoring the current user's own row;
2. allows an empty password so the password does not change accidentally;
3. prevents an existing administrator from being changed to a non-admin role;
4. assigns the validated fields to the model;
5. calls `$user->save()`, producing an SQL `UPDATE`;
6. redirects to the administrator dashboard.

### Delete a user

```text
POST /admin/users/delete
  -> validate id exists
  -> load User
  -> safety checks
  -> $user->delete()
  -> DELETE FROM users
```

Before deletion, [`UserController::destroy`](../app/Http/Controllers/UserController.php) blocks:

- deleting the currently logged-in account;
- deleting the last administrator;
- deleting a user with assigned work entries;
- deleting a user who created work entries;
- deleting a user who authored comments.

These checks preserve the application's audit history. The database also protects `created_by` with `restrictOnDelete`, so a creator cannot be removed while their work entries still exist.

## 6. Work-entry journey: recording hours

### Open the form

```text
GET /work-entries/create
  -> auth + verified + role:admin,supervisor
  -> WorkEntryController::create
  -> SELECT employee users
  -> work_entries/create.blade.php
```

[`WorkEntryController::create`](../app/Http/Controllers/WorkEntryController.php) queries only users whose role is `employee`, orders them by name, and passes them to [`work_entries/create.blade.php`](../resources/views/work_entries/create.blade.php).

### Submit hours

```text
POST /work-entries
  -> auth + verified + role middleware
  -> WorkEntryRequest::authorize
  -> WorkEntryRequest::rules
  -> WorkEntryController::store
  -> WorkEntry::create
  -> INSERT INTO work_entries
  -> redirect back with success message
```

[`WorkEntryRequest`](../app/Http/Requests/WorkEntryRequest.php) is the first authorization boundary. It requires an authenticated administrator or supervisor. Its validation then checks:

- `user_id` exists and belongs to an employee;
- the employee has no other entry for the submitted date;
- `work_date` is a valid date;
- `hours` is numeric, has at most two decimal places, and is between `0.01` and `24`.

After validation, [`WorkEntryController::store`](../app/Http/Controllers/WorkEntryController.php) creates the row with:

- the selected employee as `user_id`;
- the submitted date and hours;
- the current authenticated user as `created_by`.

The model's `fillable` list controls which attributes can be mass-assigned. Its casts make `work_date` a date object and format `hours` to two decimal places.

There are two layers preventing duplicate daily entries:

1. the `Rule::unique(...)` validation rule gives the user a friendly validation message;
2. the database unique index on `(user_id, work_date)` remains the final enforcement layer.

## 7. Work-entry journey: viewing history

```text
GET /work-entries?month=YYYY-MM
  -> WorkEntryController::index
  -> validate month
  -> build WorkEntry query
  -> eager-load employee, creator, comments, and authors
  -> paginate 15 rows
  -> calculate monthly sum
  -> work_entries/index.blade.php
```

`WorkEntryController::index` defaults to the current month. Administrators and supervisors query all entries. Employees receive an additional `where('user_id', auth()->id())` filter.

The controller eager-loads relationships with `with(...)` so the view can display employee names, the person who entered the record, and comment authors without repeatedly querying the database. Results are ordered newest-first and paginated in groups of 15. The separate sum query calculates the selected month's total hours.

The view [`work_entries/index.blade.php`](../resources/views/work_entries/index.blade.php) provides:

- an HTML month picker;
- the monthly total;
- a table of dates, employees, hours, creators, and comments;
- pagination links;
- a link to add hours for administrators and supervisors.

## 8. Comment journey

Comments are submitted from the work-history page:

```text
POST /work-entries/{workEntry}/comments
  -> route model binding loads WorkEntry
  -> WorkEntryCommentController::store
  -> authorization check
  -> validate content
  -> $workEntry->comments()->create(...)
  -> INSERT INTO work_entry_comments
  -> redirect back with success message
```

[`WorkEntryCommentController::store`](../app/Http/Controllers/WorkEntryCommentController.php) permits a comment when the current user is:

- an administrator;
- a supervisor; or
- the employee who owns the work entry.

Comment content is required, must be text, and may contain at most 2,000 characters. The relationship call automatically supplies `work_entry_id`; the controller supplies the authenticated author as `user_id`.

The history view shows existing comments and their authors through:

```php
$entry->comments
$comment->author
```

## 9. Route and permission map

| Route | Allowed users | Result |
| --- | --- | --- |
| `/home` | Any verified user | Redirects according to role |
| `/admin` | Administrator | User management and global statistics |
| `/supervisor` | Administrator or supervisor | Work-entry dashboard |
| `/employee` | Employee | Personal dashboard |
| `POST /admin/users` | Administrator | Create employee/supervisor |
| `GET /admin/users/{user}` | Administrator | User details |
| `GET /admin/users/{user}/edit` | Administrator | Edit form |
| `PUT /admin/users/{user}` | Administrator | Update user |
| `POST /admin/users/delete` | Administrator | Delete user after safety checks |
| `GET /work-entries/create` | Administrator or supervisor | Add-hours form |
| `POST /work-entries` | Administrator or supervisor | Create work entry |
| `GET /work-entries` | Any verified user | Global or personal history |
| `POST /work-entries/{workEntry}/comments` | Admin, supervisor, or owning employee | Add comment |

The permission layers are intentionally different:

- route middleware controls entry to whole features;
- `WorkEntryRequest::authorize` protects the create operation itself;
- the comment controller checks ownership because comments are available to a wider group;
- query filters protect employee data visibility;
- database foreign keys and unique constraints protect data integrity.

## 10. Seed data and setup

[`DatabaseSeeder.php`](../database/seeders/DatabaseSeeder.php) creates:

- one employee: `user@wp.pl`;
- one supervisor: `super@wp.pl`;
- one administrator: `admin@wp.pl`;
- ten additional factory users.

The project requires PHP 8.2+, Laravel 12, `laravel/ui`, Composer, and Node/npm. The available Composer scripts are described in [`composer.json`](../composer.json), including `composer run setup`, `composer run dev`, and `composer test`.

For a fresh local database, the usual Laravel sequence is:

```powershell
php artisan migrate:fresh --seed
php artisan test
```

Use the database configuration in `.env` for the normal application and the SQLite in-memory configuration in [`phpunit.xml`](../phpunit.xml) for tests.

## 11. Tests that document the behavior

The repository includes feature tests for the most important access paths:

- [`RoleAccessTest.php`](../tests/Feature/RoleAccessTest.php) verifies dashboard redirects and 403 responses;
- [`UserCreationTest.php`](../tests/Feature/UserCreationTest.php) verifies administrator creation, database persistence, password hashing, and non-admin rejection;
- [`UserSearchTest.php`](../tests/Feature/UserSearchTest.php) covers administrator user search;
- [`ExampleTest.php`](../tests/Feature/ExampleTest.php) is the default Laravel feature test.

The tests use `RefreshDatabase`, so each test starts with a clean database schema and does not depend on the developer's local MySQL data.

## 12. What is complete and what is still unfinished

### Implemented in this change

- authentication routes and role-based redirects;
- verified-email gate for application routes;
- user creation, display, editing, and guarded deletion;
- role-aware dashboards;
- work-entry creation and history;
- monthly filtering and totals;
- comments with validation and ownership permissions;
- Eloquent relationships and database foreign keys.

### Still visible in the code

- `WorkEntryController::show`, `edit`, `update`, and `destroy` are scaffold methods with no implementation;
- the comment controller contains scaffold methods other than `store`;
- deletion of users with work history is blocked at the controller level rather than implemented as archival/deactivation;
- the roadmap currently marks some user-editing work as incomplete;
- the project has a large checked-in AdminLTE asset tree under `public/` and dependency code under `vendor/`; these are support assets, not application business logic;
- some Polish strings currently appear with incorrect character encoding in source output and may need an encoding cleanup.

## 13. A concrete example: creating one work entry

Assume supervisor Anna submits:

```text
employee: 42
date: 2026-11-28
hours: 7.50
```

The complete path is:

1. The browser submits the form to `POST /work-entries`.
2. The route requires an authenticated, verified user with `admin` or `supervisor` role.
3. `WorkEntryRequest::authorize()` confirms the same role requirement.
4. The request verifies that user `42` exists and is an employee.
5. The request checks that employee `42` has no entry for `2026-11-28`.
6. The request validates `7.50` as a legal hour value.
7. `WorkEntryController::store()` sets `created_by` to Anna's authenticated user ID.
8. `WorkEntry::create()` inserts the four fillable fields.
9. MySQL enforces the foreign keys and the unique `(user_id, work_date)` constraint.
10. The browser is redirected back and receives a success message.
11. A later `GET /work-entries?month=2026-11` loads the entry with its employee, creator, and comments.

This same pattern—route protection, validation, model operation, database enforcement, then view or redirect—is the central architecture of the current change.
