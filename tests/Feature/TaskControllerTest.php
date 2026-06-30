<?php

namespace Tests\Feature;

use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    public function test_task_can_be_deleted_and_removed_from_the_list(): void
    {
        $response = $this->delete(route('tasks.destroy', 1));

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success', 'Task deleted successfully!');

        $this->followRedirects($response)
            ->assertSee('Complete Internship Task')
            ->assertDontSee('Learn Laravel');
    }
}
