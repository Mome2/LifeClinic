<?php
// routes/app.php  (loaded inside the {locale}/app group of routes/web.php)

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Livewire\AppHomePage;
use App\Livewire\Patients\Index as PatientsIndex;
use App\Livewire\Patients\Conditions as PatientsConditions;
use App\Livewire\Reception\AppointmentRequests as ReceptionAppointmentRequests;
use App\Livewire\Reception\ContactMessages as ReceptionContactMessages;
use App\Livewire\Hr\Employees as HrEmployees;
use App\Livewire\Hr\Attendance as HrAttendance;
use App\Livewire\Hr\Payroll as HrPayroll;
use App\Livewire\Finance\Invoices as FinanceInvoices;
use App\Livewire\Finance\Purchases as FinancePurchases;
use App\Livewire\Finance\Consumables as FinanceConsumables;
use App\Livewire\Setup\Branches as SetupBranches;
use App\Livewire\Setup\Services as SetupServices;
use App\Livewire\Setup\ServicePackages as SetupServicePackages;
use App\Livewire\Setup\ServiceCategories as SetupServiceCategories;
use App\Livewire\Setup\Specializations as SetupSpecializations;
use App\Livewire\Setup\ClinicManagment as SetupClinic;
use App\Livewire\Setup\Gallery as SetupGallery;
use App\Livewire\Admin\Roles as AdminRoles;
use App\Livewire\Admin\MenuItems as AdminMenuItems;
use App\Livewire\Finance\Reports as FinanceReports;
use App\Livewire\My\Attendance as MyAttendance;
use App\Livewire\My\Profile as MyProfile;
use App\Models\Branch;
use App\Models\Clinic;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\Patient;
use App\Models\PrebuiltCondition;
use App\Models\PublicAppointmentRequest;
use App\Models\PublicContactMessage;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', AppHomePage::class)->name('app');

// Patients
Route::get('/patients', PatientsIndex::class)->name('app.patients.index')->can('viewAny', Patient::class);
Route::get('/patients/conditions', PatientsConditions::class)->name('app.prebuilt-conditions.index')->can('viewAny', PrebuiltCondition::class);

// Reception
Route::get('/appointment-requests', ReceptionAppointmentRequests::class)->name('app.appointment-requests.index')->can('viewAny', PublicAppointmentRequest::class);
Route::get('/contact-messages', ReceptionContactMessages::class)->name('app.contact-messages.index')->can('viewAny', PublicContactMessage::class);

// HR
Route::get('/hr/employees', HrEmployees::class)->name('app.users.index')->can('viewAny', User::class);
Route::get('/hr/attendance', HrAttendance::class)->name('app.attendance-records.index');
Route::get('/hr/payroll', HrPayroll::class)->name('app.payroll.index');

// Finance & stock
Route::get('/finance/invoices', FinanceInvoices::class)->name('app.invoices.index');
Route::get('/finance/purchases', FinancePurchases::class)->name('app.purchases.index');
Route::get('/finance/consumables', FinanceConsumables::class)->name('app.consumables.index');
Route::get('/finance/reports', FinanceReports::class)->name('app.reports.index');

// Clinic setup
Route::get('/setup/branches', SetupBranches::class)->name('app.branches.index')->can('viewAny', Branch::class);
Route::get('/setup/services', SetupServices::class)->name('app.services.index')->can('viewAny', Service::class);
Route::get('/setup/service-packages', SetupServicePackages::class)->name('app.service-packages.index')->can('viewAny', ServicePackage::class);
Route::get('/setup/service-categories', SetupServiceCategories::class)->name('app.service-categories.index')->can('viewAny', ServiceCategory::class);
Route::get('/setup/specializations', SetupSpecializations::class)->name('app.specializations.index')->can('viewAny', Specialization::class);
Route::get('/setup/clinic', SetupClinic::class)->name('app.clinic.index')->can('viewAny', Clinic::class);
Route::get('/setup/gallery', SetupGallery::class)->name('app.gallery.index')->can('viewAny', GalleryItem::class);

// Administration
Route::get('/admin/roles', AdminRoles::class)->name('app.roles.index')->can('viewAny', Role::class);
Route::get('/admin/menu-items', AdminMenuItems::class)->name('app.menu-items.index')->can('viewAny', MenuItem::class);

// My account
Route::get('/me/attendance', MyAttendance::class)->name('app.my.attendance');
Route::get('/me/profile', MyProfile::class)->name('app.my.profile');

// Account
Route::view('/change-password', 'auth.change-password')->name('password.change');
Route::post('/change-password', PasswordChangeController::class)->name('password.update');
Route::post('/logout', LogoutController::class)->name('logout');
