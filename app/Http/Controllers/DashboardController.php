<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $totalMembers = Member::count();
        $totalPackages = Package::count();
        $activePackages = Package::where('status', 'active')->count();
        $totalTrainers = Trainer::count();
        $activeTrainers = Trainer::where('status', 'active')->count();

        $totalRegistrations = Registration::count();
        $activeRegistrations = Registration::where('status', 'active')->count();
        $expiringSoonCount = Registration::where('status', 'active')
            ->whereBetween('end_date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
            ->count();

        $totalRevenue = (float) Payment::where('status', 'paid')->sum('amount');
        $monthlyRevenue = (float) Payment::where('status', 'paid')
            ->whereMonth('payment_date', $today->month)
            ->whereYear('payment_date', $today->year)
            ->sum('amount');

        $sixMonthsStart = $today->copy()->subMonths(5)->startOfMonth();
        $paidRecent = Payment::where('status', 'paid')
            ->where('payment_date', '>=', $sixMonthsStart->toDateString())
            ->get(['amount', 'payment_date', 'method']);

        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $today->copy()->subMonths($i);
            $key = $monthDate->format('Y-m');
            $monthlySeries[$key] = [
                'label' => 'Tháng ' . $monthDate->format('m/Y'),
                'total' => 0.0,
            ];
        }

        foreach ($paidRecent as $payment) {
            $key = Carbon::parse($payment->payment_date)->format('Y-m');
            if (isset($monthlySeries[$key])) {
                $monthlySeries[$key]['total'] += (float) $payment->amount;
            }
        }

        $revenueByMethod = [
            'cash' => (float) Payment::where('status', 'paid')->where('method', 'cash')->sum('amount'),
            'bank_transfer' => (float) Payment::where('status', 'paid')->where('method', 'bank_transfer')->sum('amount'),
            'card' => (float) Payment::where('status', 'paid')->where('method', 'card')->sum('amount'),
        ];

        $topPackages = Package::withCount('registrations')
            ->orderByDesc('registrations_count')
            ->take(5)
            ->get();

        $recentRegistrations = Registration::with(['member', 'package', 'trainer'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Payment::with(['registration.member', 'registration.package'])
            ->latest('payment_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'totalMembers' => $totalMembers,
            'totalPackages' => $totalPackages,
            'activePackages' => $activePackages,
            'totalTrainers' => $totalTrainers,
            'activeTrainers' => $activeTrainers,
            'totalRegistrations' => $totalRegistrations,
            'activeRegistrations' => $activeRegistrations,
            'expiringSoonCount' => $expiringSoonCount,
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'monthlySeries' => array_values($monthlySeries),
            'revenueByMethod' => $revenueByMethod,
            'topPackages' => $topPackages,
            'recentRegistrations' => $recentRegistrations,
            'recentPayments' => $recentPayments,
        ]);
    }
}
