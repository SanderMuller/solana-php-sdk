<?php declare(strict_types=1);

namespace SanderMuller\SolanaPhpSdk\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SanderMuller\SolanaPhpSdk\Bootstrap;
use SanderMuller\SolanaPhpSdk\Enum\Network;
use SanderMuller\SolanaPhpSdk\Services\SolanaRpcClient;
use SanderMuller\SolanaPhpSdk\Tests\TestCase;
use ValueError;

final class BootstrapTest extends TestCase
{
    #[Test]
    #[DataProvider('configuredNetworks')]
    public function the_rpc_client_uses_the_configured_network(string $configuredNetwork, Network $expected): void
    {
        $client = $this->clientForConfig("['network' => {$configuredNetwork}]");

        self::assertSame($expected, $client->network);
    }

    /**
     * @return iterable<string, array{string, Network}>
     */
    public static function configuredNetworks(): iterable
    {
        yield 'devnet as a string' => ["'devnet'", Network::DEVNET];
        yield 'testnet as a string' => ["'testnet'", Network::TESTNET];
        yield 'mainnet as a string' => ["'mainnet'", Network::MAINNET];
        yield 'devnet as an enum' => ['\\SanderMuller\\SolanaPhpSdk\\Enum\\Network::DEVNET', Network::DEVNET];
        yield 'no network' => ['null', Network::MAINNET];
    }

    #[Test]
    public function an_unknown_network_name_is_rejected(): void
    {
        $this->expectException(ValueError::class);

        $this->clientForConfig("['network' => 'devent']");
    }

    private function clientForConfig(string $configArray): SolanaRpcClient
    {
        $path = tempnam(sys_get_temp_dir(), 'solana-config') . '.php';
        file_put_contents($path, "<?php return {$configArray};");

        try {
            return Bootstrap::createContainer($path)->get(SolanaRpcClient::class);
        } finally {
            unlink($path);
        }
    }
}
