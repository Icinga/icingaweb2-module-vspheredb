<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Vspheredb\Web\Widget;

use ipl\Html\BaseHtmlElement;
use ipl\Html\Html;
use ipl\I18n\Translation;
use ipl\Web\Compat\StyleWithNonce;

class UsageBar extends BaseHtmlElement
{
    use Translation;

    protected $tag = 'div';

    protected $defaultAttributes = [
        'class' => 'resource-usage',
    ];

    protected $colors = [
        'used' => 'rgba(0, 149, 191, 0.75)',
    ];

    /** @var int */
    protected $used;

    /** @var int|float|numeric-string|null */
    protected $capacity;

    protected $formatter;

    protected $showLabels = true;

    public function __construct($used, $capacity)
    {
        $this->used = $used;
        $this->capacity = $capacity;
    }

    /**
     * @param $percent
     * @param $title
     * @param string $color
     *
     * @return array
     */
    protected function makeSegment($percent, $title, string $color = 'used'): array
    {
        if (isset($this->colors[$color])) {
            $color = $this->colors[$color];
        }

        $usage = Html::tag('div', [
            'class' => 'usage',
            'title' => $title
        ]);


        $style = (new StyleWithNonce())
            ->setModule('vspheredb')
            ->addFor($usage, [
                'width' => sprintf('%0.3F%%', $percent * 100),
                'background-color' => $color,
            ]);

        return [$usage, $style];
    }

    public function setFormatter($callback)
    {
        $this->formatter = $callback;

        return $this;
    }

    public function showLabels($show = true)
    {
        $this->showLabels = (bool) $show;
        return $this;
    }

    protected function format($value)
    {
        if ($this->formatter === null) {
            return $value;
        } else {
            $formatter = $this->formatter;

            return $formatter($value);
        }
    }

    protected function getTitleUsed()
    {
        return sprintf(
            $this->translate('Used: %s of %s (%.2F%%)'),
            $this->format($this->used),
            $this->format($this->capacity),
            $this->used / $this->capacity * 100
        );
    }

    protected function getLabelUsed()
    {
        return sprintf($this->translate('%s used'), $this->format($this->used));
    }

    protected function getLabelCapacity()
    {
        return $this->translate('Capacity') . ': ' . $this->format($this->capacity);
    }

    /**
     * Check whether a positive capacity is available for calculating usage
     *
     * @return bool
     */
    protected function hasCapacity(): bool
    {
        return $this->capacity > 0;
    }

    protected function assembleBar(BaseHtmlElement $bar)
    {
        if ($this->hasCapacity()) {
            $bar->add($this->makeSegment($this->used / $this->capacity, $this->getTitleUsed()));
        }
    }

    protected function assemble()
    {
        $usage = Html::tag('div', [
            'class' => 'usage-bar',
            'data-base-target' => '_next',
        ]);
        $this->assembleBar($usage);
        $this->add($usage);
        if ($this->showLabels) {
            $this->addLabels();
        }
    }

    protected function addLabels()
    {
        $this->add([
            Html::tag('span', [
                'class' => 'usage-used'
            ], $this->getLabelUsed()),
            ' ',
            Html::tag('span', [
                'class' => 'usage-capacity'
            ], $this->getLabelCapacity()),
        ]);
    }
}
