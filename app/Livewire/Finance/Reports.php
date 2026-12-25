<?php

namespace App\Livewire\Finance;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\PatientInsurance;
use App\Models\Purchase;
use App\Services\CurrentBranch;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('app.layout')]
class Reports extends Component
{
    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Invoice::class);
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = today()->toDateString();
    }

    public function render()
    {
        $validator = Validator::make([
            'from' => $this->from,
            'to' => $this->to,
        ], [
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);
        $canSeePayments = Gate::allows('viewAny', InvoicePayment::class);
        $canSeePurchases = Gate::allows('viewAny', Purchase::class);
        $canSeeInsurance = Gate::allows('viewAny', PatientInsurance::class);

        if ($validator->fails()) {
            $this->resetValidation(['from', 'to']);
            foreach ($validator->errors()->messages() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }

            return view('livewire.finance.reports', [
                'invoiceRows' => collect(),
                'paymentRows' => collect(),
                'purchaseRows' => collect(),
                'totalInvoiced' => 0,
                'totalCollected' => 0,
                'totalExpenses' => 0,
                'insuranceLinkedBalance' => 0,
                'canSeePayments' => $canSeePayments,
                'canSeePurchases' => $canSeePurchases,
                'canSeeInsurance' => $canSeeInsurance,
                'rangeValid' => false,
            ])->title(__('pages.reports'));
        }

        $this->resetValidation(['from', 'to']);
        $validated = $validator->validated();

        $branchId = app(CurrentBranch::class)->id();
        $invoices = Invoice::query()->with('patient')->whereBetween('issued_at', [$validated['from'], $validated['to']]);
        $payments = InvoicePayment::query()->with('invoice.patient')->whereBetween('paid_at', [
            \Illuminate\Support\Carbon::parse($validated['from'])->startOfDay(),
            \Illuminate\Support\Carbon::parse($validated['to'])->endOfDay(),
        ]);
        $purchases = Purchase::query()->whereBetween('purchased_at', [$validated['from'], $validated['to']]);

        foreach ([$invoices, $payments, $purchases] as $query) {
            if ($branchId !== null) {
                $query->where('branch_id', $branchId);
            }
        }

        $totalInvoiced = (float) (clone $invoices)->sum('total');
        $totalCollected = $canSeePayments ? (float) (clone $payments)->sum('amount') : null;
        $totalExpenses = $canSeePurchases
            ? (float) (clone $purchases)->where('status', 'received')->sum('total')
            : null;
        $insuranceLinkedBalance = $canSeeInsurance
            ? (clone $invoices)->whereNotNull('patient_insurance_id')->get(['total', 'paid_amount'])
                ->sum(fn ($invoice) => max(0, (float) $invoice->total - (float) $invoice->paid_amount))
            : null;
        $invoiceRows = (clone $invoices)->orderByDesc('issued_at')->limit(100)->get();
        $paymentRows = $canSeePayments ? (clone $payments)->orderByDesc('paid_at')->limit(100)->get() : collect();
        $purchaseRows = $canSeePurchases ? (clone $purchases)->orderByDesc('purchased_at')->limit(100)->get() : collect();

        return view('livewire.finance.reports', [
            'invoiceRows' => $invoiceRows,
            'paymentRows' => $paymentRows,
            'purchaseRows' => $purchaseRows,
            'totalInvoiced' => $totalInvoiced,
            'totalCollected' => $totalCollected,
            'totalExpenses' => $totalExpenses,
            'insuranceLinkedBalance' => $insuranceLinkedBalance,
            'canSeePayments' => $canSeePayments,
            'canSeePurchases' => $canSeePurchases,
            'canSeeInsurance' => $canSeeInsurance,
            'rangeValid' => true,
        ])->title(__('pages.reports'));
    }
}
