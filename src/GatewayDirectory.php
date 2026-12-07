<?php

declare(strict_types=1);

namespace RouterIpGuide\GatewayDirectory;

/**
 * Offline registry of common RFC 1918 default router, ONT, modem, and IP camera gateways.
 */
final class GatewayDirectory
{
    /**
     * @return list<array{ip:string,vendors:string,role:string,url:string}>
     */
    public static function all(): array
    {
        return [
            ['ip' => '192.168.1.1', 'vendors' => 'Linksys, Netgear, ASUS, Ubiquiti UniFi, Zyxel', 'role' => 'Primary Home & SOHO Router Gateway', 'url' => 'https://routeripguide.com/ip/192-168-1-1'],
            ['ip' => '192.168.0.1', 'vendors' => 'TP-Link, D-Link, Tenda, Netgear N/G', 'role' => 'Consumer Wireless Router Gateway', 'url' => 'https://routeripguide.com/ip/192-168-0-1'],
            ['ip' => '10.0.0.1', 'vendors' => 'Comcast Xfinity xFi, Rogers, Shaw, Cisco', 'role' => 'ISP Class-A Private Gateway', 'url' => 'https://routeripguide.com/ip/10-0-0-1'],
            ['ip' => '192.168.1.254', 'vendors' => 'AT&T Fiber BGW210/BGW320, BT Smart Hub', 'role' => 'Fiber & DSL ISP Residential Gateway', 'url' => 'https://routeripguide.com/ip/192-168-1-254'],
            ['ip' => '192.168.100.1', 'vendors' => 'Arris SURFboard, Motorola, Netgear CM, Huawei ONT', 'role' => 'Cable Modem & Fiber ONT Diagnostics', 'url' => 'https://routeripguide.com/ip/192-168-100-1'],
            ['ip' => '192.168.50.1', 'vendors' => 'ASUS RT-AX, ROG Rapture, ZenWiFi Mesh', 'role' => 'Modern ASUS Router Default Console', 'url' => 'https://routeripguide.com/ip/192-168-50-1'],
            ['ip' => '192.168.8.1', 'vendors' => 'Huawei 4G/5G Mobile WiFi, GL.iNet Beryl/Slate', 'role' => 'Travel Router & Cellular CPE Console', 'url' => 'https://routeripguide.com/ip/192-168-8-1'],
            ['ip' => '192.168.3.1', 'vendors' => 'Huawei Home WiFi AX3, WS5200, Honor', 'role' => 'Huawei Broadband Router Portal', 'url' => 'https://routeripguide.com/ip/192-168-3-1'],
            ['ip' => '192.168.2.1', 'vendors' => 'Belkin, Telekom Speedport, Bell, SMC', 'role' => 'DSL & Legacy Broadband Gateway', 'url' => 'https://routeripguide.com/ip/192-168-2-1'],
            ['ip' => '192.168.11.1', 'vendors' => 'Buffalo AirStation, WZR/WHR Series', 'role' => 'Buffalo Router & Bridge Mode Admin', 'url' => 'https://routeripguide.com/ip/192-168-11-1'],
            ['ip' => '192.168.31.1', 'vendors' => 'Xiaomi Mi Wi-Fi, Redmi AX Series', 'role' => 'Xiaomi Router Web Interface', 'url' => 'https://routeripguide.com/ip/192-168-31-1'],
            ['ip' => '192.168.188.1', 'vendors' => 'AVM FRITZ!Repeater, Bridge Access', 'role' => 'Repeater & Mesh Extender Setup IP', 'url' => 'https://routeripguide.com/ip/192-168-188-1'],
            ['ip' => '192.168.0.254', 'vendors' => 'TP-Link Extenders, D-Link DAP APs', 'role' => 'Access Point & Range Extender IP', 'url' => 'https://routeripguide.com/ip/192-168-0-254'],
            ['ip' => '192.168.1.250', 'vendors' => 'EnGenius, Commercial Bridge Hardware', 'role' => 'Static Bridge / Repeater Management IP', 'url' => 'https://routeripguide.com/ip/192-168-1-250'],
            ['ip' => '192.168.1.2', 'vendors' => 'Ubiquiti airMAX, MikroTik, Secondary APs', 'role' => 'Bridge Device & Secondary AP IP', 'url' => 'https://routeripguide.com/ip/192-168-1-2'],
            ['ip' => '192.168.250.1', 'vendors' => 'Industrial Gateways, Managed Switches', 'role' => 'Specialty Gateway & VLAN Console', 'url' => 'https://routeripguide.com/ip/192-168-250-1'],
            ['ip' => '192.168.10.1', 'vendors' => 'Motorola, Wavlink, Trendnet Repeaters', 'role' => 'Alternate Broadband & Repeater Gateway', 'url' => 'https://routeripguide.com/ip/192-168-10-1'],
            ['ip' => '192.168.1.5', 'vendors' => 'Custom LAN Gateways & Static Local Nodes', 'role' => 'Reserved Static Host / Alternate Router', 'url' => 'https://routeripguide.com/ip/192-168-1-5'],
            ['ip' => '192.168.1.100', 'vendors' => 'IP Cameras, NVRs, Printers (DHCP Pool)', 'role' => 'Common Client / NVR Static Address', 'url' => 'https://routeripguide.com/ip/192-168-1-100'],
            ['ip' => '192.168.1.108', 'vendors' => 'Dahua, Lorex, Amcrest PoE Cameras & NVRs', 'role' => 'Surveillance Camera & Recorder Default IP', 'url' => 'https://routeripguide.com/ip/192-168-1-108'],
        ];
    }

    /**
     * Filter gateway profiles by IP prefix or vendor name.
     *
     * @return list<array{ip:string,vendors:string,role:string,url:string}>
     */
    public static function search(string $query): array
    {
        $needle = strtolower(trim($query));
        if ($needle === '') {
            return self::all();
        }
        $matches = [];
        foreach (self::all() as $entry) {
            if (
                str_contains(strtolower($entry['ip']), $needle) ||
                str_contains(strtolower($entry['vendors']), $needle) ||
                str_contains(strtolower($entry['role']), $needle)
            ) {
                $matches[] = $entry;
            }
        }
        return $matches;
    }
}
