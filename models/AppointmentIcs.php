<?php

declare(strict_types=1);

namespace Osmium\Services\OsmiumAppointments\Models;

/**
 * The calendar side of a confirmed appointment: an .ics file a customer can open in any calendar, and an "add to Google
 * Calendar" link. Pure, so it can be tested on its own. Times are written in UTC.
 *
 * The same appointment always gets the same UID. A changed appointment carries a higher SEQUENCE, and a cancelled one is
 * marked CANCELLED, which is how calendars know it replaces the earlier copy.
 */
class AppointmentIcs
{
    /**
     * @param array{reference: string, starts_at: string, ends_at: string, status: string, ics_sequence: int|string} $appointment
     * @param string $summary The event title, such as "Haircut at Acme Salon"
     */
    public static function build(array $appointment, string $summary, string $description, string $host, \DateTimeImmutable $stamp): string
    {
        $cancelled = $appointment['status'] === 'cancelled';
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Osmium//Appointments//EN',
            'CALSCALE:GREGORIAN',
            $cancelled ? 'METHOD:CANCEL' : 'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:' . $appointment['reference'] . '@' . $host,
            'DTSTAMP:' . self::utc($stamp->format('Y-m-d H:i:s'), $stamp->getTimezone()),
            'DTSTART:' . self::utc($appointment['starts_at'], $stamp->getTimezone()),
            'DTEND:' . self::utc($appointment['ends_at'], $stamp->getTimezone()),
            'SEQUENCE:' . (int) $appointment['ics_sequence'],
            'STATUS:' . ($cancelled ? 'CANCELLED' : 'CONFIRMED'),
            'SUMMARY:' . self::escape($summary),
            'DESCRIPTION:' . self::escape($description),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return \implode("\r\n", \array_map(self::fold(...), $lines)) . "\r\n";
    }

    /**
     * A link that opens Google Calendar with the event filled in, ready to save: no API and no sign-in on our side
     * @param array<string, mixed> $appointment
     */
    public static function googleLink(array $appointment, string $summary, string $description, \DateTimeZone $zone): string
    {
        $query = \http_build_query([
            'action' => 'TEMPLATE',
            'text' => $summary,
            'dates' => self::utc($appointment['starts_at'], $zone) . '/' . self::utc($appointment['ends_at'], $zone),
            'details' => $description,
        ], '', '&', PHP_QUERY_RFC3986);

        return 'https://calendar.google.com/calendar/render?' . $query;
    }

    /** A local date and time as a UTC stamp, 20261104T093000Z */
    public static function utc(string $local, \DateTimeZone $zone): string
    {
        $time = new \DateTimeImmutable($local, $zone);

        return $time->setTimezone(new \DateTimeZone('UTC'))->format('Ymd\THis\Z');
    }

    private static function escape(string $text): string
    {
        $text = \str_replace(['\\', ';', ','], ['\\\\', '\;', '\\,'], $text);

        return \str_replace(["\r\n", "\n", "\r"], '\\n', $text);
    }

    /** Lines over 75 bytes are folded onto continuation lines that start with a space, as the format requires */
    private static function fold(string $line): string
    {
        $isShort = \strlen($line) <= 75;
        if ($isShort) return $line;

        $parts = [];
        $rest = $line;
        $limit = 75;
        while (\strlen($rest) > $limit) {
            $cut = $limit;
            while ($cut > 0 && (\ord($rest[$cut]) & 0xC0) === 0x80) $cut--; // Never split inside a multi-byte character
            $parts[] = \substr($rest, 0, $cut);
            $rest = \substr($rest, $cut);
            $limit = 74;
        }
        $parts[] = $rest;

        return \implode("\r\n ", $parts);
    }
}
