<?php

declare(strict_types=1);

namespace Osmium\Services\OsmiumAppointments\Models;

/**
 * What the appointments service adds to the dashboard's quick links tile row (dashboard.quick_links): the label says how many requests are waiting.
 */
class AppointmentDashboardLinks
{
    /**
     * @param array{osmium: \Osmium\Core\Osmium} $payload
     * @return array<string, string> the Manage Appointments tile
     */
    public static function quickLink(array $payload): array
    {
        $database = $payload['osmium']->dataSource;
        if ($database === null) return self::tile(waiting: 0);

        $model = new Appointment($database);
        $waiting = $model->countRequested();

        return self::tile(waiting: $waiting);
    }

    /** @return array<string, string> */
    public static function tile(int $waiting): array
    {
        return [
            'label' => 'Appointments' . ($waiting > 0 ? " · {$waiting} waiting" : ''),
            'title' => 'Manage Appointments',
            'icon' => 'bx-calendar-check',
            'button' => 'View Appointments',
            'url' => 'appointments/',
            'attention' => $waiting > 0 ? '1' : '',
        ];
    }
}
