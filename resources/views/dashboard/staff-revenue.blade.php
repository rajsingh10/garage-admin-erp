@php
    $money = fn ($amount) => ($currencyPosition === 'left' ? $currencySymbol : '')
        . number_format((float) $amount, 2) . ($currencyPosition === 'right' ? $currencySymbol : '');
@endphp
<section id="staffRevenue" class="card mt-4 border-0 shadow-sm" style="scroll-margin-top:100px">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2"
         style="background:#e87b1e;padding:12px 16px">
        <h4 class="card-title text-white mb-0 fs-6">Revenue by Staff</h4>
        <form class="d-flex flex-wrap gap-2" style="width:min(100%,510px)">
            <div style="flex: 1 1 150px; min-width:0">
            <label class="visually-hidden" for="revenueStaff">Filter by technician</label>
            <select id="revenueStaff" name="revenue_staff" class="form-select">
                @if(strtolower($role) !== 'staff')
                    <option value="0">All Staff</option>
                @endif
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected($selected == $member->id)>
                        {{ $member->name }}{{ $member->isDeleted ? ' (Inactive)' : '' }}
                    </option>
                @endforeach
            </select>
            </div>
            <div style="flex: 1 1 140px; min-width:0">
                <label class="visually-hidden" for="revenuePeriod">Job card date</label>
                <select id="revenuePeriod" name="revenue_period" class="form-select">
                    @foreach($periods as $value => $label)
                        <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" id="clearRevenue" class="btn btn-light px-3">Clear</button>
        </form>
    </div>
    <div id="revenueResults" class="card-body" aria-live="polite">
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <span>Total Revenue <strong class="fs-5 ms-1">{{ $money($revenue) }}</strong></span>
            <span>Job Cards <strong>{{ $listing->total() }}</strong></span>
            <small class="text-muted ms-auto">{{ $periods[$period] }} · Includes unpaid amounts</small>
        </div>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0">
                <thead><tr>
                    <th>Staff</th><th>Job Card No</th><th>Date</th><th>Vehicle No</th><th>Customer</th>
                    <th class="text-end">Labour</th><th class="text-end">Parts</th><th class="text-end">Grand Total</th>
                </tr></thead>
                <tbody>
                @forelse($listing as $card)
                    <tr>
                        <td>{{ $members->get($card->technician)?->name ?? '—' }}</td>
                        <td><a href="{{ route('job_card.view_pdf', $card->id) }}" target="_blank" rel="noopener">{{ $card->job_card_number ?: $card->id }}</a></td>
                        <td>{{ $card->date ? \Carbon\Carbon::parse($card->date)->format('d-m-Y') : '—' }}</td>
                        <td>{{ strtoupper($card->vehicle_no ?: $card->vehicle_number) }}</td>
                        <td>{{ $card->customer->name ?? $card->customer_name ?? '—' }}</td>
                        <td class="text-end">{{ $money($card->total_labour) }}</td>
                        <td class="text-end">{{ $money($card->total_parts) }}</td>
                        <td class="text-end fw-bold">{{ $money($card->total_subtotal_amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4">No job cards for this staff selection.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($listing->hasPages())
            <div class="mt-3">{{ $listing->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </div>
</section>
