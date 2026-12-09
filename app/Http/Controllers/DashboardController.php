<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        if (!$team) {
            return view('dashboard', [
                'activeWorkOrdersCount' => 0,
                'completedThisMonthCount' => 0,
                'totalCustomersCount' => 0,
                'revenueThisMonth' => 0,
                'costThisMonth' => 0,
                'profitThisMonth' => 0,
                'recentWorkOrders' => collect(),
                'upcomingWorkOrders' => collect(),
                'teamMembersCount' => 0,
                'profitMargin' => 0,
            ]);
        }

        // Current month boundaries
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // Active work orders count (booked, in_progress)
        $activeWorkOrdersCount = WorkOrder::where('team_id', $team->id)
            ->whereIn('status', ['booked', 'in_progress'])
            ->count();

        // Completed this month
        $completedThisMonthCount = WorkOrder::where('team_id', $team->id)
            ->where('status', 'completed')
            ->whereBetween('date_out', [$monthStart, $monthEnd])
            ->count();

        // Total customers
        $totalCustomersCount = Customer::where('team_id', $team->id)->count();

        // Completed work orders this month with items
        $completedWorkOrders = WorkOrder::where('team_id', $team->id)
            ->where('status', 'completed')
            ->whereBetween('date_out', [$monthStart, $monthEnd])
            ->with('items')
            ->get();

        // Revenue this month
        $revenueThisMonth = $completedWorkOrders->sum(fn ($wo) => $wo->items->sum(fn ($item) => $item->revenue()));

        // Cost this month (parts + labour cost)
        $costThisMonth = $completedWorkOrders->sum(fn ($wo) => $wo->items->sum(fn ($item) => $item->cashCost()));

        // Profit this month
        $profitThisMonth = $revenueThisMonth - $costThisMonth;

        // Profit margin
        $profitMargin = $revenueThisMonth > 0 ? round(($profitThisMonth / $revenueThisMonth) * 100, 1) : 0;

        // Recent work orders (last 10) - load vehicle->customer
        $recentWorkOrders = WorkOrder::where('team_id', $team->id)
            ->with(['vehicle.customer', 'items'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($workOrder) {
                $workOrder->total_revenue = $workOrder->items->sum(fn ($item) => $item->revenue());
                $workOrder->total_cost = $workOrder->items->sum(fn ($item) => $item->cashCost());
                $workOrder->total_profit = $workOrder->total_revenue - $workOrder->total_cost;
                return $workOrder;
            });

        // Upcoming work orders (booked, not started yet)
        $upcomingWorkOrders = WorkOrder::where('team_id', $team->id)
            ->where('status', 'booked')
            ->where('date_in', '>=', Carbon::now())
            ->where('date_in', '<=', Carbon::now()->addDays(7))
            ->with(['vehicle.customer'])
            ->orderBy('date_in')
            ->take(5)
            ->get();

        // Team members count
        $teamMembersCount = $team->members()->count();

        // Top earning services this month
        $topServices = $completedWorkOrders->flatMap->items
            ->where('type', 'service')
            ->groupBy('description')
            ->map(fn ($items) => [
                'count' => $items->sum('quantity'),
                'revenue' => $items->sum(fn ($i) => $i->revenue()),
                'profit' => $items->sum(fn ($i) => $i->revenue() - $i->cashCost()),
            ])
            ->sortByDesc('revenue')
            ->take(5);

        // Top selling parts this month
        $topParts = $completedWorkOrders->flatMap->items
            ->where('type', 'part')
            ->groupBy('description')
            ->map(fn ($items) => [
                'count' => $items->sum('quantity'),
                'revenue' => $items->sum(fn ($i) => $i->revenue()),
                'profit' => $items->sum(fn ($i) => $i->revenue() - $i->cashCost()),
            ])
            ->sortByDesc('revenue')
            ->take(5);

        return view('dashboard', compact(
            'activeWorkOrdersCount',
            'completedThisMonthCount',
            'totalCustomersCount',
            'revenueThisMonth',
            'costThisMonth',
            'profitThisMonth',
            'profitMargin',
            'recentWorkOrders',
            'upcomingWorkOrders',
            'teamMembersCount',
            'topServices',
            'topParts'
        ));
    }
}