<?php

namespace App\Livewire\Patients;

use App\Models\ActivityLog;
use App\Models\InsuranceCompany;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\PatientPackage;
use App\Models\PatientVisit;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\User;
use App\Services\ClinicalVisitWorkflow;
use App\Services\CurrentBranch;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('app.layout')]
class Care extends Component
{
    use WithFileUploads;

    #[Locked]
    public int $patientId;

    public string $visitType = 'evaluation';

    public string $scheduledAt = '';

    public string $doctorId = '';

    public string $appointmentNotes = '';

    public string $packageEnrollmentId = '';

    public string $packageId = '';

    public string $insuranceCompanyId = '';

    public string $memberNumber = '';

    public string $policyNumber = '';

    public string $authorizationNumber = '';

    public string $authorizedVisits = '';

    public string $insuranceNotes = '';

    public ?int $editingVisitId = null;

    public string $visitDiagnosis = '';

    public string $visitFindings = '';

    public string $visitPlan = '';

    public string $visitTreatment = '';

    public string $visitNotes = '';

    /** @var list<int|string> */
    public array $serviceIds = [];

    public string $labTestName = '';

    public string $labOrderNotes = '';

    public string $labVisitId = '';

    public string $labResultNotes = '';

    public $labFile = null;

    public function mount(Patient $patient): void
    {
        Gate::authorize('viewAny', PatientVisit::class);
        Gate::authorize('view', $patient);
        $this->patientId = $patient->id;
        $this->scheduledAt = now()->format('Y-m-d\TH:i');
    }

    public function scheduleVisit(): void
    {
        $patient = $this->patient();
        Gate::authorize('create', PatientVisit::class);

        $validated = $this->validate([
            'visitType' => ['required', Rule::in(['evaluation', 'reassessment', 'treatment'])],
            'scheduledAt' => ['required', 'date'],
            'doctorId' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('is_active', true)->where('position', 'doctor')
                    ->where(fn ($query) => $query->whereNull('branch_id')->orWhere('branch_id', $patient->branch_id)),
            ],
            'appointmentNotes' => ['nullable', 'string', 'max:2000'],
            'packageEnrollmentId' => ['nullable', 'integer'],
        ]);

        $package = null;
        if ($validated['visitType'] !== 'evaluation' && ! $this->hasCompletedEvaluation($patient)) {
            $this->addError('visitType', __('care.evaluation_before_treatment'));
            return;
        }

        if ($validated['visitType'] === 'treatment') {
            $package = $patient->packages()
                ->whereKey($validated['packageEnrollmentId'] ?: 0)
                ->where('branch_id', $patient->branch_id)
                ->where('status', 'active')
                ->first();

            $reservedSessions = $package?->visits()
                ->whereIn('status', ['scheduled', 'checked_in', 'waiting', 'in_session'])
                ->count() ?? 0;
            if ($package === null || $package->sessionsRemaining() <= $reservedSessions
                || $package->starts_at->isAfter(today())
                || ($package->expires_at !== null && $package->expires_at->isBefore(today()))) {
                $this->addError('packageEnrollmentId', __('care.package_unavailable'));
                return;
            }
        }

        $scheduledAt = \Illuminate\Support\Carbon::parse($validated['scheduledAt']);
        $insurance = $patient->insurances()
            ->where('branch_id', $patient->branch_id)
            ->where('is_active', true)
            ->where(function ($query) use ($scheduledAt): void {
                $query->whereNull('valid_from')->orWhereDate('valid_from', '<=', $scheduledAt);
            })
            ->where(function ($query) use ($scheduledAt): void {
                $query->whereNull('valid_until')->orWhereDate('valid_until', '>=', $scheduledAt);
            })
            ->latest('id')
            ->first();

        if ($patient->origin_type === 'insurance' && $insurance === null) {
            $this->addError('insuranceCompanyId', __('care.insurance_required'));
            return;
        }

