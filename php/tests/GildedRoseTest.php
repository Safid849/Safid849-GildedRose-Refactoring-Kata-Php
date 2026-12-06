<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_MANA_CAKE = 'Conjured Mana Cake';

    private const DAYS_TO_SIMULATE = 3;

    public function testOrdinaryQualityDecreasesOnceBeforeExpiration(): void
    {
        $item = new Item('Elixir of the Mongoose', 2, 10);

        $this->update($item);

        self::assertSame(1, $item->sellIn);
        self::assertSame(9, $item->quality);
    }

    public function testOrdinaryQualityDecreasesTwiceAfterExpiration(): void
    {
        $item = new Item('Elixir of the Mongoose', 0, 10);

        $this->update($item);

        self::assertSame(-1, $item->sellIn);
        self::assertSame(8, $item->quality);
    }

    public function testOrdinaryQualityDoesNotDecreaseBelowZero(): void
    {
        $item = new Item('Elixir of the Mongoose', 0, 0);

        $this->update($item);

        self::assertSame(0, $item->quality);
    }

    public function testAgedBrieIncreasesOnceBeforeExpirationAndTwiceAfterIt(): void
    {
        $fresh = new Item(self::AGED_BRIE, 2, 10);
        $expired = new Item(self::AGED_BRIE, 0, 10);

        $this->update($fresh, $expired);

        self::assertSame(11, $fresh->quality);
        self::assertSame(12, $expired->quality);
    }

    public function testAgedBrieQualityDoesNotExceedFifty(): void
    {
        $item = new Item(self::AGED_BRIE, 0, 50);

        $this->update($item);

        self::assertSame(50, $item->quality);
    }

    public function testBackstagePassesUseSellInBeforeItIsDecremented(): void
    {
        $elevenDays = new Item(self::BACKSTAGE_PASSES, 11, 10);
        $tenDays = new Item(self::BACKSTAGE_PASSES, 10, 10);
        $sixDays = new Item(self::BACKSTAGE_PASSES, 6, 10);
        $fiveDays = new Item(self::BACKSTAGE_PASSES, 5, 10);

        $this->update($elevenDays, $tenDays, $sixDays, $fiveDays);

        self::assertSame(11, $elevenDays->quality);
        self::assertSame(12, $tenDays->quality);
        self::assertSame(12, $sixDays->quality);
        self::assertSame(13, $fiveDays->quality);
    }

    public function testExpiredBackstagePassesBecomeWorthless(): void
    {
        $item = new Item(self::BACKSTAGE_PASSES, 0, 49);

        $this->update($item);

        self::assertSame(-1, $item->sellIn);
        self::assertSame(0, $item->quality);
    }

    public function testSulfurasQualityAndSellInRemainUnchanged(): void
    {
        $item = new Item(self::SULFURAS, 0, 80);

        $this->update($item);

        self::assertSame(0, $item->sellIn);
        self::assertSame(80, $item->quality);
    }

    public function testUnknownItemsFollowOrdinaryRules(): void
    {
        $item = new Item('unknown', 2, 10);

        $this->update($item);

        self::assertSame(9, $item->quality);
    }

    public function testConjuredItemsDegradeTwiceAsFastBeforeExpiration(): void
    {
        $item = new Item(self::CONJURED_MANA_CAKE, 2, 10);

        $this->update($item);

        self::assertSame(1, $item->sellIn);
        self::assertSame(8, $item->quality);
    }

    public function testConjuredItemsDegradeByFourPointsOnceExpired(): void
    {
        $item = new Item(self::CONJURED_MANA_CAKE, 0, 10);

        $this->update($item);

        self::assertSame(-1, $item->sellIn);
        self::assertSame(6, $item->quality);
    }

    public function testConjuredQualityNeverDropsBelowZero(): void
    {
        $oneLeft = new Item(self::CONJURED_MANA_CAKE, 2, 1);
        $expiredWithThreeLeft = new Item(self::CONJURED_MANA_CAKE, 0, 3);
        $empty = new Item(self::CONJURED_MANA_CAKE, 2, 0);

        $this->update($oneLeft, $expiredWithThreeLeft, $empty);

        self::assertSame(0, $oneLeft->quality);
        self::assertSame(0, $expiredWithThreeLeft->quality);
        self::assertSame(0, $empty->quality);
    }

    public function testOnlyNamesStartingWithConjuredAreConjured(): void
    {
        $item = new Item('Not Conjured Mana Cake', 2, 10);

        $this->update($item);

        self::assertSame(9, $item->quality);
    }

    public function testEmptyAndZeroStringNamesFollowOrdinaryRules(): void
    {
        $empty = new Item('', 2, 10);
        $zero = new Item('0', 2, 10);

        $this->update($empty, $zero);

        self::assertSame(9, $empty->quality);
        self::assertSame(9, $zero->quality);
    }

    public function testSulfurasIsUnchangedEvenWithNegativeSellIn(): void
    {
        $item = new Item(self::SULFURAS, -1, 80);

        $this->update($item);

        self::assertSame(-1, $item->sellIn);
        self::assertSame(80, $item->quality);
    }

    public function testBackstagePassesQualityDoesNotExceedFifty(): void
    {
        $nearLimit = new Item(self::BACKSTAGE_PASSES, 5, 49);
        $atLimit = new Item(self::BACKSTAGE_PASSES, 5, 50);

        $this->update($nearLimit, $atLimit);

        self::assertSame(50, $nearLimit->quality);
        self::assertSame(50, $atLimit->quality);
    }

    public function testAgedBrieQualityDoesNotExceedFiftyOnceExpired(): void
    {
        $item = new Item(self::AGED_BRIE, 0, 49);

        $this->update($item);

        self::assertSame(50, $item->quality);
    }

    public function testExpiredOrdinaryQualityStopsAtZero(): void
    {
        $item = new Item('Elixir of the Mongoose', 0, 1);

        $this->update($item);

        self::assertSame(0, $item->quality);
    }

    public function testEveryItemOfTheListIsUpdated(): void
    {
        $ordinary = new Item('Elixir of the Mongoose', 2, 10);
        $brie = new Item(self::AGED_BRIE, 2, 10);
        $sulfuras = new Item(self::SULFURAS, 0, 80);

        $this->update($ordinary, $brie, $sulfuras);

        self::assertSame(9, $ordinary->quality);
        self::assertSame(11, $brie->quality);
        self::assertSame(80, $sulfuras->quality);
    }

    public function testSellInDecreasesByOneExceptForSulfuras(): void
    {
        $ordinary = new Item('Elixir of the Mongoose', 5, 10);
        $brie = new Item(self::AGED_BRIE, 5, 10);
        $backstage = new Item(self::BACKSTAGE_PASSES, 5, 10);
        $sulfuras = new Item(self::SULFURAS, 5, 80);

        $this->update($ordinary, $brie, $backstage, $sulfuras);

        self::assertSame(4, $ordinary->sellIn);
        self::assertSame(4, $brie->sellIn);
        self::assertSame(4, $backstage->sellIn);
        self::assertSame(5, $sulfuras->sellIn);
    }

    public function testNullItemValuesFailAtTheTypedConstructorBoundary(): void
    {
        $this->expectException(\TypeError::class);
        (new \ReflectionClass(Item::class))->newInstanceArgs([null, 0, 0]);
    }

    public function testListOfItemsMustBeAnArray(): void
    {
        $this->expectException(\TypeError::class);
        (new \ReflectionClass(GildedRose::class))->newInstanceArgs([null]);
    }

    public function testElementThatIsNotAnItemFailsWithATypeError(): void
    {
        $gildedRose = (new \ReflectionClass(GildedRose::class))->newInstanceArgs([[null]]);
        self::assertInstanceOf(GildedRose::class, $gildedRose);

        $this->expectException(\TypeError::class);
        $gildedRose->updateQuality();
    }

    public function testEmptyListOfItemsIsAccepted(): void
    {
        $items = [];

        (new GildedRose($items))->updateQuality();

        self::assertSame([], $items);
    }

    public function testGoldenMasterMatchesOriginalBehaviorMatrix(): void
    {
        $actual = array_map(
            static function (array $scenario): array {
                $item = new Item($scenario['name'], $scenario['sellIn'], $scenario['quality']);
                $dailyResults = [];
                $gildedRose = new GildedRose([$item]);

                for ($day = 0; $day < self::DAYS_TO_SIMULATE; $day++) {
                    $gildedRose->updateQuality();
                    $dailyResults[] = [
                        'name' => $item->name,
                        'sellIn' => $item->sellIn,
                        'quality' => $item->quality,
                    ];
                }

                return [
                    'initial' => $scenario,
                    'dailyResults' => $dailyResults,
                ];
            },
            $this->createGoldenScenarios()
        );
        $path = __DIR__ . '/golden-master.json';

        if (getenv('UPDATE_GOLDEN_MASTER') === '1') {
            file_put_contents($path, json_encode($actual, JSON_THROW_ON_ERROR) . PHP_EOL);
        }

        $expected = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame($expected, $actual);
    }

    private function update(Item ...$items): void
    {
        (new GildedRose($items))->updateQuality();
    }

    /**
     * @return array<int, array{name: string, sellIn: int, quality: int}>
     */
    private function createGoldenScenarios(): array
    {
        $names = [
            'Elixir of the Mongoose',
            self::AGED_BRIE,
            self::BACKSTAGE_PASSES,
            'Conjured Mana Cake',
        ];
        $scenarios = [];

        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            foreach ($names as $name) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $scenarios[] = [
                        'name' => $name,
                        'sellIn' => $sellIn,
                        'quality' => $quality,
                    ];
                }
            }

            $scenarios[] = [
                'name' => self::SULFURAS,
                'sellIn' => $sellIn,
                'quality' => 80,
            ];
        }

        return $scenarios;
    }
}
