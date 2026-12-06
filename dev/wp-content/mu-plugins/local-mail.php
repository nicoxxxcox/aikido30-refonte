<?php
/**
 * Plugin Name: aikido30 Local Mail
 * Description: Route les emails vers Mailpit en environnement local.
 * Version: 0.1.0
 * Author: aikido30
 *
 * @package aikido30
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('wp_get_environment_type') && wp_get_environment_type() !== 'local') {
    return;
}

add_action(
    'phpmailer_init',
    static function ($phpmailer): void {
        $phpmailer->isSMTP();
        $phpmailer->Host = 'mailpit';
        $phpmailer->Port = 1025;
        $phpmailer->SMTPAuth = false;
        $phpmailer->SMTPAutoTLS = false;
        $phpmailer->SMTPSecure = '';
        $phpmailer->SMTPDebug = 0;
    }
);

add_filter('wp_mail_from', static fn (): string => 'no-reply@aikido30.test');
add_filter('wp_mail_from_name', static fn (): string => 'aikido30');
