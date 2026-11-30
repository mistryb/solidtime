<?php

declare(strict_types=1);

namespace Tests\Unit\Extensions\Auditing;

use App\Extensions\Auditing\Resolvers\CustomIpAddressResolver;
use App\Models\User;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

#[CoversClass(CustomIpAddressResolver::class)]
class CustomIpAddressResolverTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function ipAddresses(): array
    {
        return [
            'ipv4' => ['203.0.113.37', '203.0.113.0'],
            'full ipv6' => ['2001:db8:1:2:3:4:5:6', '2001:db8:1:2:3:4::'],
            'compressed ipv6 ending in one group' => ['2600:1f16:e0:8529:fc12::6', '2600:1f16:e0:8529:fc12::'],
            'short compressed ipv6' => ['2001:db8::1', '2001:db8::'],
            'ipv6 loopback' => ['::1', '::'],
        ];
    }

    #[DataProvider('ipAddresses')]
    public function test_resolve_returns_a_valid_anonymized_ip_address(string $ipAddress, string $expected): void
    {
        // Arrange
        $user = new User;
        $user->preloadedResolverData = ['ip_address' => $ipAddress];

        // Act
        $resolved = CustomIpAddressResolver::resolve($user);

        // Assert
        $this->assertSame($expected, $resolved);
        $this->assertNotFalse(filter_var($resolved, FILTER_VALIDATE_IP));
    }
}
