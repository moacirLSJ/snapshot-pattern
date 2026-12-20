<?php
declare(strict_types=1);

/**
 * Snapshot de uma declaração no momento em que ela foi feita.
 *
 * Guarda os dados declarados, a versão da regra vigente naquele instante
 * e o valor calculado no ato. Regra nova vale daí pra frente; o passado
 * não é recalculado — nem com a regra antiga, que pode nem existir mais.
 */
final class Snapshot
{
    private function __construct(
        public readonly array $dados,
        public readonly string $versaoRegra,
        public readonly int|float $valorAprovado,
        public readonly DateTimeImmutable $registradoEm,
    ) {}

    /**
     * O cálculo roda uma única vez, aqui. Depois disso o valor aprovado
     * é um fato gravado, não uma função esperando ser chamada de novo.
     */
    public static function registrar(
        array $dados,
        string $versaoRegra,
        callable $calculoDaRegra,
        ?DateTimeImmutable $agora = null,
    ): self {
        return new self(
            $dados,
            $versaoRegra,
            $calculoDaRegra($dados),
            $agora ?? new DateTimeImmutable(),
        );
    }
}
