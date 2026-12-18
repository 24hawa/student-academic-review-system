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
