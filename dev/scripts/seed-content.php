<?php
/**
 * Contenu de démonstration aikido30.
 *
 * Exécution :
 *   wp eval-file /scripts/seed-content.php --user=admin
 *   A30_FORCE_SEED=1 wp eval-file /scripts/seed-content.php --user=admin
 *
 * @package aikido30
 */

if (!defined('ABSPATH')) {
    exit;
}

if (get_option('aikido30_content_seeded') && getenv('A30_FORCE_SEED') !== '1') {
    WP_CLI::log('Contenu déjà importé. Utiliser A30_FORCE_SEED=1 pour forcer.');
    return;
}

// Nettoyage des anciens contenus de démonstration.
foreach ([['stage-de-rentree', 'evenement'], ['bienvenue', 'post'], ['stage-de-rentree-2026', 'post']] as $old) {
    $old_post = get_page_by_path($old[0], OBJECT, $old[1]);

    if ($old_post instanceof WP_Post) {
        wp_delete_post($old_post->ID, true);
    }
}

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

function a30_pattern(string $slug): string
{
    $pattern = WP_Block_Patterns_Registry::get_instance()->get_registered($slug);

    return is_array($pattern) && isset($pattern['content']) ? $pattern['content'] : '';
}

function a30_page(string $path, string $content): void
{
    $page = get_page_by_path($path);

    if (!$page instanceof WP_Post) {
        WP_CLI::warning('Page introuvable : ' . $path);
        return;
    }

    wp_update_post([
        'ID' => $page->ID,
        'post_content' => $content,
    ]);
}

function a30_title(string $path, string $title): void
{
    $page = get_page_by_path($path);

    if ($page instanceof WP_Post) {
        wp_update_post([
            'ID' => $page->ID,
            'post_title' => $title,
        ]);
    }
}

function a30_template(string $path, string $template): void
{
    $page = get_page_by_path($path);

    if ($page instanceof WP_Post) {
        update_post_meta($page->ID, '_wp_page_template', $template);
    }
}

function a30_media(string $key, string $filename, string $title, string $alt): int
{
    $ids = get_option('aikido30_demo_media', []);

    if (!empty($ids[$key]) && get_post((int) $ids[$key])) {
        return (int) $ids[$key];
    }

    $path = get_theme_file_path('assets/images/' . $filename);

    if (!file_exists($path)) {
        return 0;
    }

    $upload = wp_upload_bits($filename, null, file_get_contents($path));

    if (!empty($upload['error'])) {
        return 0;
    }

    $attachment_id = wp_insert_attachment(
        [
            'post_mime_type' => $upload['type'] ?: 'image/jpeg',
            'post_title' => $title,
            'post_content' => '',
            'post_status' => 'inherit',
        ],
        $upload['file']
    );

    if (is_wp_error($attachment_id)) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata(
        $attachment_id,
        wp_generate_attachment_metadata($attachment_id, $upload['file'])
    );
    update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt);

    $ids[$key] = $attachment_id;
    update_option('aikido30_demo_media', $ids);

    return (int) $attachment_id;
}

function a30_photo_band(string $filename, string $label, string $kanji, string $alt = ''): string
{
    $url = get_theme_file_uri('assets/images/' . $filename);

    if (!file_exists(get_theme_file_path('assets/images/' . $filename))) {
        return '';
    }

    return '<!-- wp:cover {"url":"' . esc_url($url) . '","dimRatio":0,"overlayColor":"ink","minHeight":460,"minHeightUnit":"px","isDark":true,"align":"full","className":"photo-band"} -->'
        . '<div class="wp-block-cover alignfull is-dark photo-band" style="min-height:460px">'
        . '<span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-0 has-background-dim"></span>'
        . '<img class="wp-block-cover__image-background" alt="' . esc_attr($alt) . '" src="' . esc_url($url) . '" data-object-fit="cover"/>'
        . '<div class="wp-block-cover__inner-container">'
        . '<!-- wp:paragraph {"className":"photo-band__label"} --><p class="photo-band__label">' . esc_html($label) . '</p><!-- /wp:paragraph -->'
        . '<!-- wp:paragraph {"className":"photo-band__kanji"} --><p class="photo-band__kanji">' . esc_html($kanji) . '</p><!-- /wp:paragraph -->'
        . '</div></div>'
        . '<!-- /wp:cover -->';
}

function a30_section(string $class, string $inner): string
{
    $class = trim('section ' . $class);

    return '<!-- wp:group {"tagName":"section","align":"full","className":"' . esc_attr($class) . '","layout":{"type":"constrained","wideSize":"1200px"}} -->'
        . '<section class="wp-block-group alignfull ' . esc_attr($class) . '">'
        . $inner
        . '</section>'
        . '<!-- /wp:group -->';
}

function a30_container(string $inner, string $content_size = '720px', string $class = ''): string
{
    $layout = $content_size !== ''
        ? '{"type":"constrained","contentSize":"' . esc_attr($content_size) . '"}'
        : '{"type":"constrained"}';
    $class_attr = $class !== '' ? ',"className":"' . esc_attr($class) . '"' : '';

    $style = ' style="max-width:' . esc_attr($content_size) . '"';

    return '<!-- wp:group {"layout":' . $layout . $class_attr . '} -->'
        . '<div class="wp-block-group' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"' . $style . '>' . $inner . '</div>'
        . '<!-- /wp:group -->';
}

function a30_eyebrow(string $text): string
{
    return '<!-- wp:paragraph {"className":"eyebrow"} --><p class="eyebrow">' . esc_html($text) . '</p><!-- /wp:paragraph -->';
}

function a30_h2(string $text): string
{
    return '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html($text) . '</h2><!-- /wp:heading -->';
}

function a30_h3(string $text): string
{
    return '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html($text) . '</h3><!-- /wp:heading -->';
}

