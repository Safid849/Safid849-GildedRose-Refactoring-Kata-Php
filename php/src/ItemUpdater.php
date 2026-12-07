<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Applies one day of aging to an item, according to the rules of its kind.
 */
interface ItemUpdater
{
    public function update(Item $item): void;
}
