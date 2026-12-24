<?php

namespace App\Livewire\My;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class Attendance extends Component
{
    /** not_checked_in | checked_in | checked_out */
    public string $status = 'not_checked_in';

    public string $message = '';

    /** TODO (next step): verify the clinic (IP / location / QR), then save the check-in. */
    public function checkIn(float $lat, float $lng, float $accuracy): void
    {
    }

    /** TODO (next step): same verification, then save the check-out. */
    public function checkOut(float $lat, float $lng, float $accuracy): void
    {
    }

    public function locationDenied(): void
    {
        $this->message = __('my.location_denied');
    }

    public function render()
    {
        return view('livewire.my.attendance', [
            'statusLabel' => __("my.status.{$this->status}"),
            'canCheckIn' => $this->status === 'not_checked_in',
            'canCheckOut' => $this->status === 'checked_in',
            // TODO (next step): this month's records [date, in, out, method].
            'history' => [],
        ])->title(__('pages.my_attendance'));
    }
}
