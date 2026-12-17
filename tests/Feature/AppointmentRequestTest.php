<?php

use App\Models\AppointmentRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;

if (in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    uses(RefreshDatabase::class);
} else {
    uses(DatabaseTransactions::class);
}

it('stores a valid appointment request as pending', function () {
    $this->from('/en#appointment')->post('/en/appointments', [
        'patient_name' => 'Alex Morgan',
        'phone' => '01033592577',
        'service' => 'physiotherapy',
        'preferred_date' => now()->next('Saturday')->format('Y-m-d'),
        'preferred_time' => '17:30',
        'message' => 'Please call me in the afternoon.',
    ])->assertRedirect('/en#appointment')->assertSessionHasNoErrors();

    $this->assertDatabaseHas('appointment_requests', [
        'patient_name' => 'Alex Morgan',
        'phone' => '01033592577',
        'service' => 'physiotherapy',
        'status' => 'pending',
    ]);

    expect(AppointmentRequest::count())->toBe(1);
});

