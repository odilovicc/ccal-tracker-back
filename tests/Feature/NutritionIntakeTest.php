<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NutritionIntakeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_store_intake_and_get_totals(): void
    {
        $user = User::factory()->create();
        $user->update([
            'calorie_target' => 2100,
            'protein_target' => 140.5,
            'fats_target' => 65.25,
            'carbs_target' => 220.0,
        ]);
        $token = auth('api')->login($user);

        $payload = [
            'type' => 'food',
            'name' => 'Овсянка',
            'calories' => 350,
            'protein' => 12,
            'fats' => 7,
            'carbs' => 60,
        ];

        $storeResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/nutrition/intake', $payload);

        $storeResponse
            ->assertCreated()
            ->assertJsonPath('totals.calories', 350)
            ->assertJsonPath('totals.protein', 12)
            ->assertJsonPath('totals.fats', 7)
            ->assertJsonPath('totals.carbs', 60);

        $meResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me');

        $meResponse
            ->assertOk()
            ->assertJsonPath('id', $user->id);

        $todayResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/nutrition/today');

        $todayResponse
            ->assertOk()
            ->assertJsonPath('totals.calories', 350)
            ->assertJsonPath('totals.protein', 12)
            ->assertJsonPath('totals.fats', 7)
            ->assertJsonPath('totals.carbs', 60)
            ->assertJsonPath('targets.calories', 2100)
            ->assertJsonPath('targets.protein', 140.5)
            ->assertJsonPath('targets.fats', 65.25)
            ->assertJsonPath('targets.carbs', 220);
    }
}
