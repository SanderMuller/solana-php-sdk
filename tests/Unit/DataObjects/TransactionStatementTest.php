<?php declare(strict_types=1);

namespace SanderMuller\SolanaPhpSdk\Tests\Unit\DataObjects;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SanderMuller\SolanaPhpSdk\DataObjects\TransactionStatement;
use SanderMuller\SolanaPhpSdk\Tests\TestCase;

final class TransactionStatementTest extends TestCase
{
    #[Test]
    public function a_transaction_without_an_error_succeeded(): void
    {
        $statement = TransactionStatement::fromResponse($this->response(['fee' => 5_000, 'err' => null]));

        self::assertTrue($statement->succeeded());
        self::assertNull($statement->err);
    }

    /**
     * @param array<string, mixed>|null $meta
     */
    #[Test]
    #[DataProvider('failedOrUnknownMeta')]
    public function a_transaction_with_an_error_or_no_status_did_not_succeed(?array $meta, mixed $expectedErr): void
    {
        $statement = TransactionStatement::fromResponse($this->response($meta));

        self::assertFalse($statement->succeeded());
        self::assertSame($expectedErr, $statement->err);
    }

    /**
     * @return iterable<string, array{array<string, mixed>|null, mixed}>
     */
    public static function failedOrUnknownMeta(): iterable
    {
        $instructionError = ['InstructionError' => [1, ['Custom' => 1]]];

        yield 'an instruction error' => [['fee' => 5_000, 'err' => $instructionError], $instructionError];
        yield 'a transaction error' => [['fee' => 5_000, 'err' => 'InsufficientFundsForRent'], 'InsufficientFundsForRent'];
        yield 'no err key' => [['fee' => 5_000], null];
        yield 'no meta' => [null, null];
    }

    #[Test]
    public function a_failed_transaction_still_lists_its_transfers(): void
    {
        $statement = TransactionStatement::fromResponse($this->response(['fee' => 5_000, 'err' => 'AccountInUse']));

        self::assertCount(1, $statement->transfers);
        self::assertFalse($statement->succeeded());
    }

    /**
     * @param array<string, mixed>|null $meta
     * @return array<string, mixed>
     */
    private function response(?array $meta): array
    {
        return [
            'blockTime' => 1_700_000_000,
            'slot' => 1,
            'meta' => $meta,
            'transaction' => [
                'signatures' => ['signature'],
                'message' => [
                    'instructions' => [[
                        'program' => 'system',
                        'parsed' => [
                            'type' => 'transfer',
                            'info' => ['source' => 'Payer', 'destination' => 'Payee', 'lamports' => 1_000],
                        ],
                    ]],
                ],
            ],
        ];
    }
}
