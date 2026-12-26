@extends('admin.layouts.app')

@section('title', 'Staff · '.$staff->name)
@section('heading', $staff->name)
@section('subheading', $staff->position ?: $staff->roleLabel())

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.staff.index') }}" class="text-xs font-bold text-ink/50 transition hover:text-brand">← All staff</a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Profile">
                <div class="flex items-center gap-4">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-brand/10 font-display text-xl font-bold text-brand">{{ strtoupper(substr($staff->name, 0, 1)) }}</span>
                    <div>
                        <p class="font-display text-lg font-bold text-ink">{{ $staff->name }}</p>
                        <p class="text-sm text-ink/55">{{ $staff->position ?: '—' }}</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Email</p>
                        <p class="mt-1 font-bold text-ink">{{ $staff->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Phone</p>
                        <p class="mt-1 font-bold text-ink">{{ $staff->phone ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Status</p>
                        <p class="mt-1">
                            @if ($staff->active)
                                <x-admin.badge tone="green">Active</x-admin.badge>
                            @else
                                <x-admin.badge tone="slate">Inactive</x-admin.badge>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Last login</p>
                        <p class="mt-1 font-bold text-ink">{{ $staff->last_login_at ? $staff->last_login_at->format('j M Y H:i') : 'Never' }}</p>
                    </div>
                </div>
            </x-admin.card>

            {{-- Attendance --}}
            <x-admin.card title="Attendance" :subtitle="$attendance->count() . ' recent record(s)'">
                <form method="POST" action="{{ route('admin.attendance.store') }}" class="grid gap-3 sm:grid-cols-6">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $staff->id }}">
                    <x-admin.field label="Date" name="work_date">
                        <input type="date" name="work_date" value="{{ now()->toDateString() }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Clock in" name="clock_in">
                        <input type="time" name="clock_in" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Clock out" name="clock_out">
                        <input type="time" name="clock_out" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Status" name="status">
                        <select name="status" class="input w-full">
                            <option value="present">Present</option>
                            <option value="absent">Absent</option>
                            <option value="leave">On leave</option>
                            <option value="off">Day off</option>
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Notes" name="notes" class="sm:col-span-2">
                        <input type="text" name="notes" class="input w-full">
                    </x-admin.field>
                    <div class="sm:col-span-6">
                        <button class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Save attendance</button>
                    </div>
                </form>

                <div class="mt-5 overflow-x-auto">
                    @if ($attendance->isEmpty())
                        <x-admin.empty icon="clock" title="No attendance recorded" />
                    @else
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="py-3 pr-4 font-bold">Date</th>
                                    <th class="py-3 pr-4 font-bold">In</th>
                                    <th class="py-3 pr-4 font-bold">Out</th>
                                    <th class="py-3 pr-4 text-right font-bold">Hours</th>
                                    <th class="py-3 pr-4 font-bold">Status</th>
                                    <th class="py-3 text-right font-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($attendance as $record)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="py-3 pr-4 font-bold text-ink">{{ $record->work_date->format('j M Y') }}</td>
                                        <td class="py-3 pr-4 font-mono text-xs text-ink/70">{{ $record->clock_in ? substr($record->clock_in, 0, 5) : '—' }}</td>
                                        <td class="py-3 pr-4 font-mono text-xs text-ink/70">{{ $record->clock_out ? substr($record->clock_out, 0, 5) : '—' }}</td>
                                        <td class="py-3 pr-4 text-right font-mono text-xs text-ink">{{ number_format((float) $record->hours, 2) }}</td>
                                        <td class="py-3 pr-4"><x-admin.badge tone="ink">{{ $record->statusLabel() }}</x-admin.badge></td>
                                        <td class="py-3 text-right">
                                            <form method="POST" action="{{ route('admin.attendance.destroy', $record) }}" onsubmit="return confirm('Remove this attendance record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </x-admin.card>

            {{-- Salary --}}
            <x-admin.card title="Salary payments" :subtitle="$salaryPayments->count() . ' record(s)'">
                <form method="POST" action="{{ route('admin.staff.salary.store', $staff) }}" class="grid gap-3 sm:grid-cols-6">
                    @csrf
                    <x-admin.field label="Period" name="period" hint="e.g. 2026-12">
                        <input type="text" name="period" value="{{ now()->format('Y-m') }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Gross" name="gross">
                        <input type="number" step="0.01" min="0" name="gross" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Deductions" name="deductions">
                        <input type="number" step="0.01" min="0" name="deductions" value="0" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Paid on" name="paid_on">
                        <input type="date" name="paid_on" value="{{ now()->toDateString() }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Method" name="method">
                        <input type="text" name="method" class="input w-full" placeholder="Mobile money">
                    </x-admin.field>
                    <x-admin.field label="Currency" name="currency">
                        <input type="text" name="currency" value="{{ setting('currency', 'USD') }}" class="input w-full uppercase">
                    </x-admin.field>
                    <div class="sm:col-span-6">
                        <button class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Record salary</button>
                    </div>
                </form>

                <div class="mt-5 overflow-x-auto">
                    @if ($salaryPayments->isEmpty())
                        <x-admin.empty icon="coins" title="No salary payments recorded" />
                    @else
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="py-3 pr-4 font-bold">Period</th>
                                    <th class="py-3 pr-4 text-right font-bold">Gross</th>
                                    <th class="py-3 pr-4 text-right font-bold">Deductions</th>
                                    <th class="py-3 pr-4 text-right font-bold">Net</th>
                                    <th class="py-3 pr-4 font-bold">Paid on</th>
                                    <th class="py-3 font-bold">Method</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($salaryPayments as $salary)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="py-3 pr-4 font-mono text-xs font-bold text-ink">{{ $salary->period }}</td>
                                        <td class="py-3 pr-4 text-right font-mono text-xs text-ink/70">{{ money($salary->gross, $salary->currency) }}</td>
                                        <td class="py-3 pr-4 text-right font-mono text-xs text-ink/70">{{ money($salary->deductions, $salary->currency) }}</td>
                                        <td class="py-3 pr-4 text-right font-mono text-xs font-bold text-brand">{{ money($salary->net, $salary->currency) }}</td>
                                        <td class="py-3 pr-4 text-ink/70">{{ $salary->paid_on ? $salary->paid_on->format('j M Y') : '—' }}</td>
                                        <td class="py-3 text-ink/70">{{ $salary->method ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </x-admin.card>

            {{-- Assigned work --}}
            <x-admin.card title="Assigned work">
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Housekeeping</p>
                        @forelse ($housekeeping as $task)
                            <a href="{{ route('admin.housekeeping.show', $task) }}" class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-bold text-ink">{{ $task->title }}</span>
                                    <span class="block text-xs text-ink/50">{{ $task->typeLabel() }}</span>
                                </span>
                                <x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge>
                            </a>
                        @empty
                            <p class="mt-3 text-sm text-ink/40">No housekeeping tasks assigned.</p>
                        @endforelse
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Maintenance</p>
                        @forelse ($maintenance as $task)
                            <a href="{{ route('admin.maintenance.show', $task) }}" class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-bold text-ink">{{ $task->title }}</span>
                                    <span class="block text-xs text-ink/50">{{ $task->categoryLabel() }}</span>
                                </span>
                                <x-admin.badge :tone="$task->priorityTone()">{{ ucfirst($task->priority) }}</x-admin.badge>
                            </a>
                        @empty
                            <p class="mt-3 text-sm text-ink/40">No maintenance tasks assigned.</p>
                        @endforelse
                    </div>
                </div>
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Role & permissions">
                <p class="text-sm font-bold text-ink">{{ $staff->roleLabel() }}</p>
                @if ($staff->isOwner())
                    <p class="mt-2 rounded-xl bg-sand px-3 py-2 text-xs font-semibold text-ink/70">Full access to every module.</p>
                @elseif (in_array('*', $modules, true))
                    <p class="mt-2 rounded-xl bg-sand px-3 py-2 text-xs font-semibold text-ink/70">Full access to every module.</p>
                @else
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @forelse ($modules as $module)
                            <x-admin.badge tone="brand">{{ ucfirst($module) }}</x-admin.badge>
                        @empty
                            <span class="text-sm text-ink/40">No module access granted.</span>
                        @endforelse
                    </div>
                @endif
            </x-admin.card>

            <x-admin.card title="Activity history">
                <ol class="relative space-y-4 border-l border-black/10 pl-5">
                    @forelse ($logs as $log)
                        <li class="relative">
                            <span class="absolute -left-[1.65rem] top-1 h-2.5 w-2.5 rounded-full bg-brand"></span>
                            <p class="text-sm font-bold text-ink">{{ $log->action }}</p>
                            <p class="text-xs text-ink/45">{{ $log->created_at->format('j M Y H:i') }}{{ $log->description ? ' · '.$log->description : '' }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-ink/40">No recorded activity.</li>
                    @endforelse
                </ol>
            </x-admin.card>

            @if (auth()->id() !== $staff->id)
                <x-admin.card title="Danger zone">
                    <form method="POST" action="{{ route('admin.staff.destroy', $staff) }}" onsubmit="return confirm('Remove this staff member permanently?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete staff member</button>
                    </form>
                </x-admin.card>
            @endif
        </div>
    </div>
@endsection
