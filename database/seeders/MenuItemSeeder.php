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
        $this->item('app.patients.index', 'المرضى', 'Patients', 'fa-solid fa-users', 2, 'patients');
        $this->item('app.appointment-requests.index', 'طلبات المواعيد', 'Appointment requests', 'fa-solid fa-calendar-check', 3, 'appointment-requests');
        $this->item('app.contact-messages.index', 'رسائل التواصل', 'Contact messages', 'fa-solid fa-envelope', 4, 'contact-messages');
        $this->item('app.attendance.index', 'الحضور والانصراف', 'Attendance', 'fa-solid fa-clock', 5);

        $setup = $this->group('إعدادات العيادة', 'Clinic setup', 'fa-solid fa-hospital', 6);
        $this->item('app.branches.index', 'الفروع', 'Branches', null, 1, 'branches', $setup);
        $this->item('app.services.index', 'الخدمات', 'Services', null, 2, 'services', $setup);
        $this->item('app.service-packages.index', 'باقات الخدمات', 'Service packages', null, 3, 'service-packages', $setup);
        $this->item('app.service-categories.index', 'تصنيفات الخدمات', 'Service categories', null, 4, 'service-categories', $setup);
        $this->item('app.specializations.index', 'التخصصات', 'Specializations', null, 5, 'specializations', $setup);
        $this->item('app.prebuilt-conditions.index', 'الحالات الجاهزة', 'Prebuilt conditions', null, 6, 'prebuilt-conditions', $setup);

        $admin = $this->group('الإدارة', 'Administration', 'fa-solid fa-user-gear', 7);
        $this->item('app.users.index', 'المستخدمون', 'Users', null, 1, 'users', $admin);
        $this->item('app.roles.index', 'الأدوار', 'Roles', null, 2, 'roles', $admin);
        $this->item('app.menu-items.index', 'عناصر القائمة', 'Menu items', null, 3, 'menu-items', $admin);
        $this->item('app.clinic.index', 'بيانات العيادة', 'Clinic profile', null, 4, 'clinic', $admin);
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
