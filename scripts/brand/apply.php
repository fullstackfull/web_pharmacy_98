<?php

/*
 * The look of the shop, from `brand/brand.json` to every file that is drawn with it: the colours, the letters, the logo and who the shop is.
 *
 *   php scripts/brand/apply.php            writes what the brand asks for
 *   php scripts/brand/apply.php --check    writes nothing, and fails where a file is not as the brand asks
 *
 * After it: `bash scripts/build-panels.sh` and `bash scripts/build-look.sh`.
 */

require __DIR__ . '/Paint.php';
require __DIR__ . '/Brand.php';
require __DIR__ . '/Identity.php';

$root = dirname(__DIR__, 2);
$brand = new Brand($root);
$changed = $brand->redraw();

$asked = [Identity::SERVER => Identity::server($brand->brand), Identity::LOOK => Identity::look($brand->brand)];
foreach (Identity::SERVED as $kept => $served) {
    $asked[$served] = (string) file_get_contents("{$root}/brand/logo/{$kept}");
}
foreach ($asked as $file => $holds) {
    if (!is_file("{$root}/{$file}") || file_get_contents("{$root}/{$file}") !== $holds) {
        $changed[$file] = $holds;
    }
}
$missing = array_filter(Identity::letters($brand->brand), fn (string $file): bool => !is_file("{$root}/{$file}"));
foreach ($missing as $file) {
    fwrite(STDERR, "{$file} is missing: the letters of the shop are placed there by hand, with their licence beside them\n");
}

if (in_array('--check', $argv, true)) {
    foreach (array_keys($changed) as $file) {
        fwrite(STDERR, "{$file} is not as brand/brand.json asks\n");
    }
    echo count($changed) + count($missing) . " files differ\n";
    exit($changed === [] && $missing === [] ? 0 : 1);
}

foreach ($changed as $file => $text) {
    file_put_contents("{$root}/{$file}", $text);
}
echo count($changed) . " files written\n";
exit($missing === [] ? 0 : 1);
