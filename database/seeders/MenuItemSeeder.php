<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MenuItemSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->item('app', 'الرئيسية', 'Home', 'fa-solid fa-house', 1);

        $patients = $this->group('المرضى', 'Patients', 'fa-solid fa-users', 2);
        $this->item('app.patients.index', 'كل المرضى', 'All patients', null, 1, ['doctor', 'receptionist'], $patients);
        $this->item('app.visits.index', 'الزيارات', 'Visits', null, 2, ['doctor', 'receptionist'], $patients);

        $this->item('app.appointments.index', 'المواعيد', 'Appointments', 'fa-solid fa-calendar-check', 3, ['doctor', 'receptionist']);
        $this->item('app.consumables.index', 'المستهلكات', 'Consumables', 'fa-solid fa-boxes-stacked', 4, ['doctor', 'staff']);
        $this->item('app.purchasing.index', 'المشتريات', 'Purchasing', 'fa-solid fa-cart-shopping', 5, ['accountant']);
        $this->item('app.billing.index', 'الفواتير', 'Billing', 'fa-solid fa-file-invoice-dollar', 6, ['accountant', 'receptionist']);
        $this->item('app.reports.index', 'التقارير', 'Reports', 'fa-solid fa-chart-column', 7, ['accountant']);
        $this->item('app.attendance.index', 'الحضور والانصراف', 'Attendance', 'fa-solid fa-clock', 8);
        $this->item('app.users.index', 'المستخدمون', 'Users', 'fa-solid fa-user-gear', 9, ['admin']);
        $this->item('app.settings.index', 'الإعدادات', 'Settings', 'fa-solid fa-gear', 10, ['admin']);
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
        ?array $roles = null,
        ?MenuItem $parent = null,
    ): MenuItem {
        return MenuItem::updateOrCreate(
            ['route_name' => $route],
            [
                'parent_id' => $parent?->id,
                'name_ar' => $ar,
                'name_en' => $en,
                'icon' => $icon,
                'roles' => $roles,
                'sort_order' => $order,
                'is_active' => true,
            ],
        );
    }
}
