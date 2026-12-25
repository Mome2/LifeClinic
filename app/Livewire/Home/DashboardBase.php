<?php

namespace App\Livewire\Home;

use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\PatientVisit;
use App\Models\PublicAppointmentRequest;
use App\Models\PublicContactMessage;
use App\Models\Purchase;
use App\Models\User;
use App\Services\CurrentBranch;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;

abstract class DashboardBase extends Component
{
    /** Key of home.heading.* */
    protected string $heading = '';

    #[Url]
    public string $range = '7';

    private ?array $metrics = null;

    /** @return list<array{label: string, value: string, icon: string}> */
    abstract protected function stats(): array;

    protected function stat(string $key, string $icon): array
    {
        $metrics = $this->metrics();

        return [
            'label' => __("home.stat.{$key}"),
            'value' => $metrics[$key] ?? '—',
            'icon' => $icon,
        ];
    }

    public function render()
    {
        if (! in_array($this->range, ['7', '30'], true)) {
            $this->range = '7';
        }

        return view('livewire.home.dashboard', [
            'heading' => __("home.heading.{$this->heading}"),
            'stats' => $this->stats(),
            'range' => (int) $this->range,
            'charts' => $this->charts(),
        ]);
    }

    private function metrics(): array
    {
        if ($this->metrics !== null) {
            return $this->metrics;
        }

        $branchId = app(CurrentBranch::class)->id();
        $today = today();
        $monthStart = $today->copy()->startOfMonth();
        $user = auth()->user();

        $canSeeVisits = Gate::allows('viewAny', PatientVisit::class);
        $canSeePatients = Gate::allows('viewAny', Patient::class);
        $canSeeInvoices = Gate::allows('viewAny', Invoice::class);
        $canSeeInsurance = Gate::allows('viewAny', PatientInsurance::class);
        $canSeePayments = Gate::allows('viewAny', InvoicePayment::class);
        $canSeeRequests = Gate::allows('viewAny', PublicAppointmentRequest::class);
        $canSeeMessages = Gate::allows('viewAny', PublicContactMessage::class);
        $canSeeUsers = Gate::allows('viewAny', User::class);
        $canSeePurchases = Gate::allows('viewAny', Purchase::class);
        $canSeeAttendance = Gate::allows('viewAny', AttendanceRecord::class);
        $canSeeInventory = Gate::allows('viewAny', InventoryItem::class);

        $visitsToday = $canSeeVisits
            ? $this->scope(PatientVisit::query(), $branchId)->whereDate('scheduled_at', $today)->get()
            : collect();
        $paymentsToday = $canSeePayments
            ? $this->scope(InvoicePayment::query(), $branchId)->whereDate('paid_at', $today)->sum('amount')
            : 0;
        $attendanceToday = $canSeeAttendance
            ? $this->scope(AttendanceRecord::query(), $branchId)->whereDate('work_date', $today)->whereNotNull('check_in_at')->count()
            : 0;
        $invoiceBalance = $canSeeInvoices
            ? max(0, (float) $this->scope(Invoice::query(), $branchId)
                ->whereIn('status', ['unpaid', 'partial'])->sum('total')
                - (float) $this->scope(Invoice::query(), $branchId)
                    ->whereIn('status', ['unpaid', 'partial'])->sum('paid_amount'))
            : null;
        $insuranceLinkedBalance = $canSeeInvoices && $canSeeInsurance
            ? max(0, (float) $this->scope(Invoice::query(), $branchId)
                ->whereNotNull('patient_insurance_id')->whereIn('status', ['unpaid', 'partial'])->sum('total')
                - (float) $this->scope(Invoice::query(), $branchId)
                    ->whereNotNull('patient_insurance_id')->whereIn('status', ['unpaid', 'partial'])->sum('paid_amount'))
            : null;
        $monthAttendance = $canSeeAttendance ? $this->scope(AttendanceRecord::query(), $branchId)
            ->whereBetween('work_date', [$monthStart, $today])
            ->whereNotNull('check_in_at')->whereNotNull('check_out_at')->get(['check_in_at', 'check_out_at']) : collect();
        $hours = $monthAttendance->sum(fn (AttendanceRecord $record) =>
            max(0, $record->check_in_at->diffInMinutes($record->check_out_at)) / 60
        );

        $nextPatient = $canSeeVisits ? $this->scope(PatientVisit::query()->with('patient'), $branchId)
            ->where('doctor_id', $user->id)
            ->where('scheduled_at', '>=', now())
            ->whereIn('status', ['scheduled', 'checked_in', 'waiting'])
            ->orderBy('scheduled_at')
            ->first()?->patient?->localized_name : null;

        return $this->metrics = [
            'patients_total' => $canSeePatients ? $this->scope(Patient::query(), $branchId)->where('is_active', true)->count() : '—',
            'employees_active' => $canSeeUsers ? $this->scope(User::query(), $branchId)->where('is_active', true)->count() : '—',
            'requests_pending' => $canSeeRequests ? $this->scope(PublicAppointmentRequest::query(), $branchId)->where('status', 'pending')->count() : '—',
            'revenue_month' => $canSeePayments ? $this->money($this->scope(InvoicePayment::query(), $branchId)
                ->whereBetween('paid_at', [$monthStart->copy()->startOfDay(), $today->copy()->endOfDay()])->sum('amount')) : '—',
            'visits_today' => $visitsToday->count(),
            'evaluations_today' => $canSeeVisits ? $visitsToday->where('visit_type', 'evaluation')->count() : '—',
            'my_patients' => $canSeeVisits ? $this->scope(PatientVisit::query(), $branchId)
                ->where('doctor_id', $user->id)->distinct()->count('patient_id') : '—',
            'next_patient' => $nextPatient ?: '—',
            'pending_notes' => $visitsToday->where('status', 'in_session')->count(),
            'new_requests' => $canSeeRequests ? $this->scope(PublicAppointmentRequest::query(), $branchId)->where('status', 'pending')->count() : '—',
            'appointments_today' => $visitsToday->whereIn('status', ['scheduled', 'checked_in', 'waiting'])->count(),
            'unread_messages' => $canSeeMessages ? PublicContactMessage::query()->count() : '—',
            'patients_waiting' => $visitsToday->whereIn('status', ['checked_in', 'waiting'])->count(),
            'unpaid_invoices' => $canSeeInvoices ? $this->scope(Invoice::query(), $branchId)->whereIn('status', ['unpaid', 'partial'])->count() : '—',
            'outstanding_balance' => $invoiceBalance === null ? '—' : $this->money($invoiceBalance),
            'insurance_linked_balance' => $insuranceLinkedBalance === null ? '—' : $this->money($insuranceLinkedBalance),
            'collected_today' => $canSeePayments ? $this->money($paymentsToday) : '—',
            'expenses_month' => $canSeePurchases ? $this->money($this->scope(Purchase::query(), $branchId)
                ->where('status', '!=', 'cancelled')
                ->whereBetween('purchased_at', [$monthStart, $today])->sum('total')) : '—',
            'pending_purchases' => $canSeePurchases ? $this->scope(Purchase::query(), $branchId)->where('status', 'pending')->count() : '—',
            'attendance_today' => $attendanceToday,
            'hours_month' => number_format($hours, 1) . ' h',
            'low_stock' => $canSeeInventory ? $this->scope(InventoryItem::query(), $branchId)
                ->where('is_active', true)->whereColumn('quantity', '<=', 'min_quantity')->count() : '—',
            'completed_sessions' => $visitsToday->where('status', 'completed')->count(),
        ];
    }

