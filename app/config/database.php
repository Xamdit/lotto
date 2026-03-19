<?php
defined('BASEPATH') or exit('No direct script access allowed');

 

use Illuminate\Database\Capsule\Manager as Capsule;

$active_group  = getenv("ACTIVE_GROUP") ?: 'sqlite';
$query_builder = true;

$db['mysql'] = array(
    'dsn'          => '',
    'hostname'     => getenv('HOST_DB'),
    'username' => getenv('USER_DB'),
    'password' => getenv('PASS_DB'),
    'port' => (getenv('PORT_DB')) ? getenv('PORT_DB') : 3306,
    'database'     => getenv('NAME_DB'),
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => false,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => false,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => false,
    'compress'     => false,
    // 'stricton'     => false,
    'failover'     => array(),
    'save_queries' => true,
);
$db_driver = getenv('DB_DRIVER') ?: 'mysqli';

$db['sqlite'] = array(
    'dsn'          => ($db_driver === 'sqlite') ? 'sqlite:' . FCPATH . 'database.sqlite' : '',
    'hostname'     => ($db_driver === 'sqlite') ? '' : getenv('HOST_DB'),
    'username' => ($db_driver === 'sqlite') ? '' : getenv('USER_DB'),
    'password' => ($db_driver === 'sqlite') ? '' : getenv('PASS_DB'),
    'port' => (getenv('PORT_DB')) ? getenv('PORT_DB') : 3306,
    'database'     => ($db_driver === 'sqlite') ? FCPATH . 'database.sqlite' : getenv('NAME_DB'),
    'dbdriver'     => ($db_driver === 'sqlite') ? 'sqlite3' : 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => false,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => false,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => false,
    'compress'     => false,
    // 'stricton'     => false,
    'failover'     => array(),
    'save_queries' => true,
);

$capsule = new Capsule;

// Define which configuration to use for the main connection
$main_db_config = ($db_driver === 'sqlite') ? $db['sqlite'] : $db['mysql'];

$capsule->addConnection([
    'driver'    => ($db_driver === 'sqlite') ? 'sqlite' : 'mysql',
    'host'      => $main_db_config['hostname'],
    'database'  => $main_db_config['database'],
    'username'  => $main_db_config['username'],
    'password'  => $main_db_config['password'],
    'port'      => $main_db_config['port'],
    'charset'   => $main_db_config['char_set'],
    'collation' => $main_db_config['dbcollat'],
    'prefix'    => $main_db_config['dbprefix'],
], 'default');

// Keep front connection for compatibility, using mysql by default or adjusting if necessary
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => getenv('HOST_DB_FRONT') ?: $main_db_config['hostname'],
    'database'  => getenv('NAME_DB_FRONT') ?: $main_db_config['database'],
    'username'  => getenv('USER_DB_FRONT') ?: $main_db_config['username'],
    'password'  => getenv('PASS_DB_FRONT') ?: $main_db_config['password'],
    'port'      => getenv('PORT_DB_FRONT') ?: 3306,
    'charset'   => 'utf8',
    'collation' => 'utf8_general_ci',
    'prefix'    => '',
], 'db_front');

$capsule->setAsGlobal();
$capsule->bootEloquent();
