<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Template of a day of aging: update the quality, age the item by one day,
 * then apply the extra change that comes with an expired sell-by date.
 * Subclasses only describe how the quality evolves.
 */
abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    final public function update(Item $item): void
    {
        $this->updateQuality($item);
        $item->sellIn = $item->sellIn - 1;

        if ($this->isExpired($item)) {
            $this->updateExpiredQuality($item);
        }
    }

    /**
     * Quality change of the day, computed before the sell-by date is decremented.
     */
    abstract protected function updateQuality(Item $item): void;

    /**
     * Additional quality change once the sell-by date has passed.
     */
    abstract protected function updateExpiredQuality(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    protected function decreaseQuality(Item $item, int $amount): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
