<?php
/**
 * Plugin Name: aikido30 Core
 * Description: Types de contenu, métadonnées et requêtes du site aikido30.
 * Version: 0.1.0
 * Author: aikido30
 * Text Domain: aikido30
 *
 * @package aikido30
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'init',
    static function (): void {
        register_post_type(
            'evenement',
            [
                'labels' => [
                    'name' => __('Événements', 'aikido30'),
                    'singular_name' => __('Événement', 'aikido30'),
                    'menu_name' => __('Agenda', 'aikido30'),
                    'add_new_item' => __('Ajouter un événement', 'aikido30'),
                    'edit_item' => __('Modifier l’événement', 'aikido30'),
                    'new_item' => __('Nouvel événement', 'aikido30'),
                    'view_item' => __('Voir l’événement', 'aikido30'),
                    'search_items' => __('Rechercher un événement', 'aikido30'),
                    'not_found' => __('Aucun événement trouvé', 'aikido30'),
                ],
                'public' => true,
                'has_archive' => 'agenda',
                'rewrite' => [
                    'slug' => 'agenda',
                    'with_front' => false,
                ],
                'menu_icon' => 'dashicons-calendar-alt',
                'menu_position' => 20,
                'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
                'show_in_rest' => true,
            ]
        );

        // Catégories et étiquettes natives, comme pour les articles.
        register_taxonomy_for_object_type('category', 'evenement');
        register_taxonomy_for_object_type('post_tag', 'evenement');

        register_taxonomy(
            'type_evenement',
            ['evenement'],
            [
                'labels' => [
                    'name' => __('Types d’événement', 'aikido30'),
                    'singular_name' => __('Type d’événement', 'aikido30'),
                ],
                'public' => true,
                'show_ui' => true,
                'show_in_rest' => true,
                'hierarchical' => true,
                'rewrite' => false,
            ]
        );

        register_taxonomy(
            'public_evenement',
            ['evenement'],
            [
                'labels' => [
                    'name' => __('Publics', 'aikido30'),
                    'singular_name' => __('Public', 'aikido30'),
                ],
                'public' => true,
                'show_ui' => true,
                'show_in_rest' => true,
                'hierarchical' => true,
                'rewrite' => false,
            ]
        );

        $meta_fields = [
            'date_debut' => 'aikido30_sanitize_evenement_datetime',
            'date_fin' => 'aikido30_sanitize_evenement_datetime',
            'lieu' => 'sanitize_text_field',
            'tarif' => 'sanitize_text_field',
            'inscription_url' => 'aikido30_sanitize_evenement_url',
            'statut' => 'aikido30_sanitize_evenement_statut',
        ];

        foreach ($meta_fields as $meta_key => $sanitize_callback) {
            register_post_meta(
                'evenement',
                $meta_key,
                [
                    'type' => 'string',
                    'single' => true,
                    'show_in_rest' => true,
                    'sanitize_callback' => $sanitize_callback,
                    'auth_callback' => static fn (): bool => current_user_can('edit_posts'),
                ]
            );
        }
    }
);

/**
 * Statuts disponibles pour un événement.
 *
 * @return array<string, string>
 */
function aikido30_evenement_statuts(): array
{
    return [
        'normal' => __('Normal', 'aikido30'),
        'complet' => __('Complet', 'aikido30'),
        'annule' => __('Annulé', 'aikido30'),
        'reporte' => __('Reporté', 'aikido30'),
    ];
}

/**
 * Normalise une date/heure d'événement au format MySQL (Y-m-d H:i:s).
 */
function aikido30_sanitize_evenement_datetime(string $value): string
{
    $value = trim(str_replace('T', ' ', $value));

    if ($value === '') {
        return '';
    }

    $datetime = date_create_immutable($value, wp_timezone());

    if ($datetime === false) {
        return '';
    }

    return $datetime->format('Y-m-d H:i:s');
}

/**
 * Nettoie le lien d'inscription (interne ou externe).
 */
