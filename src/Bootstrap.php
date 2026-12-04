<?php declare(strict_types=1);

namespace SanderMuller\SolanaPhpSdk;

use Illuminate\Container\Container;
use SanderMuller\SolanaPhpSdk\Enum\Network;
use SanderMuller\SolanaPhpSdk\Programs\SnsProgram;
use SanderMuller\SolanaPhpSdk\Rpc\TransportFactory;
use SanderMuller\SolanaPhpSdk\Services\SolanaRpcClient;
use ValueError;

final class Bootstrap
{
    public static function createContainer(string $configPath): Container
    {
        // Load configuration
        Config::load($configPath);

        $container = Container::getInstance();
        $container->singleton(SolanaRpcClient::class, static function (): SolanaRpcClient {
            $network = Config::get('network');
            $transportConfig = Config::get('transport');
            /**
             * @var array{
             *     mode?: string,
             *     urls?: list<string>,
             *     headers?: array<string, string>,
             *     timeout?: float|int,
             *     retry?: array{max_attempts?: int, base_delay_ms?: int, max_delay_ms?: int}|null,
             * }|null $transportConfig
             */
            $transport = is_array($transportConfig)
                ? TransportFactory::fromConfig($transportConfig)
                : null;

            return new SolanaRpcClient(
                self::network($network),
                $transport,
            );
        });
        $container->bind(SnsProgram::class, static fn (): SnsProgram => new SnsProgram());

        return $container;
    }

    /**
     * A published Laravel config usually holds the network as its string value,
     * for example from `Network::DEVNET->value` or an environment variable.
     *
     * @throws ValueError for a name that is not a Network case
     */
    private static function network(mixed $configured): Network
    {
        if ($configured instanceof Network) {
            return $configured;
        }

        if (is_string($configured)) {
            return Network::from($configured);
        }

        return Network::MAINNET;
    }
}
