<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Chooses the updater matching an item: by exact name, then Conjured items by name prefix,
 * ordinary rules being the default.
 */
final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_PREFIX = 'Conjured';

    private const NORMAL_DEGRADATION_RATE = 1;

    private const CONJURED_DEGRADATION_RATE = 2;

    /**
     * @var array<string, ItemUpdater>
     */
    private array $updatersByName;

    private ItemUpdater $conjuredUpdater;

    private ItemUpdater $defaultUpdater;

    public function __construct()
    {
        $this->updatersByName = [
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
        ];
        $this->conjuredUpdater = new DegradingItemUpdater(self::CONJURED_DEGRADATION_RATE);
        $this->defaultUpdater = new DegradingItemUpdater(self::NORMAL_DEGRADATION_RATE);
    }

    public function createFor(Item $item): ItemUpdater
    {
        return $this->updatersByName[$item->name] ?? $this->defaultUpdaterFor($item);
    }

    private function defaultUpdaterFor(Item $item): ItemUpdater
    {
        return str_starts_with($item->name, self::CONJURED_PREFIX)
            ? $this->conjuredUpdater
            : $this->defaultUpdater;
    }
}