function a30_p(string $html, string $class = ''): string
{
    $attr = $class !== '' ? ' {"className":"' . esc_attr($class) . '"}' : '';
    $class_attr = $class !== '' ? ' class="' . esc_attr($class) . '"' : '';

    return '<!-- wp:paragraph' . $attr . ' --><p' . $class_attr . '>' . wp_kses_post($html) . '</p><!-- /wp:paragraph -->';
}

function a30_lead(string $html): string
{
    return a30_p($html, 'is-style-lead');
}

function a30_list(array $items): string
{
    $html = '<!-- wp:list --><ul class="wp-block-list">';

    foreach ($items as $item) {
        $html .= '<li>' . wp_kses_post($item) . '</li>';
    }

    $html .= '</ul><!-- /wp:list -->';

    return $html;
}

function a30_buttons(array $buttons): string
{
    $html = '<!-- wp:buttons --><div class="wp-block-buttons">';

    foreach ($buttons as $button) {
        $class = $button['class'] ?? '';
        $attr = $class !== '' ? ' {"className":"' . esc_attr($class) . '"}' : '';
        $div_class = 'wp-block-button' . ($class !== '' ? ' ' . esc_attr($class) : '');

        $html .= '<!-- wp:button' . $attr . ' -->'
            . '<div class="' . $div_class . '">'
            . '<a class="wp-block-button__link wp-element-button" href="' . esc_url($button['url']) . '">' . esc_html($button['label']) . '</a>'
            . '</div>'
            . '<!-- /wp:button -->';
    }

    $html .= '</div><!-- /wp:buttons -->';

    return $html;
}

function a30_table(array $headers, array $rows): string
{
    $html = '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr>';

    foreach ($headers as $header) {
        $html .= '<th scope="col">' . esc_html($header) . '</th>';
    }

    $html .= '</tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= '<tr>';

        foreach ($row as $index => $cell) {
            if ($index === 0) {
                $html .= '<th scope="row">' . wp_kses_post($cell) . '</th>';
            } else {
                $html .= '<td>' . wp_kses_post($cell) . '</td>';
            }
        }

        $html .= '</tr>';
    }

    $html .= '</tbody></table></figure><!-- /wp:table -->';

    return $html;
}

function a30_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_substr($part, 0, 1);
    }

    return mb_strtoupper($initials);
}

function a30_teacher(string $name, string $role, string $bio): string
{
    return '<!-- wp:group {"className":"teacher","layout":{"type":"default"}} -->'
        . '<div class="wp-block-group teacher">'
        . '<p class="teacher__initials">' . esc_html(a30_initials($name)) . '</p>'
        . '<h3 class="wp-block-heading">' . esc_html($name) . '</h3>'
        . '<p class="teacher__role">' . esc_html($role) . '</p>'
        . '<p>' . esc_html($bio) . '</p>'
        . '</div>'
        . '<!-- /wp:group -->';
}

function a30_steps(array $steps): string
{
    $html = '<!-- wp:columns {"className":"steps"} --><div class="wp-block-columns steps">';

    foreach ($steps as $index => $step) {
        $html .= '<!-- wp:column --><div class="wp-block-column">'
            . '<!-- wp:group {"className":"step","layout":{"type":"default"}} -->'
            . '<div class="wp-block-group step">'
            . '<p class="step__number">0' . ($index + 1) . '</p>'
            . '<h3 class="wp-block-heading">' . esc_html($step['title']) . '</h3>'
            . '<p>' . wp_kses_post($step['text']) . '</p>'
            . '</div>'
            . '<!-- /wp:group -->'
            . '</div><!-- /wp:column -->';
    }

    $html .= '</div><!-- /wp:columns -->';

    return $html;
}

function a30_create_post(string $slug, string $title, string $content, int $image_id, string $category, string $date, array $tags = []): void
{
    if (get_page_by_path($slug, OBJECT, 'post') instanceof WP_Post) {
        return;
    }

    $category_id = get_cat_ID($category);

    if (!$category_id) {
        $category_id = wp_create_category($category);
    }

    $post_id = wp_insert_post([
        'post_type' => 'post',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => $content,
        'post_date' => $date,
        'post_category' => [$category_id],
    ]);

    if (is_wp_error($post_id)) {
        return;
    }

    if ($image_id) {
        set_post_thumbnail($post_id, $image_id);
    }

    if ($tags !== []) {
        wp_set_object_terms($post_id, $tags, 'post_tag');
    }
}

function a30_create_event(array $data): void
{
    if (get_page_by_path($data['slug'], OBJECT, 'evenement') instanceof WP_Post) {
        return;
    }

    $event_id = wp_insert_post([
        'post_type' => 'evenement',
        'post_status' => 'publish',
        'post_title' => $data['title'],
        'post_name' => $data['slug'],
        'post_content' => a30_p($data['content']),
        'post_excerpt' => $data['excerpt'] ?? '',
    ]);

    if (is_wp_error($event_id)) {
        return;
    }

    foreach (['date_debut', 'date_fin', 'lieu', 'tarif', 'inscription_url', 'statut'] as $key) {
        update_post_meta($event_id, $key, $data[$key] ?? '');
    }

    wp_set_object_terms($event_id, $data['type'], 'type_evenement');
    wp_set_object_terms($event_id, $data['public'], 'public_evenement');

    if (!empty($data['category'])) {
        wp_set_object_terms($event_id, $data['category'], 'category');
    }

    if (!empty($data['tags']) && is_array($data['tags'])) {
        wp_set_object_terms($event_id, $data['tags'], 'post_tag');
    }
}

