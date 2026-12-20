<?php

namespace App\Http\Controllers;

use App\Models\ReviewCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicReviewRequestController extends Controller
{
    // Display the student's academic review requests
    public function index(Request $request): View
    {
        $requests = $request->user()
            ->reviewRequests()
            ->with('reviewCategory')
            ->latest()
            ->paginate(10);
        $categories = ReviewCategory::orderBy('category_name')->get();

        return view('academic-review.index', compact('requests', 'categories'));
    }

    // Display the Add Record form
    public function create(): View
    {
        $categories = ReviewCategory::orderBy('category_name')->get();

        return view('academic-review.create', compact('categories'));
    }

    // Save a new academic review request
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_reference_code' => [
                'required',
                'string',
                'max:100',
            ],
            'review_category_id' => [
                'required',
                'integer',
                'exists:review_categories,id',
            ],
            'justification' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $request->user()->reviewRequests()->create([
            'review_category_id' => $validated['review_category_id'],
            'subject_reference_code' => $validated['subject_reference_code'],
            'justification' => $validated['justification'],
        ]);

        return redirect()
            ->route('academic-review.index')
            ->with('success', 'Academic review request submitted successfully!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $reviewRequest = $request->user()
            ->reviewRequests()
            ->findOrFail($id);

        if ($reviewRequest->status !== 'Pending') {
            return redirect()
                ->route('academic-review.index')
                ->with('error', 'Only Pending requests can be updated.');
        }

        $validated = $request->validate([
            'subject_reference_code' => [
                'required',
                'string',
                'max:100',
            ],
            'review_category_id' => [
                'required',
                'integer',
                'exists:review_categories,id',
            ],
            'justification' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $reviewRequest->update($validated);

        return redirect()
            ->route('academic-review.index')
            ->with('success', 'Academic review request updated successfully!');
    }

    // Delete an academic review request
    public function destroy(Request $request, int $id): RedirectResponse
    {
        // Find only the request belonging to the logged-in student
        $reviewRequest = $request->user()
            ->reviewRequests()
            ->findOrFail($id);

        // Only Pending requests can be deleted
        if ($reviewRequest->status !== 'Pending') {
            return redirect()
                ->route('academic-review.index')
                ->with('error', 'Only Pending requests can be deleted.');
        }

        // Delete the request
        $reviewRequest->delete();

        return redirect()
            ->route('academic-review.index')
            ->with('success', 'Academic review request deleted successfully!');
    }
}