    private function charts(): array
    {
        $days = (int) $this->range;
        $from = today()->subDays($days - 1);
        $to = today();
        $branchId = app(CurrentBranch::class)->id();

        $visits = Gate::allows('viewAny', PatientVisit::class) ? $this->scope(PatientVisit::query(), $branchId)
            ->whereBetween('scheduled_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->get(['scheduled_at', 'status'])
            ->groupBy(fn (PatientVisit $visit) => $visit->scheduled_at?->toDateString())
            ->map->count() : collect();
        $visitStatuses = Gate::allows('viewAny', PatientVisit::class) ? $this->scope(PatientVisit::query(), $branchId)
            ->whereBetween('scheduled_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn (PatientVisit $visit) => [$visit->status => (int) $visit->total])
            : collect();

        $payments = Gate::allows('viewAny', InvoicePayment::class) ? $this->scope(InvoicePayment::query(), $branchId)
            ->whereBetween('paid_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->get(['paid_at', 'amount'])
            ->groupBy(fn (InvoicePayment $payment) => $payment->paid_at?->toDateString())
            ->map(fn ($rows) => (float) $rows->sum('amount')) : collect();

        $dates = collect(range(0, $days - 1))->map(fn (int $offset) => $from->copy()->addDays($offset));
        $daily = $dates->map(fn (Carbon $date) => [
            'label' => $date->format($days === 7 ? 'D j' : 'j/n'),
            'visits' => (int) ($visits[$date->toDateString()] ?? 0),
            'payments' => (float) ($payments[$date->toDateString()] ?? 0),
        ]);

        $origins = Gate::allows('viewAny', Patient::class) ? $this->scope(Patient::query(), $branchId)
            ->selectRaw('origin_type, COUNT(*) as total')
            ->groupBy('origin_type')
            ->get()
            ->map(fn (Patient $patient) => [
                'label' => __("care.origin.{$patient->origin_type}"),
                'total' => (int) $patient->total,
            ]) : collect();

        $maxVisits = max(1, (int) $daily->max('visits'));
        $maxPayments = max(1, (float) $daily->max('payments'));
        $maxOrigins = max(1, (int) $origins->max('total'));

        return [
            'daily' => $daily->map(fn (array $row) => $row + [
                'visit_percent' => (int) round($row['visits'] / $maxVisits * 100),
                'payment_percent' => (int) round($row['payments'] / $maxPayments * 100),
            ]),
            'visit_statuses' => $visitStatuses,
            'origins' => $origins->map(fn (array $row) => $row + [
                'percent' => (int) round($row['total'] / $maxOrigins * 100),
            ]),
        ];
    }

    private function scope(Builder $query, ?int $branchId): Builder
    {
        if ($branchId !== null && Schema::hasColumn($query->getModel()->getTable(), 'branch_id')) {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    private function money(float|int|string $amount): string
    {
        return number_format((float) $amount, 2) . ' EGP';
    }
}
