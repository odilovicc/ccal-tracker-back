<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIntakeEntryRequest;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NutritionController extends Controller
{
    public function today(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('api');
        $date = $this->resolveDate($request->query('date'));

        return response()->json([
            'date' => $date->toDateString(),
            'totals' => $this->totalsForDate($user, $date),
            'targets' => $this->targetsForUser($user),
        ]);
    }

    public function store(StoreIntakeEntryRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('api');
        $data = $request->validated();

        $entry = $user->intakeEntries()->create([
            'type' => $data['type'],
            'name' => $data['name'] ?? null,
            'calories' => (int) round($data['calories'] ?? 0),
            'protein' => (float) ($data['protein'] ?? 0),
            'fats' => (float) ($data['fats'] ?? 0),
            'carbs' => (float) ($data['carbs'] ?? 0),
            'consumed_at' => $data['consumed_at'] ?? now(),
        ]);

        $date = Carbon::parse($entry->consumed_at);

        return response()->json([
            'message' => 'Entry stored.',
            'entry' => $entry,
            'date' => $date->toDateString(),
            'totals' => $this->totalsForDate($user, $date),
            'targets' => $this->targetsForUser($user),
        ], 201);
    }

    private function totalsForDate(User $user, CarbonInterface $date): array
    {
        $totals = $user->intakeEntries()
            ->whereDate('consumed_at', $date->toDateString())
            ->selectRaw('COALESCE(SUM(calories), 0) as calories')
            ->selectRaw('COALESCE(SUM(protein), 0) as protein')
            ->selectRaw('COALESCE(SUM(fats), 0) as fats')
            ->selectRaw('COALESCE(SUM(carbs), 0) as carbs')
            ->first();

        return [
            'calories' => (int) $totals->calories,
            'protein' => (float) $totals->protein,
            'fats' => (float) $totals->fats,
            'carbs' => (float) $totals->carbs,
        ];
    }

    private function targetsForUser(User $user): array
    {
        return [
            'calories' => $user->calorie_target ? (int) $user->calorie_target : null,
            'protein' => $user->protein_target ? (float) $user->protein_target : null,
            'fats' => $user->fats_target ? (float) $user->fats_target : null,
            'carbs' => $user->carbs_target ? (float) $user->carbs_target : null,
        ];
    }

    private function resolveDate(?string $value): CarbonInterface
    {
        return $value ? Carbon::parse($value) : now();
    }
}
