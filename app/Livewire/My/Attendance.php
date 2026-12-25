<?php

namespace App\Livewire\My;

use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Services\AttendanceGeofence;
use App\Services\CurrentBranch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class Attendance extends Component
{
    /** not_checked_in | checked_in | checked_out */
    public string $status = 'not_checked_in';

    public string $message = '';

    public function checkIn(float $lat, float $lng, float $accuracy, AttendanceGeofence $geofence): void
    {
        [$latitude, $longitude, $accuracy] = $this->validateLocation($lat, $lng, $accuracy);
        $branch = $this->branch();
        $geofence->verify($branch, $latitude, $longitude, $accuracy);

        DB::transaction(function () use ($branch, $latitude, $longitude, $accuracy): void {
            auth()->user()->newQuery()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $record = AttendanceRecord::query()
                ->where('user_id', auth()->id())
                ->whereDate('work_date', today())
                ->lockForUpdate()
                ->first();

            if ($record?->check_in_at !== null) {
                throw ValidationException::withMessages(['location' => __('my.already_checked_in')]);
            }
            if ($record !== null && $record->branch_id !== $branch->id) {
                throw ValidationException::withMessages(['location' => __('my.branch_mismatch')]);
            }

            $record ??= new AttendanceRecord([
                'user_id' => auth()->id(),
                'branch_id' => $branch->id,
                'work_date' => today(),
                'method' => 'gps',
            ]);
            $record->fill([
                'check_in_at' => now(),
                'check_in_latitude' => $latitude,
                'check_in_longitude' => $longitude,
                'check_in_accuracy_m' => (int) round($accuracy),
                'method' => 'gps',
            ])->save();
            $this->log($record, 'attendance.checked_in');
        });

        $this->refreshStatus();
        $this->message = __('my.check_in_saved');
    }

    public function checkOut(float $lat, float $lng, float $accuracy, AttendanceGeofence $geofence): void
    {
        [$latitude, $longitude, $accuracy] = $this->validateLocation($lat, $lng, $accuracy);
        $branch = $this->branch();
        $geofence->verify($branch, $latitude, $longitude, $accuracy);

        DB::transaction(function () use ($branch, $latitude, $longitude, $accuracy): void {
            $record = AttendanceRecord::query()
                ->where('user_id', auth()->id())
                ->whereDate('work_date', today())
                ->lockForUpdate()
                ->firstOrFail();

            if ($record->check_in_at === null || $record->check_out_at !== null) {
                throw ValidationException::withMessages(['location' => __('my.no_open_attendance')]);
            }
            if ($record->branch_id !== $branch->id) {
                throw ValidationException::withMessages(['location' => __('my.branch_mismatch')]);
            }

            $record->update([
                'check_out_at' => now(),
                'check_out_latitude' => $latitude,
                'check_out_longitude' => $longitude,
                'check_out_accuracy_m' => (int) round($accuracy),
            ]);
            $this->log($record, 'attendance.checked_out');
        });
        $this->refreshStatus();
        $this->message = __('my.check_out_saved');
    }

    public function locationDenied(): void
    {
        $this->message = __('my.location_denied');
    }

    public function render()
    {
        $this->refreshStatus();
        $branchId = app(CurrentBranch::class)->id();

        return view('livewire.my.attendance', [
            'statusLabel' => __("my.status.{$this->status}"),
            'canCheckIn' => $this->status === 'not_checked_in',
            'canCheckOut' => $this->status === 'checked_in',
            'branches' => $branchId === null && auth()->user()->branch_id === null
                ? Branch::query()->active()->get()
                : collect(),
            'history' => AttendanceRecord::query()
                ->where('user_id', auth()->id())
                ->whereBetween('work_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->orderByDesc('work_date')
                ->get()
                ->map(fn (AttendanceRecord $record) => [
                    'date' => $record->work_date->format('Y-m-d'),
                    'in' => $record->check_in_at?->format('H:i') ?? '—',
                    'out' => $record->check_out_at?->format('H:i') ?? '—',
                    'method' => __("crud.option.{$record->method}"),
                ]),
        ])->title(__('pages.my_attendance'));
    }

    private function branch(): Branch
    {
        $branchId = auth()->user()->branch_id ?? app(CurrentBranch::class)->id();
        if ($branchId === null) {
            throw ValidationException::withMessages(['location' => __('my.choose_branch')]);
        }

        return Branch::query()->active()->findOrFail($branchId);
    }

    /** @return array{float, float, float} */
    private function validateLocation(float $latitude, float $longitude, float $accuracy): array
    {
        $validated = Validator::make(
            compact('latitude', 'longitude', 'accuracy'),
            [
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'accuracy' => ['required', 'numeric', 'min:0', 'max:1000'],
            ],
        )->validate();

        return [(float) $validated['latitude'], (float) $validated['longitude'], (float) $validated['accuracy']];
    }

    private function refreshStatus(): void
    {
        $record = AttendanceRecord::query()
            ->where('user_id', auth()->id())
            ->whereDate('work_date', today())
            ->first();

        $this->status = match (true) {
            $record === null || $record->check_in_at === null => 'not_checked_in',
            $record->check_out_at === null => 'checked_in',
            default => 'checked_out',
        };
    }

    private function log(AttendanceRecord $record, string $event): void
    {
        \App\Models\ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'branch_id' => $record->branch_id,
            'event' => $event,
            'subject_type' => AttendanceRecord::class,
            'subject_id' => $record->id,
            'changed_fields' => $event === 'attendance.checked_in'
                ? ['check_in_at', 'check_in_latitude', 'check_in_longitude']
                : ['check_out_at', 'check_out_latitude', 'check_out_longitude'],
            'ip_address' => request()->ip(),
        ]);
    }
}