function a30_set_placeholders(int $id, array $map): void
{
    if (!function_exists('wpFluent')) {
        return;
    }

    $form = wpFluent()->table('fluentform_forms')->find($id);

    if (!$form) {
        return;
    }

    $fields = json_decode($form->form_fields, true);

    if (!is_array($fields) || empty($fields['fields'])) {
        return;
    }

    $walk = static function (array &$nodes) use (&$walk, $map): void {
        foreach ($nodes as &$node) {
            if (!is_array($node)) {
                continue;
            }

            $name = $node['attributes']['name'] ?? '';

            if ($name !== '' && isset($map[$name])) {
                $node['attributes']['placeholder'] = $map[$name];
            }

            if (!empty($node['fields']) && is_array($node['fields'])) {
                $walk($node['fields']);
            }

            if (!empty($node['columns']) && is_array($node['columns'])) {
                foreach ($node['columns'] as &$column) {
                    if (!empty($column['fields']) && is_array($column['fields'])) {
                        $walk($column['fields']);
                    }
                }
                unset($column);
            }
        }
        unset($node);
    };

    $walk($fields['fields']);

    wpFluent()->table('fluentform_forms')->where('id', $id)->update([
        'form_fields' => wp_json_encode($fields),
    ]);
}

function a30_replace_newsletter_form(int $id): void
{
    if (!function_exists('wpFluent')) {
        return;
    }

    $form = wpFluent()->table('fluentform_forms')->find($id);

    if (!$form) {
        return;
    }

    $fields = [
        'fields' => [
            [
                'index' => 0,
                'element' => 'input_email',
                'attributes' => [
                    'type' => 'email',
                    'name' => 'email',
                    'value' => '',
                    'id' => '',
                    'class' => '',
                    'placeholder' => 'Votre email',
                ],
                'settings' => [
                    'container_class' => '',
                    'label' => 'Votre email',
                    'label_placement' => '',
                    'help_message' => '',
                    'admin_field_label' => 'Email',
                    'validation_rules' => [
                        'required' => [
                            'value' => true,
                            'message' => 'Veuillez saisir votre email.',
                        ],
                        'email' => [
                            'value' => true,
                            'message' => 'Veuillez saisir un email valide.',
                        ],
                    ],
                    'conditional_logics' => [],
                ],
                'editor_options' => [
                    'title' => 'Email',
                    'icon_class' => 'ff-edit-email',
                    'template' => 'inputText',
                ],
                'uniqElKey' => 'el_newsletter_email',
            ],
        ],
        'submitButton' => [
            'uniqElKey' => 'el_newsletter_submit',
            'element' => 'button',
            'attributes' => [
                'type' => 'submit',
                'class' => '',
            ],
            'settings' => [
                'align' => 'left',
                'button_style' => 'default',
                'container_class' => '',
                'help_message' => '',
                'background_color' => '#C8102E',
                'button_size' => 'md',
                'color' => '#ffffff',
                'button_ui' => [
                    'type' => 'default',
                    'text' => "S'abonner",
                    'img_url' => '',
                ],
            ],
            'editor_options' => [
                'title' => 'Submit Button',
            ],
        ],
    ];

    wpFluent()->table('fluentform_forms')->where('id', $id)->update([
        'title' => 'Newsletter',
        'form_fields' => wp_json_encode($fields),
    ]);
}

function a30_update_form_settings(int $id, string $message): void
{
    if (!function_exists('wpFluent')) {
        return;
    }

    $table = wpFluent()->table('fluentform_form_meta');
    $row = $table->where('form_id', $id)->where('meta_key', 'formSettings')->first();
    $settings = $row ? json_decode($row->value, true) : [];

    if (!is_array($settings)) {
        $settings = [];
    }

    $settings['confirmation']['messageToShow'] = $message;
    $settings['confirmation']['samePageFormBehavior'] = $settings['confirmation']['samePageFormBehavior'] ?? 'hide_form';
    $value = wp_json_encode($settings);

    if ($row) {
        $table->where('id', $row->id)->update(['value' => $value]);
    } else {
        $table->insert([
            'form_id' => $id,
            'meta_key' => 'formSettings',
            'value' => $value,
        ]);
    }
}

function a30_configure_contact_notification(int $form_id): void
{
    if (!function_exists('wpFluent')) {
        return;
    }

    $notification = [
        'name' => 'Notification administrateur',
        'sendTo' => [
            'type' => 'email',
            'email' => '{wp.admin_email}',
            'field' => 'email',
            'routing' => [
                [
                    'email' => null,
                    'field' => null,
                    'operator' => '=',
                    'value' => null,
                ],
            ],
        ],
        'fromName' => 'aikido30',
        'fromEmail' => 'no-reply@aikido30.test',
        'replyTo' => '{inputs.email}',
        'bcc' => '',
        'subject' => 'Nouveau message — aikido30',
        'message' => '<p>{all_data}</p>',
        'conditionals' => [
            'status' => false,
            'type' => 'all',
            'conditions' => [
                [
                    'field' => null,
                    'operator' => '=',
                    'value' => null,
                ],
            ],
        ],
        'enabled' => true,
        'email_template' => '',
    ];

    $table = wpFluent()->table('fluentform_form_meta');
    $row = $table->where('form_id', $form_id)->where('meta_key', 'notifications')->first();
    $value = wp_json_encode($notification);

    if ($row) {
        $table->where('id', $row->id)->update(['value' => $value]);
    } else {
        $table->insert([
            'form_id' => $form_id,
            'meta_key' => 'notifications',
            'value' => $value,
        ]);
    }
}

function a30_update_form(int $id, array $labels, string $title, string $submit): void
{
    if (!function_exists('wpFluent')) {
        return;
    }

    $form = wpFluent()->table('fluentform_forms')->find($id);

    if (!$form) {
        return;
    }

    $fields = json_decode($form->form_fields, true);

    if (!is_array($fields) || empty($fields['fields'])) {
        return;
    }

    foreach ($fields['fields'] as &$field) {
        $element = $field['element'] ?? '';
        $name = $field['attributes']['name'] ?? '';

        if ($element === 'input_name' && isset($field['fields'])) {
            foreach ($field['fields'] as $sub_name => &$sub_field) {
                if ($sub_name === 'first_name') {
                    $sub_field['settings']['label'] = 'Prénom';
                }

                if ($sub_name === 'last_name') {
                    $sub_field['settings']['label'] = 'Nom';
                }
            }
            unset($sub_field);
        }

        if ($name !== '' && isset($labels[$name])) {
            $field['settings']['label'] = $labels[$name];
            $field['settings']['admin_field_label'] = $labels[$name];
        }
    }
    unset($field);

    if (isset($fields['submitButton']['settings']['button_ui']['text'])) {
        $fields['submitButton']['settings']['button_ui']['text'] = $submit;
    }

    wpFluent()->table('fluentform_forms')->where('id', $id)->update([
        'title' => $title,
        'form_fields' => wp_json_encode($fields),
    ]);
}

