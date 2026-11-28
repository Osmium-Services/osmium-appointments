<?php

declare(strict_types=1);

namespace Tests\Services\OsmiumAppointments;

use Osmium\Services\OsmiumAppointments\Models\AppointmentStatusIcon;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../models/AppointmentStatusIcon.php';

/**
 * The navbar icon is amber, says how many requests wait, and opens the list.
 */
final class AppointmentStatusIconTest extends TestCase
{
    public function test_the_icon_is_amber_and_opens_the_list(): void
    {
        $icon = AppointmentStatusIcon::icon(waiting: 3);

        $this->assertSame('warning', $icon['color']);
        $this->assertSame('appointments/', $icon['path']);
        $this->assertSame('bx bx-calendar-check', $icon['icon']);
        $this->assertSame('3 appointment requests waiting', $icon['title']);
        $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $icon['id']);
    }

    public function test_one_request_is_singular(): void
    {
        $this->assertSame('1 appointment request waiting', AppointmentStatusIcon::icon(waiting: 1)['title']);
    }
}
