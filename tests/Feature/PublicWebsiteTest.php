<?php

it('serves the Arabic default page and the English page with the right direction', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('dir="rtl"', false);

    $this->get('/en')
        ->assertOk()
        ->assertSee('lang="en" dir="ltr"', false);

    $this->get('/contact')->assertOk()->assertSee('01152577553');
    $this->get('/en/services')->assertOk();
});

it('validates public appointment requests and localizes the error response', function () {
    $this->from('/en#appointment')->post('/en/appointments', [
        'patient_name' => 'A',
        'phone' => 'invalid',
        'service' => 'unknown-service',
        'preferred_date' => 'not-a-date',
        'preferred_time' => '12:00',
    ])->assertRedirect('/en#appointment')
        ->assertSessionHasErrors(['patient_name', 'phone', 'service', 'preferred_date', 'preferred_time']);
});
