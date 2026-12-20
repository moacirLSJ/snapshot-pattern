<?php
declare(strict_types=1);

require __DIR__ . '/../src/Snapshot.php';

// Regra v1, vigente na declaração: benefício = dias * 10.
$regraV1 = fn(array $dados): int => $dados['dias'] * 10;

$declaracao = Snapshot::registrar(
    ['dias' => 20],
    'v1',
    $regraV1,
    new DateTimeImmutable('2026-01-10'),
);

// A regra mudou depois (v2: dias * 12, daria 240). Não importa:
// o valor aprovado foi gravado no ato e não é recalculado.
assert($declaracao->valorAprovado === 200);
assert($declaracao->versaoRegra === 'v1');
assert($declaracao->dados === ['dias' => 20]);

echo "OK\n";
