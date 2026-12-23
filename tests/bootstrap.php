<?php
/** Exercise the real page entry point without preloading the currency class. */
define('IS_ADMIN_FLAG', true);
error_reporting(E_ALL);
set_error_handler(function ($s, $m, $f, $l) { throw new ErrorException($m, 0, $s, $f, $l); });
$root = dirname(__DIR__) . '/files/zc_plugins/BulkDeleteCustomers/v1.0.6';
$temp = sys_get_temp_dir() . '/bdc-bootstrap-' . bin2hex(random_bytes(8));
mkdir($temp . '/includes/classes', 0700, true);
$start = getcwd();
try {
    file_put_contents($temp . '/includes/application_top.php', <<<'FIXTURE'
<?php
// Minimal Zen Cart bootstrap: currencies is intentionally NOT preloaded.

define('DIR_WS_INCLUDES', 'includes/');
define('DIR_WS_CLASSES', 'includes/classes/');
define('DIR_FS_CATALOG', getcwd() . '/');
define('CHARSET', 'utf-8');
define('HTML_PARAMS', 'lang="en"');
define('FILENAME_CUSTOMERS', 'customers');
define('FILENAME_BULK_DELETE_CUSTOMERS', 'bulk_delete_customers');
foreach (['CUSTOMERS', 'CUSTOMERS_INFO', 'ORDERS'] as $t) { define('TABLE_' . $t, strtolower($t)); }
$_SESSION = ['admin_id' => 1, 'securityToken' => 'fixture'];
$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = [];
$_GET = $request + ['q' => "O'Brien + Muller", 'ip' => '192.0'];
function zen_is_superuser() { return true; }
function zen_db_input($value) { return addslashes($value); }
function zen_href_link($page, $params = '') { return 'index.php?cmd=' . $page . ($params ? '&amp;' . str_replace('&', '&amp;', $params) : ''); }
function zen_draw_form($name, $action, $params = '', $method = 'post', $attrs = '') { return '<form name="' . $name . '" method="' . $method . '" action="' . zen_href_link($action, $params) . '" ' . $attrs . '>'; }
$db = new class {
    public function Execute($sql) {
        return strpos($sql, 'SELECT COUNT(*) AS total') === 0 ? (object)['fields' => ['total' => 106]] : [];
    }
};
FIXTURE
    );
    file_put_contents($temp . '/includes/classes/currencies.php', '<?php class currencies { public function __construct() { $GLOBALS["bdc_currency_loaded"] = true; } }');
    foreach (['admin_html_head.php', 'header.php', 'footer.php', 'application_bottom.php'] as $f) { file_put_contents($temp . '/includes/' . $f, '<?php'); }
    file_put_contents($temp . '/includes/header.php', '<?php $pages = []; $page = 777;');
    define('BDC_IP_COLUMN', 'Translated address');
    $request = ['page' => 2, 'q' => "O'Brien + Müller & Co (100%)", 'ip' => '192.0', 'orders' => 'any',
        'from' => '2026-01-01', 'to' => '2026-01-03', 'sort' => 'oldest', 'signal' => 'never'];
    chdir($temp);
    if (class_exists('currencies', false)) { throw new RuntimeException('Test must start with currency class unloaded'); }
    ob_start();
    require $root . '/admin/bulk_delete_customers.php';
    $html = ob_get_clean();
    if (empty($GLOBALS['bdc_currency_loaded']) || strpos($html, BDC_NO_RESULTS) === false || strpos($html, '</html>') === false) {
        throw new RuntimeException('Admin page bootstrap failed');
    }
    foreach (['Page 2 of 3', '<th>Translated address</th>', 'Review selected'] as $expected) {
        if (!str_contains($html, $expected)) { throw new RuntimeException('Missing ' . $expected); }
    }
    foreach (['Previous' => 1, 'Next' => 3] as $label => $number) {
        if (!preg_match('/href="([^"]+)">' . $label . '<\/a>/', $html, $match)) {
            throw new RuntimeException('Missing ' . $label);
        }
        parse_str(parse_url(html_entity_decode($match[1]), PHP_URL_QUERY), $params);
        foreach (['page' => $number] + $request as $key => $value) {
            if (($params[$key] ?? null) !== (string)$value) {
                throw new RuntimeException("$label lost $key");
            }
        }
    }
    foreach (['&amp;amp;', '<title>', 'includes/stylesheet.css'] as $duplicate) {
        if (str_contains($html, $duplicate)) { throw new RuntimeException('Unexpected ' . $duplicate); }
    }
    echo "Admin page bootstrap passed with currency class initially unloaded.\n";
} finally {
    chdir($start);
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($temp, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($temp);
}
