<?php
define('BASEPATH', 'sys/');
define('APPPATH', 'app/');
define('FCPATH', __DIR__ . '/');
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

// Setup Eloquent (Capsule) as in app/config/database.php
require APPPATH . 'vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;

$db_driver = getenv('DB_DRIVER') ?: 'sqlite';
$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => FCPATH . 'database.sqlite',
    'prefix'    => '',
], 'default');

$capsule->setAsGlobal();
$capsule->bootEloquent();

$schema = Capsule::schema();

echo "Starting schema restoration for Lotto tables...\n";

// 1. tb_lotto_group
if (!$schema->hasTable('tb_lotto_group')) {
    $schema->create('tb_lotto_group', function ($table) {
        $table->increments('lotto_group_id');
        $table->string('group_name');
        $table->integer('reward_group_id')->nullable();
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_group\n";
}

// 2. tb_lotto_reward_type
if (!$schema->hasTable('tb_lotto_reward_type')) {
    $schema->create('tb_lotto_reward_type', function ($table) {
        $table->increments('id');
        $table->integer('reward_group_id');
        $table->string('reward_name');
        $table->string('description')->nullable();
    });
    echo "Created tb_lotto_reward_type\n";
}

// 3. tb_lotto_type
if (!$schema->hasTable('tb_lotto_type')) {
    $schema->create('tb_lotto_type', function ($table) {
        $table->increments('id');
        $table->integer('lotto_group_id');
        $table->integer('reward_group_id');
        $table->string('lotto_name');
        $table->string('lotto_period')->nullable();
        $table->string('lotto_date_open')->nullable();
        $table->string('reward_time')->nullable();
        $table->string('time_close')->nullable();
        $table->timestamp('date_created')->nullable();
        $table->integer('admin_id')->nullable();
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_type\n";
}

// 4. tb_lotto_reward_config
if (!$schema->hasTable('tb_lotto_reward_config')) {
    $schema->create('tb_lotto_reward_config', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type');
        $table->integer('rate_set_id')->nullable();
        $table->integer('rate_list_id')->nullable();
        $table->integer('lotto_reward_type');
        $table->decimal('play_min', 15, 2)->default(0);
        $table->decimal('play_max', 15, 2)->default(0);
        $table->decimal('limit_number', 15, 2)->default(0);
        $table->decimal('figth_max', 15, 2)->default(0);
        $table->decimal('reward', 15, 2)->default(0);
        $table->decimal('comm_rate', 15, 2)->default(0);
        $table->decimal('partner_rate', 15, 2)->default(0);
        $table->integer('use_flag')->default(1);
    });
    echo "Created tb_lotto_reward_config\n";
}

// 5. tb_lotto_number_data
if (!$schema->hasTable('tb_lotto_number_data')) {
    $schema->create('tb_lotto_number_data', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type');
        $table->integer('flag')->default(1);
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
    });
    echo "Created tb_lotto_number_data\n";
}

// 6. tb_lotto_number_dtl
if ($schema->hasTable('tb_lotto_number_dtl')) {
    $schema->drop('tb_lotto_number_dtl');
}
if (!$schema->hasTable('tb_lotto_number_dtl')) {
    $schema->create('tb_lotto_number_dtl', function ($table) {
        $table->increments('id');
        $table->integer('data_id');
        $table->integer('user_id');
        $table->integer('lotto_type');
        $table->string('numbers');
        $table->integer('lotto_reward_type');
        $table->decimal('amount', 15, 2)->default(0);
        $table->decimal('received', 15, 2)->default(0);
        $table->decimal('send', 15, 2)->default(0);
        $table->decimal('comm', 15, 2)->default(0);
        $table->decimal('reward', 15, 2)->default(0);
        $table->decimal('winner_amount', 15, 2)->default(0);
        $table->integer('winner_flg')->default(0);
        $table->integer('order_id')->nullable();
        $table->integer('flag')->default(1);
        $table->date('lotto_date')->nullable();
    });
    echo "Created tb_lotto_number_dtl\n";
}

// 7. tb_lotto_result
if ($schema->hasTable('tb_lotto_result')) {
    $schema->drop('tb_lotto_result');
}
if (!$schema->hasTable('tb_lotto_result')) {
    $schema->create('tb_lotto_result', function ($table) {
        $table->increments('id');
        $table->integer('lotto_type');
        $table->string('special')->nullable();
        $table->string('three_up')->nullable();
        $table->string('three_tod')->nullable();
        $table->string('three_front')->nullable();
        $table->string('three_back')->nullable();
        $table->string('two_up')->nullable();
        $table->string('two_down')->nullable();
        $table->string('run_up')->nullable();
        $table->string('run_down')->nullable();
        $table->string('label')->nullable();
        $table->decimal('award_price', 15, 2)->nullable();
        $table->decimal('award_special', 15, 2)->nullable();
        $table->date('result_date')->nullable();
        $table->integer('flag')->default(1);
        $table->timestamp('updated_at')->nullable();
    });
    echo "Created tb_lotto_result\n";
}

// 8. tb_lotto_rate_list
if (!$schema->hasTable('tb_lotto_rate_list')) {
    $schema->create('tb_lotto_rate_list', function ($table) {
        $table->increments('id');
        $table->integer('set_id');
        $table->integer('reward_type');
        $table->decimal('reward', 15, 2);
        $table->decimal('comm_rate', 15, 2);
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_rate_list\n";
}

// 9. tb_lotto_list_set
if (!$schema->hasTable('tb_lotto_list_set')) {
    $schema->create('tb_lotto_list_set', function ($table) {
        $table->increments('id');
        $table->integer('lotto_group_id');
        $table->string('name_set');
        $table->integer('rate_order');
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_list_set\n";
}

// 10. tb_lotto_date
if (!$schema->hasTable('tb_lotto_date')) {
    $schema->create('tb_lotto_date', function ($table) {
        $table->increments('id');
        $table->date('date_closed');
        $table->integer('lotto_type');
    });
    echo "Created tb_lotto_date\n";
}

// 11. tb_lotto_deprive
if (!$schema->hasTable('tb_lotto_deprive')) {
    $schema->create('tb_lotto_deprive', function ($table) {
        $table->increments('id');
        $table->integer('user_id')->nullable();
        $table->integer('lotto_type');
        $table->integer('lotto_reward_type')->nullable();
        $table->date('lotto_date')->nullable();
        $table->string('number')->nullable();
        $table->decimal('price_limit', 15, 2)->default(0);
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_deprive\n";
}

// 12. tb_finance_history
if (!$schema->hasTable('tb_finance_history')) {
    $schema->create('tb_finance_history', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type_id')->nullable();
        $table->integer('trans_type')->nullable();
        $table->timestamp('trans_date')->nullable();
        $table->decimal('withdraw', 15, 2)->default(0);
        $table->decimal('deposit', 15, 2)->default(0);
        $table->decimal('balance', 15, 2)->default(0);
        $table->text('note')->nullable();
        $table->integer('create_user')->nullable();
        $table->integer('order_id')->nullable();
        $table->integer('sts')->default(1);
    });
    echo "Created tb_finance_history\n";
}

// 13. tb_lotto_winner
if (!$schema->hasTable('tb_lotto_winner')) {
    $schema->create('tb_lotto_winner', function ($table) {
        $table->increments('id');
        $table->integer('member_id');
        $table->string('member_name')->nullable();
        $table->string('number')->nullable();
        $table->string('name')->nullable();
        $table->string('deprive')->nullable();
        $table->text('description')->nullable();
        $table->decimal('amount', 15, 2)->default(0);
        $table->decimal('reward', 15, 2)->default(0);
        $table->decimal('price', 15, 2)->default(0);
        $table->integer('lotto_type');
        $table->integer('lotto_reward_type');
        $table->integer('member_log')->nullable();
        $table->integer('user_add')->nullable();
        $table->timestamp('date_time_add')->nullable();
        $table->timestamp('process_time')->nullable();
        $table->integer('flag')->default(1);
        $table->integer('lotto_result_id')->nullable();
        $table->string('round')->nullable();
        $table->timestamp('date_time_closed')->nullable();
        $table->date('result_date')->nullable();
        $table->string('time')->nullable();
        $table->string('label')->default('general');
    });
    echo "Created tb_lotto_winner\n";
}

// 14. tb_figth_number
if (!$schema->hasTable('tb_figth_number')) {
    $schema->create('tb_figth_number', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type_id');
        $table->integer('reward_type_id');
        $table->date('lotto_date')->nullable();
        $table->string('figth_number')->nullable();
        $table->decimal('fight_amount', 15, 2)->default(0);
        $table->integer('create_user')->nullable();
        $table->integer('sts')->default(1);
    });
    echo "Created tb_figth_number\n";
}

// 15. tb_lotto_reward_config_limit
if (!$schema->hasTable('tb_lotto_reward_config_limit')) {
    $schema->create('tb_lotto_reward_config_limit', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type');
        $table->integer('lotto_reward_type');
        $table->decimal('play_min', 15, 2)->default(0);
        $table->decimal('play_max', 15, 2)->default(0);
        $table->decimal('reward', 15, 2)->default(0);
        $table->decimal('comm_rate', 15, 2)->default(0);
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_reward_config_limit\n";
}

// 16. tb_lotto_reward_config_temp
if (!$schema->hasTable('tb_lotto_reward_config_temp')) {
    $schema->create('tb_lotto_reward_config_temp', function ($table) {
        $table->increments('id');
        $table->integer('user_id');
        $table->integer('lotto_type');
        $table->integer('lotto_reward_type');
        $table->decimal('play_min', 15, 2)->default(0);
        $table->decimal('play_max', 15, 2)->default(0);
        $table->decimal('reward', 15, 2)->default(0);
        $table->decimal('comm_rate', 15, 2)->default(0);
        $table->integer('sts')->default(1);
    });
    echo "Created tb_lotto_reward_config_temp\n";
}

// SEEDING basic data to make it functional
echo "Seeding basic data...\n";

// Seed tb_lotto_group
Capsule::table('tb_lotto_group')->insertOrIgnore([
    ['lotto_group_id' => 1, 'group_name' => 'หวยรัฐบาล', 'reward_group_id' => 1, 'sts' => 1],
    ['lotto_group_id' => 2, 'group_name' => 'หวยหุ้น', 'reward_group_id' => 1, 'sts' => 1],
]);

// Seed tb_lotto_reward_type (based on Calculratelottoall.php)
Capsule::table('tb_lotto_reward_type')->insertOrIgnore([
    ['id' => 1, 'reward_group_id' => 1, 'reward_name' => '3tong', 'description' => '3 ตัวตรง'],
    ['id' => 2, 'reward_group_id' => 1, 'reward_name' => '3tod', 'description' => '3 ตัวโต๊ด'],
    ['id' => 3, 'reward_group_id' => 1, 'reward_name' => '2up', 'description' => '2 ตัวบน'],
    ['id' => 4, 'reward_group_id' => 1, 'reward_name' => 'runup', 'description' => 'วิ่งบน'],
    ['id' => 5, 'reward_group_id' => 1, 'reward_name' => '2down', 'description' => '2 ตัวล่าง'],
    ['id' => 6, 'reward_group_id' => 1, 'reward_name' => 'rundown', 'description' => 'วิ่งล่าง'],
    ['id' => 7, 'reward_group_id' => 1, 'reward_name' => '3down', 'description' => '3 ตัวล่าง'],
]);

// Seed tb_lotto_type
Capsule::table('tb_lotto_type')->insertOrIgnore([
    ['id' => 1, 'lotto_group_id' => 1, 'reward_group_id' => 1, 'lotto_name' => 'หวยรัฐบาล', 'sts' => 1],
]);

// Seed tb_lotto_reward_config for admin (user_id = 1)
Capsule::table('tb_lotto_reward_config')->insertOrIgnore([
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 1, 'use_flag' => 1],
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 2, 'use_flag' => 1],
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 3, 'use_flag' => 1],
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 4, 'use_flag' => 1],
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 5, 'use_flag' => 1],
    ['user_id' => 1, 'lotto_type' => 1, 'lotto_reward_type' => 6, 'use_flag' => 1],
]);

echo "Schema restoration and seeding complete!\n";
