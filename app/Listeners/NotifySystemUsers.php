<?php

namespace App\Listeners;

use App\Events\SystemRecordChanged;
use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\Clinic;
use App\Models\ClinicSocialLink;
use App\Models\GalleryItem;
use App\Models\InsuranceCompany;
use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\LabOrder;
use App\Models\MenuItem;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\PatientPackage;
use App\Models\PatientVisit;
use App\Models\PayrollRecord;
use App\Models\PrebuiltCondition;
use App\Models\PublicAppointmentRequest;
use App\Models\PublicContactMessage;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\Specialization;
use App\Models\User;
use App\Models\UserPreference;
use App\Notifications\SystemActivityNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class NotifySystemUsers
{
    /**
     * Maps each application resource to its RBAC resource and destination page.
     *
     * @var array<class-string, array{resource: string, route: string}>
     */
    public const RESOURCES = [
        User::class => ['resource' => 'users', 'route' => 'app.users.index'],
        UserPreference::class => ['resource' => 'user-preferences', 'route' => 'app.my.profile'],
        Specialization::class => ['resource' => 'specializations', 'route' => 'app.specializations.index'],
        Branch::class => ['resource' => 'branches', 'route' => 'app.branches.index'],
        PublicAppointmentRequest::class => ['resource' => 'appointment-requests', 'route' => 'app.appointment-requests.index'],
        PublicContactMessage::class => ['resource' => 'contact-messages', 'route' => 'app.contact-messages.index'],
        Patient::class => ['resource' => 'patients', 'route' => 'app.patients.index'],
        PrebuiltCondition::class => ['resource' => 'prebuilt-conditions', 'route' => 'app.prebuilt-conditions.index'],
        ServiceCategory::class => ['resource' => 'service-categories', 'route' => 'app.service-categories.index'],
        Service::class => ['resource' => 'services', 'route' => 'app.services.index'],
        ServicePackage::class => ['resource' => 'service-packages', 'route' => 'app.service-packages.index'],
        Clinic::class => ['resource' => 'clinic', 'route' => 'app.clinic.index'],
        ClinicSocialLink::class => ['resource' => 'clinic', 'route' => 'app.clinic.index'],
        MenuItem::class => ['resource' => 'menu-items', 'route' => 'app.menu-items.index'],
        Role::class => ['resource' => 'roles', 'route' => 'app.roles.index'],
        AttendanceRecord::class => ['resource' => 'attendance-records', 'route' => 'app.attendance-records.index'],
        PayrollRecord::class => ['resource' => 'payroll', 'route' => 'app.payroll.index'],
        Invoice::class => ['resource' => 'invoices', 'route' => 'app.invoices.index'],
        Purchase::class => ['resource' => 'purchases', 'route' => 'app.purchases.index'],
        InventoryItem::class => ['resource' => 'consumables', 'route' => 'app.consumables.index'],
        GalleryItem::class => ['resource' => 'gallery', 'route' => 'app.gallery.index'],
        PatientVisit::class => ['resource' => 'clinical-visits', 'route' => 'app.clinical-queue.index'],
        LabOrder::class => ['resource' => 'lab-orders', 'route' => 'app.lab-orders.index'],
        InsuranceCompany::class => ['resource' => 'insurance-companies', 'route' => 'app.insurance-companies.index'],
        PatientInsurance::class => ['resource' => 'patient-insurances', 'route' => 'app.patient-insurances.index'],
        InvoicePayment::class => ['resource' => 'invoice-payments', 'route' => 'app.invoice-payments.index'],
        PatientPackage::class => ['resource' => 'patient-packages', 'route' => 'app.patient-packages.index'],
        PurchaseItem::class => ['resource' => 'purchase-items', 'route' => 'app.purchase-items.index'],
    ];

    public function handle(SystemRecordChanged $event): void
    {
        $record = $event->record;
        $resource = self::RESOURCES[$record::class] ?? null;

        if ($resource === null) {
            return;
        }

        $recipientIds = $this->recipients($resource['resource'], $record->getAttribute('branch_id'));

        if ($record instanceof PatientVisit && $event->action === 'created' && $record->status === 'scheduled') {
            $recipientIds->push((int) $record->doctor_id);
        }

        $kind = $record instanceof PatientVisit && $event->action === 'created' && $record->status === 'scheduled'
            ? 'visit_scheduled'
            : $event->action;

        $data = [
            'kind' => $kind,
            'resource_key' => 'app.notifications.resources.' . str_replace('-', '_', $resource['resource']),
            'url' => route(
                \Illuminate\Support\Facades\Route::has($resource['route']) ? $resource['route'] : 'app',
                ['locale' => app()->getLocale()],
                false,
            ),
        ];

        User::query()
            ->where('is_active', true)
            ->whereIn('id', $recipientIds->filter()->unique())
            ->get()
            ->each(fn(User $user) => $user->notify(new SystemActivityNotification($data)));
    }

    /**
     * @return \Illuminate\Support\Collection<int, int>
     */
    private function recipients(string $resource, mixed $branchId): \Illuminate\Support\Collection
    {
        $userRoles = DB::table('user_roles as ur')
            ->join('roles as r', 'r.id', '=', 'ur.role_id')
            ->whereColumn('ur.user_id', 'users.id')
            ->where('r.slug', 'super-admin')
            ->whereNull('r.deleted_at')
            ->selectRaw('1');

        $resourceReaders = DB::table('user_roles as ur')
            ->join('roles as r', 'r.id', '=', 'ur.role_id')
            ->join('role_permissions as rp', 'rp.role_id', '=', 'r.id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->join('resources as res', 'res.id', '=', 'p.resource_id')
            ->join('actions as a', 'a.id', '=', 'p.action_id')
            ->whereColumn('ur.user_id', 'users.id')
            ->where('res.slug', $resource)
            ->where('a.name', 'read')
            ->whereNull('r.deleted_at')
            ->whereNull('rp.deleted_at')
            ->whereNull('p.deleted_at')
            ->selectRaw('1');

        return User::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($userRoles, $resourceReaders, $branchId): void {
                $query->whereExists($userRoles)
                    ->orWhere(function (Builder $query) use ($resourceReaders, $branchId): void {
                        $query->whereExists($resourceReaders);
                        if ($branchId !== null) {
                            $query->where(function (Builder $query) use ($branchId): void {
                                $query->whereNull('branch_id')->orWhere('branch_id', $branchId);
                            });
                        }
                    });
            })
            ->pluck('id');
    }
}
