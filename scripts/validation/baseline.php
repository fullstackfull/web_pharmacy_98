<?php

/*
 * Writes docs/final-validation/baseline.json: what exactly is being tested.
 *
 *   php scripts/validation/baseline.php <checkout of web_pharmacy_98> <checkout of syria_cosmatic_new98_app> <checkout of sellersyria_new_98_app> [<ref>]
 *
 * The ref is `origin/claude/system-validation` unless another is given. The checks of GitHub for these commits are read by
 * scripts/validation/ci.sh.
 */

use App\Services\PlatformAdmin\PlatformAdminContract;
use App\Services\Theme\ComponentCapabilityRegistry;
use App\Services\Theme\Experience\ExperienceContract;
use App\Services\Theme\ThemePortabilityService;
use Aura\Validation\Results;

(require __DIR__ . '/boot.php')();

[, $aura, $customer, $seller] = $argv + [1 => '', 2 => '', 3 => ''];
$ref = $argv[4] ?? 'origin/claude/system-validation';
$git = static fn (string $checkout, string $command): string => trim((string) shell_exec('git -C ' . escapeshellarg($checkout) . ' ' . $command)) ?: exit("$checkout: git $command says nothing\n");
$repositories = [];
foreach (['web_pharmacy_98' => $aura, 'syria_cosmatic_new98_app' => $customer, 'sellersyria_new_98_app' => $seller] as $name => $checkout) {
    $sha = $git($checkout, 'rev-parse ' . escapeshellarg($ref));
    $repositories[] = array_filter([
        'name' => $name,
        'sha' => $sha,
        'committed_at' => $git($checkout, "show -s --format=%cI $sha"),
        'version' => $name === 'web_pharmacy_98' ? '' : (preg_match('/^version:\s*(\S+)/m', $git($checkout, "show $sha:pubspec.yaml"), $version) ? $version[1] : ''),
    ]);
}
$baseline = [
    'ref' => $ref,
    'repositories' => $repositories,
    'contracts' => [
        'theme payload (schema_version)' => ComponentCapabilityRegistry::SCHEMA_VERSION,
        'theme engine' => ComponentCapabilityRegistry::CURRENT_ENGINE_VERSION,
        'theme experience (docs/theme-v2/experience-contract.json)' => ExperienceContract::SCHEMA_VERSION,
        'theme file (export and import)' => ThemePortabilityService::FORMAT_VERSION,
        'platform admin (api/platform-admin/v1)' => PlatformAdminContract::VERSION,
    ],
];
file_put_contents(dirname(__DIR__, 2) . '/' . Results::FOLDER . '/baseline.json', json_encode($baseline, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
