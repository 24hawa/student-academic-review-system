<?php

namespace Tests\Feature;

use App\Models\ReviewCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicReviewRequestTest extends TestCase
{
    use RefreshDatabase;

    // Test 1: Guests cannot access academic review pages
    public function test_guest_cannot_access_academic_review_pages(): void
    {
        $this->get(route('academic-review.create'))
            ->assertRedirect(route('login'));

        $this->get(route('academic-review.index'))
            ->assertRedirect(route('login'));

        $this->put(route('academic-review.update', 1))
            ->assertRedirect(route('login'));
    }

    // Test 2: Student can view Add Record form and categories
    public function test_student_can_view_add_record_form(): void
    {
        ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);

        ReviewCategory::create([
            'category_name' => 'Academic Record',
        ]);

        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('academic-review.create'))
            ->assertOk()
            ->assertSee('Examination Result')
            ->assertSee('Academic Record');
    }

    // Test 3: Student can submit an academic review request
    public function test_student_can_submit_academic_review_request(): void
    {
        $student = User::factory()->create();

        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);

        $response = $this->actingAs($student)->post(
            route('academic-review.store'),
            [
                'subject_reference_code' => 'CSC1013',
                'review_category_id' => $category->id,
                'justification' => 'I would like to request an examination result review.',
            ]
        );

        $response->assertRedirect(route('academic-review.index'));

        $this->assertDatabaseHas('review_requests', [
            'user_id' => $student->id,
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1013',
            'status' => 'Pending',
        ]);
    }

    public function test_student_can_update_their_pending_academic_review_request(): void
    {
        $student = User::factory()->create();
        $originalCategory = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);
        $updatedCategory = ReviewCategory::create([
            'category_name' => 'Academic Record',
        ]);
        $reviewRequest = $student->reviewRequests()->create([
            'review_category_id' => $originalCategory->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
        ]);

        $response = $this->actingAs($student)->put(
            route('academic-review.update', $reviewRequest->id),
            [
                'editing_request_id' => $reviewRequest->id,
                'subject_reference_code' => 'CSC1023',
                'review_category_id' => $updatedCategory->id,
                'justification' => 'Updated justification.',
            ]
        );

        $response->assertRedirect(route('academic-review.index'));
        $this->assertDatabaseHas('review_requests', [
            'id' => $reviewRequest->id,
            'user_id' => $student->id,
            'review_category_id' => $updatedCategory->id,
            'subject_reference_code' => 'CSC1023',
            'justification' => 'Updated justification.',
            'status' => 'Pending',
        ]);
    }

    public function test_request_list_shows_inline_edit_controls_only_for_pending_requests(): void
    {
        $student = User::factory()->create();
        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);
        $pendingRequest = $student->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Pending justification.',
        ]);
        $approvedRequest = $student->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1023',
            'justification' => 'Approved justification.',
        ]);
        $approvedRequest->status = 'Approved';
        $approvedRequest->save();

        $this->actingAs($student)
            ->get(route('academic-review.index'))
            ->assertOk()
            ->assertSee(route('academic-review.update', $pendingRequest->id), false)
            ->assertSee('value="CSC1013"', false)
            ->assertDontSee(route('academic-review.update', $approvedRequest->id), false);
    }

    public function test_student_cannot_update_another_students_request(): void
    {
        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);
        $owner = User::factory()->create();
        $anotherStudent = User::factory()->create();
        $reviewRequest = $owner->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
        ]);

        $this->actingAs($anotherStudent)->put(
            route('academic-review.update', $reviewRequest->id),
            [
                'subject_reference_code' => 'CSC1023',
                'review_category_id' => $category->id,
                'justification' => 'Changed by another student.',
            ]
        )->assertNotFound();

        $this->assertDatabaseHas('review_requests', [
            'id' => $reviewRequest->id,
            'user_id' => $owner->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
        ]);
    }

    public function test_student_cannot_update_a_non_pending_request(): void
    {
        $student = User::factory()->create();
        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);
        $reviewRequest = $student->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
        ]);
        $reviewRequest->status = 'Approved';
        $reviewRequest->save();

        $this->actingAs($student)->put(
            route('academic-review.update', $reviewRequest->id),
            [
                'subject_reference_code' => 'CSC1023',
                'review_category_id' => $category->id,
                'justification' => 'Changed after approval.',
            ]
        )->assertRedirect(route('academic-review.index'))
            ->assertSessionHas('error', 'Only Pending requests can be updated.');

        $this->assertDatabaseHas('review_requests', [
            'id' => $reviewRequest->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
            'status' => 'Approved',
        ]);
    }

    public function test_student_must_submit_valid_details_when_updating_a_request(): void
    {
        $student = User::factory()->create();
        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);
        $reviewRequest = $student->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'CSC1013',
            'justification' => 'Original justification.',
        ]);

        $this->actingAs($student)->put(
            route('academic-review.update', $reviewRequest->id),
            [
                'editing_request_id' => $reviewRequest->id,
                'subject_reference_code' => '',
                'review_category_id' => 99999,
                'justification' => '',
            ]
        )->assertSessionHasErrors([
            'subject_reference_code',
            'review_category_id',
            'justification',
        ]);

        $this->assertDatabaseHas('review_requests', [
            'id' => $reviewRequest->id,
            'subject_reference_code' => 'CSC1013',
            'review_category_id' => $category->id,
            'justification' => 'Original justification.',
        ]);
    }

    // Test 4: Subject reference code is required
    public function test_subject_reference_code_is_required(): void
    {
        $student = User::factory()->create();

        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);

        $response = $this->actingAs($student)->post(
            route('academic-review.store'),
            [
                'review_category_id' => $category->id,
                'justification' => 'Testing missing subject reference code.',
            ]
        );

        $response->assertSessionHasErrors('subject_reference_code');
    }

    // Test 5: Justification is required
    public function test_justification_is_required(): void
    {
        $student = User::factory()->create();

        $category = ReviewCategory::create([
            'category_name' => 'Academic Record',
        ]);

        $response = $this->actingAs($student)->post(
            route('academic-review.store'),
            [
                'subject_reference_code' => 'CSC1013',
                'review_category_id' => $category->id,
            ]
        );

        $response->assertSessionHasErrors('justification');
    }

    // Test 6: Student can only see their own requests
    public function test_student_can_only_view_their_own_requests(): void
    {
        $category = ReviewCategory::create([
            'category_name' => 'Examination Result',
        ]);

        $studentA = User::factory()->create();
        $studentB = User::factory()->create();

        $studentA->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'OWN1013',
            'justification' => 'My academic review request.',
        ]);

        $studentB->reviewRequests()->create([
            'review_category_id' => $category->id,
            'subject_reference_code' => 'OTHER1013',
            'justification' => 'Another student request.',
        ]);

        $this->actingAs($studentA)
            ->get(route('academic-review.index'))
            ->assertOk()
            ->assertSee('OWN1013')
            ->assertDontSee('OTHER1013');
    }
}