/* -------------------------------------------------------------------------
 * Réglages généraux
 * ---------------------------------------------------------------------- */

update_option('blogname', 'aikido30');
update_option('blogdescription', "L'aïkido dans le Gard");

/* -------------------------------------------------------------------------
 * Médias
 * ---------------------------------------------------------------------- */

$hero_id = a30_media('hero', 'hero-aikido.jpg', "Projection d'aïkido", "Deux pratiquants d'aïkido lors d'une projection");
$stage_id = a30_media('stage-photo', 'hero-aikido.jpg', 'Stage Michel Lapierre', "Projection d'aïkido dans un dojo");
$fete_id = a30_media('fete', 'technique.jpg', "Fête de l'aïkido", 'Deux pratiquants sur le tatami');
$horaires_id = a30_media('horaires', 'club-poulx.jpg', 'Dojo de Poulx', 'Silhouette d’un pratiquant devant les cloisons du dojo');
$essence_id = a30_media('essence', 'discipline-aikido.jpg', "L'essence de l'aïkido", 'Détail d’une technique à deux');

$logo_id = a30_media('logo', 'logo-aikido30.png', 'Logo aikido30', 'Logo aikido30');
if ($logo_id > 0) {
    update_option('site_logo', $logo_id);
}
$gallery_ids = [
    a30_media('galerie-1', 'discipline-aikido.jpg', 'Technique à deux', 'Deux pratiquants travaillent une technique d’aïkido'),
    a30_media('galerie-2', 'hero-aikido.jpg', 'Projection', 'Projection d’aïkido dans une ambiance de dojo'),
    a30_media('galerie-3', 'discipline-jeunes.jpg', 'Cours jeunes', 'Enfants en cours d’aïkido'),
    a30_media('galerie-4', 'club-poulx.jpg', 'Dojo', 'Silhouette d’un pratiquant devant les cloisons du dojo'),
    a30_media('galerie-5', 'technique.jpg', 'Travail au sol', 'Deux pratiquants au sol sur le tatami'),
];

/* -------------------------------------------------------------------------
 * Accueil
 * ---------------------------------------------------------------------- */

$home = a30_pattern('aikido30/hero-home')
    . a30_pattern('aikido30/marquee')
    . a30_pattern('aikido30/piliers')
    . a30_pattern('aikido30/disciplines-section')
    . a30_pattern('aikido30/clubs-section')
    . a30_pattern('aikido30/events-section')
    . a30_pattern('aikido30/posts-section')
    . a30_pattern('aikido30/cta');

a30_page('accueil', $home);

/* -------------------------------------------------------------------------
 * Hub clubs
 * ---------------------------------------------------------------------- */

a30_page(
    'clubs',
    a30_section(
        'section--white',
        a30_container(
            a30_eyebrow('Les clubs') .
            a30_h2('Deux dojos dans le Gard') .
            a30_lead('Poulx et Saint-Gervasy, deux dojos de proximité réunis au sein du collectif aikido30.') .
            a30_pattern('aikido30/clubs-grid') .
            a30_buttons([
                ['label' => 'Nous contacter', 'url' => '/contact/', 'class' => 'is-style-outline'],
            ]),
            '1200px'
        )
    )
);
a30_template('clubs', 'page-wide');

/* -------------------------------------------------------------------------
 * Hub disciplines
 * ---------------------------------------------------------------------- */

a30_page(
    'decouvrir',
    a30_section(
        'section--white',
        a30_container(
            a30_eyebrow('Disciplines') .
            a30_h2('Deux façons de pratiquer') .
            a30_lead("L'aïkido pour les ados et les adultes, l'aïkido jeunes pour les 6–13 ans : deux pratiques, un même art du mouvement.") .
            a30_pattern('aikido30/disciplines-grid'),
            '1200px'
        )
    ) . a30_pattern('aikido30/faq')
);
a30_template('decouvrir', 'page-wide');

/* -------------------------------------------------------------------------
 * Fiches clubs
 * ---------------------------------------------------------------------- */

function a30_club_content(array $club): string
{
    $html = a30_photo_band($club['photo'], 'Fiche club · ' . $club['city'], $club['kanji'], $club['city']);

    $html .= a30_section(
        'section--white',
        a30_container(
            a30_lead($club['intro']) .
            a30_h2('Informations pratiques') .
            a30_p('<strong>Dojo</strong><br>' . $club['address']) .
            a30_p('<strong>Téléphone</strong><br><a href="tel:+33672786310">06 72 78 63 10</a>') .
            a30_p('<strong>Accès</strong><br>' . $club['access']) .
            a30_buttons([
                ['label' => 'S\'inscrire à ' . $club['city'], 'url' => '/inscription/?club=' . $club['slug']],
                ['label' => 'Voir sur OpenStreetMap', 'url' => $club['map'], 'class' => 'is-style-outline'],
            ])
        )
    );

    $html .= a30_section(
        'section--washi',
        a30_container(
            a30_h2('Horaires 2026-2027') .
            a30_table(['Jour', 'Horaire', 'Cours', 'Public'], $club['schedule']) .
            a30_p('Les horaires sont donnés à titre indicatif et peuvent évoluer en cours de saison.')
        )
    );

    $html .= a30_section(
        'section--white',
        a30_container(
            a30_h2('Tarifs 2026-2027') .
            a30_table(['Formule', 'Tarif'], $club['prices']) .
            a30_p('Facilités : paiement en 3 chèques, espèces, Pass\'Sport et chèques ANCV.') .
            a30_buttons([
                ['label' => 'Télécharger le bulletin d\'inscription', 'url' => '/inscription/', 'class' => 'is-style-outline'],
            ])
        )
    );

    $html .= a30_section(
        'section--washi',
        a30_container(
            a30_h2('Les enseignants') .
            '<!-- wp:group {"className":"teacher-grid","layout":{"type":"default"}} --><div class="wp-block-group teacher-grid">' .
            implode('', $club['teachers']) .
            '</div><!-- /wp:group -->'
        )
    );

    $html .= a30_pattern('aikido30/cta');

    return $html;
}

