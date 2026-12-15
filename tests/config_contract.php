<?php

function settingsForm(array $values)
{
    // Validate exactly the array V10 will persist, without relying on its outer request.
    $config = $values;
    $fields = include __DIR__ . '/../geetest_captcha/config.php';
    return [$fields, $config];
}

putenv('GEETEST_CAPTCHA_ID');
putenv('GEETEST_CAPTCHA_KEY');
[$defaults] = settingsForm([]);
if (isset($defaults['_plugin_config_error'])) throw new RuntimeException('Default config included save-only fields');
$valid = ['captcha_id' => str_repeat('a', 32), 'captcha_key' => str_repeat('b', 32),
    'token_ttl' => '600', 'verification_mode' => 'smart'];
[$fields] = settingsForm($valid);
if (isset($fields['_plugin_config_error'])) throw new RuntimeException('Valid settings rejected');
if (strpos($fields['module_name']['tip'] ?? '', '停用') === false
    || strpos($fields['module_name']['tip'] ?? '', '卸载') === false
    || strpos($fields['module_name']['tip'] ?? '', '验证') === false) {
    throw new RuntimeException('Native settings must explain the safe captcha switch');
}
foreach ([['captcha_id' => ''], ['captcha_id' => 'short'], ['captcha_key' => ''],
    ['captcha_key' => 'short'], ['captcha_key' => 'bad/key']] as $change) {
    [$fields] = settingsForm(array_replace($valid, $change));
    if (!isset($fields['_plugin_config_error'])) throw new RuntimeException('Invalid settings accepted');
}
[$fields, $config] = settingsForm(array_replace($valid, ['captcha_key' => 'short', '_plugin_config_error' => 'yes']));
if (!isset($fields['_plugin_config_error']) || isset($config['_plugin_config_error'])) {
    throw new RuntimeException('Extra error field bypassed validation');
}
putenv('GEETEST_CAPTCHA_KEY=short');
[$fields] = settingsForm($valid);
if (!isset($fields['_plugin_config_error'])) throw new RuntimeException('Invalid overriding key accepted');
putenv('GEETEST_CAPTCHA_ID=' . str_repeat('x', 32));
putenv('GEETEST_CAPTCHA_KEY=' . str_repeat('y', 32));
[$fields] = settingsForm(array_replace($valid, ['captcha_id' => '', 'captcha_key' => '']));
if (isset($fields['_plugin_config_error'])) throw new RuntimeException('Environment-only settings rejected');
putenv('GEETEST_CAPTCHA_ID');
putenv('GEETEST_CAPTCHA_KEY');
echo "PASS config save contract\n";
