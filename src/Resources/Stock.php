<?php

declare(strict_types=1);

namespace Brisa\Resources;

/** Transferências de stock entre filiais (emitem uma Guia de Transporte, GT). */
final class Stock extends Resource
{
    /**
     * Envia mercadoria de uma filial para outra. Sem `from`, sai da filial do pedido (opção `branch`). Permissão `stock.adjust`.
     *
     * @param array{from?: string, to: string, movementStart?: string, lines: list<array{productCode: string, quantity: int|float}>} $body
     * @return array{documentId: int, documentNo: string, from: string, to: string, movementStart: string, value: int|float}
     */
    public function transfer(array $body, array $options = []): array
    {
        return $this->http->request('POST', '/api/v1/stock/transfers', ['body' => $body], self::withKey($options))->data;
    }
}
