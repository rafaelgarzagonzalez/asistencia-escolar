<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_record_attendance()
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();

        $response = $this->post(route('attendances.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2023-10-10',
            'status' => 'present',
        ]);

        $response->assertRedirect(route('attendances.index'));
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'present',
        ]);
    }
}
