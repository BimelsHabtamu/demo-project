<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalItems = Item::count();
        $activeItems = Item::where('status', 'active')->count();
        $totalValue = Item::sum('value');
        $totalTransactions = Transaction::count();
        $completedTransactions = Transaction::where('status', 'completed')->count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();

        // Monthly trend
        $monthlyData = Transaction::where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Category distribution
        $categoryData = Category::withCount('items')
            ->having('items_count', '>', 0)
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::with(['item', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'stats' => [
                'total_items' => $totalItems,
                'active_items' => $activeItems,
                'total_value' => $totalValue,
                'total_transactions' => $totalTransactions,
                'completed_transactions' => $completedTransactions,
                'pending_transactions' => $pendingTransactions,
            ],
            'monthly_trend' => $monthlyData,
            'category_distribution' => $categoryData,
            'recent_transactions' => $recentTransactions,
        ]);
    }
}
