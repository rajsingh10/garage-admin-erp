<?php

namespace App\Services;

use App\Models\JobCard;
use App\Models\User;

class StaffRevenue
{
    public function report(int $branch, ?int $staff, int $selected, $period = null): array
    {
        $cards = JobCard::where('subbranch_id', $branch)
            ->where('type', 'jobCard')->where('isDeleted', 0)
            ->when($staff, fn ($q) => $q->where('technician', $staff));

        $members = User::where('branch_id', $branch)->whereIn('role', ['Staff', 'staff'])
            ->when($staff, fn ($q) => $q->whereKey($staff))
            ->where(fn ($q) => $q->where('isDeleted', 0)
                ->orWhereIn('id', (clone $cards)->select('technician')))
            ->orderBy('name')->get(['id', 'name', 'isDeleted'])->keyBy('id');

        $selected = $staff ?: ($members->has($selected) ? $selected : 0);
        $cards->whereIn('technician', $selected ? [$selected] : $members->keys()->all());
        $periods = ['all' => 'All dates', 'day' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'];
        $period = is_string($period) && isset($periods[$period]) ? $period : 'all';
        if ($period !== 'all') {
            $today = today()->toImmutable();
            $start = $period === 'week' ? $today->startOfWeek(1) : $today->startOf($period);
            $cards->where('date', '>=', $start->toDateString())
                ->where('date', '<', $start->addUnit($period)->toDateString());
        }
        $revenue = (clone $cards)->sum('total_subtotal_amount');
        $listing = $cards->with('customer:id,name')->orderByDesc('date')->orderByDesc('id')
            ->paginate(10, ['*'], 'revenue_page')->withQueryString()->fragment('staffRevenue');

        return compact('members', 'selected', 'revenue', 'listing', 'period', 'periods');
    }
}
