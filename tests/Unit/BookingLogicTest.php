<?php

namespace Tests\Unit;

use App\Services\Booking\CancellationPolicy;
use App\Services\Booking\PriceCalculator;
use App\Services\Booking\TimezoneResolver;
use App\Support\Intervals;
use PHPUnit\Framework\TestCase;

/**
 * Uji logika murni (tanpa database): harga, kebijakan refund, zona waktu,
 * dan aritmatika rentang waktu untuk pencegahan double booking.
 *   php artisan test --filter=BookingLogicTest
 */
class BookingLogicTest extends TestCase
{
    /* ----------------------------- Harga ----------------------------- */

    public function test_price_without_transport(): void
    {
        $p = PriceCalculator::calculate(250000, 4, false, 5.0, 400000);

        $this->assertSame(1000000, $p['guide_fee']);
        $this->assertSame(50000, $p['service_fee']);
        $this->assertSame(0, $p['transport_fee']);
        $this->assertSame(1050000, $p['total']);
    }

    public function test_price_with_transport(): void
    {
        $p = PriceCalculator::calculate(250000, 4, true, 5.0, 400000);

        $this->assertSame(1450000, $p['total']);
    }

    public function test_service_fee_is_rounded_to_whole_rupiah(): void
    {
        $p = PriceCalculator::calculate(185000, 3, false, 5.0, 400000); // 555.000 x 5% = 27.750

        $this->assertSame(27750, $p['service_fee']);
        $this->assertSame(582750, $p['total']);
    }

    /* --------------------------- Refund --------------------------- */

    private function policy(): CancellationPolicy
    {
        return new CancellationPolicy([
            ['min_hours' => 24, 'percent' => 50], // sengaja tidak berurutan
            ['min_hours' => 48, 'percent' => 100],
        ]);
    }

    public function test_refund_100_percent_when_48h_or_more(): void
    {
        $now = 1_800_000_000;

        $this->assertSame(100, $this->policy()->percentFor($now + 48 * 3600, $now));
        $this->assertSame(100, $this->policy()->percentFor($now + 200 * 3600, $now));
    }

    public function test_refund_50_percent_between_24_and_48h(): void
    {
        $now = 1_800_000_000;

        $this->assertSame(50, $this->policy()->percentFor($now + 48 * 3600 - 1, $now));
        $this->assertSame(50, $this->policy()->percentFor($now + 24 * 3600, $now));
    }

    public function test_no_refund_under_24h(): void
    {
        $now = 1_800_000_000;

        $this->assertSame(0, $this->policy()->percentFor($now + 24 * 3600 - 1, $now));
        $this->assertSame(0, $this->policy()->percentFor($now + 3600, $now));
    }

    public function test_refund_amount_follows_percentage(): void
    {
        $now = 1_800_000_000;
        $r   = $this->policy()->evaluate(1050000, $now + 30 * 3600, $now);

        $this->assertSame(50, $r['percent']);
        $this->assertSame(525000, $r['amount']);
    }

    /* ------------------------- Zona waktu ------------------------- */

    public function test_timezone_by_province(): void
    {
        $this->assertSame('Asia/Makassar', TimezoneResolver::forProvince('Bali'));
        $this->assertSame('Asia/Makassar', TimezoneResolver::forProvince('Nusa Tenggara Timur'));
        $this->assertSame('Asia/Makassar', TimezoneResolver::forProvince('NTB'));
        $this->assertSame('Asia/Jayapura', TimezoneResolver::forProvince('Papua Barat'));
        $this->assertSame('Asia/Jakarta', TimezoneResolver::forProvince('DI Yogyakarta'));
        $this->assertSame('Asia/Jakarta', TimezoneResolver::forProvince('Sumatera Utara'));
        $this->assertSame('Asia/Jakarta', TimezoneResolver::forProvince(null));
        $this->assertSame('WITA (UTC+8)', TimezoneResolver::label('Asia/Makassar'));
    }

    /* ----------------- Rentang waktu / double booking ----------------- */

    public function test_subtract_booking_from_working_hours(): void
    {
        // jam kerja 07-19, booking 09-13 -> kosong 07-09 dan 13-19
        $free = Intervals::subtract([[7, 19]], [[9, 13]]);

        $this->assertSame([[7, 9], [13, 19]], $free);
    }

    public function test_subtract_multiple_and_overlapping_blocks(): void
    {
        $free = Intervals::subtract([[7, 19]], [[8, 10], [9, 12], [15, 16]]);

        $this->assertSame([[7, 8], [12, 15], [16, 19]], $free);
    }

    public function test_block_covering_whole_window_leaves_nothing(): void
    {
        $this->assertSame([], Intervals::subtract([[7, 19]], [[0, 24]]));
    }

    public function test_contains_detects_slot_fit(): void
    {
        $free = [[7, 9], [13, 19]];

        $this->assertTrue(Intervals::contains($free, 13, 17));
        $this->assertFalse(Intervals::contains($free, 8, 12));   // menembus booking
        $this->assertFalse(Intervals::contains($free, 17, 20));  // melewati jam kerja
    }

    public function test_overlap_rule_allows_back_to_back(): void
    {
        $this->assertTrue(Intervals::overlaps(9, 13, 12, 15));
        $this->assertFalse(Intervals::overlaps(9, 13, 13, 15)); // selesai 13, mulai 13 = aman
    }
}
