<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Vspheredb;

class Format
{
    public static function bytes($value): string
    {
        $base = 1024;
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB', 'PiB', 'EiB', 'ZiB', 'YiB'];

        $sign = '';
        if ($value < 0) {
            $value = abs($value);
            $sign = '-';
        }

        // max() deals with $value < 1, 1000 instead of base is to fit into %.3G
        /** @var int|float $pow */
        $pow = max(0, floor(log($value, 1000)));
        $result = $value / pow($base, $pow);

        // Problem: %.3G is 0.978 for $value = 1001 / 1024, but we want to see 0.98
        $output = sprintf('%.3G', $result);
        if (preg_match('/^0[,.]/', $output)) {
            $output = str_replace(',', '.', $output);
            $output = sprintf('%.3G', round((float) $output, 2));
        }

        return sprintf('%s%s %s', $sign, $output, $units[$pow]);
    }

    public static function mBytes($value): string
    {
        return static::bytes($value * 1024 * 1024);
    }

    public static function linkSpeedMb($mb): string
    {
        if ($mb >= 1000000) {
            return sprintf('%.3G TBit/s', $mb / 1000000);
        } elseif ($mb >= 1000) {
            return sprintf('%.3G GBit/s', $mb / 1000);
        } else {
            return sprintf('%.3G MBit/s', $mb);
        }
    }

    public static function mhz($mhz): string
    {
        if ($mhz === null) {
            return '-';
        }
        $sign = $mhz < 0 ? '-' : '';
        $mhz = abs($mhz);
        if ($mhz >= 1000000) {
            return $sign . sprintf('%.3G THz', $mhz / 1000000);
        } elseif ($mhz >= 1000) {
            return $sign . sprintf('%.3G GHz', $mhz / 1000);
        } else {
            return $sign . sprintf('%.3G MHz', $mhz);
        }
    }

    /**
     * Format a frequency as a value and unit
     *
     * @param int|float|numeric-string|null $mhz Frequency in MHz, if available
     *
     * @return array{string, string} The value and unit, or a dash and an empty unit for missing input
     */
    public static function mhzWithSeparateUnit($mhz): array
    {
        if ($mhz === null) {
            return ['-', ''];
        }

        $sign = $mhz < 0 ? '-' : '';
        $mhz = abs($mhz);
        if ($mhz > 1000000) {
            $unit = 'THz';
            $value = $mhz / 1000000;
        } elseif ($mhz > 1000) {
            $unit = 'GHz';
            $value = $mhz / 1000;
        } else {
            $unit = 'MHz';
            $value = $mhz;
        }

        return [$sign . sprintf('%.3G', $value), $unit];
    }
}
