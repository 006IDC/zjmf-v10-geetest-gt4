<?php

namespace captcha\geetest_captcha;

use app\common\lib\Plugin;
use captcha\geetest_captcha\logic\GeetestCaptchaLogic;
use think\facade\Db;

/**
 * GeeTest CAPTCHA v4 integration for ZJMF-CBAP V10.
 */
class GeetestCaptcha extends Plugin
{
    public $info = [
        'name'        => 'GeetestCaptcha',
        'title'       => '极验行为验证第四代',
        'description' => '极验行为验证第四代，支持 V10 统一验证码场景、服务端二次校验、一次性 Token 与限流防爆破',
        'author'      => 'Open Source Community',
        'version'     => '1.0.0',
    ];

    public function install()
    {
        return true;
    }

    public function upgrade()
    {
        // Defaults belong to the settings form and runtime. Never rewrite site configuration.
        $row = Db::name('plugin')->where('module', 'captcha')->where('name', $this->info['name'])
            ->field('config')->find();
        $raw = (string) ($row['config'] ?? '');
        return $raw === '' || is_array(json_decode($raw, true));
    }

    public function uninstall()
    {
        try {
            $selected = configuration('captcha_plugin') ?? 'TpCaptcha';
            if (is_string($selected) && strcasecmp($selected, $this->info['name']) === 0) {
                throw new \RuntimeException('当前系统仍选择极验');
            }
            if (!$this->hasReplacement($selected)) {
                throw new \RuntimeException('当前验证码不可用');
            }
        } catch (\Throwable $e) {
            throw new \RuntimeException('未卸载极验。请先在安全设置中切换到已启用的 TpCaptcha，确认验证码可用后再卸载。', 0, $e);
        }
        return true;
    }

    // Resolve once without instantiating the provider or calling its external service.
    private function hasReplacement($name): bool
    {
        if (!is_string($name) || trim($name) === '') {
            return false;
        }
        $class = get_plugin_class($name, 'captcha');
        if (!is_string($class) || substr($class, strrpos($class, '\\') + 1) !== $name
            || is_a($class, self::class, true) || !is_subclass_of($class, Plugin::class)) {
            return false;
        }
        $provider = new \ReflectionClass($class);
        if (!$provider->isInstantiable()) {
            return false;
        }
        foreach (['Describe', 'DescribeAdmin', 'Verify'] as $suffix) {
            $method = $provider->getMethod($name . $suffix);
            if (!$method->isPublic() || $method->isStatic() || $method->name !== $name . $suffix) {
                return false;
            }
        }
        // V10 holds the uninstall transaction until it removes this plugin.
        $rows = Db::name('plugin')->where('module', 'captcha')->where('name', $name)
            ->field('id,module,name,status')->lock(true)->limit(2)->select()->toArray();
        return count($rows) === 1 && $rows[0]['module'] === 'captcha' && $rows[0]['name'] === $name
            && (string) $rows[0]['status'] === '1' && (int) $rows[0]['id'] > 0;
    }

    public function GeetestCaptchaDescribe()
    {
        return $this->logic()->describe(false);
    }

    public function GeetestCaptchaDescribeAdmin()
    {
        return $this->logic()->describe(true);
    }

    public function GeetestCaptchaVerify($param)
    {
        return $this->logic()->verify(is_array($param) ? $param : []);
    }

    private function logic()
    {
        return new GeetestCaptchaLogic($this->getConfig());
    }
}
