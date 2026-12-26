@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Karibu back, Admin')
@section('subheading', 'Here’s what’s happening at the villa · ' . $today->format('D, j M Y'))

@section('actions')
    <a href="{{ route('admin.calendar.index') }}" class="btn btn-soft">View calendar</a>
    <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary">+ New reservation</a>
@endsection

@section('content')
    @php
        /* --- Bar chart: bookings per month (last 7 months) --- */
        $barMax = max(1, collect($bookingsByMonth)->max('count'));
        $bars = collect($bookingsByMonth)->map(fn ($row) => [
            'label' => $row['label'],
            'count' => $row['count'],
            'h' => (int) round(($row['count'] / $barMax) * 140) + 10,
        ]);

        /* --- Donut chart: bookings by status --- */
        $donutColors = [
            'confirmed' => '#C2592B',
            'pending' => '#D4A24C',
            'checked_in' => '#7A8450',
            'checked_out' => '#7A5C42',
            'cancelled' => '#B33A3A',
        ];
        $statusLabels = [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'checked_in' => 'Checked in',
            'checked_out' => 'Checked out',
            'cancelled' => 'Cancelled',
        ];
        $donutTotal = max(1, (int) $statusBreakdown->sum());
        $circ = 2 * M_PI * 50;
        $offset = 0;
        $segments = [];
        foreach ($statusBreakdown as $status => $count) {
            $dash = ((int) $count / $donutTotal) * $circ;
            $segments[] = [
                'label' => $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)),
                'color' => $donutColors[$status] ?? '#7A8450',
                'count' => (int) $count,
                'dash' => round($dash, 2),
                'offset' => round(-$offset, 2),
            ];
            $offset += $dash;
        }
    @endphp

    {{-- ===== Primary KPIs ===== --}}
    <div class="stat-grid">
        <x-admin.stat label="In-house now" :value="$inHouse->count()" :hint="$inHouse->sum('adults') + $inHouse->sum('children') . ' guests on property'" icon="users" tone="brand" />
        <x-admin.stat label="Revenue today" :value="money($revenueToday)" :hint="$today->format('j M Y')" icon="dollar" tone="green" />
        <x-admin.stat label="Revenue this month" :value="money($revenueMonth)" :hint="$today->format('F Y')" icon="chart" tone="gold" />
        <x-admin.stat label="Outstanding balances" :value="money($outstandingTotal)" :hint="$outstanding->count() . ' bookings owing'" icon="wallet" tone="red" />
    </div>

    {{-- ===== Secondary KPIs ===== --}}
    <div class="stat-grid">
        <x-admin.stat label="Arrivals today" :value="$arrivals->count()" hint="Expected check-ins" icon="door" tone="brand" />
        <x-admin.stat label="Departures today" :value="$departures->count()" hint="Expected check-outs" icon="key" tone="green" />
        <x-admin.stat label="Pending enquiries" :value="$pendingEnquiries->count()" hint="Awaiting response" icon="chat" tone="gold" />
        <x-admin.stat label="Open tasks" :value="$openHousekeeping->count() + $openMaintenance->count()" :hint="$openHousekeeping->count() . ' housekeeping · ' . $openMaintenance->count() . ' maintenance'" icon="broom" tone="ink" />
    </div>

    {{-- ===== Charts ===== --}}
    <div class="panel-grid">
        <div class="panel">
            <div class="panel-head">
                <h3>Bookings — last 7 months</h3>
                <span class="link">{{ $bookingsByMonth[count($bookingsByMonth) - 1]['count'] ?? 0 }} this month</span>
            </div>
            <div class="panel-body">
                <div class="bars">
                    @foreach ($bars as $bar)
                        <div class="bar-col">
                            <div class="bar" style="height: {{ $bar['h'] }}px;" title="{{ $bar['count'] }} bookings"></div>
                            <div class="bar-label">{{ $bar['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h3>Bookings by status</h3></div>
            <div class="panel-body">
                <div class="donut-wrap">
                    <svg width="120" height="120" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="50" fill="none" stroke="#E9DCC0" stroke-width="14" />
                        @foreach ($segments as $seg)
                            <circle cx="60" cy="60" r="50" fill="none" stroke="{{ $seg['color'] }}" stroke-width="14"
                                stroke-dasharray="{{ $seg['dash'] }} {{ $circ }}" stroke-dashoffset="{{ $seg['offset'] }}"
                                transform="rotate(-90 60 60)" stroke-linecap="round" />
                        @endforeach
                    </svg>
                    <div class="legend">
                        @forelse ($segments as $seg)
                            <div class="legend-item">
                                <span class="legend-dot" style="background: {{ $seg['color'] }};"></span>
                                {{ $seg['label'] }}<b>{{ $seg['count'] }}</b>
                            </div>
                        @empty
                            <div class="legend-item">No bookings yet</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Recent bookings + today's movements ===== --}}
    <div class="panel-grid">
        <div class="panel">
            <div class="panel-head">
                <h3>Recent bookings</h3>
                <a href="{{ route('admin.reservations.index') }}" class="link">View all →</a>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr><th>Guest</th><th>Stay</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $res)
                            <tr>
                                <td class="cell-title">
                                    <a href="{{ route('admin.reservations.show', $res) }}">{{ $res->guest_name }}</a>
                                    <div class="cell-sub">{{ $res->reference }}</div>
                                </td>
                                <td>{{ $res->check_in->format('j M') }} → {{ $res->check_out->format('j M') }}</td>
                                <td>{{ money($res->total) }}</td>
                                <td><x-admin.badge :tone="$res->statusTone()">{{ $res->statusLabel() }}</x-admin.badge></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="cell-sub" style="text-align:center;padding:24px;">No bookings yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h3>Today’s movements</h3></div>
            <div class="panel-body">
                <div class="activity-list">
                    @forelse ($arrivals as $res)
                        <div class="activity-row">
                            <div class="activity-ico"><x-admin.icon name="door" /></div>
                            <div>
                                <div class="activity-text"><b>{{ $res->guest_name }}</b> arriving · {{ $res->reference }}</div>
                                <div class="activity-time">{{ $res->adults + $res->children }} guests · {{ $res->nights }} nights</div>
                            </div>
                        </div>
                    @empty
                        @foreach ($departures as $res)
                            <div class="activity-row">
                                <div class="activity-ico"><x-admin.icon name="key" /></div>
                                <div>
                                    <div class="activity-text"><b>{{ $res->guest_name }}</b> departing · balance {{ money($res->balance) }}</div>
                                    <div class="activity-time">{{ $res->reference }}</div>
                                </div>
                            </div>
                        @endforeach
                        @if ($departures->isEmpty())
                            <div class="activity-row">
                                <div class="activity-ico"><x-admin.icon name="check" /></div>
                                <div>
                                    <div class="activity-text">No arrivals or departures scheduled today.</div>
                                    <div class="activity-time">Enjoy the calm</div>
                                </div>
                            </div>
                        @endif
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ===== 30-day occupancy ===== --}}
    <div class="panel">
        <div class="panel-head">
            <h3>Next 30 days</h3>
            <a href="{{ route('admin.calendar.index') }}" class="link">Open calendar →</a>
        </div>
        <div class="panel-body">
            <div class="occ-grid">
                @foreach ($snapshot as $day)
                    <div class="occ-cell occ-{{ $day['state'] }}" title="{{ $day['date']->format('D, j M') }} · {{ ucfirst($day['state']) }}">
                        <span class="d">{{ $day['date']->format('D') }}</span>
                        <span class="n">{{ $day['date']->format('j') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="occ-legend">
                <span><i class="occ-free"></i> Free</span>
                <span><i class="occ-booked"></i> Booked</span>
                <span><i class="occ-occupied"></i> Occupied</span>
                <span><i class="occ-blocked"></i> Blocked</span>
            </div>
        </div>
    </div>

    {{-- ===== Attention lists ===== --}}
    <div class="panel-grid" style="margin-top: 24px;">
        <div class="panel">
            <div class="panel-head">
                <h3>Pending enquiries</h3>
                <a href="{{ route('admin.enquiries.index') }}" class="link">View all →</a>
            </div>
            <div class="panel-body">
                <div class="activity-list">
                    @forelse ($pendingEnquiries as $enq)
                        <div class="activity-row">
                            <div class="activity-ico"><x-admin.icon name="chat" /></div>
                            <div>
                                <div class="activity-text"><b>{{ $enq->name }}</b> · {{ $enq->email }}</div>
                                <div class="activity-time">{{ \Illuminate\Support\Str::limit($enq->message, 70) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="activity-row">
                            <div class="activity-ico"><x-admin.icon name="check" /></div>
                            <div><div class="activity-text">No pending enquiries.</div><div class="activity-time">All caught up</div></div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>Outstanding balances</h3>
                <a href="{{ route('admin.reservations.index') }}" class="link">View all →</a>
            </div>
            <div class="panel-body">
                <div class="activity-list">
                    @forelse ($outstanding as $res)
                        <div class="activity-row">
                            <div class="activity-ico"><x-admin.icon name="wallet" /></div>
                            <div>
                                <div class="activity-text"><b>{{ $res->guest_name }}</b> owes {{ money($res->balance) }}</div>
                                <div class="activity-time">{{ $res->reference }} · paid {{ money($res->paid) }} of {{ money($res->total) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="activity-row">
                            <div class="activity-ico"><x-admin.icon name="check" /></div>
                            <div><div class="activity-text">No outstanding balances.</div><div class="activity-time">All settled</div></div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
