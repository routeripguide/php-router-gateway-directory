<?php

declare(strict_types=1);

namespace RouterIpGuide\GatewayDirectory;

/**
 * Pure-PHP IPv4 CIDR and RFC 1918 subnet helper.
 */
final class SubnetCalculator
{
    public static function isRfc1918(string $ip): bool
    {
        $long = ip2long($ip);
        if ($long === false) {
            return false;
        }
        $unsigned = sprintf('%u', $long);
        $num = (int) $unsigned;
        return ($num >= 167772160 && $num <= 184549375)     // 10.0.0.0/8
            || ($num >= 2886729728 && $num <= 2887778303)  // 172.16.0.0/12
            || ($num >= 3232235520 && $num <= 3232301055); // 192.168.0.0/16
    }

    /**
     * @return array{network:string,broadcast:string,netmask:string,prefix:int}|null
     */
    public static function describe(string $cidr): ?array
    {
        $parts = explode('/', trim($cidr), 2);
        if (count($parts) !== 2 || !ctype_digit($parts[1])) {
            return null;
        }
        $prefix = (int) $parts[1];
        $ipLong = ip2long($parts[0]);
        if ($ipLong === false || $prefix < 0 || $prefix > 32) {
            return null;
        }
        $maskLong = $prefix === 0 ? 0 : (-1 << (32 - $prefix));
        $netLong = $ipLong & $maskLong;
        $bcastLong = $netLong | (~$maskLong);
        return [
            'network' => long2ip($netLong),
            'broadcast' => long2ip($bcastLong),
            'netmask' => long2ip($maskLong),
            'prefix' => $prefix,
        ];
    }
}
