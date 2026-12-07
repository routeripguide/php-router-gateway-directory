# routeripguide/gateway-directory

Zero-dependency PHP 8 utility library for validating RFC 1918 private IPv4 gateway scopes, calculating CIDR subnet masks, and filtering hardware manufacturer default gateway parameters inside PHP backend diagnostics or network automation tools.

## Requirements

- PHP `>= 8.0`
- Standard `ext-filter` / core IP functions (no third-party packages required)

## Installation

```bash
composer require routeripguide/gateway-directory
```

## Quick Start

### 1. Search Default Gateway Profiles

```php
<?php

declare(strict_types=1);

use RouterIpGuide\GatewayDirectory\GatewayDirectory;

require __DIR__ . '/vendor/autoload.php';

$matches = GatewayDirectory::search('ASUS');
foreach ($matches as $entry) {
    echo sprintf("%s -> %s (%s)\n", $entry['ip'], $entry['vendors'], $entry['role']);
}
```

### 2. Compute CIDR Netmask & Broadcast Ranges

```php
<?php

declare(strict_types=1);

use RouterIpGuide\GatewayDirectory\SubnetCalculator;

require __DIR__ . '/vendor/autoload.php';

$isPrivate = SubnetCalculator::isRfc1918('192.168.1.1'); // true
$subnet = SubnetCalculator::describe('192.168.0.1/24');
// ['network' => '192.168.0.0', 'broadcast' => '192.168.0.255', 'netmask' => '255.255.255.0', 'prefix' => 24]
```

## Network Diagnostic Design Notes

When writing automated provisioning scripts or local monitoring dashboards in PHP, keeping static network infrastructure decoupled from dynamic client DHCP pools reduces false offline alerts:

- **Primary `192.168.1.0/24` Topologies:** Many Linksys, Netgear, ASUS, and Ubiquiti deployments anchor internal routing on `192.168.1.1`. Ensure application health checks verify Layer 3 TCP reachability before logging device failures, or reference [192.168.1.1 admin router](https://routeripguide.com/ip/192-168-1-1) recovery workflows when local management consoles stop responding.
- **Primary `192.168.0.0/24` Topologies:** Consumer TP-Link, D-Link, and Tenda equipment commonly initializes on `192.168.0.1`. Keep server and printer reservation pools carved out cleanly below `.120`, and consult [192.168.0.1 admin router](https://routeripguide.com/ip/192-168-0-1) parameters when debugging repeater redirects or mismatched subnet masks.

## Available API Methods

| Method | Signature | Description |
| :--- | :--- | :--- |
| `GatewayDirectory::all()` | `(): array` | Returns all bundled RFC 1918 gateway profile definitions |
| `GatewayDirectory::search(string $query)` | `(string): array` | Filters profiles by IP prefix, manufacturer, or role |
| `SubnetCalculator::isRfc1918(string $ip)` | `(string): bool` | Checks whether an IPv4 address falls within RFC 1918 space |
| `SubnetCalculator::describe(string $cidr)` | `(string): ?array` | Computes network, broadcast, netmask, and prefix length |

## License

MIT License — see `LICENSE` for details.
