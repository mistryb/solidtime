<?php

declare(strict_types=1);

namespace App\Extensions\Auditing\Resolvers;

use Illuminate\Support\Facades\Request;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Contracts\Resolver;

class CustomIpAddressResolver implements Resolver
{
    /**
     * Zeroes the last octet of an IPv4 address and the last two groups of an IPv6 address.
     *
     * Works on the binary form, so compressed IPv6 addresses (like "2001:db8::1") stay valid.
     */
    private static function anonymizeIpAddress(string $ipAddress): string
    {
        $packed = @inet_pton($ipAddress);
        if ($packed === false) {
            return $ipAddress;
        }

        $zeroedBytes = strlen($packed) === 4 ? 1 : 4;
        $anonymized = inet_ntop(substr($packed, 0, -$zeroedBytes).str_repeat("\0", $zeroedBytes));

        return $anonymized === false ? $ipAddress : $anonymized;
    }

    public static function resolve(Auditable $auditable): string
    {
        $ip = $auditable->preloadedResolverData['ip_address'] ?? Request::ip();

        if ($ip !== null) {
            $ip = self::anonymizeIpAddress($ip);
        }

        return $ip;
    }
}