$poulx = [
    'slug' => 'poulx',
    'city' => 'Poulx',
    'photo' => 'club-poulx.jpg',
    'kanji' => '道場',
    'intro' => "Le dojo de Poulx accueille les jeunes, les ados et les adultes depuis 2011, dans une ambiance conviviale et exigeante.",
    'address' => 'Dojo, impasse des Micocouliers<br>(derrière l\'école primaire)<br>30320 Poulx',
    'access' => 'Parking à proximité, accès par l\'impasse des Micocouliers.',
    'map' => 'https://www.openstreetmap.org/search?query=Impasse%20des%20Micocouliers%2030320%20Poulx',
    'schedule' => [
        ['Lundi', '16h30–17h30', 'Aïkido jeunes', '6–13 ans'],
        ['Mercredi', '18h–19h', 'Aïkido jeunes', '6–13 ans'],
        ['Mercredi', '19h–20h30', 'Aïkido ados/adultes', '14 ans et +'],
    ],
    'prices' => [
        ['Aïkido jeunes — 1 cours/semaine', '115 €'],
        ['Aïkido jeunes — 2 à 3 cours/semaine', '155 €'],
        ['Aïkido ados/adultes — 2 cours/semaine', '165 €'],
    ],
    'teachers' => [
        a30_teacher('Serge Grissi', '6e dan · DEJEPS', 'Directeur technique du collectif, il enseigne l\'aïkido jeunes, ados et adultes.'),
    ],
];

$gervasy = [
    'slug' => 'saint-gervasy',
    'city' => 'Saint-Gervasy',
    'photo' => 'club-gervasy.jpg',
    'kanji' => '道場',
    'intro' => "Le dojo de Saint-Gervasy accueille les jeunes et les adultes le jeudi soir, derrière le foyer socio-culturel.",
    'address' => 'Dojo, 1 avenue de St Didier<br>(derrière le foyer socio-culturel)<br>30320 Saint-Gervasy',
    'access' => 'Accès par l\'avenue de St Didier, parking devant le foyer.',
    'map' => 'https://www.openstreetmap.org/search?query=1%20avenue%20de%20St%20Didier%2030320%20Saint-Gervasy',
    'schedule' => [
        ['Jeudi', '18h–19h', 'Aïkido jeunes', '6–13 ans'],
        ['Jeudi', '19h–20h30', 'Aïkido ados/adultes', '14 ans et +'],
    ],
    'prices' => [
        ['Aïkido jeunes — 1 cours/semaine', '115 €'],
        ['Aïkido ados/adultes — 1 cours/semaine', '165 €'],
    ],
    'teachers' => [
        a30_teacher('Serge Grissi', '6e dan · DEJEPS', 'Directeur technique du collectif, il enseigne l\'aïkido jeunes, ados et adultes.'),
    ],
];

a30_page('clubs/poulx', a30_club_content($poulx));
a30_template('clubs/poulx', 'page-club');
a30_title('clubs/poulx', 'Aïkido à Poulx');

a30_page('clubs/saint-gervasy', a30_club_content($gervasy));
a30_template('clubs/saint-gervasy', 'page-club');
a30_title('clubs/saint-gervasy', 'Aïkido à Saint-Gervasy');

/* -------------------------------------------------------------------------
 * Disciplines
 * ---------------------------------------------------------------------- */

function a30_discipline_content(array $discipline, string $photo = '', string $kanji = ''): string
{
    $html = $photo !== '' ? a30_photo_band($photo, 'Discipline', $kanji) : '';

    $html .= a30_section(
        'section--white',
        a30_container(
            a30_lead($discipline['intro']) .
            a30_h2('Pour qui ?') .
            a30_p($discipline['for']) .
            a30_h2('Concrètement') .
            a30_p($discipline['how']) .
            a30_h2('Où pratiquer') .
            a30_p($discipline['where']) .
            a30_buttons([
                ['label' => 'Voir les clubs', 'url' => '/clubs/'],
                ['label' => 'S\'inscrire', 'url' => '/inscription/', 'class' => 'is-style-outline'],
            ])
        )
    );

    $html .= a30_pattern('aikido30/cta');

    return $html;
}

$disciplines = [
    'decouvrir/aikido' => [
        'intro' => "L'aïkido est un art martial japonais fondé par Morihei Ueshiba. Il repose sur l'utilisation de l'énergie de l'adversaire pour déséquilibrer sans frapper.",
        'for' => "Les adolescents et les adultes, débutants compris. Aucune condition physique particulière n'est requise.",
        'how' => "Un cours commence par un échauffement, puis des techniques à deux ou à plusieurs, en alternant les rôles. On travaille les déplacements, les saisies, les projections et les immobilisations.",
        'where' => "À Poulx le mercredi soir et à Saint-Gervasy le jeudi soir.",
    ],
    'decouvrir/aikido-jeunes' => [
        'intro' => "L'aïkido jeunes est une pratique adaptée aux enfants de 6 à 13 ans : jeux d'équilibre, déplacements, respect de l'autre et confiance en soi.",
        'for' => "Les enfants de 6 à 13 ans, débutants ou déjà pratiquants.",
        'how' => "Les séances mêlent jeux, exercices de coordination et techniques simplifiées. L'objectif est de prendre du plaisir tout en apprenant les bases.",
        'where' => "À Poulx le lundi et le mercredi, à Saint-Gervasy le jeudi.",
    ],
];

