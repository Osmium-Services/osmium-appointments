<?php

declare(strict_types=1);

namespace Tests\Services\OsmiumAppointments;

use Osmium\Services\OsmiumAppointments\Models\AppointmentDashboardLinks;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../models/AppointmentDashboardLinks.php';

/**
 * The dashboard tile opens the appointments list and says how many requests are waiting.
 */
final class AppointmentDashboardLinksTest extends TestCase
{
    public function test_the_tile_opens_the_list(): void
    {
        $tile = AppointmentDashboardLinks::tile(waiting: 0);

        $this->assertSame('appointments/', $tile['url']);
        $this->assertSame('Manage Appointments', $tile['title']);
        $this->assertSame('Appointments', $tile['label']);
        $this->assertSame(['label', 'title', 'icon', 'button', 'url', 'attention'], \array_keys($tile));
    }

    public function test_the_icon_asks_for_attention_only_when_requests_wait(): void
    {
        $this->assertSame('', AppointmentDashboardLinks::tile(waiting: 0)['attention']);
        $this->assertSame('1', AppointmentDashboardLinks::tile(waiting: 2)['attention']);
    }

    public function test_the_label_counts_waiting_requests(): void
    {
        $this->assertSame('Appointments · 3 waiting', AppointmentDashboardLinks::tile(waiting: 3)['label']);
    }
}
