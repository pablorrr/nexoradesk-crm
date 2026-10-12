<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Raport sprzedaży, miesięczna sprzedaż i zadania użytkownika.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $deals = Deal::query()
            ->where('user_id', $userId);

        $tasks = Task::query()
            ->where('user_id', $userId);

        // Statystyki sprzedaży.
        $sales = [
            'total_deals' => (clone $deals)->count(),

            'won_deals' => (clone $deals)
                ->where('is_won', true)
                ->count(),

            'lost_deals' => (clone $deals)
                ->where('is_lost', true)
                ->count(),

            'won_value_by_currency' => (clone $deals)
                ->where('is_won', true)
                ->select('currency', DB::raw('SUM(value) as total'))
                ->groupBy('currency')
                ->get()
                ->map(fn ($row) => [
                    'currency' => $row->currency,
                    'total' => (float) $row->total,
                ])
                ->values(),
        ];

        // Miesięczna wartość wygranych transakcji z bieżącego roku.
        // Grupujemy osobno według waluty, aby nie sumować różnych walut.
        $monthlySales = (clone $deals)
            ->where('is_won', true)
            ->whereNotNull('actual_close_date')
            ->whereYear('actual_close_date', now()->year)
            ->selectRaw(
                'MONTH(actual_close_date) as month,
                 currency,
                 SUM(value) as total'
            )
            ->groupBy(
                DB::raw('MONTH(actual_close_date)'),
                'currency'
            )
            ->orderBy('month')
            ->get()
            ->map(fn ($row) => [
                'month' => (int) $row->month,
                'currency' => $row->currency,
                'total' => (float) $row->total,
            ])
            ->values();

        // Statystyki zadań.
        $taskStats = [
            'completed' => (clone $tasks)
                ->where('status', 'completed')
                ->count(),

            'pending' => (clone $tasks)
                ->where('status', '!=', 'completed')
                ->where(function ($query) {
                    $query->whereNull('due_date')
                        ->orWhere('due_date', '>=', now());
                })
                ->count(),

            'overdue' => (clone $tasks)
                ->where('status', '!=', 'completed')
                ->whereNotNull('due_date')
                ->where('due_date', '<', now())
                ->count(),
        ];

        return response()->json([
            'data' => [
                'sales' => $sales,
                'monthly_sales' => [
                    'year' => now()->year,
                    'items' => $monthlySales,
                ],
                'tasks' => $taskStats,
            ],
        ]);
    }
}
