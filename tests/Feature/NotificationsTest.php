<?php

use App\Models\PublicContactMessage;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SystemActivityNotification;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function notificationTestUser(string $username): User
{
    return User::query()->create([
        'name_ar' => $username,
        'name_en' => $username,
        'username' => $username,
        'password' => 'password',
        'is_active' => true,
    ]);
}

beforeEach(function (): void {
    $this->seed(RbacSeeder::class);
});

test('system events notify module readers and super admins', function (): void {
    $receptionist = notificationTestUser('receptionist');
    $admin = notificationTestUser('admin');
    $unrelated = notificationTestUser('unrelated');

    $receptionist->roles()->attach(Role::query()->where('slug', 'contact-message-viewer')->firstOrFail());
    $admin->roles()->attach(Role::query()->where('slug', 'super-admin')->firstOrFail());

    PublicContactMessage::query()->create([
        'name' => 'Public visitor',
        'phone' => '01234567890',
        'message' => 'Please contact me.',
    ]);

    expect($receptionist->notifications()->count())->toBe(1)
        ->and($admin->notifications()->count())->toBe(1)
        ->and($unrelated->notifications()->count())->toBe(0)
        ->and($receptionist->notifications()->first()->data['kind'])->toBe('created');
});

test('notification read controls only update the signed-in user notification', function (): void {
    $user = notificationTestUser('staff');
    $otherUser = notificationTestUser('otherstaff');
    $payload = [
        'kind' => 'created',
        'resource_key' => 'app.notifications.resources.contact_messages',
        'route_name' => 'app.contact-messages.index',
    ];

    $user->notify(new SystemActivityNotification($payload));
    $otherUser->notify(new SystemActivityNotification($payload));
    $notification = $user->notifications()->firstOrFail();

    $this->actingAs($user)
        ->post(route('notifications.read', ['locale' => 'en', 'notification' => $notification->id]))
        ->assertRedirect();

    expect($user->unreadNotifications()->count())->toBe(0)
        ->and($otherUser->unreadNotifications()->count())->toBe(1);

    $this->post(route('notifications.unread', ['locale' => 'en', 'notification' => $notification->id]))
        ->assertRedirect();

    expect($user->unreadNotifications()->count())->toBe(1);

    $this->post(route('notifications.open', ['locale' => 'en', 'notification' => $notification->id]))
        ->assertRedirect(route('app.contact-messages.index', ['locale' => 'en']));

    expect($user->unreadNotifications()->count())->toBe(0);
});
