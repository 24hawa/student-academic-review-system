# FR1: Login and logout (fitted to your real project)

Tested against your project: all 25 tests pass (on the in-memory test database).

## 1. Branch from the latest main
```powershell
git checkout main
git pull origin main
git checkout -b SARS-XX-login-logout
```
If your FR5 pull request is not merged yet, merge it first, because FR1 uses the `users.role` column that FR5's fix adds.

## 2. Copy these files (same paths)
- `app/Http/Controllers/Auth/AuthController.php`
- `resources/views/home.blade.php`
- `tests/Feature/AuthenticationTest.php`
- `routes/web.php`  (replaces the placeholder login routes; if your file has other changes, copy only the 4 FR1 route lines and the `use` line instead)

## 3. Add a Logout button for students
`resources/views/academic-review/index.blade.php` has none. Put this inside the `top-bar` div, next to "+ Add New Request":
```blade
<form method="POST" action="{{ route('logout') }}" style="display:inline">
    @csrf
    <button type="submit" class="add-btn" style="border:0;cursor:pointer">Logout</button>
</form>
```
(The administrator layout already has a Logout button.)

## 4. Users
Run `php artisan migrate` and `php artisan db:seed --class=AdminUserSeeder` (admin@sars.test and student@sars.test, password `password`).

## 5. Try it
`php artisan serve`, open http://127.0.0.1:8000/login
- student@sars.test lands on My Review Requests
- admin@sars.test lands on the administrator list
- a wrong password shows an error on the email field

## 6. Push
```powershell
git add .
git status        # no .env, no vendor
git commit -m "SARS-XX add login and logout (FR1)"
git push -u origin SARS-XX-login-logout
```
