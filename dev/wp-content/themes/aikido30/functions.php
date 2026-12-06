<?php
/**
 * Fonctions du thème aikido30.
 *
 * @package aikido30
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'after_setup_theme',
    static function (): void {
        add_theme_support('wp-block-styles');
        add_theme_support('editor-styles');
        add_theme_support('responsive-embeds');
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support(
            'html5',
            [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            ]
        );
        add_theme_support(
            'custom-logo',
            [
                'height' => 64,
                'width' => 64,
                'flex-height' => true,
                'flex-width' => true,
            ]
        );

        add_editor_style(['style.css', 'assets/css/design.css']);
    }
);

add_action(
    'wp_enqueue_scripts',
    static function (): void {
        $theme = wp_get_theme();
        $version = (string) $theme->get('Version');

        wp_enqueue_style(
            'aikido30',
            get_stylesheet_uri(),
            [],
            $version
        );

        $design = get_theme_file_path('assets/css/design.css');

        wp_enqueue_style(
            'aikido30-design',
            get_theme_file_uri('assets/css/design.css'),
            ['aikido30'],
            is_file($design) ? (string) filemtime($design) : $version
        );

        $script = get_theme_file_path('assets/js/site.js');

        wp_enqueue_script(
            'aikido30-site',
            get_theme_file_uri('assets/js/site.js'),
            [],
            is_file($script) ? (string) filemtime($script) : $version,
            true
        );
    }
);

add_action(
    'init',
    static function (): void {
        register_block_style(
            'core/paragraph',
            [
                'name' => 'lead',
                'label' => __('Chapeau', 'aikido30'),
            ]
        );

        register_block_style(
            'core/button',
            [
                'name' => 'outline',
                'label' => __('Contour', 'aikido30'),
            ]
        );
    }
);

add_action(
    'wp_body_open',
    static function (): void {
        printf(
            '<a class="skip-link screen-reader-text" href="#%1$s">%2$s</a>',
            esc_attr('wp--skip-link--target'),
            esc_html__('Aller au contenu', 'aikido30')
        );
    }
);
