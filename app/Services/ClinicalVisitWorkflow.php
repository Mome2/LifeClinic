<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\PatientPackage;
use App\Models\PatientVisit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClinicalVisitWorkflow
{
    private const TRANSITIONS = [
        'scheduled' => ['checked_in', 'cancelled', 'no_show'],
        'checked_in' => ['waiting', 'cancelled', 'no_show'],
        'waiting' => ['in_session', 'cancelled', 'no_show'],
        'in_session' => ['cancelled'],
        'completed' => [],
        'cancelled' => [],
        'no_show' => [],
    ];

    public function transition(PatientVisit $visit, string $status, ?string $room = null): void
    {
        DB::transaction(function () use ($visit, $status, $room): void {
            $visit = PatientVisit::query()->lockForUpdate()->findOrFail($visit->id);
            if (! in_array($status, self::TRANSITIONS[$visit->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => __('care.invalid_transition'),
                ]);
            }

            if ($status === 'in_session' && trim((string) $room) === '') {
                throw ValidationException::withMessages([
                    'room' => __('care.room_required'),
                ]);
            }

            $now = now();
            $attributes = ['status' => $status];
            if ($status === 'checked_in') {
                $attributes['checked_in_at'] = $now;
            } elseif ($status === 'in_session') {
                $attributes['started_at'] = $now;
                $attributes['room'] = trim((string) $room);
            }

            $visit->fill($attributes)->save();
            $this->log($visit, "visit.{$status}", ['status']);
        });
    }

    /**
     * Complete a checked-in treatment/evaluation, consuming a package session
     * only once and only after the clinician has saved the visit.
     *
     * @param list<int> $serviceIds
     */
    public function complete(PatientVisit $visit, array $clinicalData, array $serviceIds = []): void
    {
        if ($visit->status !== 'in_session') {
            throw ValidationException::withMessages([
                'status' => __('care.must_be_in_session'),
            ]);
        }

        if (in_array($visit->visit_type, ['evaluation', 'reassessment'], true)) {
            foreach (['diagnosis', 'evaluation_findings', 'treatment_plan'] as $field) {
                if (trim((string) ($clinicalData[$field] ?? '')) === '') {
                    throw ValidationException::withMessages([
                        $field => __('care.evaluation_required'),
                    ]);
                }
            }
        } elseif (trim((string) ($clinicalData['treatment'] ?? '')) === '') {
            throw ValidationException::withMessages([
                'treatment' => __('care.treatment_note_required'),
            ]);
        }

        DB::transaction(function () use ($visit, $clinicalData, $serviceIds): void {
            $visit = PatientVisit::query()->lockForUpdate()->findOrFail($visit->id);

            if ($visit->status !== 'in_session') {
                throw ValidationException::withMessages([
                    'status' => __('care.must_be_in_session'),
                ]);
            }

            $visit->fill($clinicalData);

            if ($visit->visit_type === 'treatment') {
                $this->consumePackageSession($visit, $serviceIds);
                $visit->services()->sync(
                    collect($serviceIds)->mapWithKeys(fn (int $serviceId) => [
                        $serviceId => ['quantity' => 1],
                    ])->all(),
                );
            } elseif ($serviceIds !== []) {
                $visit->services()->sync(
                    collect($serviceIds)->mapWithKeys(fn (int $serviceId) => [
                        $serviceId => ['quantity' => 1],
                    ])->all(),
                );
            }

            $visit->status = 'completed';
            $visit->completed_at = now();
            $visit->save();

            $this->log($visit, 'visit.completed', array_keys($clinicalData));
        });
    }

    /** @param list<int> $serviceIds */
    private function consumePackageSession(PatientVisit $visit, array $serviceIds): void
    {
        if ($visit->patient_package_id === null || $serviceIds === []) {
            throw ValidationException::withMessages([
                'serviceIds' => __('care.package_and_services_required'),
            ]);
        }

        $package = PatientPackage::query()->lockForUpdate()->findOrFail($visit->patient_package_id);
        if ($package->patient_id !== $visit->patient_id || $package->branch_id !== $visit->branch_id
            || $package->status !== 'active' || $package->sessionsRemaining() < 1
            || ($package->expires_at !== null && $package->expires_at->isBefore(today())
                || $package->starts_at->isAfter(today()))) {
            throw ValidationException::withMessages([
                'patient_package_id' => __('care.package_unavailable'),
            ]);
        }

        $allowedServices = $package->servicePackage->services()->withTrashed()->pluck('services.id')->all();
        $mainServiceId = $package->servicePackage->service_id;
        $allowedServices[] = $mainServiceId;

        if (array_diff($serviceIds, array_unique($allowedServices)) !== []) {
            throw ValidationException::withMessages([
                'serviceIds' => __('care.service_not_in_package'),
            ]);
        }

        $package->sessions_used++;
        if ($package->sessions_used >= $package->sessions_purchased) {
            $package->status = 'completed';
        }
        $package->save();
    }

    private function log(PatientVisit $visit, string $event, array $fields): void
    {
        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'branch_id' => $visit->branch_id,
            'event' => $event,
            'subject_type' => PatientVisit::class,
            'subject_id' => $visit->id,
            'changed_fields' => $fields,
            'ip_address' => request()->ip(),
        ]);
    }
}