        $visit = DB::transaction(function () use ($patient, $validated, $package, $insurance, $scheduledAt): PatientVisit {
            if ($package !== null) {
                $lockedPackage = PatientPackage::query()
                    ->where('patient_id', $patient->id)
                    ->where('branch_id', $patient->branch_id)
                    ->lockForUpdate()
                    ->findOrFail($package->id);
                $reservedSessions = $lockedPackage->visits()
                    ->whereIn('status', ['scheduled', 'checked_in', 'waiting', 'in_session'])
                    ->count();
                if ($lockedPackage->status !== 'active'
                    || $lockedPackage->sessionsRemaining() <= $reservedSessions
                    || $lockedPackage->starts_at->isAfter(today())
                    || ($lockedPackage->expires_at !== null && $lockedPackage->expires_at->isBefore(today()))) {
                    throw ValidationException::withMessages([
                        'packageEnrollmentId' => __('care.package_unavailable'),
                    ]);
                }
            }

            $visit = PatientVisit::query()->create([
                'patient_id' => $patient->id,
                'doctor_id' => (int) $validated['doctorId'],
                'branch_id' => $patient->branch_id,
                'patient_package_id' => $package?->id,
                'patient_insurance_id' => $insurance?->id,
                'created_by' => auth()->id(),
                'visit_date' => $scheduledAt->toDateString(),
                'scheduled_at' => $scheduledAt,
                'visit_type' => $validated['visitType'],
                'status' => 'scheduled',
                'notes' => $validated['appointmentNotes'] ?? null,
            ]);

            $this->log($visit, 'visit.scheduled', ['visit_type', 'scheduled_at', 'doctor_id']);

            return $visit;
        });
        $this->reset(['appointmentNotes', 'packageEnrollmentId']);
        session()->flash('status', __('care.visit_scheduled'));
    }

    public function assignPackage(): void
    {
        $patient = $this->patient();
        Gate::authorize('create', PatientPackage::class);

        if (! $this->hasCompletedEvaluation($patient)) {
            $this->addError('packageId', __('care.evaluation_before_package'));
            return;
        }

        $validated = $this->validate([
            'packageId' => ['required', 'integer', 'exists:service_packages,id'],
        ]);
        $package = ServicePackage::query()
            ->whereKey($validated['packageId'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($package->quantity < 1) {
            $this->addError('packageId', __('care.package_needs_sessions'));
            return;
        }

        $startsAt = today();
        DB::transaction(function () use ($patient, $package, $startsAt): void {
            $enrollment = PatientPackage::query()->create([
                'patient_id' => $patient->id,
                'service_package_id' => $package->id,
                'branch_id' => $patient->branch_id,
                'assigned_by' => auth()->id(),
                'sessions_purchased' => $package->quantity,
                'sessions_used' => 0,
                'price' => $package->price,
                'starts_at' => $startsAt,
                'expires_at' => $package->validity_days ? $startsAt->copy()->addDays($package->validity_days) : null,
                'status' => 'active',
            ]);

            Invoice::query()->create([
                'patient_id' => $patient->id,
                'patient_insurance_id' => $patient->insurances()
                    ->where('branch_id', $patient->branch_id)
                    ->where('is_active', true)
                    ->where(fn ($query) => $query->whereNull('valid_from')->orWhereDate('valid_from', '<=', today()))
                    ->where(fn ($query) => $query->whereNull('valid_until')->orWhereDate('valid_until', '>=', today()))
                    ->latest('id')->value('id'),
                'branch_id' => $patient->branch_id,
                'issued_at' => today(),
                'total' => $package->price,
                'notes' => __('care.package_invoice_note', [
                    'package' => app()->isLocale('ar') ? $package->name_ar : $package->name_en,
                ]),
            ]);

            $this->log($enrollment, 'package.assigned', ['service_package_id', 'sessions_purchased', 'price']);
        });
        $this->packageId = '';
        session()->flash('status', __('care.package_assigned'));
    }

    public function openVisitNotes(int $visitId): void
    {
        $visit = $this->visit($visitId);
        Gate::authorize('update', $visit);
        abort_unless($visit->status === 'in_session', 403);

        $this->editingVisitId = $visit->id;
        $this->visitDiagnosis = (string) $visit->diagnosis;
        $this->visitFindings = (string) $visit->evaluation_findings;
        $this->visitPlan = (string) $visit->treatment_plan;
        $this->visitTreatment = (string) $visit->treatment;
        $this->visitNotes = (string) $visit->notes;
        $this->serviceIds = $visit->services()->pluck('services.id')->all();
    }

    public function completeVisit(ClinicalVisitWorkflow $workflow): void
    {
        abort_if($this->editingVisitId === null, 404);
        $visit = $this->visit($this->editingVisitId);
        Gate::authorize('update', $visit);
        abort_unless($visit->status === 'in_session', 403);

        $isEvaluation = in_array($visit->visit_type, ['evaluation', 'reassessment'], true);
        $validated = $this->validate([
            'visitDiagnosis' => [$isEvaluation ? 'required' : 'nullable', 'string', 'max:10000'],
            'visitFindings' => [$isEvaluation ? 'required' : 'nullable', 'string', 'max:10000'],
            'visitPlan' => [$isEvaluation ? 'required' : 'nullable', 'string', 'max:10000'],
            'visitTreatment' => [$isEvaluation ? 'nullable' : 'required', 'string', 'max:10000'],
            'visitNotes' => ['nullable', 'string', 'max:10000'],
            'serviceIds' => [$isEvaluation ? 'nullable' : 'required', 'array', 'max:30'],
            'serviceIds.*' => ['integer', 'distinct', 'exists:services,id'],
        ]);

        $workflow->complete($visit, [
            'diagnosis' => $validated['visitDiagnosis'] ?? null,
            'evaluation_findings' => $validated['visitFindings'] ?? null,
            'treatment_plan' => $validated['visitPlan'] ?? null,
            'treatment' => $validated['visitTreatment'] ?? null,
            'notes' => $validated['visitNotes'] ?? null,
        ], array_map('intval', $validated['serviceIds'] ?? []));

        $this->resetVisitForm();
        session()->flash('status', __('care.visit_completed'));
    }

    public function orderLabTest(): void
    {
        $patient = $this->patient();
        Gate::authorize('create', LabOrder::class);

        $validated = $this->validate([
            'labTestName' => ['required', 'string', 'max:180'],
            'labOrderNotes' => ['nullable', 'string', 'max:5000'],
            'labVisitId' => ['required', 'integer'],
        ]);

        $visit = $this->visit((int) $validated['labVisitId']);

        DB::transaction(function () use ($patient, $visit, $validated): void {
            $order = LabOrder::query()->create([
                'patient_id' => $patient->id,
                'patient_visit_id' => $visit?->id,
                'ordered_by' => auth()->id(),
                'test_name' => $validated['labTestName'],
                'order_notes' => $validated['labOrderNotes'] ?? null,
                'status' => 'pending',
                'ordered_at' => now(),
            ]);
            $this->log($order, 'lab.ordered', ['test_name', 'patient_visit_id']);
        });

        $this->labTestName = '';
        $this->labOrderNotes = '';
        $this->labVisitId = '';
        session()->flash('status', __('care.lab_ordered'));
    }

    public function receiveLabResult(int $orderId): void
    {
        $order = $this->labOrder($orderId);
        Gate::authorize('update', $order);
        abort_unless($order->status === 'pending', 403);

        $validated = $this->validate([
            'labResultNotes' => ['nullable', 'string', 'max:10000'],
            'labFile' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if (empty($validated['labResultNotes']) && $this->labFile === null) {
            $this->addError('labResultNotes', __('care.lab_result_required'));
            return;
        }

        $path = $this->labFile?->store('lab-results', 'local');
        if ($this->labFile !== null && ! is_string($path)) {
            throw new \RuntimeException('The laboratory result file could not be stored.');
        }
        $previousPath = $order->result_path;

        DB::transaction(function () use ($order, $validated, $path): void {
            $order->update([
                'result_notes' => $validated['labResultNotes'] ?? null,
                'result_path' => $path ?? $order->result_path,
                'status' => 'results_received',
                'results_received_at' => now(),
            ]);
            $this->log($order, 'lab.result_received', ['result_notes', 'result_path', 'status']);
        });
        if ($path !== null && $previousPath !== null) {
            Storage::disk('local')->delete($previousPath);
        }
        $this->reset(['labResultNotes', 'labFile']);
        session()->flash('status', __('care.lab_result_received'));
    }

    public function reviewLabResult(int $orderId): void
    {
        $order = $this->labOrder($orderId);
        Gate::authorize('update', $order);
        abort_unless($order->status === 'results_received', 403);

        DB::transaction(function () use ($order): void {
            $order->update([
                'status' => 'reviewed',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            $this->log($order, 'lab.result_reviewed', ['status', 'reviewed_by']);
        });
        session()->flash('status', __('care.lab_reviewed'));
    }

    public function addInsuranceCoverage(): void
    {
        $patient = $this->patient();
        Gate::authorize('create', PatientInsurance::class);

        $validated = $this->validate([
            'insuranceCompanyId' => [
                'required',
                'integer',
                Rule::exists('insurance_companies', 'id')->where('is_active', true)->whereNull('deleted_at'),
            ],
            'memberNumber' => ['required', 'string', 'max:100'],
            'policyNumber' => ['nullable', 'string', 'max:100'],
            'authorizationNumber' => ['nullable', 'string', 'max:100'],
            'authorizedVisits' => ['nullable', 'integer', 'min:1'],
            'insuranceNotes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($patient, $validated): void {
            $insurance = PatientInsurance::query()->create([
                'patient_id' => $patient->id,
                'insurance_company_id' => (int) $validated['insuranceCompanyId'],
                'branch_id' => $patient->branch_id,
                'member_number' => $validated['memberNumber'],
                'policy_number' => $validated['policyNumber'] ?? null,
                'authorization_number' => $validated['authorizationNumber'] ?? null,
                'authorized_visits' => $validated['authorizedVisits'] ?? null,
                'visits_used' => 0,
                'claim_status' => 'not_submitted',
                'notes' => $validated['insuranceNotes'] ?? null,
                'is_active' => true,
            ]);
            $this->log($insurance, 'insurance.added', ['insurance_company_id', 'member_number', 'authorization_number']);
        });
        $this->reset(['insuranceCompanyId', 'memberNumber', 'policyNumber', 'authorizationNumber', 'authorizedVisits', 'insuranceNotes']);
        session()->flash('status', __('care.insurance_added'));
    }

    public function render()
    {
        $patient = $this->patient();
        $branchId = $patient->branch_id;

        return view('livewire.patients.care', [
            'patient' => $patient,
            'visits' => PatientVisit::query()
                ->with(['doctor', 'patientPackage.servicePackage', 'services'])
                ->where('patient_id', $patient->id)
                ->where('branch_id', $branchId)
                ->orderByDesc('scheduled_at')
                ->limit(50)
                ->get(),
            'doctors' => User::query()->active()->where('position', 'doctor')
                ->where(function ($query) use ($branchId): void {
                    $query->whereNull('branch_id')->orWhere('branch_id', $branchId);
                })->orderBy('name_en')->get(),
            'availablePackages' => ServicePackage::query()->where('is_active', true)
                ->with(['service', 'services'])->orderBy('name_en')->get(),
            'activeAssignments' => $patient->packages()->with('servicePackage')
                ->where('status', 'active')
                ->whereDate('starts_at', '<=', today())
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()))
                ->latest('id')->get(),
            'insuranceCompanies' => InsuranceCompany::query()->where('is_active', true)->orderBy('name')->get(),
            'insurances' => Gate::allows('viewAny', PatientInsurance::class)
                ? $patient->insurances()->with('insuranceCompany')->latest('id')->get()
                : collect(),
            'labOrders' => Gate::allows('viewAny', LabOrder::class)
                ? LabOrder::query()->where('patient_id', $patient->id)->with(['orderedBy', 'visit'])->latest('ordered_at')->get()
                    ->map(fn (LabOrder $order) => $order->setAttribute('can_update', Gate::allows('update', $order)))
                : collect(),
            'canSchedule' => Gate::allows('create', PatientVisit::class),
            'canAssignPackage' => Gate::allows('create', PatientPackage::class),
            'canOrderLabs' => Gate::allows('create', LabOrder::class),
            'canViewLabs' => Gate::allows('viewAny', LabOrder::class),
            'canManageInsurance' => Gate::allows('create', PatientInsurance::class),
            'canViewInsurance' => Gate::allows('viewAny', PatientInsurance::class),
            'services' => Service::query()->where('is_active', true)->orderBy('name_en')->get(),
            'hasCompletedEvaluation' => $this->hasCompletedEvaluation($patient),
        ])->title(__('pages.patient_care'));
    }

    private function patient(): Patient
    {
        $query = Patient::query();
        $branchId = app(CurrentBranch::class)->id();
        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        $patient = $query->findOrFail($this->patientId);
        Gate::authorize('view', $patient);

        return $patient;
    }

    private function visit(int $visitId): PatientVisit
    {
        return PatientVisit::query()
            ->where('patient_id', $this->patientId)
            ->where('branch_id', $this->patient()->branch_id)
            ->findOrFail($visitId);
    }

    private function labOrder(int $orderId): LabOrder
    {
        return LabOrder::query()
            ->where('patient_id', $this->patientId)
            ->whereHas('patient', fn ($query) => $query->where('branch_id', $this->patient()->branch_id))
            ->findOrFail($orderId);
    }

    private function hasCompletedEvaluation(Patient $patient): bool
    {
        return $patient->visits()
            ->where('visit_type', 'evaluation')
            ->where('status', 'completed')
            ->exists();
    }

    private function resetVisitForm(): void
    {
        $this->reset([
            'editingVisitId', 'visitDiagnosis', 'visitFindings', 'visitPlan',
            'visitTreatment', 'visitNotes', 'serviceIds',
        ]);
    }

    private function log($subject, string $event, array $fields): void
    {
        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'branch_id' => $subject->branch_id ?? $this->patient()->branch_id,
            'event' => $event,
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
            'changed_fields' => $fields,
            'ip_address' => request()->ip(),
        ]);
    }
}
