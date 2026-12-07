<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Aged Brie gains quality as it ages, twice as fast once expired.
 */
final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->increaseQuality($item);
    }
}
