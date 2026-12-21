<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReviewRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * FR5: the administrator approves or rejects a Pending academic review request.
 */
class ReviewRequestController extends Controller
{
    private const STATUS_FILTERS = ['Pending', 'Approved', 'Rejected', 'All'];

    /**
     * List review requests (Pending by default) for the administrator.
     */
    public function index(Request $request): View
    {
        $this->ensureAdministrator();

        $status = $request->query('status', 'Pending');
        if (! in_array($status, self::STATUS_FILTERS, true)) {
            $status = 'Pending';
        }

        $requests = ReviewRequest::with(['user', 'reviewCategory'])
            ->when($status !== 'All', fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        $counts = ReviewRequest::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.requests.index', [
            'requests' => $requests,
            'status'   => $status,
            'counts'   => $counts,
        ]);
    }

    /**
     * Show one request with the approve / reject form.
     */
    public function show(ReviewRequest $reviewRequest): View
    {
        $this->ensureAdministrator();

        $reviewRequest->load(['user', 'reviewCategory']);

        return view('admin.requests.show', ['reviewRequest' => $reviewRequest]);
    }

    /**
     * Record the decision. Only a Pending request can be decided.
     */
    public function decide(Request $request, ReviewRequest $reviewRequest): RedirectResponse
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'decision'         => ['required', Rule::in(['approve', 'reject'])],
            'decision_remarks' => ['nullable', 'string', 'max:1000', 'required_if:decision,reject'],
        ], [
            'decision.required'                => 'Please choose approve or reject.',
            'decision_remarks.required_if'     => 'Please give a reason when rejecting a request.',
        ]);

        $newStatus = $validated['decision'] === 'approve' ? 'Approved' : 'Rejected';

        // Re-read the row inside a transaction so two administrators cannot decide the same request twice.
        $decided = DB::transaction(function () use ($reviewRequest, $validated, $newStatus) {
            $locked = ReviewRequest::whereKey($reviewRequest->getKey())->lockForUpdate()->first();

            if (! $locked || $locked->status !== 'Pending') {
                return false;
            }

            $locked->forceFill([
                'status'           => $newStatus,
                'admin_id'         => auth()->id(),
                'decision_remarks' => $validated['decision_remarks'] ?? null,
                'decided_at'       => now(),
            ])->save();

            return true;
        });

        if (! $decided) {
            return redirect()
                ->route('admin.requests.show', $reviewRequest)
                ->with('error', 'This request has already been decided and can no longer be changed.');
        }

        return redirect()
            ->route('admin.requests.index')
            ->with('status', "Request {$reviewRequest->subject_reference_code} has been " . strtolower($newStatus) . '.');
    }

    /**
     * Only administrators may use these pages.
     * (If FR1 adds a role middleware, you can replace this with it on the route group.)
     */
    private function ensureAdministrator(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'administrator', 403, 'Administrators only.');
    }
}
