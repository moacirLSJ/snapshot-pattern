# Snapshot pattern — regra que muda sem reescrever o passado

A regra de elegibilidade mudava com o processo andando.

Num sistema de auxílio-transporte com ~5.000 usuários, recalcular declaração antiga com regra nova mudava o valor depois de aprovado. Auditoria não aceita, e com razão.

A saída foi snapshot: cada declaração guarda os dados, a versão da regra e o valor calculado no momento em que foi feita. Regra nova vale daí pra frente. O que já foi declarado fica como estava — o valor aprovado é um fato gravado, não um recálculo esperando a regra antiga continuar existindo no código.

Este repo é um recorte público e mínimo desse padrão, sem dado nem código do sistema real.

## Como rodar

```bash
php -d zend.assertions=1 -d assert.exception=1 tests/SnapshotTest.php
```

## Decisão

O registro da decisão, com alternativas e trade-offs, está em [docs/adr/0001-snapshot-da-declaracao.md](docs/adr/0001-snapshot-da-declaracao.md).

## O que eu faria diferente

Num sistema maior, o snapshot guardaria também o hash dos dados e a referência da norma vigente, para a prova não depender só da versão da regra. Aqui ficou o mínimo que mostra a ideia.