$discipline_media = [
    'decouvrir/aikido' => ['discipline-aikido.jpg', '合'],
    'decouvrir/aikido-jeunes' => ['discipline-jeunes.jpg', '子'],
];

foreach ($disciplines as $path => $discipline) {
    $media = $discipline_media[$path] ?? ['', ''];
    a30_page($path, a30_discipline_content($discipline, $media[0], $media[1]));
    a30_template($path, 'page-discipline');
}

/* -------------------------------------------------------------------------
 * Inscription
 * ---------------------------------------------------------------------- */

$inscription = a30_section(
    'section--white',
    a30_container(
        a30_lead("Choisissez votre club, préparez vos documents et pré-inscrivez-vous en ligne. Nous vous recontactons pour finaliser l'inscription et le paiement.") .
        a30_h2('Comment s\'inscrire ?') .
        a30_steps([
            ['title' => 'Choisir son club', 'text' => 'Poulx ou Saint-Gervasy, selon votre ville et vos disponibilités.'],
            ['title' => 'Préparer son dossier', 'text' => 'Certificat médical ou QS-SPORT, autorisation parentale pour les mineurs, moyen de paiement.'],
            ['title' => 'S\'inscrire', 'text' => 'Remplissez le formulaire, nous vous confirmons votre place et le montant à régler.'],
        ]) .
        a30_h2('Tarifs 2026-2027') .
        a30_table(
            ['Cours', 'Poulx', 'Saint-Gervasy'],
            [
                ['Aïkido jeunes — 1 cours/semaine', '115 €', '115 €'],
                ['Aïkido jeunes — 2 à 3 cours/semaine', '155 €', '—'],
                ['Aïkido ados/adultes', '165 €', '165 €'],
            ]
        ) .
        a30_p('Facilités de paiement : 3 chèques, espèces, Pass\'Sport et chèques ANCV.') .
        a30_h2('Documents à préparer') .
        a30_list([
            'Un certificat médical de non contre-indication ou un QS-SPORT.',
            'Une autorisation parentale pour les mineurs.',
            'Le règlement de la cotisation (carte, chèques, espèces, Pass\'Sport ou ANCV).',
        ]),
        '720px',
        'container--left'
    )
);

$inscription .= a30_section(
    'section--washi',
    a30_container(
        a30_h2('Pré-inscription en ligne') .
        a30_p("Remplissez le formulaire en 3 étapes. Vous pouvez régler en ligne (si disponible) ou sur place. Nous vous recontactons sous 48 h ouvrées si nécessaire.") .
        '<!-- wp:shortcode -->[aikido30_inscription]<!-- /wp:shortcode -->',
        '720px',
        'container--left'
    )
);

$inscription .= a30_pattern('aikido30/faq');
$inscription .= a30_pattern('aikido30/cta');

a30_page('inscription', $inscription);
a30_template('inscription', 'page-wide');

/* -------------------------------------------------------------------------
 * Contact
 * ---------------------------------------------------------------------- */

$contact = a30_section(
    'section--white',
    a30_container(
        '<!-- wp:columns {"className":"contact-grid"} --><div class="wp-block-columns contact-grid">' .
        '<!-- wp:column --><div class="wp-block-column">' .
        a30_h2('Nous contacter') .
        a30_p('<strong>Téléphone</strong><br><a href="tel:+33672786310">06 72 78 63 10</a>') .
        a30_p('<strong>Email</strong><br><a href="mailto:aikido30@aikido30.fr">aikido30@aikido30.fr</a>') .
        a30_p('<strong>Siège</strong><br>1147 chemin de la Calmette<br>30000 Nîmes') .
        a30_p('<a href="https://www.openstreetmap.org/search?query=1147%20chemin%20de%20la%20Calmette%2030000%20Nimes" rel="noopener">Voir sur OpenStreetMap</a>') .
        a30_p('Réponse sous 48 h ouvrées.') .
        '</div><!-- /wp:column -->' .
        '<!-- wp:column --><div class="wp-block-column">' .
        a30_h2('Écrivez-nous') .
        a30_p('Une question sur les cours, les tarifs ou l\'inscription ?') .
        '<!-- wp:shortcode -->[fluentform id="1"]<!-- /wp:shortcode -->' .
        '</div><!-- /wp:column -->' .
        '</div><!-- /wp:columns -->',
        '1000px',
        'container--left'
    )
);

a30_page('contact', $contact);
a30_template('contact', 'page-wide');

/* -------------------------------------------------------------------------
 * À propos
 * ---------------------------------------------------------------------- */

$about = a30_section(
    'section--white',
    a30_container(
        a30_lead("aikido30 rassemble deux clubs d'aïkido du Gard : Poulx et Saint-Gervasy. Un collectif, une même pratique, une envie de transmettre.") .
        a30_h2('Le collectif') .
        a30_p("Dans la continuité de l'ancien comité départemental d'aïkido du Gard, aikido30 fédère les pratiquants et les clubs du territoire. Le collectif organise des interclubs, des stages et des temps forts ouverts à tous.") .
        a30_p("Les clubs de Poulx et Saint-Gervasy partagent les mêmes enseignants, la même exigence et la même convivialité. Les pratiquants peuvent circuler d'un dojo à l'autre selon leurs disponibilités.") .
        a30_h2('Les enseignants') .
        '<!-- wp:group {"className":"teacher-grid","layout":{"type":"default"}} --><div class="wp-block-group teacher-grid">' .
        a30_teacher('Serge Grissi', '6e dan · DEJEPS', 'Directeur technique, médaillé d\'or de la Jeunesse et des Sports et de la Vie Associative.') .
        '</div><!-- /wp:group -->' .
        a30_h2('Nos valeurs') .
        a30_list([
            'Une pratique accessible, sans compétition ni violence.',
            'Le respect, l\'écoute et l\'entraide sur le tatami.',
            'La transmission entre les générations.',
            'L\'ancrage local, dans le Gard.',
        ]) .
        a30_buttons([
            ['label' => 'Découvrir les clubs', 'url' => '/clubs/'],
            ['label' => 'S\'inscrire', 'url' => '/inscription/', 'class' => 'is-style-outline'],
        ])
    )
);

