<?php

declare(strict_types=1);

namespace Brisa\Resources;

/** Filiais (estabelecimentos) da empresa. A Sede (`SEDE`) existe sempre. */
final class Branches extends Resource
{
    /** @return list<array<string, mixed>> todas as filiais, a Sede primeiro */
    public function list(array $options = []): array
    {
        return $this->http->request('GET', '/api/v1/branches', [], $options)->data;
    }

    /** @return list<array<string, mixed>> as filiais em que esta chave pode trabalhar (noutra a API responde 403) */
    public function mine(array $options = []): array
    {
        return $this->http->request('GET', '/api/v1/branches/mine', [], $options)->data;
    }

    /** @return array<string, mixed> */
    public function get(string $code, array $options = []): array
    {
        return $this->http->request('GET', '/api/v1/branches/' . self::seg($code), [], $options)->data;
    }

    /**
     * Abre uma filial (conta para o limite de filiais do plano: `402`). Permissão `settings.manage`.
     *
     * @param array<string, mixed> $body ['code' => 'LOBITO', 'name' => 'Lobito', 'address' => ..., 'city' => ..., 'phone' => ..., 'agtEstablishmentNumber' => ...]
     * @return array<string, mixed>
     */
    public function create(array $body, array $options = []): array
    {
        return $this->http->request('POST', '/api/v1/branches', ['body' => $body], $options)->data;
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function update(string $code, array $body, array $options = []): array
    {
        return $this->http->request('PUT', '/api/v1/branches/' . self::seg($code), ['body' => $body], $options)->data;
    }

    /**
     * Fecha (só sem stock no armazém) ou volta a abrir uma filial. Nunca se apaga.
     *
     * @return array<string, mixed>
     */
    public function setActive(string $code, bool $active, array $options = []): array
    {
        return $this->http->request('PUT', '/api/v1/branches/' . self::seg($code) . '/active', ['body' => ['active' => $active]], $options)->data;
    }
}
