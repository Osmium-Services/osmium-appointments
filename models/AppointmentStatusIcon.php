<?php

declare(strict_types=1);

namespace Osmium\Services\OsmiumAppointments\Models;

/**
 * admin.status_icons: an amber icon in the admin navbar while appointment requests are waiting for an answer, nothing otherwise.
 * One count query, no network.
 */
class AppointmentStatusIcon
{
    /**
     * @param array<string, mixed> $payload
     * @return array<int, array<string, mixed>>
     */
    public static function icons(array $payload): array
    {
        $waiting = (new Appointment($payload['osmium']->dataSource))->countRequested();

        return $waiting > 0 ? [self::icon(waiting: $waiting)] : [];
    }

    /** @return array<string, mixed> */
    public static function icon(int $waiting): array
    {
        return [
            'id' => 'appointments-waiting',
            'title' => $waiting . ' appointment ' . ($waiting === 1 ? 'request' : 'requests') . ' waiting',
            'icon' => 'bx bx-calendar-check',
            'path' => 'appointments/',
            'color' => 'warning',
            'crossed' => false,
        ];
    }
}