a30_page('a-propos', $about);

/* -------------------------------------------------------------------------
 * Mentions légales
 * ---------------------------------------------------------------------- */

$mentions = a30_section(
    'section--white',
    a30_container(
        a30_h2('Éditeur du site') .
        a30_p("aikido30, association loi 1901.<br>1147 chemin de la Calmette, 30000 Nîmes.<br>Email : <a href=\"mailto:aikido30@aikido30.fr\">aikido30@aikido30.fr</a><br>Téléphone : <a href=\"tel:+33672786310\">06 72 78 63 10</a>") .
        a30_h2('Responsable de publication') .
        a30_p("Le président de l'association aikido30.") .
        a30_h2('Hébergeur') .
        a30_p("Les coordonnées de l'hébergeur sont à compléter avant la mise en production.") .
        a30_h2('Propriété intellectuelle') .
        a30_p("L'ensemble des contenus (textes, photos, logos) est protégé. Toute reproduction sans autorisation est interdite.") .
        a30_h2('Crédits') .
        a30_p("Photos et visuels : aikido30. Conception et développement : à compléter.")
    )
);

a30_page('mentions-legales', $mentions);

/* -------------------------------------------------------------------------
 * Confidentialité
 * ---------------------------------------------------------------------- */

$confidentialite = a30_section(
    'section--white',
    a30_container(
        a30_h2('Responsable du traitement') .
        a30_p("aikido30, 1147 chemin de la Calmette, 30000 Nîmes. Contact : <a href=\"mailto:aikido30@aikido30.fr\">aikido30@aikido30.fr</a>.") .
        a30_h2('Données collectées') .
        a30_p("Nous collectons uniquement les données nécessaires au traitement de votre demande ou de votre inscription : nom, prénom, email, téléphone, adresse, date de naissance, club et cours souhaités.") .
        a30_h2('Finalités et bases légales') .
        a30_list([
            'Gérer votre demande de contact : intérêt légitime.',
            'Gérer votre inscription : exécution du contrat.',
            'Vous envoyer la newsletter : consentement.',
            'Conserver les justificatifs comptables : obligation légale.',
        ]) .
        a30_h2('Durée de conservation') .
        a30_p("Les données d'inscription sont conservées trois ans après la dernière saison. Les justificatifs comptables sont conservés dix ans. Les demandes de contact non abouties sont supprimées après douze mois.") .
        a30_h2('Vos droits') .
        a30_p("Vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité. Pour l'exercer, écrivez à <a href=\"mailto:aikido30@aikido30.fr\">aikido30@aikido30.fr</a>.") .
        a30_h2('Cookies') .
        a30_p("Le site n'utilise pas de cookies publicitaires. La mesure d'audience est réalisée sans cookie. Les formulaires et le paiement peuvent déposer des cookies techniques nécessaires à leur fonctionnement.") .
        a30_h2('Sous-traitants') .
        a30_p("Hébergement, envoi d'emails et paiement en ligne peuvent faire appel à des prestataires situés dans l'Union européenne, liés par des contrats de sous-traitance.")
    )
);

a30_page('confidentialite', $confidentialite);

/* -------------------------------------------------------------------------
 * Accessibilité
 * ---------------------------------------------------------------------- */

$accessibilite = a30_section(
    'section--white',
    a30_container(
        a30_h2('Déclaration d\'accessibilité') .
        a30_p("aikido30 s'engage à rendre son site accessible aux personnes en situation de handicap. Le site vise le niveau AA des recommandations WCAG 2.2 / RGAA 4.1.") .
        a30_h2('Mesures mises en place') .
        a30_list([
            'Navigation au clavier et lien d\'évitement.',
            'Contrastes conformes et textes redimensionnables.',
            'Formulaires avec labels et messages d\'erreur explicites.',
            'Images porteuses d\'information avec alternative textuelle.',
        ]) .
        a30_h2('Signaler un problème') .
        a30_p("Si vous rencontrez une difficulté d'accès, écrivez à <a href=\"mailto:aikido30@aikido30.fr\">aikido30@aikido30.fr</a> en précisant la page concernée.")
    )
);

a30_page('accessibilite', $accessibilite);

/* -------------------------------------------------------------------------
 * Galerie
 * ---------------------------------------------------------------------- */

$gallery = '<!-- wp:gallery {"linkTo":"none","className":"a30-gallery"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped a30-gallery">';

foreach ($gallery_ids as $image_id) {
    if (!$image_id) {
        continue;
    }

    $url = wp_get_attachment_image_url($image_id, 'large');
    $alt = (string) get_post_meta($image_id, '_wp_attachment_image_alt', true);

    $gallery .= '<!-- wp:image {"id":' . $image_id . ',"sizeSlug":"large","linkDestination":"none"} -->'
        . '<figure class="wp-block-image size-large"><img src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '" class="wp-image-' . $image_id . '"/></figure>'
        . '<!-- /wp:image -->';
}

$gallery .= '</figure><!-- /wp:gallery -->';

a30_page(
    'galerie',
    a30_section(
        'section--white',
        a30_container(
            a30_lead("Quelques images des cours, des stages et des temps forts du collectif.") .
            $gallery,
            '1100px',
            'container--left'
        )
    )
);
a30_template('galerie', 'page-wide');

/* -------------------------------------------------------------------------
 * Articles
 * ---------------------------------------------------------------------- */

