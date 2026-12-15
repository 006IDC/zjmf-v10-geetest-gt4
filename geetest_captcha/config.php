<?php

// V10 setting() and settingPost() already loaded the plugin row.
// getDefaultConfig() also includes this file, with an empty config.
$savedKey = (string) (json_decode(is_array($plugin ?? null) ? (string) ($plugin['config'] ?? '') : '', true)['captcha_key'] ?? '');
$environmentId = getenv('GEETEST_CAPTCHA_ID');
$environmentKey = getenv('GEETEST_CAPTCHA_KEY');
$validEnvironmentId = is_string($environmentId) && preg_match('/^[A-Za-z0-9]{32}$/', trim($environmentId)) === 1;
$validEnvironmentKey = is_string($environmentKey) && preg_match('/^[A-Za-z0-9]{32}$/', trim($environmentKey)) === 1;
$saveError = '';
if (!empty($config) && is_array($config)) {
    $submittedId = trim((string) ($config['captcha_id'] ?? ''));
    $submittedKey = trim((string) ($config['captcha_key'] ?? ''));
    if ($environmentId !== false && $environmentId !== '' && !$validEnvironmentId) {
        $saveError = '请修正覆盖当前配置的 GEETEST_CAPTCHA_ID 环境变量';
    } elseif ($environmentKey !== false && $environmentKey !== '' && !$validEnvironmentKey) {
        $saveError = '请修正覆盖当前配置的 GEETEST_CAPTCHA_KEY 环境变量';
    } elseif ($submittedId !== '' && preg_match('/^[A-Za-z0-9]{32}$/', $submittedId) !== 1) {
        $saveError = 'Captcha ID 必须是 32 位字母或数字';
    } elseif ($submittedId === '' && !$validEnvironmentId) {
        $saveError = '请填写 Captcha ID，或设置有效的 GEETEST_CAPTCHA_ID 环境变量';
    } elseif ($submittedKey !== '' && preg_match('/^[A-Za-z0-9]{32}$/', $submittedKey) !== 1) {
        $saveError = 'Captcha Key 必须是 32 位字母或数字';
    } elseif ($submittedKey === '' && preg_match('/^[A-Za-z0-9]{32}$/', $savedKey) !== 1 && !$validEnvironmentKey) {
        $saveError = '请填写 Captcha Key，或设置有效的 GEETEST_CAPTCHA_KEY 环境变量';
    }
    unset($config['_plugin_config_error'], $submittedKey);
}
unset($savedKey, $environmentKey);

return [
    'module_name' => [
        'title' => '名称',
        'type'  => 'text',
        'value' => '极验行为验证第四代',
        'tip'   => '验证码插件显示名称。停用或卸载本插件前，请先在原生安全设置切换到其他已安装启用的验证码，并从实际业务入口重新获取验证码、完成验证，确认可用后再停用或卸载。',
        'size'  => 300,
    ],
    'captcha_id' => [
        'title'   => 'Captcha ID',
        'type'    => 'text',
        'value'   => '',
        'tip'     => '极验第四代后台获取的 32 位验证 ID（可在服务器使用 GEETEST_CAPTCHA_ID 环境变量覆盖）',
        'size'    => 360,
        'rule'    => [
            'require'  => !$validEnvironmentId,
            'alphaNum' => true,
        ],
        'message' => [
            'require'  => 'Captcha ID 不能为空',
            'alphaNum' => 'Captcha ID 只能包含字母和数字',
        ],
    ],
    'captcha_key' => [
        'title'      => 'Captcha Key',
        'type'       => 'password',
        'value'      => '',
        'tip'        => '首次配置请填写极验第四代后台提供的 32 位字母或数字密钥（可由 GEETEST_CAPTCHA_KEY 环境变量覆盖）。已保存的密钥不回显，留空保留，填写新值即更新。',
        'size'       => 360,
        'write_only' => true,
        'rule'       => ['alphaNum' => true],
        'message'    => ['alphaNum' => 'Captcha Key 只能包含字母和数字'],
    ],
    'token_ttl' => [
        'title'   => '验证结果有效期',
        'type'    => 'select',
        'value'   => '600',
        'tip'     => '本地一次性 Token 的有效期，不超过极验 lot_number 约 10 分钟的有效窗口。',
        'options' => [
            '120' => ['value' => '120', 'label' => '2 分钟'],
            '300' => ['value' => '300', 'label' => '5 分钟'],
            '600' => ['value' => '600', 'label' => '10 分钟（默认）'],
        ],
    ],
    'trusted_proxies' => [
        'title' => '可信反向代理',
        'type'  => 'text',
        'value' => '',
        'tip'   => '默认不信任转发头。仅填写实际反向代理的 IP 或 CIDR，以逗号分隔；代理必须追加实际来源地址。勿填写所有地址范围。',
        'size'  => 500,
    ],
    'verification_mode' => [
        'title'   => '前端应用样式',
        'type'    => 'select',
        'value'   => 'smart',
        'tip'     => '默认由极验智能自适应；指定形态前须在极验后台开启风控融合强校验。一点即过不适合高风险登录。',
        'options' => [
            'smart'    => ['value' => 'smart', 'label' => '智能自适应（默认、推荐）'],
            'ai'       => ['value' => 'ai', 'label' => '一点即过验证（低安全）'],
            'slide'    => ['value' => 'slide', 'label' => '滑动拼图验证'],
            'match'    => ['value' => 'match', 'label' => '消消乐验证'],
            'winlinze' => ['value' => 'winlinze', 'label' => '五子棋验证'],
            'nine'     => ['value' => 'nine', 'label' => '九宫格验证'],
            'word'     => ['value' => 'word', 'label' => '文字点选验证'],
            'phrase'   => ['value' => 'phrase', 'label' => '语序点选验证'],
            'icon'     => ['value' => 'icon', 'label' => '图标点选验证'],
        ],
    ],
] + ($saveError !== '' ? ['_plugin_config_error' => [
    'title' => '配置校验',
    'type' => 'text',
    'value' => '',
    'rule' => ['require' => true],
    'message' => ['require' => $saveError],
]] : []);
