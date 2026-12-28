<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Branch;
use App\Models\Clinic;
use App\Models\GalleryItem;
use App\Models\AttendanceRecord;
use App\Models\InsuranceCompany;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\InventoryItem;
use App\Models\LabOrder;
use App\Models\MenuItem;
use App\Models\Patient;
use App\Models\PatientInsurance;
use App\Models\PatientPackage;
use App\Models\PatientVisit;
use App\Models\Permission;
use App\Models\PayrollRecord;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PrebuiltCondition;
use App\Models\PublicAppointmentRequest;
use App\Models\PublicContactMessage;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\Specialization;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RbacSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $now = now();

        $actions = [
            ['name' => 'read',         'slug' => 'view',         'description' => 'View content of a resource'],
            ['name' => 'create',       'slug' => 'store',        'description' => 'Create a new resource'],
            ['name' => 'update',       'slug' => 'edit',         'description' => 'Update an existing resource'],
            ['name' => 'delete',       'slug' => 'delete',       'description' => 'Soft-delete a resource'],
            ['name' => 'restore',      'slug' => 'restore',      'description' => 'Restore a soft-deleted resource'],
            ['name' => 'force_delete', 'slug' => 'force-delete', 'description' => 'Permanently erase a resource'],
        ];

        $resources = [
            ['name' => 'Users',                'slug' => 'users',                'model' => User::class,                   'description' => 'Manage application user accounts and access',                                                 'sort_order' => 10],
            ['name' => 'User Preferences',     'slug' => 'user-preferences',     'model' => UserPreference::class,         'description' => 'Profile photo, WhatsApp contact, bilingual bio, locale, and doctor sort order',                'sort_order' => 20],
            ['name' => 'Specializations',      'slug' => 'specializations',      'model' => Specialization::class,         'description' => 'Manage medical specializations (Arabic/English names, descriptions, status, and sort order)',  'sort_order' => 30],
            ['name' => 'Branches',             'slug' => 'branches',             'model' => Branch::class,                 'description' => 'Manage clinic branches, bilingual addresses, working hours, phones, WhatsApp, and map links',   'sort_order' => 40],
            ['name' => 'Appointment Requests', 'slug' => 'appointment-requests', 'model' => PublicAppointmentRequest::class, 'description' => 'Review, update status, and manage incoming public appointment requests',                       'sort_order' => 50],
            ['name' => 'Contact Messages',     'slug' => 'contact-messages',     'model' => PublicContactMessage::class,     'description' => 'Read and manage messages submitted through the public contact form',                            'sort_order' => 60],
            ['name' => 'Patients',             'slug' => 'patients',             'model' => Patient::class,                'description' => 'Manage patient profiles, medical history, branch assignment, and status',                      'sort_order' => 70],
            ['name' => 'Prebuilt Conditions',  'slug' => 'prebuilt-conditions',  'model' => PrebuiltCondition::class,      'description' => 'Manage selectable prebuilt medical conditions for patient records',                           'sort_order' => 80],
            ['name' => 'Service Categories',   'slug' => 'service-categories',   'model' => ServiceCategory::class,        'description' => 'Manage categories for organizing clinic services',                                            'sort_order' => 90],
            ['name' => 'Services',             'slug' => 'services',             'model' => Service::class,                'description' => 'Manage bilingual clinic services, categories, availability, and sort order',                  'sort_order' => 100],
            ['name' => 'Service Packages',     'slug' => 'service-packages',     'model' => ServicePackage::class,         'description' => 'Manage pricing tiers, quantities, units, validity, and package status',                       'sort_order' => 110],
            ['name' => 'Clinic Profile',       'slug' => 'clinic',               'model' => Clinic::class,                 'description' => 'Manage main clinic details, working hours, and social links',                                  'sort_order' => 120],
            ['name' => 'Menu Items',           'slug' => 'menu-items',           'model' => MenuItem::class,               'description' => 'Manage navigation hierarchy, bilingual labels, icons, routes, role visibility, and sort order',  'sort_order' => 140],
            ['name' => 'Roles',                'slug' => 'roles',                'model' => Role::class,                   'description' => 'Manage RBAC roles and their assigned permissions',                                             'sort_order' => 150],
            ['name' => 'Attendance Records', 'slug' => 'attendance-records', 'model' => AttendanceRecord::class, 'description' => 'All employees attendance (HR)', 'sort_order' => 160],
            ['name' => 'Payroll', 'slug' => 'payroll', 'model' => PayrollRecord::class, 'description' => 'Employees payroll', 'sort_order' => 170],
            ['name' => 'Invoices', 'slug' => 'invoices', 'model' => Invoice::class, 'description' => 'Patient invoices and payments', 'sort_order' => 180],
            ['name' => 'Purchases', 'slug' => 'purchases', 'model' => Purchase::class, 'description' => 'Purchasing', 'sort_order' => 190],
            ['name' => 'Consumables', 'slug' => 'consumables', 'model' => InventoryItem::class, 'description' => 'Consumables stock', 'sort_order' => 200],
            ['name' => 'Reports', 'slug' => 'reports', 'model' => Invoice::class, 'description' => 'Financial reports', 'sort_order' => 210],
            ['name' => 'Gallery', 'slug' => 'gallery', 'model' => GalleryItem::class, 'description' => 'Public gallery images', 'sort_order' => 220],
            ['name' => 'Clinical Visits', 'slug' => 'clinical-visits', 'model' => PatientVisit::class, 'description' => 'Evaluations, treatment sessions, and patient queue', 'sort_order' => 230],
            ['name' => 'Laboratory Orders', 'slug' => 'lab-orders', 'model' => LabOrder::class, 'description' => 'Patient laboratory orders and results', 'sort_order' => 240],
            ['name' => 'Insurance Companies', 'slug' => 'insurance-companies', 'model' => InsuranceCompany::class, 'description' => 'Insurance provider directory', 'sort_order' => 250],
            ['name' => 'Patient Insurance', 'slug' => 'patient-insurances', 'model' => PatientInsurance::class, 'description' => 'Patient policies and visit authorizations', 'sort_order' => 260],
            ['name' => 'Invoice Payments', 'slug' => 'invoice-payments', 'model' => InvoicePayment::class, 'description' => 'Record invoice payments', 'sort_order' => 270],
            ['name' => 'Patient Packages', 'slug' => 'patient-packages', 'model' => PatientPackage::class, 'description' => 'Assign and track treatment packages', 'sort_order' => 280],
            ['name' => 'Purchase Items', 'slug' => 'purchase-items', 'model' => PurchaseItem::class, 'description' => 'Purchase line items and inventory receipts', 'sort_order' => 290],
            ['name' => 'Notifications', 'slug' => 'notifications', 'model' => PurchaseItem::class, 'description' => 'Purchase line items and inventory receipts', 'sort_order' => 290],
        ];

        $roleSuffixes = [
            'read'         => 'Viewer',
            'create'       => 'Creator',
            'update'       => 'Editor',
            'delete'       => 'Deleter',
            'restore'      => 'Restorer',
            'force_delete' => 'Purger',
        ];

        $actionNamesAr = [
            'read' => 'عرض',
            'create' => 'إنشاء',
            'update' => 'تعديل',
            'delete' => 'حذف',
            'restore' => 'استعادة',
            'force_delete' => 'حذف نهائي',
        ];

        $resourceNamesAr = [
            'users' => 'المستخدمين',
            'user-preferences' => 'تفضيلات المستخدم',
            'specializations' => 'التخصصات',
            'branches' => 'الفروع',
            'appointment-requests' => 'طلبات المواعيد',
            'contact-messages' => 'رسائل التواصل',
            'patients' => 'المرضى',
            'prebuilt-conditions' => 'الحالات الجاهزة',
            'service-categories' => 'تصنيفات الخدمات',
            'services' => 'الخدمات',
            'service-packages' => 'باقات الخدمات',
            'clinic' => 'بيانات العيادة',
            'menu-items' => 'عناصر القائمة',
            'roles' => 'الأدوار',
            'attendance-records' => 'سجلات الحضور',
            'payroll' => 'الرواتب',
            'invoices' => 'الفواتير',
            'purchases' => 'المشتريات',
            'consumables' => 'المستهلكات',
            'reports' => 'التقارير',
            'gallery' => 'معرض الصور',
            'clinical-visits' => 'الزيارات الطبية',
            'lab-orders' => 'طلبات التحاليل',
            'insurance-companies' => 'شركات التأمين',
            'patient-insurances' => 'تأمين المرضى',
            'invoice-payments' => 'مدفوعات الفواتير',
            'patient-packages' => 'باقات المرضى',
            'purchase-items' => 'بنود المشتريات',
        ];

        DB::transaction(function () use ($actions, $resources, $roleSuffixes, $actionNamesAr, $resourceNamesAr, $now): void {
            // 1. Seed actions
            Action::query()->upsert(
                array_map(fn(array $a) => $a + ['created_at' => $now, 'updated_at' => $now], $actions),
                ['slug'],
                ['name', 'description', 'updated_at']
            );

            // 2. Seed resources
            Resource::query()->upsert(
                array_map(fn(array $r) => $r + ['created_at' => $now, 'updated_at' => $now], $resources),
                ['slug'],
                ['name', 'model', 'description', 'sort_order', 'updated_at']
            );

            $actionModels = Action::query()->get()->keyBy('name');
            $resourceModels = Resource::query()->get()->keyBy('slug');

            // 3. Sync permissions (resource x action)
            $permissionRows = [];
            foreach ($resourceModels as $resource) {
                foreach ($actionModels as $action) {
                    $permissionRows[] = [
                        'resource_id' => $resource->id,
                        'action_id' => $action->id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            Permission::query()->upsert(
                $permissionRows,
                ['resource_id', 'action_id'],
                ['updated_at']
            );

            $permissions = Permission::query()
                ->get(['id', 'resource_id', 'action_id'])
                ->keyBy(fn($p) => "{$p->resource_id}:{$p->action_id}");

            // 4. Seed atomic roles + map slug => permission_id
            $roleRows = [];
            $slugToPermissionId = [];

            foreach ($resources as $resourceData) {
                $resource = $resourceModels[$resourceData['slug']];
                $prefix = str_replace(' ', '', Str::singular($resourceData['name']));

                foreach ($actions as $actionData) {
                    $action = $actionModels[$actionData['name']];
                    $suffix = $roleSuffixes[$actionData['name']] ?? Str::studly($actionData['name']);

                    $roleName = "{$prefix}{$suffix}";
                    $roleSlug = Str::kebab($roleName);

                    $roleRows[] = [
                        'name' => $roleName,
                        'name_en' => $roleName,
                        'name_ar' => $actionNamesAr[$actionData['name']] . ' ' . $resourceNamesAr[$resourceData['slug']],
                        'slug' => $roleSlug,
                        'description' => "Allows {$actionData['name']} on {$resourceData['name']}",
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    $permission = $permissions["{$resource->id}:{$action->id}"] ?? null;
                    if ($permission) {
                        $slugToPermissionId[$roleSlug] = $permission->id;
                    }
                }
            }

            Role::query()->upsert(
                $roleRows,
                ['slug'],
                ['name', 'name_ar', 'name_en', 'description', 'updated_at']
            );

            // 5. Sync role_permissions
            $roleIdsBySlug = Role::query()
                ->whereIn('slug', array_keys($slugToPermissionId))
                ->pluck('id', 'slug');

            $rolePermissionRows = [];
            foreach ($slugToPermissionId as $roleSlug => $permissionId) {
                if (isset($roleIdsBySlug[$roleSlug])) {
                    $rolePermissionRows[] = [
                        'role_id' => $roleIdsBySlug[$roleSlug],
                        'permission_id' => $permissionId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            DB::table('role_permissions')->upsert(
                $rolePermissionRows,
                ['role_id', 'permission_id'],
                ['updated_at']
            );
            Role::query()->updateOrCreate(
                ['slug' => 'super-admin'],
                [
                    'name' => 'Super Admin',
                    'name_en' => 'Super Admin',
                    'name_ar' => 'مدير النظام الأعلى',
                    'description' => 'Full access. Skips every permission check.',
                ],
            );
        });
    }
}
