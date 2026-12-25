<section class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#102741]">{{ __('pages.reports') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('finance.report_description') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <label class="text-sm font-semibold text-slate-600">{{ __('finance.from') }}
                <input type="date" wire:model.live="from" class="mt-1 block rounded-lg border border-slate-300 px-3 py-2">
            </label>
            <label class="text-sm font-semibold text-slate-600">{{ __('finance.to') }}
                <input type="date" wire:model.live="to" class="mt-1 block rounded-lg border border-slate-300 px-3 py-2">
            </label>
        </div>
    </header>

    @error('from') <p role="alert" class="rounded-lg bg-red-50 px-4 py-2 text-sm text-red-700">{{ $message }}</p> @enderror
    @error('to') <p role="alert" class="rounded-lg bg-red-50 px-4 py-2 text-sm text-red-700">{{ $message }}</p> @enderror

    @if ($rangeValid)
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card :label="__('finance.total_invoiced')" :value="number_format($totalInvoiced, 2) . ' EGP'" icon="fa-solid fa-file-invoice" />
        @if ($canSeePayments)
            <x-ui.stat-card :label="__('finance.total_collected')" :value="number_format($totalCollected, 2) . ' EGP'" icon="fa-solid fa-sack-dollar" />
        @endif
        @if ($canSeePurchases)
            <x-ui.stat-card :label="__('finance.received_expenses')" :value="number_format($totalExpenses, 2) . ' EGP'" icon="fa-solid fa-cart-shopping" />
        @endif
        @if ($canSeeInsurance)
            <x-ui.stat-card :label="__('finance.insurance_linked_balance')" :value="number_format($insuranceLinkedBalance, 2) . ' EGP'" icon="fa-solid fa-shield-heart" />
        @endif
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="border-b border-slate-200 px-5 py-4 font-bold text-[#102741]">{{ __('finance.invoices') }}</h2>
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.invoice_number') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.patient_id') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.issued_at') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('crud.field.total') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('finance.balance_due') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($invoiceRows as $invoice)
                    <tr>
                        <td class="px-4 py-3">{{ $invoice->invoice_number }}</td>
                        <td class="px-4 py-3">{{ $invoice->patient?->localized_name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $invoice->issued_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-end">{{ number_format((float) $invoice->total, 2) }}</td>
                        <td class="px-4 py-3 text-end">{{ number_format(max(0, (float) $invoice->total - (float) $invoice->paid_amount), 2) }}</td>
                        <td class="px-4 py-3">{{ __("crud.option.{$invoice->status}") }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">{{ __('crud.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($canSeePayments)
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-200 px-5 py-4 font-bold text-[#102741]">{{ __('finance.payments') }}</h2>
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.invoice_number') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.patient_id') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.paid_at') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.method') }}</th>
                        <th class="px-4 py-3 text-end">{{ __('crud.field.amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($paymentRows as $payment)
                        <tr>
                            <td class="px-4 py-3">{{ $payment->invoice?->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $payment->invoice?->patient?->localized_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $payment->paid_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">{{ __("crud.option.{$payment->method}") }}</td>
                            <td class="px-4 py-3 text-end">{{ number_format((float) $payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">{{ __('crud.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if ($canSeePurchases)
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-200 px-5 py-4 font-bold text-[#102741]">{{ __('finance.purchases') }}</h2>
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.supplier') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.purchased_at') }}</th>
                        <th class="px-4 py-3 text-end">{{ __('crud.field.total') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('crud.field.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($purchaseRows as $purchase)
                        <tr>
                            <td class="px-4 py-3">{{ $purchase->supplier }}</td>
                            <td class="px-4 py-3">{{ $purchase->purchased_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-end">{{ number_format((float) $purchase->total, 2) }}</td>
                            <td class="px-4 py-3">{{ __("crud.option.{$purchase->status}") }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">{{ __('crud.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
    @else
        <p role="alert" class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
            {{ __('finance.invalid_date_range') }}
        </p>
    @endif
</section>
