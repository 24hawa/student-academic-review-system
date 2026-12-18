# FR5: Administrator approves or rejects a Pending request

## 1. Start your branch (replace SARS-XX with your Jira task key)

```bash
git checkout main
git pull origin main
git checkout -b SARS-XX-admin-approve-reject
```

## 2. Copy these files into the project (same folder paths)

- `database/migrations/2026_12_18_000000_add_decision_columns_to_review_requests_table.php`
- `app/Http/Controllers/Admin/ReviewRequestController.php`
- `resources/views/layouts/admin.blade.php`
- `resources/views/admin/requests/index.blade.php`
- `resources/views/admin/requests/show.blade.php`
- `public/css/sars-admin.css`
- `tests/Feature/AdminReviewRequestDecisionTest.php`

## 3. Add the routes to `routes/web.php`

```php
use App\Http\Controllers\Admin\ReviewRequestController;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/requests', [ReviewRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{reviewRequest}', [ReviewRequestController::class, 'show'])->name('requests.show');
    Route::post('/requests/{reviewRequest}/decision', [ReviewRequestController::class, 'decide'])->name('requests.decide');
});
```

## 4. Check the ReviewRequest model (written by the FR2 teammate)

`app/Models/ReviewRequest.php` must have these. Add whatever is missing:

```php
protected $casts = ['decided_at' => 'datetime'];

public function user()     { return $this->belongsTo(User::class); }
public function category() { return $this->belongsTo(ReviewCategory::class, 'category_id'); }
public function admin()    { return $this->belongsTo(User::class, 'admin_id'); }
```

## 5. What this code expects (from the report's database design)

| Table | Columns used |
| --- | --- |
| users | `role` with the value `administrator` for admins (and `student` for students) |
| review_categories | `name` |
| review_requests | `user_id`, `category_id`, `subject_code`, `justification`, `status` (`Pending`, `Approved`, `Rejected`), `admin_id`, `decision_remarks`, `decided_at` |

If your teammates used different column names or role values, change them in the controller and views.

## 6. Run and test

```bash
php artisan migrate
php artisan serve
php artisan test --filter=AdminReviewRequestDecisionTest
```

Log in as an administrator and open http://127.0.0.1:8000/admin/requests.

If the migration says the `review_requests` table does not exist, the FR2 migration is not merged yet. Merge FR2 first, or rename this migration so its timestamp is later than the FR2 one.

## 7. Push and open a pull request

```bash
git add .
git commit -m "SARS-XX add admin approve and reject for pending requests (FR5)"
git push -u origin SARS-XX-admin-approve-reject
```

Then open a pull request titled `SARS-XX Admin approve or reject request (FR5)` and ask a teammate to review it.

## What it does

- Administrator list of requests with tabs: Pending (default), Approved, Rejected, All.
- Request detail page with Approve and Reject buttons and a remarks box (remarks are required when rejecting).
- Only a Pending request can be decided. The decision, the administrator, the time and the remarks are saved, and a decided request cannot be changed again.
- Students (and guests) cannot open these pages.
