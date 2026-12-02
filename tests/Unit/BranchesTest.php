<?php

declare(strict_types=1);

namespace Brisa\Tests\Unit;

use Brisa\Brisa;
use PHPUnit\Framework\TestCase;

final class BranchesTest extends TestCase
{
    private function brisa(FakeTransport $t, array $extra = []): Brisa
    {
        return new Brisa($extra + ['apiKey' => 'brk_sbx_test', 'baseUrl' => 'https://api.example.test', 'transport' => $t, 'sleep' => static function (float $s): void {
        }]);
    }

    public function testTheBranchOfTheClientIsSentAndARequestMayChooseAnother(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, []), FakeTransport::json(200, [])]);
        $b = $this->brisa($t, ['branch' => 'LOBITO']);
        $b->branches->list();
        $b->branches->list(['branch' => 'SEDE']);
        self::assertSame('LOBITO', $t->calls[0]['headers']['X-Brisa-Branch']);
        self::assertSame('SEDE', $t->calls[1]['headers']['X-Brisa-Branch']);
    }

    public function testNoBranchSendsNoHeader(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, [])]);
        $this->brisa($t)->branches->list();
        self::assertArrayNotHasKey('X-Brisa-Branch', $t->calls[0]['headers']);
    }

    public function testATransferGoesWithAnIdempotencyKey(): void
    {
        $t = new FakeTransport([FakeTransport::json(201, ['documentId' => 1, 'documentNo' => 'GT GT2026/1', 'from' => 'SEDE', 'to' => 'LOBITO', 'movementStart' => '2026-12-02T10:00:00Z', 'value' => 0])]);
        $r = $this->brisa($t)->stock->transfer(['to' => 'LOBITO', 'lines' => [['productCode' => 'A', 'quantity' => 2]]]);
        self::assertSame('GT GT2026/1', $r['documentNo']);
        self::assertSame('POST', $t->calls[0]['method']);
        self::assertSame('https://api.example.test/api/v1/stock/transfers', $t->calls[0]['url']);
        self::assertStringStartsWith('brisa-php-', $t->calls[0]['headers']['Idempotency-Key']);
    }

    public function testTheStockOfAProductInEachWarehouse(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, [['warehouse' => 'SEDE', 'quantity' => 3]])]);
        $r = $this->brisa($t)->products->levels('A B');
        self::assertSame(3, $r[0]['quantity']);
        self::assertSame('https://api.example.test/api/v1/products/A%20B/levels', $t->calls[0]['url']);
    }
}
