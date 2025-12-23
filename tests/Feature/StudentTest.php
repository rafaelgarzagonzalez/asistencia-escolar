<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_student()
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Juan Perez',
            'email' => 'juan@example.com',
            'birth_date' => '2000-01-01',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['email' => 'juan@example.com']);
    }

    public function test_can_list_students()
    {
        Student::factory()->create(['name' => 'Maria']);

        $response = $this->get(route('students.index'));

        $response->assertStatus(200);
        $response->assertSee('Maria');
    }
}
