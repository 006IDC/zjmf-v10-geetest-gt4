<?php
require __DIR__.'/../geetest_captcha/service/GeetestValidator.php';
require __DIR__.'/../geetest_captcha/logic/GeetestCaptchaLogic.php';
use captcha\geetest_captcha\logic\GeetestCaptchaLogic;
function checkBinding($value, $label) { if (!$value) { throw new RuntimeException($label); } }
$logic = new GeetestCaptchaLogic();
$match = new ReflectionMethod($logic, 'matchesClient');
$browser = new ReflectionMethod($logic, 'browserHash');
// PHP 7.3–8.0 require explicit access to invoke non-public methods in tests.
if (PHP_VERSION_ID < 80100) {
    $match->setAccessible(true);
    $browser->setAccessible(true);
}
$_SERVER['HTTP_USER_AGENT'] = 'V10 synthetic browser';
$_SERVER['REMOTE_ADDR'] = '203.0.113.10';
$_COOKIE['__Host-gt4_front'] = str_repeat('a', 64);
$hash = $browser->invoke($logic, true);
$state = ['client_hash' => substr(hash('sha256', '203.0.113.10|V10 synthetic browser'), 0, 32), 'browser_hash' => $hash];
checkBinding($match->invoke($logic, $state, 'front'), 'initial browser');
$_SERVER['REMOTE_ADDR'] = '2001:db8::1';
checkBinding($match->invoke($logic, $state, 'front'), 'rotating network exit');
checkBinding(!$match->invoke($logic, $state, 'admin'), 'admin requires original binding');
$_COOKIE['__Host-gt4_front'] = str_repeat('b', 64);
checkBinding(!$match->invoke($logic, $state, 'front'), 'different browser');
$_COOKIE['__Host-gt4_front'] = str_repeat('a', 64);
$_SERVER['HTTP_USER_AGENT'] = 'other browser';
checkBinding(!$match->invoke($logic, $state, 'front'), 'user agent mismatch');
$_SERVER['HTTP_USER_AGENT'] = 'V10 synthetic browser';
$_COOKIE = [];
checkBinding(!$match->invoke($logic, $state, 'front'), 'missing browser cookie after rotation');
$_SERVER['REMOTE_ADDR'] = '203.0.113.10';
checkBinding($match->invoke($logic, $state, 'front'), 'legacy original IP');
checkBinding($match->invoke($logic, ['client_hash'=>$state['client_hash']], 'front'), 'in-flight legacy challenge');
echo "PASS: browser binding across network exits\n";
