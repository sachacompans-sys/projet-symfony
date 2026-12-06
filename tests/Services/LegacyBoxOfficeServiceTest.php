<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\TestCase;

final class LegacyBoxOfficeServiceTest extends TestCase
{
    private LegacyBoxOfficeService $service;

    protected function setUp(): void
    {
        $this->service = new LegacyBoxOfficeService();
    }

    public function testBadgeWithTag(): void
    {
        $badge = $this->service->formatBadge([
            'title' => 'Elden Ring',
            'tag' => 'imax',
        ]);

        $this->assertSame('[IMAX] Elden Ring', $badge);
    }

    public function testBadgeWithNullTagReturnsFallback(): void
    {
        $badge = $this->service->formatBadge([
            'title' => 'Elden Ring',
            'tag' => null,
        ]);

        // Correspond à $entry['tag'] ?? 'N/A' dans votre src actuel
        $this->assertSame('[N/A] Elden Ring', $badge);
    }

    public function testAverageRatingIgnoresNullValues(): void
    {
        $average = $this->service->calculateAverageRating([5, null, 4]);

        $this->assertSame(4.5, $average);
    }

    public function testAverageRatingWithEmptyArrayReturnsZero(): void
    {
        $average = $this->service->calculateAverageRating([]);

        $this->assertSame(0.0, $average);
    }

    public function testPriceAt65Exact(): void
    {
        // Correspond à $age > 65 (strict) dans votre src actuel : pas de remise à 65 ans pile
        $price = $this->service->calculateTicketPrice(10.0, 65, false);

        $this->assertSame(10.0, $price);
    }

    public function testYoungSubscriberPrice(): void
    {
        // Correspond au elseif ($isMember) dans votre src actuel : seule la remise -25 % s'applique
        $price = $this->service->calculateTicketPrice(10.0, 16, true);

        $this->assertSame(7.5, $price);
    }
}
