<?php

namespace App\Support;

class SystemNotificationPresenter
{
    /**
     * @param array<string, mixed> $data
     * @return array{title: string, body: string, icon: string, tone: string}
     */
    public function present(array $data): array
    {
        $kind = $data['kind'] ?? 'created';
        $resource = isset($data['resource_key']) ? __($data['resource_key']) : '';

        return [
            'title' => match ($kind) {
                'visit_scheduled' => __('app.notifications.visit_scheduled_title'),
                'deleted' => __('app.notifications.record_deleted_title', ['resource' => $resource]),
                default => __('app.notifications.record_created_title', ['resource' => $resource]),
            },
            'body' => match ($kind) {
                'visit_scheduled' => __('app.notifications.visit_scheduled_body'),
                'deleted' => __('app.notifications.record_deleted_body', ['resource' => $resource]),
                default => __('app.notifications.record_created_body', ['resource' => $resource]),
            },
            'icon' => match ($kind) {
                'visit_scheduled' => 'fa-calendar-check',
                'deleted' => 'fa-trash-can',
                default => 'fa-circle-plus',
            },
            'tone' => $kind === 'deleted' ? 'warning' : 'info',
        ];
    }
}
