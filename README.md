# TaskManager — Technical Report

Web Programming II course project.  
PHP 8.3 + MySQL OOP Task Management System with role-based access control.

---

## Local Setup (Laravel Herd + DBngine)

### 1. Database

1. Open **DBngine** and create a database named `task_manager`.
2. Select the database and import `database/schema.sql`.  
   This creates the `users` and `tasks` tables and inserts seed data.

### 2. Configuration

Open `config/config.php` and verify (or update) the DB credentials:

```php
'db' => [
    'host'    => 'localhost',
    'port'    => 3306,
    'name'    => 'task_manager',
    'user'    => 'root',
    'pass'    => '',        // set your DBngine password if any
    'charset' => 'utf8mb4',
],
```

### 3. Herd site

1. In **Laravel Herd**, click **Add site** and point it to this project folder.
2. Set the **web root** to `public/` (not the project root).
3. Herd will serve the site at `http://task-manager.test` (or the folder name you chose).

### 4. Upload directories

Ensure these directories are writable by the web server:

```
public/uploads/avatars/
public/uploads/tasks/
```

Both directories are tracked via `.gitkeep` and are writable by default on Windows.

### 5. Browse

Open `http://task-manager.test` in your browser. You will be redirected to the login page.

---

## Seeded Credentials

| Role  | Email                  | Password    |
|-------|------------------------|-------------|
| Admin | admin@taskman.test     | Admin1234!  |
| User  | sara@taskman.test      | User1234!   |

Passwords are stored as bcrypt hashes in the `users` table — never as plaintext.

---

## Class Responsibilities

### `App\Core\Database`
PDO connection wrapper. Constructed once from `config/config.php` and injected into every controller and model. Enforces `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, and `EMULATE_PREPARES=false`. All queries go through `query()`, `fetch()`, `fetchAll()`, and `execute()` — raw PDO is never exposed to callers.

### `App\Core\Session`
Static session manager. Starts the session with `use_strict_mode` and `cookie_httponly` set. Provides `flash()` / `getFlash()` for one-request messages, `csrfToken()` / `verifyCsrf()` for CSRF protection, and `regenerate()` to prevent session fixation.

### `App\Core\Auth`
Static authentication layer. `attempt()` fetches the user by email, verifies the bcrypt hash, and stores the user ID in the session. `requireLogin()` and `requireAdmin()` are the enforcement methods called by the router guard system.

### `App\Core\Router`
Dispatches `?page=` query-parameter routes to the correct controller method. Each route declares one of three guards: `guest` (redirect if logged in), `auth` (must be logged in), or `admin` (must be logged-in admin). The guard check is the single enforcement point — controllers do not re-check roles.

### `App\Core\Controller`
Abstract base for all controllers. Provides `view()` (renders a PHP template with `extract`), `redirect()`, `verifyCsrf()`, `validate()` (required / email / min:N / max:N / confirmed rules), and `flashErrors()`.

### `App\Core\Upload`
Validates and stores image uploads. MIME type is verified via `finfo` on the temp file (not the browser-supplied header). Extension is cross-checked against an allow-list. Files are stored with a `bin2hex(random_bytes(16))` filename to prevent enumeration. Old files are deleted after a successful replacement.

### `App\Models\User`
Entity class for the `users` table. Private constructor — callers use `find()`, `findByEmail()`, `all()`, or `createNew()`. `save()` hashes the password with `password_hash()` before inserting. `update()` changes profile fields without touching the password. `changePassword()` handles password updates separately.

### `App\Models\Task`
Entity class for the `tasks` table. Same private-constructor pattern. `forUser()` returns all tasks for a given user ID, newest first. `recentPending()` drives the homepage summary. `all()` does a JOIN with `users` and populates `ownerFirstName`/`ownerLastName` for the admin table view. `toggleStatus()` flips pending ↔ completed atomically.

### `App\Controllers\AuthController`
Handles registration, login, and logout. Registration validates fields, checks email uniqueness, hashes the password via `User::save()`, and logs in immediately. Login uses `Auth::attempt()` which is timing-safe (constant-time password comparison via `password_verify()`).

### `App\Controllers\TaskController`
Full task CRUD for the current user. `ownedTask()` fetches a task by `?id=` and enforces ownership — returning 403 if the task belongs to a different user.

### `App\Controllers\ProfileController`
Lets a logged-in user update their name, email, and avatar. Email uniqueness check allows the user's own current email. Avatar is stored via `Upload::store()`; the old avatar is cleaned up after the DB write succeeds.

### `App\Controllers\HomeController`
Renders the homepage with the user's five most recent pending tasks.

### `App\Controllers\AdminController`
Admin-only controller (guarded at the router level). Lists all users with a delete action (self-deletion blocked). Lists all tasks across all users with edit and delete actions.

---

## Security Notes

- **SQL injection** — all queries use PDO prepared statements through the `Database` wrapper. Raw interpolation is never used.
- **XSS** — all output is wrapped in `e()` (`htmlspecialchars` with `ENT_QUOTES | ENT_SUBSTITUTE`). The `old()` helper escapes both flashed and default values.
- **CSRF** — every state-changing form includes a `csrf_field()` hidden input. The base controller's `verifyCsrf()` uses `hash_equals()` for timing-safe comparison.
- **Password storage** — bcrypt via `password_hash(PASSWORD_DEFAULT)`. Passwords are never stored, logged, or returned to the browser.
- **Session fixation** — `Auth::attempt()` and `Auth::login()` call `Session::regenerate()` before storing the user ID.
- **File uploads** — MIME type validated via `finfo` on the server-side temp file; extension allow-listed; size capped at 2 MB; stored under a random filename.
- **Role enforcement** — the router's admin guard calls `Auth::requireAdmin()` before dispatching. Standard users navigating directly to an admin route receive a 403 response.

---

## Directory Layout

```
public/          ← web root (point Herd here)
  index.php      ← front controller
  assets/css/    ← hand-written CSS design system
  assets/js/     ← progressive enhancement only
  uploads/       ← writable; contents git-ignored
app/
  Core/          ← Database, Session, Auth, Router, Controller, Upload
  Controllers/   ← one controller per feature area
  Models/        ← User, Task
  helpers.php    ← e(), url(), asset(), old(), csrf_field(), config()
config/
  config.php     ← DB creds, app settings, upload limits
views/
  layouts/       ← app.php (nav + flash), auth.php (centered card)
  auth/          ← login.php, register.php
  tasks/         ← index.php, create.php, edit.php
  profile/       ← edit.php
  admin/         ← users.php, tasks.php, task-edit.php
database/
  schema.sql     ← table DDL + seed data
bootstrap.php    ← autoloader + session start
```
