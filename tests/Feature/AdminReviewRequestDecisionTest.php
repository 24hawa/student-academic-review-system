<?php

namespace Tests\Feature;

use App\Models\ReviewCategory;
use App\Models\ReviewRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR5 test cases: the administrator approves or rejects a Pending request.
 *
 * Uses the FR2 table and column names (review_category_id, subject_reference_code) and users.role.
 * Run with: php artisan test --filter=AdminReviewRequestDecisionTest
 */
class AdminReviewRequestDecisionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'administrator']);
    }

    private function pendingRequest(string $status = 'Pending'): ReviewRequest
    {
        $student = User::factory()->create(['role' => 'student']);
        $category = ReviewCategory::forceCreate(['category_name' => 'Academic Record']);

        return ReviewRequest::forceCreate([
            'user_id'       => $student->id,
            'review_category_id' => $category->id,
            'subject_reference_code' => 'DES3083',
            'justification' => 'My final mark was added up wrongly.',
            'status'        => $status,
        ]);
    }

    public function test_T1_admin_sees_pending_requests(): void
    {
        $request = $this->pendingRequest();

        $this->actingAs($this->admin())
            ->get(route('admin.requests.index'))
            ->assertOk()
            ->assertSee($request->subject_reference_code);
    }

    public function test_T2_student_cannot_open_admin_pages(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $request = $this->pendingRequest();

        $this->actingAs($student)->get(route('admin.requests.index'))->assertForbidden();
        $this->actingAs($student)->post(route('admin.requests.decide', $request), ['decision' => 'approve'])->assertForbidden();
    }

    public function test_T3_guest_is_redirected_to_login(): void
    {
        $request = $this->pendingRequest();

        $this->get(route('admin.requests.show', $request))->assertRedirect(route('login'));
    }

    public function test_T4_admin_can_approve_a_pending_request(): void
    {
        $admin = $this->admin();
        $request = $this->pendingRequest();

        $this->actingAs($admin)
            ->post(route('admin.requests.decide', $request), ['decision' => 'approve', 'decision_remarks' => 'Marks rechecked.'])
            ->assertRedirect(route('admin.requests.index'));

        $request->refresh();
        $this->assertSame('Approved', $request->status);
        $this->assertSame($admin->id, (int) $request->admin_id);
        $this->assertNotNull($request->decided_at);
        $this->assertSame('Marks rechecked.', $request->decision_remarks);
    }

    public function test_T5_admin_can_reject_with_a_reason(): void
    {
        $request = $this->pendingRequest();

        $this->actingAs($this->admin())
            ->post(route('admin.requests.decide', $request), ['decision' => 'reject', 'decision_remarks' => 'No error found.'])
            ->assertRedirect(route('admin.requests.index'));

        $this->assertSame('Rejected', $request->fresh()->status);
    }

    public function test_T6_rejecting_without_a_reason_is_refused(): void
    {
        $request = $this->pendingRequest();

        $this->actingAs($this->admin())
            ->from(route('admin.requests.show', $request))
            ->post(route('admin.requests.decide', $request), ['decision' => 'reject'])
            ->assertSessionHasErrors('decision_remarks');

        $this->assertSame('Pending', $request->fresh()->status);
    }

    public function test_T7_a_decided_request_cannot_be_decided_again(): void
    {
        $request = $this->pendingRequest('Approved');

        $this->actingAs($this->admin())
            ->post(route('admin.requests.decide', $request), ['decision' => 'reject', 'decision_remarks' => 'Changed my mind.'])
            ->assertSessionHas('error');

        $this->assertSame('Approved', $request->fresh()->status);
    }
}
