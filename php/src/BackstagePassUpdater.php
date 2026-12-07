<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Backstage passes gain value as the concert approaches (+2 below 11 days,
 * +3 below 6 days) and become worthless once the concert is over.
 */
final class BackstagePassUpdater extends BaseItemUpdater
{
    private const DOUBLE_INCREASE_BELOW = 11;

    private const TRIPLE_INCREASE_BELOW = 6;

    protected function updateQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::DOUBLE_INCREASE_BELOW) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < self::TRIPLE_INCREASE_BELOW) {
            $this->increaseQuality($item);
        }
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->resetQuality($item);
    }
}
