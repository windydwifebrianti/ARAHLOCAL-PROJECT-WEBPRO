<?php

namespace App\Support;

/**
 * Operasi rentang waktu murni (tanpa framework) pada pasangan [mulai, selesai]
 * berupa UNIX timestamp. Dipakai untuk menghitung jadwal guide yang kosong.
 */
final class Intervals
{
    /** Urutkan, buang rentang kosong, dan gabungkan yang saling tumpang tindih. */
    public static function normalize(array $intervals): array
    {
        $clean = array_values(array_filter(
            $intervals,
            static fn (array $i): bool => $i[1] > $i[0]
        ));

        usort($clean, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $out = [];

        foreach ($clean as $i) {
            $last = count($out) - 1;

            if ($last >= 0 && $i[0] <= $out[$last][1]) {
                $out[$last][1] = max($out[$last][1], $i[1]);
            } else {
                $out[] = $i;
            }
        }

        return $out;
    }

    /** Kurangi $windows dengan $blocks; hasilnya bagian yang masih kosong. */
    public static function subtract(array $windows, array $blocks): array
    {
        $windows = self::normalize($windows);
        $blocks  = self::normalize($blocks);
        $result  = [];

        foreach ($windows as [$windowStart, $windowEnd]) {
            $cursor = $windowStart;

            foreach ($blocks as [$blockStart, $blockEnd]) {
                if ($blockEnd <= $cursor) {
                    continue;
                }

                if ($blockStart >= $windowEnd) {
                    break;
                }

                if ($blockStart > $cursor) {
                    $result[] = [$cursor, min($blockStart, $windowEnd)];
                }

                $cursor = max($cursor, $blockEnd);

                if ($cursor >= $windowEnd) {
                    break;
                }
            }

            if ($cursor < $windowEnd) {
                $result[] = [$cursor, $windowEnd];
            }
        }

        return $result;
    }

    /** Apakah [start, end] berada sepenuhnya di dalam salah satu rentang. */
    public static function contains(array $windows, int $start, int $end): bool
    {
        foreach ($windows as [$windowStart, $windowEnd]) {
            if ($windowStart <= $start && $end <= $windowEnd) {
                return true;
            }
        }

        return false;
    }

    /** Dua rentang tumpang tindih bila saling menembus (ujung bertemu = aman). */
    public static function overlaps(int $aStart, int $aEnd, int $bStart, int $bEnd): bool
    {
        return $aStart < $bEnd && $aEnd > $bStart;
    }
}
