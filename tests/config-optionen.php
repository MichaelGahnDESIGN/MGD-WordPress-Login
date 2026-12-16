<?php
/** config/optionen.json: Katalog gültig, Standardwerte = Plugin-Standard, Export/Import-Rundreise, kein Geheimnis, Manipulation, Rollback. */
declare(strict_types=1);

define('ABSPATH', __DIR__);
define('MGD_LOGIN_URL', 'http://localhost/');
define('MGD_LOGIN_VERSION', '2.5.6');
function sanitize_key($k) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $k)); }
function sanitize_text_field($t) { return trim(strip_tags((string) $t)); }
function apply_filters($h, $v) { return $v; }
function absint($v) { return abs((int) $v); }
function wp_attachment_is_image($id) { return true; }
function sanitize_hex_color($c) { return preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $c) ? $c : ''; }
function wp_kses($t, $a) { return (string) $t; }
function wp_strip_all_tags($t) { return strip_tags((string) $t); }

$root = dirname(__DIR__) . '/mgd-wordpress-login/';
require $root . 'includes/class-mgd-login-templates.php';
require $root . 'includes/class-mgd-login-styles.php';
require $root . 'includes/class-mgd-login-settings.php';
spl_autoload_register(static function (string $c) use ($root): void {
    $p = 'Mgd\\WordPressLogin\\Kit\\';
    if (str_starts_with($c, $p)) {
        $f = $root . 'includes/Kit/' . str_replace('\\', '/', substr($c, strlen($p))) . '.php';
        if (is_file($f)) {
            require $f;
        }
    }
});
function check(bool $ok, string $name): void
{
    if (!$ok) {
        fwrite(STDERR, 'FAIL ' . $name . "\n");
        exit(1);
    }
}

use Mgd\WordPressLogin\Kit\Config\{Blocklist, ConfigFile, ConfigService, ConfigStore, OptionCatalog};

$cat = OptionCatalog::fromJson((string) file_get_contents($root . 'config/optionen.json'));
check($cat !== null, 'Katalog gültig');
check($cat->product === 'mgd-wordpress-login', 'Produkt passt zu Setup::tools');
foreach ($cat->ids() as $id) {
    check(!Blocklist::id($id), 'Sperrliste: ' . $id);
}
// Standardwerte + Auswahlen wie im Plugin (eine Wahrheit)
$defaults = MGD_Login_Settings::defaults();
foreach ($cat->exportable() as $id) {
    check(array_key_exists($id, $defaults), 'Option bekannt: ' . $id);
    check($defaults[$id] === $cat->option($id)['default'], 'Standard gleich: ' . $id);
}
check($cat->option('template')['enum'] === array_keys(MGD_Login_Templates::all()), 'alle Layouts im Katalog');
check($cat->option('font')['enum'] === array_keys(MGD_Login_Settings::fonts()), 'Schriften gleich');
check($cat->option('bg_mode')['enum'] === array_keys(MGD_Login_Settings::bg_modes()), 'Bild Arten gleich');
check($cat->option('bg_pos')['enum'] === array_keys(MGD_Login_Settings::bg_positions()), 'Bild Positionen gleich');
// nix was aussperrt oder Fremdes einschleust
foreach (['custom_css', 'footer', 'title', 'subtitle', 'delete_data', 'logo_id', 'bg_id'] as $id) {
    check(!in_array($id, $cat->exportable(), true), 'nicht exportierbar: ' . $id);
}

final class Mem implements ConfigStore
{
    public array $v = [];
    public array $s = [];
    public function values(): array { return $this->v; }
    public function save(array $values): bool { $this->v = $values; return true; }
    public function snapshots(): array { return $this->s; }
    public function saveSnapshots(array $snapshots): bool { $this->s = $snapshots; return true; }
}
$clean = static fn (array $w): ?array => MGD_Login_Settings::sanitize($w);
$mine = ['template' => 'neon', 'accent' => '#112233', 'logo_height' => 120, 'animation' => 0, 'hide_back' => 1, 'particles' => 'snow', 'speed' => 150];
$secret = ['custom_css' => '.x{content:"GEHEIM"}', 'footer' => 'GEHEIM', 'title' => 'GEHEIM', 'delete_data' => 1, 'logo_id' => 7];

// Export hier
$st = new Mem();
$st->v = array_merge($defaults, $mine, $secret);
$r = (new ConfigService($cat, $st, null, $clean))->export('wordpress', '2.5.6');
check($r['skipped'] === [], 'nix übersprungen');
foreach ($mine as $k => $v) {
    check(($r['file']['options'][$k] ?? null) === $v, 'im Export: ' . $k);
}
check(array_keys($r['file']['options']) === $cat->exportable(), 'nur Katalog im Export');
$json = ConfigFile::toJson($r['file']);
check(!str_contains($json, 'GEHEIM') && !str_contains($json, '@'), 'kein Geheimnis in der Datei');

// Import auf frischem System
$st2 = new Mem();
$st2->v = $defaults;
$svc2 = new ConfigService($cat, $st2, null, $clean);
$p = $svc2->previewFile($json, 'wordpress');
check($p['ok'], 'Datei-Vorschau ok');
$f = ConfigFile::parse($json)['file'];
$a = $svc2->apply($f['options'], $p['revision'], array_column($p['changes'], 'id'));
check($a['ok'], 'Import ok');
foreach ($mine as $k => $v) {
    check($st2->v[$k] === $v, 'übernommen: ' . $k);
}
foreach (array_keys($secret) as $k) {
    check($st2->v[$k] === $defaults[$k], 'unangetastet: ' . $k);
}
// veränderte Datei + gesperrte Option
check(!$svc2->previewFile(str_replace('"neon"', '"glass"', $json), 'wordpress')['ok'], 'veränderte Datei abgelehnt');
foreach ($secret as $k => $v) {
    check(!$svc2->preview([$k => $v], '')['ok'], 'Patch abgelehnt: ' . $k);
}
// Rollback
check($svc2->rollback($a['snapshot'])['ok'], 'Rollback');
foreach (array_keys($mine) as $k) {
    check($st2->v[$k] === $defaults[$k], 'zurück: ' . $k);
}
echo "ok\n";
