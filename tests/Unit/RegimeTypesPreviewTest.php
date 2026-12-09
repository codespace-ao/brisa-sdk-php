<?php

declare(strict_types=1);

namespace Brisa\Tests\Unit;

use Brisa\Brisa;
use PHPUnit\Framework\TestCase;

final class RegimeTypesPreviewTest extends TestCase
{
    private function brisa(FakeTransport $t): Brisa
    {
        return new Brisa(['apiKey' => 'brk_sbx_test', 'baseUrl' => 'https://api.example.test', 'transport' => $t, 'sleep' => static function (float $s): void {
        }]);
    }

    public function testTheTypesOfDocumentTheCompanyMayIssue(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, [['code' => 'FT', 'open' => true, 'closedReason' => null], ['code' => 'GR', 'open' => false, 'closedReason' => 'Ainda não']])]);
        $r = $this->brisa($t)->documents->types();
        self::assertSame(['FT'], array_column(array_filter($r, static fn (array $x): bool => $x['open']), 'code'));
        self::assertSame('GET', $t->calls[0]['method']);
        self::assertSame('https://api.example.test/api/v1/documents/types', $t->calls[0]['url']);
    }

    public function testAPreviewSavesNothingAndNeedsNoIdempotencyKey(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, ['lines' => [['lineNumber' => 1, 'ivaPercentage' => 0, 'exemptionCode' => 'M04']], 'totals' => ['payable' => 100]])]);
        $body = ['lines' => [['description' => 'Serviço', 'quantity' => 1, 'unitPrice' => 100]]];
        $r = $this->brisa($t)->documents->preview($body);
        self::assertSame('M04', $r['lines'][0]['exemptionCode']);
        self::assertSame('POST', $t->calls[0]['method']);
        self::assertSame('https://api.example.test/api/v1/documents/preview', $t->calls[0]['url']);
        self::assertSame($body, json_decode((string) $t->calls[0]['body'], true));
        self::assertArrayNotHasKey('Idempotency-Key', $t->calls[0]['headers']);
    }

    public function testTheStampDutyVerbas(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, [['verba' => '23.3', 'percentage' => 1]])]);
        self::assertSame('23.3', $this->brisa($t)->catalog->stampVerbas()[0]['verba']);
        self::assertSame('https://api.example.test/api/v1/catalog/stamp-verbas', $t->calls[0]['url']);
    }
}