function aikido30_sanitize_evenement_url(string $value): string
{
    return esc_url_raw(trim($value));
}

/**
 * Restreint le statut aux valeurs connues.
 */
function aikido30_sanitize_evenement_statut(string $value): string
{
    $value = sanitize_key($value);

    return array_key_exists($value, aikido30_evenement_statuts()) ? $value : '';
}

/**
 * Boîte de saisie des détails d'un événement, avec calendriers natifs.
 */
add_action(
    'add_meta_boxes_evenement',
    static function (): void {
        add_meta_box(
            'aikido30-evenement-details',
            __('Détails de l’événement', 'aikido30'),
            'aikido30_render_evenement_meta_box',
            'evenement',
            'normal',
            'high'
        );
    }
);

/**
 * Contenu de la boîte de saisie.
 */
function aikido30_render_evenement_meta_box(WP_Post $post): void
{
    wp_nonce_field('aikido30_evenement_details', 'aikido30_evenement_nonce');

    $date_debut = (string) get_post_meta($post->ID, 'date_debut', true);
    $date_fin = (string) get_post_meta($post->ID, 'date_fin', true);
    $lieu = (string) get_post_meta($post->ID, 'lieu', true);
    $tarif = (string) get_post_meta($post->ID, 'tarif', true);
    $inscription_url = (string) get_post_meta($post->ID, 'inscription_url', true);
    $statut = (string) get_post_meta($post->ID, 'statut', true);

    $to_input = static function (string $value): string {
        if ($value === '') {
            return '';
        }

        $datetime = date_create_immutable($value, wp_timezone());

        return $datetime instanceof DateTimeImmutable ? $datetime->format('Y-m-d\TH:i') : '';
    };

    ?>
    <style>
        .aikido30-event-fields th { width: 180px; }
        .aikido30-event-fields input[type="datetime-local"],
        .aikido30-event-fields input[type="url"] { max-width: 360px; width: 100%; }
        .aikido30-event-fields .description { margin-top: 4px; }
    </style>
    <table class="form-table aikido30-event-fields" role="presentation">
        <tr>
            <th scope="row">
                <label for="aikido30-date-debut"><?php esc_html_e('Date et heure de début', 'aikido30'); ?></label>
            </th>
            <td>
                <input
                    type="datetime-local"
                    id="aikido30-date-debut"
                    name="aikido30_date_debut"
                    value="<?php echo esc_attr($to_input($date_debut)); ?>"
                    step="900"
                >
                <p class="description"><?php esc_html_e('Cliquez sur l’icône du calendrier pour choisir la date, puis l’heure.', 'aikido30'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="aikido30-date-fin"><?php esc_html_e('Date et heure de fin', 'aikido30'); ?></label>
            </th>
            <td>
                <input
                    type="datetime-local"
                    id="aikido30-date-fin"
                    name="aikido30_date_fin"
                    value="<?php echo esc_attr($to_input($date_fin)); ?>"
                    step="900"
                >
                <p class="description"><?php esc_html_e('Facultatif. Laissez vide pour un événement sur une seule journée.', 'aikido30'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="aikido30-lieu"><?php esc_html_e('Lieu', 'aikido30'); ?></label>
            </th>
            <td>
                <input type="text" class="regular-text" id="aikido30-lieu" name="aikido30_lieu" value="<?php echo esc_attr($lieu); ?>">
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="aikido30-tarif"><?php esc_html_e('Tarif', 'aikido30'); ?></label>
            </th>
            <td>
                <input type="text" class="regular-text" id="aikido30-tarif" name="aikido30_tarif" value="<?php echo esc_attr($tarif); ?>" placeholder="<?php esc_attr_e('30 €', 'aikido30'); ?>">
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="aikido30-statut"><?php esc_html_e('Statut', 'aikido30'); ?></label>
            </th>
            <td>
                <select id="aikido30-statut" name="aikido30_statut">
                    <option value=""><?php esc_html_e('— Aucun —', 'aikido30'); ?></option>
                    <?php foreach (aikido30_evenement_statuts() as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($statut, $value); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="aikido30-inscription-url"><?php esc_html_e('Lien d’inscription', 'aikido30'); ?></label>
            </th>
            <td>
                <input type="url" id="aikido30-inscription-url" name="aikido30_inscription_url" value="<?php echo esc_attr($inscription_url); ?>" placeholder="/inscription/">
                <p class="description"><?php esc_html_e('Page interne ou URL externe vers laquelle envoyer les participants.', 'aikido30'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Enregistre les détails de l'événement.
 */
add_action(
    'save_post_evenement',
    static function (int $post_id, WP_Post $post): void {
        if (!isset($_POST['aikido30_evenement_nonce'])) {
            return;
        }

        $nonce = sanitize_text_field(wp_unslash((string) $_POST['aikido30_evenement_nonce']));

        if (!wp_verify_nonce($nonce, 'aikido30_evenement_details')) {
            return;
        }

        if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $values = [
            'date_debut' => aikido30_sanitize_evenement_datetime(
                isset($_POST['aikido30_date_debut']) ? sanitize_text_field(wp_unslash((string) $_POST['aikido30_date_debut'])) : ''
            ),
            'date_fin' => aikido30_sanitize_evenement_datetime(
                isset($_POST['aikido30_date_fin']) ? sanitize_text_field(wp_unslash((string) $_POST['aikido30_date_fin'])) : ''
            ),
            'lieu' => isset($_POST['aikido30_lieu']) ? sanitize_text_field(wp_unslash((string) $_POST['aikido30_lieu'])) : '',
            'tarif' => isset($_POST['aikido30_tarif']) ? sanitize_text_field(wp_unslash((string) $_POST['aikido30_tarif'])) : '',
            'inscription_url' => isset($_POST['aikido30_inscription_url']) ? esc_url_raw(wp_unslash((string) $_POST['aikido30_inscription_url'])) : '',
            'statut' => isset($_POST['aikido30_statut']) ? aikido30_sanitize_evenement_statut(wp_unslash((string) $_POST['aikido30_statut'])) : '',
        ];

        foreach ($values as $key => $value) {
            if ($value === '') {
                delete_post_meta($post_id, $key);
                continue;
            }

            update_post_meta($post_id, $key, $value);
        }
    },
    10,
    2
);

add_filter(
    'manage_evenement_posts_columns',
    static function (array $columns): array {
        $ordered = [];

        foreach ($columns as $key => $label) {
            $ordered[$key] = $label;

            if ($key === 'title') {
                $ordered['date_debut'] = __('Date', 'aikido30');
                $ordered['lieu'] = __('Lieu', 'aikido30');
            }
        }

        return $ordered;
    }
);

add_action(
    'manage_evenement_posts_custom_column',
    static function (string $column, int $post_id): void {
        if ($column === 'date_debut') {
            $date = (string) get_post_meta($post_id, 'date_debut', true);
            $datetime = $date !== '' ? date_create_immutable($date, wp_timezone()) : false;

            echo esc_html(
                $datetime instanceof DateTimeImmutable
                    ? wp_date('d/m/Y H\hi', $datetime->getTimestamp(), wp_timezone())
                    : '—'
            );
        }

        if ($column === 'lieu') {
            echo esc_html((string) get_post_meta($post_id, 'lieu', true));
        }
    },
    10,
    2
);

/**
 * Affiche les événements à venir, du plus proche au plus lointain.
 * Les événements passés restent accessibles par leur URL.
 */
add_action(
    'pre_get_posts',
    static function (WP_Query $query): void {
        if (is_admin() || !$query->is_main_query()) {
            return;
        }

        // Les archives de catégories et d'étiquettes incluent aussi l'agenda.
        if ($query->is_category() || $query->is_tag()) {
            $query->set('post_type', ['post', 'evenement']);

            return;
        }

        if (!is_post_type_archive('evenement')) {
            return;
        }

        $query->set('meta_key', 'date_debut');
        $query->set('orderby', 'meta_value');
        $query->set('order', 'ASC');
        $query->set(
            'meta_query',
            [
                [
                    'key' => 'date_debut',
                    'value' => current_time('Y-m-d'),
                    'compare' => '>=',
                    'type' => 'DATE',
                ],
            ]
        );
    }
);

/**
 * Date éditoriale d'un événement.
 */
function aikido30_evenement_date_html(?int $post_id = null): string
{
        $post_id = $post_id ?? (int) get_the_ID();

        if ($post_id <= 0) {
            return '';
        }

        $start = (string) get_post_meta($post_id, 'date_debut', true);
        $end = (string) get_post_meta($post_id, 'date_fin', true);

        if ($start === '') {
            return '';
        }

        $timezone = wp_timezone();
        $start_dt = date_create_immutable($start, $timezone);

        if ($start_dt === false) {
            return '';
        }

        $end_dt = $end !== '' ? date_create_immutable($end, $timezone) : false;
        $same_day = !$end_dt instanceof DateTimeImmutable || $end_dt->format('Y-m-d') === $start_dt->format('Y-m-d');
        $same_month = !$same_day && $end_dt instanceof DateTimeImmutable && $end_dt->format('Y-m') === $start_dt->format('Y-m');

        if ($same_day) {
            $day = wp_date('j', $start_dt->getTimestamp(), $timezone);
        } elseif ($same_month) {
            $day = wp_date('j', $start_dt->getTimestamp(), $timezone) . '–' . wp_date('j', $end_dt->getTimestamp(), $timezone);
        } else {
            $day = wp_date('j', $start_dt->getTimestamp(), $timezone) . '–' . wp_date('j', $end_dt->getTimestamp(), $timezone);
        }

        $month = wp_date('F Y', $start_dt->getTimestamp(), $timezone);
        $time = wp_date('H\hi', $start_dt->getTimestamp(), $timezone);

        if ($end_dt instanceof DateTimeImmutable && !$same_day) {
            $time .= ' → ' . wp_date('H\hi', $end_dt->getTimestamp(), $timezone);
        }

        $iso = $start_dt->format('Y-m-d\TH:i');

        return '<p class="event-date">'
            . '<time datetime="' . esc_attr($iso) . '">'
            . '<span class="event-date__day">' . esc_html($day) . '</span>'
            . '<span class="event-date__meta">'
            . '<span class="event-date__month">' . esc_html($month) . '</span>'
            . '<span class="event-date__time">' . esc_html($time) . '</span>'
            . '</span>'
            . '</time>'
            . '</p>';
}

add_shortcode(
    'aikido30_evenement_date',
    static function (): string {
        return aikido30_evenement_date_html();
    }
);

/**
 * Bloc dynamique : la date de l'événement dans une boucle de requête.
 */
add_action(
    'init',
    static function (): void {
        register_block_type(
            'aikido30/event-date',
            [
                'api_version' => 3,
                'uses_context' => ['postId'],
                'render_callback' => static function (array $attributes, string $content, WP_Block $block): string {
                    $post_id = isset($block->context['postId']) ? (int) $block->context['postId'] : 0;

                    return aikido30_evenement_date_html($post_id);
                },
            ]
        );
    }
);

add_shortcode(
    'aikido30_evenement_infos',
    static function (): string {
        $post_id = get_the_ID();

        if (!$post_id) {
            return '';
        }

        $rows = [];

        $lieu = (string) get_post_meta($post_id, 'lieu', true);
        if ($lieu !== '') {
            $rows[__('Lieu', 'aikido30')] = $lieu;
        }

        $tarif = (string) get_post_meta($post_id, 'tarif', true);
        if ($tarif !== '') {
            $rows[__('Tarif', 'aikido30')] = $tarif;
        }

        $statut = (string) get_post_meta($post_id, 'statut', true);
        if ($statut !== '') {
            $statuts = aikido30_evenement_statuts();
            $rows[__('Statut', 'aikido30')] = $statuts[$statut] ?? $statut;
        }

        $terms = get_the_terms($post_id, 'public_evenement');

        if (is_array($terms) && $terms !== []) {
            $rows[__('Public', 'aikido30')] = implode(', ', wp_list_pluck($terms, 'name'));
        }

        $url = (string) get_post_meta($post_id, 'inscription_url', true);
        if ($url !== '') {
            $rows[__('Inscription', 'aikido30')] = sprintf(
                '<a href="%s">%s</a>',
                esc_url($url),
                esc_html__('S’inscrire', 'aikido30')
            );
        }

        if ($rows === []) {
            return '';
        }

        $html = '<dl class="event-infos">';

        foreach ($rows as $label => $value) {
            $html .= '<dt>' . esc_html($label) . '</dt>';
            $html .= '<dd>' . wp_kses_post($value) . '</dd>';
        }

        $html .= '</dl>';

        return $html;
    }
);

/**
 * Fil d'Ariane léger, sans dépendance.
 */
add_shortcode(
    'aikido30_breadcrumb',
    static function (): string {
        if (is_front_page()) {
            return '';
        }

        $items = [
            [
                'label' => __('Accueil', 'aikido30'),
                'url' => home_url('/'),
            ],
        ];

        if (is_singular('page')) {
            $post = get_queried_object();

            if ($post instanceof WP_Post) {
                foreach (array_reverse(get_post_ancestors($post)) as $ancestor_id) {
                    $items[] = [
                        'label' => get_the_title($ancestor_id),
                        'url' => get_permalink($ancestor_id),
                    ];
                }

                $items[] = [
                    'label' => get_the_title($post),
                    'url' => '',
                ];
            }
        } elseif (is_singular('evenement')) {
            $items[] = [
                'label' => __('Agenda', 'aikido30'),
                'url' => get_post_type_archive_link('evenement') ?: '',
            ];
            $items[] = [
                'label' => get_the_title(),
                'url' => '',
            ];
        } elseif (is_singular('post')) {
            $items[] = [
                'label' => __('Actualités', 'aikido30'),
                'url' => get_permalink((int) get_option('page_for_posts')),
            ];
            $items[] = [
                'label' => get_the_title(),
                'url' => '',
            ];
        } elseif (is_post_type_archive('evenement')) {
            $items[] = [
                'label' => __('Agenda', 'aikido30'),
                'url' => '',
            ];
        } elseif (is_archive()) {
            $items[] = [
                'label' => wp_strip_all_tags(get_the_archive_title()),
                'url' => '',
            ];
        } elseif (is_search()) {
            $items[] = [
                'label' => __('Recherche', 'aikido30'),
                'url' => '',
            ];
        } elseif (is_404()) {
            $items[] = [
                'label' => __('Page introuvable', 'aikido30'),
                'url' => '',
            ];
        }

        $html = '<nav class="breadcrumb" aria-label="' . esc_attr__('Fil d’Ariane', 'aikido30') . '"><ol>';

        foreach ($items as $item) {
            $html .= '<li>';

            if ($item['url'] !== '') {
                $html .= '<a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a>';
            } else {
                $html .= '<span aria-current="page">' . esc_html($item['label']) . '</span>';
            }

            $html .= '</li>';
        }

        $html .= '</ol></nav>';

        return $html;
    }
);

/**
 * Tri des Query Loop « evenement » par date d'événement.
 */
add_filter(
    'query_loop_block_query_vars',
    static function (array $query, WP_Block $block): array {
        $post_type = $block->context['query']['postType'] ?? ($block->attributes['query']['postType'] ?? '');

        if ($post_type !== 'evenement') {
            return $query;
        }

        $query['meta_key'] = 'date_debut';
        $query['orderby'] = 'meta_value';
        $query['order'] = 'ASC';
        $query['meta_query'] = [
            [
                'key' => 'date_debut',
                'value' => current_time('Y-m-d'),
                'compare' => '>=',
                'type' => 'DATE',
            ],
        ];

        return $query;
    },
    10,
    2
);
