<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Resource;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $this->item('app', 'الرئيسية', 'Home', 'fa-solid fa-house', 1);

        $care = $this->group('رعاية المرضى', 'Patient care', 'fa-solid fa-hand-holding-medical', 2);
        $this->item('app.patients.index', 'كل المرضى', 'All patients', null, 1, 'patients', $care);
        $this->item('app.prebuilt-conditions.index', 'الحالات الجاهزة', 'Prebuilt conditions', null, 2, 'prebuilt-conditions', $care);

        $reception = $this->group('الاستقبال', 'Reception', 'fa-solid fa-bell-concierge', 3);
        $this->item('app.appointment-requests.index', 'طلبات المواعيد', 'Appointment requests', null, 1, 'appointment-requests', $reception);
        $this->item('app.contact-messages.index', 'رسائل التواصل', 'Contact messages', null, 2, 'contact-messages', $reception);
        $this->item('app.clinical-queue.index', 'جدول الزيارات والانتظار', 'Visits & patient queue', null, 3, 'clinical-visits', $reception);

        $hr = $this->group('الموارد البشرية', 'HR', 'fa-solid fa-people-group', 4);
        $this->item('app.users.index', 'الموظفون', 'Employees', null, 1, 'users', $hr);
        $this->item('app.attendance-records.index', 'حضور الموظفين', 'Employees attendance', null, 2, 'attendance-records', $hr);
        $this->item('app.payroll.index', 'الرواتب', 'Payroll', null, 3, 'payroll', $hr);

        $finance = $this->group('المالية والمخزون', 'Finance & stock', 'fa-solid fa-coins', 5);
        $this->item('app.invoices.index', 'الفواتير', 'Invoices', null, 1, 'invoices', $finance);
        $this->item('app.invoice-payments.index', 'المدفوعات', 'Payments', null, 2, 'invoice-payments', $finance);
        $this->item('app.purchases.index', 'المشتريات', 'Purchasing', null, 3, 'purchases', $finance);
        $this->item('app.purchase-items.index', 'بنود المشتريات والاستلام', 'Purchase items & receiving', null, 4, 'purchase-items', $finance);
        $this->item('app.consumables.index', 'المستهلكات', 'Consumables', null, 5, 'consumables', $finance);
        $this->item('app.reports.index', 'التقارير', 'Reports', null, 6, 'reports', $finance);
        $this->item('app.insurance-companies.index', 'شركات التأمين', 'Insurance companies', null, 7, 'insurance-companies', $finance);
        $this->item('app.patient-insurances.index', 'تأمين المرضى', 'Patient insurance', null, 8, 'patient-insurances', $finance);

        $setup = $this->group('إعدادات العيادة', 'Clinic setup', 'fa-solid fa-hospital', 6);
        $this->item('app.branches.index', 'الفروع', 'Branches', null, 1, 'branches', $setup);
        $this->item('app.services.index', 'الخدمات', 'Services', null, 2, 'services', $setup);
        $this->item('app.service-packages.index', 'باقات الخدمات', 'Service packages', null, 3, 'service-packages', $setup);
        $this->item('app.service-categories.index', 'تصنيفات الخدمات', 'Service categories', null, 4, 'service-categories', $setup);
        $this->item('app.specializations.index', 'التخصصات', 'Specializations', null, 5, 'specializations', $setup);
        $this->item('app.clinic.index', 'بيانات العيادة', 'Clinic profile', null, 6, 'clinic', $setup);
        $this->item('app.gallery.index', 'معرض الصور', 'Gallery', null, 7, 'gallery', $setup);

        $admin = $this->group('الإدارة', 'Administration', 'fa-solid fa-user-gear', 7);
        $this->item('app.roles.index', 'الأدوار', 'Roles', null, 1, 'roles', $admin);
        $this->item('app.menu-items.index', 'عناصر القائمة', 'Menu items', null, 2, 'menu-items', $admin);

        $me = $this->group('حسابي', 'My account', 'fa-solid fa-circle-user', 8);
        $this->item('app.my.attendance', 'حضوري وانصرافي', 'My attendance', null, 1, null, $me);
        $this->item('app.my.profile', 'ملفي الشخصي', 'My profile', null, 2, null, $me);
        $this->item('notifications.index', 'جميع الاشعارات', 'All Notifications', null, 3, null, $me);
    }

    private function group(string $ar, string $en, string $icon, int $order): MenuItem
    {
        return MenuItem::updateOrCreate(
            ['name_en' => $en, 'parent_id' => null, 'route_name' => null],
            ['name_ar' => $ar, 'icon' => $icon, 'sort_order' => $order, 'is_active' => true],
        );
    }

    private function item(
        string $route,
        string $ar,
        string $en,
        ?string $icon,
        int $order,
        ?string $resource = null,
        ?MenuItem $parent = null,
    ): MenuItem {
        return MenuItem::updateOrCreate(
            ['route_name' => $route],
            [
                'parent_id' => $parent?->id,
                'name_ar' => $ar,
                'name_en' => $en,
                'icon' => $icon,
                'resource_id' => $resource ? Resource::query()->where('slug', $resource)->value('id') : null,
                'sort_order' => $order,
                'is_active' => true,
            ],
        );
    }
}