a30_create_post(
    'stage-michel-lapierre-octobre-2026',
    'Stage Michel Lapierre : retour sur le week-end des 24 et 25 octobre',
    a30_p("Le stage annuel de Michel Lapierre, 6e dan DEJEPS, a réuni les pratiquants des deux clubs à Poulx.") .
    a30_p("Deux jours de travail intense, avec un accent sur les déplacements et les techniques de projection."),
    $stage_id,
    'Stages',
    '2026-11-05 10:00:00',
    ['Stage', 'Michel Lapierre']
);

a30_create_post(
    'fete-de-laikido-2026',
    "Retour sur la fête de l'aïkido 2026",
    a30_p("La fête de l'aïkido a réuni les pratiquants des deux clubs autour d'ateliers, de démonstrations et d'un moment convivial.") .
    a30_p("Merci aux bénévoles, aux enseignants et aux familles qui ont fait de cette journée une belle réussite."),
    $fete_id,
    'Vie des clubs',
    '2026-11-10 09:00:00',
    ['Fête de l’aïkido', 'Poulx']
);

a30_create_post(
    'horaires-saison-2026-2027',
    'Les horaires de la saison 2026-2027',
    a30_p("La nouvelle saison est lancée. Retrouvez les horaires des cours à Poulx et à Saint-Gervasy.") .
    a30_list([
        'Poulx : aïkido jeunes le lundi et le mercredi, ados/adultes le mercredi.',
        'Saint-Gervasy : aïkido jeunes et ados/adultes le jeudi.',
    ]) .
    a30_buttons([['label' => 'Voir les clubs', 'url' => '/clubs/']]),
    $essence_id,
    'Actualités',
    '2026-10-28 08:00:00',
    ['Horaires', 'Saison 2026-2027']
);

/* -------------------------------------------------------------------------
 * Événements
 * ---------------------------------------------------------------------- */

a30_create_event([
    'slug' => 'stage-luc-mathevet-29-novembre-2026',
    'title' => 'Stage Luc Mathevet',
    'content' => "Stage ouvert à tous les pratiquants, avec Luc Mathevet, 7e dan shihan. Pensez à apporter votre certificat et votre tenue.",
    'excerpt' => 'Stage de rentrée avec Luc Mathevet à Nîmes.',
    'date_debut' => '2026-11-29 09:00:00',
    'date_fin' => '2026-11-29 17:00:00',
    'lieu' => 'Dojo du stade Jean Bouin, Nîmes',
    'tarif' => '30 €',
    'inscription_url' => '/inscription/',
    'statut' => 'normal',
    'type' => 'Stage',
    'public' => 'Tous',
    'category' => 'Stages',
    'tags' => ['Stage', 'Nîmes'],
]);

a30_create_event([
    'slug' => 'stage-de-rentree-5-decembre-2026',
    'title' => 'Stage de rentrée',
    'content' => "Stage de rentrée du collectif, ouvert aux jeunes et aux adultes. Au programme : techniques de base, travail au sabre et moment convivial.",
    'excerpt' => 'Stage de rentrée à Poulx, ouvert à tous.',
    'date_debut' => '2026-12-05 09:00:00',
    'date_fin' => '2026-12-05 17:00:00',
    'lieu' => 'Dojo de Poulx',
    'tarif' => '20 €',
    'inscription_url' => '/inscription/',
    'statut' => 'normal',
    'type' => 'Stage',
    'public' => 'Tous',
    'category' => 'Stages',
    'tags' => ['Stage', 'Poulx'],
]);

a30_create_event([
    'slug' => 'passage-de-grades-12-decembre-2026',
    'title' => 'Passage de grades',
    'content' => "Passage de grades kyu pour les pratiquants des deux clubs. Les candidats sont invités à se présenter 30 minutes avant le début de l'épreuve.",
    'excerpt' => 'Passage de grades kyu à Saint-Gervasy.',
    'date_debut' => '2026-12-12 14:00:00',
    'date_fin' => '2026-12-12 18:00:00',
    'lieu' => 'Dojo de Saint-Gervasy',
    'tarif' => 'Gratuit',
    'inscription_url' => '',
    'statut' => 'normal',
    'type' => 'Passage de grades',
    'public' => 'Tous',
    'category' => 'Stages',
    'tags' => ['Passage de grades', 'Saint-Gervasy'],
]);

a30_create_event([
    'slug' => 'ceremonie-des-grades-16-janvier-2027',
    'title' => 'Cérémonie des grades',
    'content' => "Cérémonie de remise des grades et moment convivial avec les familles.",
    'excerpt' => 'Cérémonie des grades à Poulx.',
    'date_debut' => '2027-01-16 18:00:00',
    'date_fin' => '2027-01-16 20:00:00',
    'lieu' => 'Dojo de Poulx',
    'tarif' => 'Gratuit',
    'inscription_url' => '',
    'statut' => 'normal',
    'type' => 'Vie du club',
    'public' => 'Tous',
    'category' => 'Vie des clubs',
    'tags' => ['Cérémonie', 'Poulx'],
]);

/* -------------------------------------------------------------------------
 * Formulaires
 * ---------------------------------------------------------------------- */

a30_update_form(
    1,
    [
        'names' => 'Nom',
        'email' => 'Email',
        'subject' => 'Sujet',
        'message' => 'Message',
    ],
    'Contact',
    'Envoyer'
);

a30_set_placeholders(1, [
    'first_name' => 'Prénom',
    'last_name' => 'Nom',
    'email' => 'Votre email',
    'subject' => 'Sujet',
    'message' => 'Votre message',
]);

a30_update_form_settings(1, 'Merci, votre message a bien été envoyé. Nous vous répondons sous 48 h ouvrées.');
a30_configure_contact_notification(1);

a30_replace_newsletter_form(2);
a30_update_form_settings(2, 'Merci, votre email est bien enregistré.');

/* -------------------------------------------------------------------------
 * Terminé
 * ---------------------------------------------------------------------- */

update_option('aikido30_content_seeded', 1);

WP_CLI::success('Contenu aikido30 importé.');
