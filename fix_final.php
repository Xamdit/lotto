<?php
define('BASEPATH', 'sys/');
define('APPPATH', 'app/');
define('ENVIRONMENT', 'development');

require_once BASEPATH . 'core/Common.php';

// Mock functions needed by CI libraries
function &get_config($replace = array()) {
    static $_config;
    if (!isset($_config)) {
        require APPPATH . 'config/config.php';
        $_config = array(&$config);
    }
    return $_config[0];
}
function config_item($item) {
    $config = &get_config();
    return isset($config[$item]) ? $config[$item] : FALSE;
}
function log_message($level, $message) { echo "LOG ($level): $message\n"; }

require_once BASEPATH . 'libraries/Encryption.php';

$key = getenv('encryption_key') ?: config_item('encryption_key');
$params = [
    'key' => $key,
    'driver' => 'openssl'
];

$enc = new CI_Encryption($params);
$password = '123456';
$encrypted = $enc->encrypt($password);

echo "Encrypted with CI Library: $encrypted\n";

try {
    $db = new PDO('sqlite:database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $db->prepare("UPDATE tb_users SET password_digest = :pass WHERE username = 'admin'");
    $stmt->execute([':pass' => $encrypted]);
    echo "SUCCESS: Admin password updated in database.sqlite inside container.\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
