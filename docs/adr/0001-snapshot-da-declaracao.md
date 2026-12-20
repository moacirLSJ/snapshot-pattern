# ADR 0001 — Snapshot da declaração

## Contexto

A regra de elegibilidade muda com o processo andando. Declarações já aprovadas não podem mudar de valor quando a regra muda, e a auditoria precisa reproduzir o cálculo original.

## Alternativas

1. **Recalcular sempre com a regra atual.** Simples, mas reescreve o passado. Rejeitada.
2. **Versionar a regra e recalcular com a versão da época.** Funciona, mas exige manter toda versão antiga do cálculo executável para sempre.
3. **Snapshot dos dados, da versão da regra e do valor calculado no ato da declaração.** O cálculo roda uma vez; o valor aprovado fica gravado e nunca é recalculado.

## Decisão

Alternativa 3. Cada declaração carrega os dados declarados, a versão da regra vigente naquele instante e o valor que ela produziu.

## Consequências

- Auditoria confere dados, versão da regra e valor gravado sem depender de código antigo executável.
- Regra nova não exige migração nem reprocessamento.
- Custo: duplicação controlada de dados e disciplina para nunca atualizar um snapshot.
