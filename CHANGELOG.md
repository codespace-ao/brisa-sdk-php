# Alterações

## 0.5.0 - 2026-12-11

- `branches->mine()`: as filiais em que a chave pode trabalhar (`GET /api/v1/branches/mine`).
- Webhooks: `data.branch` (`id`, `code`, `name`) com a filial do evento (API v1.2.0).
- Uma filial não permitida responde 403.

## 0.4.0 - 2026-12-09

- `$brisa->documents->types()`: os tipos de documento e se a empresa os pode emitir agora (`open`, `closedReason`, e o que cada um exige).
- `$brisa->documents->preview()`: os totais que a API emitiria para as linhas, sem gravar nada.
- `$brisa->catalog->stampVerbas()`: as verbas do Imposto de Selo aceites pela AGT, com a taxa.
- Regime de exclusão do IVA (`ivaRegime` `exclusao` em `$brisa->company()`): a API aplica `M04` às linhas isentas sem motivo e recusa IVA cobrado (`RuleException`, campo `taxes`); documentado.
- Requer a API de 9 de dezembro de 2026 ou posterior para o que é novo; o resto continua a funcionar contra uma anterior.

## 0.3.0 - 2026-12-02

- Filiais: `$brisa->branches` (`list`, `get`, `create`, `update`, `setActive`); a opção `branch` do cliente e de cada pedido envia `X-Brisa-Branch` (série e armazém da filial); `branch` nas listas de documentos.
- Stock por filial: `$brisa->products->levels($code)`, `warehouse` nos movimentos e `$brisa->stock->transfer()` (entre filiais, emite uma Guia de Transporte).
- Requer a API de 1 de dezembro de 2026 ou posterior para filiais; contra uma anterior, tudo o resto continua a funcionar.

## 0.2.0 - 2026-11-15

- PDF: formatos `a5` (o A4 reduzido a meia folha), `thermal80` (rolo de 80 mm, igual a `thermal`) e `thermal58` (rolo de 58 mm).
- Venda direta paga com vários meios: `payment => ['payments' => [...]]` (até 6 meios; o troco sai do numerário); o detalhe do documento traz `paymentMethod` (`mixed`),
  `payments` e `amountReceived`.
- Dados bancários: `$brisa->bank()` e `$brisa->setBank()`; `bankDetails` e `printBankDetails` ao emitir `FT` e `PF`; o detalhe traz `bankDetails`.
- Clientes: `list` com `sort`, `desc` e `totals` (e `invoiced`, `amountDue`, `lastInvoiceDate`, `documents` em cada cliente); `statement`, `statementPdf` e `statementCsv`.
- Requer a API de 15 de novembro de 2026 ou posterior; contra uma API anterior, os pedidos antigos continuam a funcionar.

## 0.1.0 - 2026-11-12

- Primeira versão: documentos (emitir, consultar, PDF, exportar, pagar, recibo global, anular, retificar, notas de crédito, histórico, vencimento,
  envio), clientes, artigos e stock, catálogo (impostos, isenções, categorias), SAF-T, `me()` e `company()`.
- Repetições em `429`/`502`/`503` e falhas de rede com `Retry-After`; `Idempotency-Key` gerado nas criações.
- Exceções por estado (RFC 9457) e verificação de webhooks (`Brisa-Signature`).
- Transporte cURL que usa o armazém de certificados do sistema quando o PHP não tem CAs configurados (Windows).
