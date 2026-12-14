<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Test de belangrijkste functies van het takenoverzicht.
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Controleert of het dashboard taken en categorieën toont.
     */
    #[Test]
    public function it_displays_the_dashboard_with_tasks(): void
    {
        $category = Category::factory()->create(['name' => 'Werk', 'color' => 'sky']);
        Task::factory()->for($category)->create(['title' => 'Rapport schrijven', 'is_completed' => false]);
        Task::factory()->create(['title' => 'Boodschappen doen', 'is_completed' => true, 'category_id' => null]);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Takenlijst');
        $response->assertSee('Rapport schrijven');
        $response->assertSee('Boodschappen doen');
        $response->assertSee('Werk');
    }

    /**
     * Controleert of een gebruiker een nieuwe taak kan aanmaken.
     */
    #[Test]
    public function it_can_create_a_task(): void
    {
        $category = Category::factory()->create();

        $response = $this->from(route('dashboard'))->post(route('tasks.store'), [
            'title' => 'Nieuwe taak',
            'category_id' => $category->id,
            'notes' => 'Belangrijk',
            'due_date' => '2026-12-20',
        ]);

        $response->assertRedirect(route('dashboard', ['category' => $category->id]));
        $this->assertDatabaseHas('tasks', [
            'title' => 'Nieuwe taak',
            'category_id' => $category->id,
            'notes' => 'Belangrijk',
            'is_completed' => 0,
        ]);
    }

    /**
     * Controleert of een taak kan worden afgevinkt en verwijderd.
     */
    #[Test]
    public function it_can_toggle_and_delete_a_task(): void
    {
        $task = Task::factory()->create(['is_completed' => false]);

        $toggleResponse = $this->patch(route('tasks.update', $task), [
            'is_completed' => true,
        ]);

        $toggleResponse->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_completed' => 1,
        ]);

        $deleteResponse = $this->delete(route('tasks.destroy', $task));

        $deleteResponse->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
