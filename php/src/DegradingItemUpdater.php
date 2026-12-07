<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Items that lose `degradationRate` quality points per day, and as many again
 * once expired: ordinary items lose 1, Conjured items lose 2.
 */
final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $degradationRate
    ) {
    }

    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item, $this->degradationRate);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->decreaseQuality($item, $this->degradationRate);
    }
}
