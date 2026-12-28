<?php

declare(strict_types=1);

use BravoPHP\Http\SessionManager;
use BravoPHP\Auth\AuthManager;
use BravoPHP\Security\CsrfGuard;

bravo_test('CSRF token is random and uses constant-time equality check', static function (): void {
    $directory = sys_get_temp_dir() . '/bravo-session-' . bin2hex(random_bytes(5));
    mkdir($directory);
    $previousPath = session_save_path();
    $previousName = session_name();
    $previousStrictMode = ini_get('session.use_strict_mode');
    $previousOnlyCookies = ini_get('session.use_only_cookies');
    $previousTransSid = ini_get('session.use_trans_sid');
    session_save_path($directory);
    session_id(bin2hex(random_bytes(16)));
    try {
        $session = new SessionManager('BRAVOTESTSESSID');
        bravo_assert(ini_get('session.use_strict_mode') === '1');
        bravo_assert(ini_get('session.use_only_cookies') === '1');
        bravo_assert(ini_get('session.use_trans_sid') === '0');
        $csrf = new CsrfGuard($session);
        $token = $csrf->token();
        bravo_assert(strlen($token) === 64);
        bravo_assert($csrf->verify($token));
        bravo_assert(!$csrf->verify(str_repeat('0', 64)));
        $auth = new AuthManager($session);
        $auth->login(42);
        bravo_assert($auth->check() && $auth->id() === '42');
        $auth->logout();
        bravo_assert(!$auth->check());
        $session->destroy();
    } finally {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_save_path($previousPath);
        session_name($previousName);
        if (is_string($previousStrictMode)) {
            ini_set('session.use_strict_mode', $previousStrictMode);
        }
        if (is_string($previousOnlyCookies)) {
            ini_set('session.use_only_cookies', $previousOnlyCookies);
        }
        if (is_string($previousTransSid)) {
            ini_set('session.use_trans_sid', $previousTransSid);
        }
        foreach (glob($directory . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($directory);
    }
});
