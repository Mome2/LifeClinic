<section class="space-y-6">
    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <header class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm font-semibold text-teal-700">{{ __('pages.patient_care') }}</p>
            <h1 class="mt-1 text-2xl font-bold text-[#102741]">{{ $patient->localized_name }}</h1>
            <p class="mt-1 text-sm text-slate-600" dir="ltr">{{ $patient->full_phone }}</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ __('care.patient_origin') }}: {{ __("care.origin.{$patient->origin_type}") }}
                @if ($patient->referring_doctor_name)
                    · {{ $patient->referring_doctor_name }}
                @endif
            </p>
            @if ($patient->referral_details)
                <p class="mt-1 text-sm text-slate-500">{{ $patient->referral_details }}</p>
            @endif
        </div>
        <a href="{{ route('app.patients.index', ['locale' => app()->getLocale()]) }}" wire:navigate
            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            {{ __('care.back_to_patients') }}
        </a>
    </header>

    <div class="grid gap-6 xl:grid-cols-2">
        @if ($canSchedule)
            <form wire:submit="scheduleVisit" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-[#102741]">{{ __('care.schedule_visit') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('care.evaluation_gate_hint') }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">
                        {{ __('care.visit_type') }}
                        <select wire:model="visitType" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5">
                            <option value="evaluation">{{ __('care.type.evaluation') }}</option>
                            <option value="reassessment">{{ __('care.type.reassessment') }}</option>
                            <option value="treatment">{{ __('care.type.treatment') }}</option>
                        </select>
                        @error('visitType') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        {{ __('care.doctor') }}
                        <select wire:model="doctorId" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5">
                            <option value="">—</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->localized_name }}</option>
                            @endforeach
                        </select>
                        @error('doctorId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        {{ __('care.scheduled_at') }}
                        <input type="datetime-local" wire:model="scheduledAt" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5">
                        @error('scheduledAt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>

                    @if ($visitType === 'treatment')
                        <label class="text-sm font-semibold text-slate-700">
                            {{ __('care.package') }}
                            <select wire:model="packageEnrollmentId" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5">
                                <option value="">—</option>
                                @foreach ($activeAssignments as $assignment)
                                    @if ($assignment->sessionsRemaining() > 0)
                                        <option value="{{ $assignment->id }}">
                                            {{ $assignment->servicePackage?->name_en }} ({{ $assignment->sessionsRemaining() }} {{ __('care.sessions_left') }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('packageEnrollmentId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                    @endif

                    <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                        {{ __('crud.field.notes') }}
                        <textarea wire:model="appointmentNotes" rows="2" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5"></textarea>
                        @error('appointmentNotes') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                </div>

                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
                    {{ __('care.schedule_visit') }}
                </button>
            </form>
        @endif

        @if ($canAssignPackage && $hasCompletedEvaluation)
            <form wire:submit="assignPackage" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-[#102741]">{{ __('care.assign_package') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('care.package_assignment_hint') }}</p>
                </div>
                <label class="block text-sm font-semibold text-slate-700">
                    {{ __('care.package') }}
                    <select wire:model="packageId" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5">
                        <option value="">—</option>
                        @foreach ($availablePackages as $package)
                            <option value="{{ $package->id }}">
                                {{ app()->isLocale('ar') ? $package->name_ar : $package->name_en }}
                                — {{ $package->quantity }} {{ __('care.sessions') }} — {{ number_format((float) $package->price, 2) }} EGP
                            </option>
                        @endforeach
                    </select>
                    @error('packageId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    {{ __('care.assign_package') }}
                </button>
            </form>
        @endif
    </div>

    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#102741]">{{ __('care.visit_history') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('care.visit_history_hint') }}</p>
            </div>
        </div>

        @forelse ($visits as $visit)
            <article wire:key="care-visit-{{ $visit->id }}" class="rounded-xl border border-slate-200 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-[#102741]">
                            {{ __("care.type.{$visit->visit_type}") }}
                            <span class="ms-2 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                {{ __("care.status.{$visit->status}") }}
                            </span>
                        </h3>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $visit->scheduled_at?->format('Y-m-d H:i') ?? $visit->visit_date?->format('Y-m-d') }}
                            · {{ $visit->doctor?->localized_name }}
                            @if ($visit->patientPackage)
                                · {{ $visit->patientPackage->servicePackage?->name_en }}
                                ({{ $visit->patientPackage->sessionsRemaining() }} {{ __('care.sessions_left') }})
                            @endif
                        </p>
                    </div>
                    @if ($visit->status === 'in_session' && auth()->user()->can('update', $visit))
                        <button type="button" wire:click="openVisitNotes({{ $visit->id }})"
                            class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                            {{ __('care.complete_visit') }}
                        </button>
                    @endif
                </div>

                @if ($visit->diagnosis || $visit->evaluation_findings || $visit->treatment_plan || $visit->treatment || $visit->notes)
                    <dl class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2">
                        @foreach ([
                            __('care.diagnosis') => $visit->diagnosis,
                            __('care.evaluation_findings') => $visit->evaluation_findings,
                            __('care.treatment_plan') => $visit->treatment_plan,
                            __('care.treatment_notes') => $visit->treatment,
                            __('crud.field.notes') => $visit->notes,
                        ] as $label => $value)
                            @if ($value)
                                <div>
                                    <dt class="text-xs font-bold uppercase text-slate-500">{{ $label }}</dt>
                                    <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                @endif

                @if ($editingVisitId === $visit->id)
                    <form wire:submit="completeVisit" class="mt-5 space-y-4 border-t border-slate-100 pt-4">
                        @if (in_array($visit->visit_type, ['evaluation', 'reassessment'], true))
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('care.diagnosis') }}
                                    <textarea wire:model="visitDiagnosis" rows="3" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                                    @error('visitDiagnosis') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                </label>
                                <label class="text-sm font-semibold text-slate-700">
                                    {{ __('care.evaluation_findings') }}
                                    <textarea wire:model="visitFindings" rows="3" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                                    @error('visitFindings') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                </label>
                                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                                    {{ __('care.treatment_plan') }}
                                    <textarea wire:model="visitPlan" rows="3" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                                    @error('visitPlan') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                </label>
                            </div>
                        @else
                            <label class="block text-sm font-semibold text-slate-700">
                                {{ __('care.treatment_notes') }}
                                <textarea wire:model="visitTreatment" rows="3" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                                @error('visitTreatment') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </label>
                            <label class="block text-sm font-semibold text-slate-700">
                                {{ __('care.services_performed') }}
                                <select wire:model="serviceIds" multiple class="mt-1 block min-h-28 w-full rounded-xl border border-slate-300 px-3 py-2">
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}">{{ app()->isLocale('ar') ? $service->name_ar : $service->name_en }}</option>
                                    @endforeach
                                </select>
                                @error('serviceIds') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </label>
                        @endif
                        <label class="block text-sm font-semibold text-slate-700">
                            {{ __('crud.field.notes') }}
                            <textarea wire:model="visitNotes" rows="2" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                        </label>
                        <div class="flex justify-end gap-2">
                            <button type="button" wire:click="$set('editingVisitId', null)"
                                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">{{ __('crud.close') }}</button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">{{ __('care.complete_visit') }}</button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <p class="rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">{{ __('care.no_visits') }}</p>
        @endforelse
    </section>

    @if ($canViewInsurance || $canManageInsurance)
        <section class="grid gap-6 xl:grid-cols-2">
            @if ($canViewInsurance)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#102741]">{{ __('care.insurance_coverage') }}</h2>
                    @forelse ($insurances as $insurance)
                        <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm">
                            <p class="font-semibold">{{ $insurance->insuranceCompany?->name }} · {{ $insurance->member_number }}</p>
                            <p class="mt-1 text-slate-600">{{ __('care.authorization') }}: {{ $insurance->authorization_number ?: '—' }}</p>
                            <p class="text-slate-600">
                                {{ __('care.visits_used') }}: {{ $insurance->visits_used }}
                                / {{ $insurance->authorized_visits ?? '∞' }}
                                · {{ __("crud.option.{$insurance->claim_status}") }}
                            </p>
                        </div>
                    @empty
                        <p class="mt-3 text-sm text-slate-500">{{ __('care.no_insurance') }}</p>
                    @endforelse
                </div>
            @endif

            @if ($canManageInsurance)
                <form wire:submit="addInsuranceCoverage" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#102741]">{{ __('care.add_insurance') }}</h2>
                    <label class="block text-sm font-semibold text-slate-700">
                        {{ __('care.insurance_company') }}
                        <select wire:model="insuranceCompanyId" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                            <option value="">—</option>
                            @foreach ($insuranceCompanies as $company)
                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                        @error('insuranceCompanyId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">{{ __('care.member_number') }}
                            <input wire:model="memberNumber" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                            @error('memberNumber') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="text-sm font-semibold text-slate-700">{{ __('care.policy_number') }}
                            <input wire:model="policyNumber" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">{{ __('care.authorization') }}
                            <input wire:model="authorizationNumber" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">{{ __('care.authorized_visits') }}
                            <input type="number" min="1" wire:model="authorizedVisits" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                        </label>
                    </div>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">{{ __('care.save_insurance') }}</button>
                </form>
            @endif
        </section>
    @endif

    @if ($canOrderLabs || $canViewLabs)
        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="text-lg font-bold text-[#102741]">{{ __('care.lab_orders') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('care.lab_hint') }}</p>
            </div>

            @if ($canOrderLabs)
                <form wire:submit="orderLabTest" class="grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">{{ __('care.lab_test_name') }}
                        <input wire:model="labTestName" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                        @error('labTestName') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="text-sm font-semibold text-slate-700">{{ __('care.related_visit') }}
                        <select wire:model="labVisitId" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
                            <option value="">—</option>
                            @foreach ($visits as $visit)
                                <option value="{{ $visit->id }}">{{ __("care.type.{$visit->visit_type}") }} · {{ $visit->scheduled_at?->format('Y-m-d H:i') }}</option>
                            @endforeach
                        </select>
                        @error('labVisitId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="text-sm font-semibold text-slate-700 sm:col-span-2">{{ __('care.lab_order_notes') }}
                        <textarea wire:model="labOrderNotes" rows="2" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                    </label>
                    <div><button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">{{ __('care.order_lab') }}</button></div>
                </form>
            @endif

            <div class="space-y-3">
                @forelse ($labOrders as $order)
                    <article wire:key="lab-{{ $order->id }}" class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-[#102741]">{{ $order->test_name }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $order->ordered_at?->format('Y-m-d H:i') }} · {{ __("care.lab_status.{$order->status}") }}
                                </p>
                            </div>
                            @if ($order->result_path)
                                <a href="{{ route('app.lab-results.download', ['locale' => app()->getLocale(), 'labOrder' => $order->id]) }}"
                                    class="text-sm font-semibold text-teal-700 hover:underline">{{ __('care.download_result') }}</a>
                            @endif
                        </div>
                        @if ($order->order_notes)
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $order->order_notes }}</p>
                        @endif
                        @if ($order->result_notes)
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $order->result_notes }}</p>
                        @endif

                        @if ($order->can_update && $order->status === 'pending')
                            <form wire:submit="receiveLabResult({{ $order->id }})" class="mt-4 grid gap-3 sm:grid-cols-2">
                                <label class="text-sm font-semibold text-slate-700">{{ __('care.result_notes') }}
                                    <textarea wire:model="labResultNotes" rows="2" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2"></textarea>
                                    @error('labResultNotes') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                </label>
                                <label class="text-sm font-semibold text-slate-700">{{ __('care.result_file') }}
                                    <input type="file" wire:model="labFile" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                                    @error('labFile') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                    <button type="submit" class="mt-3 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white">{{ __('care.receive_result') }}</button>
                                </label>
                            </form>
                        @elseif ($order->can_update && $order->status === 'results_received')
                            <button type="button" wire:click="reviewLabResult({{ $order->id }})"
                                class="mt-3 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">{{ __('care.mark_reviewed') }}</button>
                        @endif
                    </article>
                @empty
                    <p class="py-5 text-center text-sm text-slate-500">{{ __('care.no_lab_orders') }}</p>
                @endforelse
            </div>
        </section>
    @endif
</section>
