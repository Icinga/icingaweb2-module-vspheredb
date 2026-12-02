<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Vspheredb\Web\Widget;

use Icinga\Module\Vspheredb\Format;
use ipl\Html\BaseHtmlElement;
use ipl\Html\Html;
use ipl\I18n\Translation;

class CpuAbsoluteUsage extends BaseHtmlElement
{
    use Translation;

    protected $tag = 'div';

    protected $defaultAttributes = [
        'class' => 'cpu'
    ];

    /**
     * Create a new CpuAbsoluteUsage
     *
     * @param int|float|numeric-string|null $mhz CPU usage in MHz, if available
     * @param int|numeric-string|null $cores Core count, if available
     * @param int|float|numeric-string|null $perCore Capacity per core in MHz, if available
     */
    public function __construct($mhz, $cores = null, $perCore = 2000)
    {
        $class = null;
        if ($mhz !== null && $cores > 0 && $perCore > 0) {
            if (false) {
                $this->add(Html::tag('span', [
                    'class' => 'cpu-count'
                ], sprintf($this->translate('%d CPUs'), $cores)));
            }
            $usedFraction = $mhz / $cores / $perCore;
            if ($usedFraction > 0.7) {
                $class = 'critical';
            } elseif ($usedFraction > 0.5) {
                $class = 'warning';
            }
        }

        if ($class !== null) {
            $this->addAttributes(['class' => $class]);
        }
        [$value, $unit] = Format::mhzWithSeparateUnit($mhz);
        $this->add([
            Html::tag('span', [
                'class' => 'cpu-consumption'
            ], $value),
            Html::tag('span', [
                'class' => 'cpu-unit'
            ], $unit),
        ])->setSeparator("\n");
    }
}
