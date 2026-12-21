# Student registration (extra feature, not part of FR1 to FR5)

Tested in your project: all 31 tests pass (in-memory test database).

## 1. Branch
```powershell
git checkout main
git pull origin main
git checkout -b SARS-XX-register
```
It needs the `users.role` column (from the FR5 fix) and the FR2 pages, so branch after those are merged.

## 2. Copy these files (same paths)
- `app/Http/Controllers/Auth/RegisterController.php`
- `resources/views/auth/register.blade.php`
- `resources/views/auth/login.blade.php`  (only change: the "Create New Account (Student)" button now links to `route('register')`. If you changed this file yourself, change just that one `href="#"` to `href="{{ route('register') }}"`.)
- `tests/Feature/RegistrationTest.php`

## 3. Routes (`routes/web.php`)
Add the `use` line at the top and the two routes next to the login routes:
```php
use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
```

## 4. Rules built in
- Name, email and password (at least 8 characters, typed twice) are required; the email must be unique.
- Everyone who registers becomes a **student**. The role is never read from the form, so nobody can register as an administrator.
- The password is stored hashed. The new student is logged in and sent to My Review Requests.
- Signed-in users who open /register are sent on to their own page.

## 5. Run
```powershell
php artisan test --filter=RegistrationTest
php artisan serve
```
Open http://127.0.0.1:8000/login and press "Create New Account (Student)".

## 6. Push
```powershell
git add .
git status        # no .env, no vendor
git commit -m "SARS-XX add student registration"
git push -u origin SARS-XX-register
```
Add a Jira task for it, and one line in the report's scope: "Student self-registration (extra)".
