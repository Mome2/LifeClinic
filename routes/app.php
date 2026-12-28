<?php
// routes/app.php  (loaded inside the {locale}/app group of routes/web.php)

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\LabResultController;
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
use App\Livewire\Finance\InvoicePayments as FinanceInvoicePayments;
use App\Livewire\Finance\InsuranceCompanies as FinanceInsuranceCompanies;
use App\Livewire\Finance\PatientInsurances as FinancePatientInsurances;
use App\Livewire\Finance\PurchaseItems as FinancePurchaseItems;
use App\Livewire\Reception\Queue as ReceptionQueue;
use App\Livewire\Patients\Care as PatientCare;
use App\Models\AttendanceRecord;
use App\Livewire\My\Attendance as MyAttendance;
use App\Livewire\My\Profile as MyProfile;
use App\Livewire\My\Notifications as MyNotifications;
use App\Http\Controllers\NotificationController;
use App\Models\Branch;
use App\Models\Clinic;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\InsuranceCompany;
use App\Models\PatientInsurance;
use App\Models\PayrollRecord;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\InventoryItem;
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
Route::get('/patients/{patient}/care', PatientCare::class)->name('app.patients.care')
    ->can('viewAny', PatientVisit::class)->can('view', Patient::class);
Route::get('/patients/conditions', PatientsConditions::class)->name('app.prebuilt-conditions.index')->can('viewAny', PrebuiltCondition::class);

// Reception
Route::get('/appointment-requests', ReceptionAppointmentRequests::class)->name('app.appointment-requests.index')->can('viewAny', PublicAppointmentRequest::class);
Route::get('/contact-messages', ReceptionContactMessages::class)->name('app.contact-messages.index')->can('viewAny', PublicContactMessage::class);
Route::get('/clinical-queue', ReceptionQueue::class)->name('app.clinical-queue.index')->can('viewAny', PatientVisit::class);
Route::get('/lab-orders/{labOrder}/result', [LabResultController::class, 'download'])
    ->name('app.lab-results.download');

// HR
Route::get('/hr/employees', HrEmployees::class)->name('app.users.index')->can('viewAny', User::class);
Route::get('/hr/attendance', HrAttendance::class)->name('app.attendance-records.index')->can('viewAny', AttendanceRecord::class);
Route::get('/hr/payroll', HrPayroll::class)->name('app.payroll.index')->can('viewAny', PayrollRecord::class);

// Finance & stock
Route::get('/finance/invoices', FinanceInvoices::class)->name('app.invoices.index')->can('viewAny', Invoice::class);
Route::get('/finance/invoice-payments', FinanceInvoicePayments::class)->name('app.invoice-payments.index')->can('viewAny', InvoicePayment::class);
Route::get('/finance/purchases', FinancePurchases::class)->name('app.purchases.index')->can('viewAny', Purchase::class);
Route::get('/finance/purchase-items', FinancePurchaseItems::class)->name('app.purchase-items.index')->can('viewAny', PurchaseItem::class);
Route::get('/finance/consumables', FinanceConsumables::class)->name('app.consumables.index')->can('viewAny', InventoryItem::class);
Route::get('/finance/insurance-companies', FinanceInsuranceCompanies::class)->name('app.insurance-companies.index')->can('viewAny', InsuranceCompany::class);
Route::get('/finance/patient-insurances', FinancePatientInsurances::class)->name('app.patient-insurances.index')->can('viewAny', PatientInsurance::class);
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
Route::get('/notifications', MyNotifications::class)->name('notifications.index');
Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
Route::post('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
Route::post('/notifications/{notification}/unread', [NotificationController::class, 'unread'])->name('notifications.unread');

// Account
Route::view('/change-password', 'auth.change-password')->name('password.change');
Route::post('/change-password', PasswordChangeController::class)->name('password.update');
Route::post('/logout', LogoutController::class)->name('logout');
