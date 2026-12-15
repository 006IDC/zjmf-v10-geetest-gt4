<?php
// Run the actual upgrade with a synthetic registry. Unexpected writes fail the test.
namespace app\common\lib { class Plugin {} }
namespace think\facade {
    final class Db
    {
        public static $registry;
        private $table;
        private $filters = [];
        public static function name($table)
        {
            $query = new self();
            $query->table = $table;
            return $query;
        }
        public function where($key, $value) { $this->filters[$key] = $value; return $this; }
        public function field($fields) { return $this; }
        public function find() { return self::$registry; }
    }
}
namespace {
    use think\facade\Db;
    require __DIR__ . '/../geetest_captcha/GeetestCaptcha.php';

    $plugin = new \captcha\geetest_captcha\GeetestCaptcha();
    foreach ([0, 1] as $enabled) {
        $custom = ['custom' => 'site-specific', 'language' => 'site-locale'];
        $custom += ['verification_mode' => 'slide', 'token_ttl' => '300', 'captcha_id' => 'fixture'];
        $expected = ['id' => 7, 'name' => 'GeetestCaptcha', 'version' => '1.3.6',
            'status' => $enabled, 'config' => json_encode($custom)];
        Db::$registry = $expected;
        for ($pass = 0; $pass < 2; $pass++) {
            if ($plugin->upgrade() !== true || Db::$registry !== $expected) {
                throw new RuntimeException('Upgrade changed status or custom settings');
            }
        }
        foreach (['{"captcha_id":"fixture",', 'null', '"invalid"', 'false', '   '] as $raw) {
            Db::$registry['config'] = $raw;
            $before = Db::$registry;
            if ($plugin->upgrade() !== false || Db::$registry !== $before) {
                throw new RuntimeException('Invalid configuration must block upgrade without replacement');
            }
        }
        foreach (['', '{}', '[]'] as $raw) {
            Db::$registry['config'] = $raw;
            if ($plugin->upgrade() !== true || Db::$registry['config'] !== $raw) {
                throw new RuntimeException('Runtime defaults must not rewrite the original configuration');
            }
        }
    }
    echo "PASS enabled and disabled upgrades preserve configuration\n";
}
