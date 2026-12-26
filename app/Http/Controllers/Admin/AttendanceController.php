<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'work_date' => ['required', 'date'],
            'clock_in' => ['nullable', 'date_format:H:i'],
            'clock_out' => ['nullable', 'date_format:H:i'],
            'status' => ['required', Rule::in(['present', 'absent', 'leave', 'off'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $hours = 0;
        if (! empty($data['clock_in']) && ! empty($data['clock_out'])) {
            $in = CarbonImmutable::parse($data['work_date'].' '.$data['clock_in']);
            $out = CarbonImmutable::parse($data['work_date'].' '.$data['clock_out']);
            if ($out->lessThan($in)) {
                $out = $out->addDay();
            }
            $hours = round(($out->getTimestamp() - $in->getTimestamp()) / 3600, 2);
        }

        $attendance = Attendance::updateOrCreate(
            ['user_id' => $data['user_id'], 'work_date' => $data['work_date']],
            [
                'clock_in' => $data['clock_in'] ?? null,
                'clock_out' => $data['clock_out'] ?? null,
                'hours' => $hours,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
            ],
        );

        audit_log('attendance.saved', $attendance, 'Attendance saved for '.$data['work_date']);

        return back()->with('success', 'Attendance saved.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        audit_log('attendance.deleted', $attendance, 'Removed attendance record');
        $attendance->delete();

        return back()->with('success', 'Attendance record removed.');
    }
}
