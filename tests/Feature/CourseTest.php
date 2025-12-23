<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_course()
    {
        $response = $this->post(route('courses.store'), [
            'name' => 'Matematicas',
            'description' => 'Curso basico',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['name' => 'Matematicas']);
    }

    public function test_can_list_courses()
    {
        Course::factory()->create(['name' => 'Historia']);

        $response = $this->get(route('courses.index'));

        $response->assertStatus(200);
        $response->assertSee('Historia');
    }
}
