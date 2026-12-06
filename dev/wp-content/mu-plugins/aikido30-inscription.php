<?php
/**
 * Plugin Name: aikido30 Inscription
 * Description: Formulaire d'inscription complet, suivi des inscriptions et paiement.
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

if (!defined('AIKIDO30_SEASON')) {
    define('AIKIDO30_SEASON', '2026-2027');
}

/* -------------------------------------------------------------------------
 * Configuration
 * ---------------------------------------------------------------------- */

/**
 * Catalogue des clubs, cours et tarifs.
 *
 * @return array<string, array<string, mixed>>
 */
function aikido30_registration_catalog(): array
{
    return [
        'poulx' => [
            'label' => 'Poulx',
            'address' => 'Dojo, impasse des Micocouliers, 30320 Poulx',
            'courses' => [
                'aikido-jeunes-1' => [
                    'label' => 'Aïkido jeunes — 1 cours/semaine',
                    'public' => '6–13 ans',
                    'price' => 115,
                ],
                'aikido-jeunes-2' => [
                    'label' => 'Aïkido jeunes — 2 à 3 cours/semaine',
                    'public' => '6–13 ans',
                    'price' => 155,
                ],
                'ados-adultes' => [
                    'label' => 'Aïkido ados/adultes — 2 cours/semaine',
                    'public' => '14 ans et +',
                    'price' => 165,
                ],
            ],
        ],
        'saint-gervasy' => [
            'label' => 'Saint-Gervasy',
            'address' => 'Dojo, 1 avenue de St Didier, 30320 Saint-Gervasy',
            'courses' => [
                'aikido-jeunes-1' => [
                    'label' => 'Aïkido jeunes — 1 cours/semaine',
                    'public' => '6–13 ans',
                    'price' => 115,
                ],
                'ados-adultes' => [
                    'label' => 'Aïkido ados/adultes — 1 cours/semaine',
                    'public' => '14 ans et +',
                    'price' => 165,
                ],
            ],
        ],
    ];
}

/**
 * @return array<string, mixed>|null
 */
function aikido30_registration_club(string $club): ?array
{
    $catalog = aikido30_registration_catalog();

    return $catalog[$club] ?? null;
}

/**
 * @return array<string, mixed>|null
 */
function aikido30_registration_course(string $club, string $course): ?array
{
    $club_data = aikido30_registration_club($club);

    return $club_data['courses'][$course] ?? null;
}

function aikido30_registration_amount(string $club, string $course): ?int
{
    $course_data = aikido30_registration_course($club, $course);

    if ($course_data === null) {
        return null;
    }

    return $course_data['price'] === null ? null : (int) $course_data['price'];
}

function aikido30_registration_amount_label(?int $amount): string
{
    return $amount === null ? 'Sur devis' : $amount . ' €';
}

function aikido30_payment_links(): array
{
    $links = get_option('aikido30_payment_links', []);

    return is_array($links) ? $links : [];
}

function aikido30_payment_url(string $club, string $course): string
{
    $links = aikido30_payment_links();
    $url = $links[$club][$course] ?? '';

    return is_string($url) ? esc_url_raw($url) : '';
}

function aikido30_stripe_secret(): string
{
    if (defined('AIKIDO30_STRIPE_SECRET') && is_string(AIKIDO30_STRIPE_SECRET)) {
        return AIKIDO30_STRIPE_SECRET;
    }

    return '';
}

function aikido30_online_payment_available(string $club, string $course): bool
{
    $course_data = aikido30_registration_course($club, $course);

    if ($course_data === null || $course_data['price'] === null) {
        return false;
    }

    if (aikido30_helloasso_configured()) {
        return true;
    }

    if (aikido30_payment_url($club, $course) !== '') {
        return true;
    }

    return aikido30_stripe_secret() !== '';
}

/* -------------------------------------------------------------------------
 * HelloAsso Checkout
 * ---------------------------------------------------------------------- */

function aikido30_helloasso_org_slug(): string
{
    if (defined('AIKIDO30_HELLOASSO_ORG_SLUG') && is_string(AIKIDO30_HELLOASSO_ORG_SLUG)) {
        return trim(AIKIDO30_HELLOASSO_ORG_SLUG);
    }

    return trim((string) get_option('aikido30_helloasso_org_slug', ''));
}

function aikido30_helloasso_client_id(): string
{
    if (defined('AIKIDO30_HELLOASSO_CLIENT_ID') && is_string(AIKIDO30_HELLOASSO_CLIENT_ID)) {
        return trim(AIKIDO30_HELLOASSO_CLIENT_ID);
    }

    return trim((string) get_option('aikido30_helloasso_client_id', ''));
}

function aikido30_helloasso_client_secret(): string
{
    if (defined('AIKIDO30_HELLOASSO_CLIENT_SECRET') && is_string(AIKIDO30_HELLOASSO_CLIENT_SECRET)) {
        return trim(AIKIDO30_HELLOASSO_CLIENT_SECRET);
    }

    return trim((string) get_option('aikido30_helloasso_client_secret', ''));
}

function aikido30_helloasso_configured(): bool
{
    return aikido30_helloasso_org_slug() !== ''
        && aikido30_helloasso_client_id() !== ''
        && aikido30_helloasso_client_secret() !== '';
}

function aikido30_helloasso_webhook_token(): string
{
    $token = (string) get_option('aikido30_helloasso_webhook_token', '');

    if ($token === '') {
        $token = wp_generate_password(48, false, false);
        update_option('aikido30_helloasso_webhook_token', $token, false);
    }

    return $token;
}

function aikido30_helloasso_webhook_url(): string
{
    return add_query_arg(
        'token',
        aikido30_helloasso_webhook_token(),
        rest_url('aikido30/v1/helloasso')
    );
}

/**
 * @return string|null
 */
function aikido30_helloasso_token(): ?string
{
    $cached = get_transient('aikido30_helloasso_token');

    if (is_string($cached) && $cached !== '') {
        return $cached;
    }

    if (!aikido30_helloasso_configured()) {
        return null;
    }

    $response = wp_remote_post(
        'https://api.helloasso.com/oauth2/token',
        [
            'timeout' => 20,
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'body' => [
                'grant_type' => 'client_credentials',
                'client_id' => aikido30_helloasso_client_id(),
                'client_secret' => aikido30_helloasso_client_secret(),
            ],
        ]
    );

    if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) >= 300) {
        return null;
    }

    $body = json_decode((string) wp_remote_retrieve_body($response), true);

    if (!is_array($body) || empty($body['access_token'])) {
        return null;
    }

    $token = (string) $body['access_token'];
    $expires = (int) ($body['expires_in'] ?? 3600);
    set_transient('aikido30_helloasso_token', $token, max(60, $expires - 120));

    return $token;
}

function aikido30_is_minor(string $birthdate): bool
{
    $age = aikido30_age_from_birthdate($birthdate);

    return $age !== null && $age < 18;
}

/**
 * @return array{0: string, 1: string}
 */
function aikido30_split_name(string $name): array
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = (string) ($parts[0] ?? '');
    $last = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';

    return [$first, $last];
}

/**
 * @return string|WP_Error
 */
function aikido30_helloasso_create_checkout(int $post_id, string $reference, array $data, ?int $amount)
{
    if (!aikido30_helloasso_configured()) {
        return new WP_Error('aikido30_helloasso', 'HelloAsso n’est pas configuré.');
    }

    if ($amount === null || $amount <= 0) {
        return new WP_Error('aikido30_helloasso', 'Montant invalide pour le paiement en ligne.');
    }

    $token = aikido30_helloasso_token();

    if ($token === null) {
        return new WP_Error('aikido30_helloasso', 'Connexion à HelloAsso impossible.');
    }

    $is_minor = aikido30_is_minor((string) $data['birthdate']);
    $payer_name = $is_minor && $data['guardian_name'] !== ''
        ? aikido30_split_name((string) $data['guardian_name'])
        : [(string) $data['first_name'], (string) $data['last_name']];

    $payer = [
        'firstName' => $payer_name[0],
        'lastName' => $payer_name[1] !== '' ? $payer_name[1] : $payer_name[0],
        'email' => $is_minor && $data['guardian_email'] !== '' ? (string) $data['guardian_email'] : (string) $data['email'],
        'address' => (string) $data['address'],
        'city' => (string) $data['city'],
        'zipCode' => (string) $data['postal_code'],
        'country' => 'FRA',
    ];

    if (!$is_minor) {
        $payer['dateOfBirth'] = (string) $data['birthdate'];
    }

    $item_name = mb_substr(
        'Inscription aikido30 — ' . $data['club_label'] . ' — ' . $data['course_label'] . ' — ' . AIKIDO30_SEASON,
        0,
        250
    );

    $body = [
        'totalAmount' => $amount * 100,
        'initialAmount' => $amount * 100,
        'itemName' => $item_name,
        'backUrl' => add_query_arg(['inscription' => 'cancel', 'ref' => $reference], home_url('/inscription/')),
        'errorUrl' => add_query_arg(['inscription' => 'helloasso_error', 'ref' => $reference], home_url('/inscription/')),
        'returnUrl' => add_query_arg(['inscription' => 'helloasso_return', 'ref' => $reference], home_url('/inscription/')),
        'containsDonation' => false,
        'payer' => $payer,
        'metadata' => [
            'registration_id' => $post_id,
            'reference' => $reference,
            'club' => $data['club'],
            'course' => $data['course'],
        ],
    ];

    $response = wp_remote_post(
        'https://api.helloasso.com/v5/organizations/' . rawurlencode(aikido30_helloasso_org_slug()) . '/checkout-intents',
        [
            'timeout' => 25,
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'body' => wp_json_encode($body),
        ]
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    $payload = json_decode((string) wp_remote_retrieve_body($response), true);

    if ($code >= 300 || !is_array($payload) || empty($payload['redirectUrl'])) {
        $message = is_array($payload)
            ? (string) ($payload['message'] ?? $payload['error'] ?? 'Erreur HelloAsso.')
            : 'Erreur HelloAsso.';

        return new WP_Error('aikido30_helloasso', $message);
    }

    if (!empty($payload['id'])) {
        update_post_meta($post_id, '_a30_helloasso_checkout_id', (int) $payload['id']);
    }

    return esc_url_raw((string) $payload['redirectUrl']);
}

/**
 * @return array<string, mixed>|null
 */
function aikido30_helloasso_get_checkout(int $checkout_id): ?array
{
    if (!aikido30_helloasso_configured() || $checkout_id <= 0) {
        return null;
    }

    $token = aikido30_helloasso_token();

    if ($token === null) {
        return null;
    }

    $response = wp_remote_get(
        'https://api.helloasso.com/v5/organizations/' . rawurlencode(aikido30_helloasso_org_slug()) . '/checkout-intents/' . $checkout_id,
        [
            'timeout' => 20,
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ],
        ]
    );

    if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) >= 300) {
        return null;
    }

    $payload = json_decode((string) wp_remote_retrieve_body($response), true);

    return is_array($payload) ? $payload : null;
}

function aikido30_helloasso_verify_registration(int $post_id, int $checkout_id = 0): bool
{
    $stored_id = (int) get_post_meta($post_id, '_a30_helloasso_checkout_id', true);

    if ($checkout_id > 0 && $stored_id > 0 && $checkout_id !== $stored_id) {
        return false;
    }

    $checkout_id = $checkout_id > 0 ? $checkout_id : $stored_id;

    if ($checkout_id <= 0) {
        return false;
    }

    $checkout = aikido30_helloasso_get_checkout($checkout_id);

    if (!is_array($checkout)) {
        return false;
    }

    $metadata = $checkout['metadata'] ?? [];

    if (is_string($metadata)) {
        $metadata = json_decode($metadata, true);
    }

    if (!is_array($metadata) || (int) ($metadata['registration_id'] ?? 0) !== $post_id) {
        return false;
    }

    $order = $checkout['order'] ?? null;

    if (!is_array($order)) {
        return false;
    }

    $expected = (int) get_post_meta($post_id, '_a30_amount', true);
    $total = (int) ($order['amount']['total'] ?? 0);

    if ($expected > 0 && $total < $expected * 100) {
        return false;
    }

    $paid = false;

    foreach (($order['payments'] ?? []) as $payment) {
        $state = (string) ($payment['state'] ?? '');

        if (in_array($state, ['Authorized', 'Registered', 'Corrected'], true)) {
            $paid = true;
            break;
        }
    }

    if (!$paid) {
        return false;
    }

    update_post_meta($post_id, '_a30_payment_status', 'paye');
    update_post_meta($post_id, '_a30_helloasso_order_id', (int) ($order['id'] ?? 0));
    update_post_meta($post_id, '_a30_paid_at', current_time('mysql'));
    aikido30_send_payment_confirmation($post_id);

    return true;
}

function aikido30_send_payment_confirmation(int $post_id): void
{
    if (get_post_meta($post_id, '_a30_payment_confirmation_sent', true) === '1') {
        return;
    }

    $email = (string) get_post_meta($post_id, '_a30_email', true);
    $first_name = (string) get_post_meta($post_id, '_a30_first_name', true);
    $reference = (string) get_post_meta($post_id, '_a30_reference', true);

    if ($email === '' || !is_email($email)) {
        return;
    }

    $body = '<h2>Paiement confirmé</h2>'
        . '<p>Bonjour ' . esc_html($first_name) . ',</p>'
        . '<p>Nous confirmons la réception de votre paiement pour l’inscription <strong>' . esc_html($reference) . '</strong>.</p>'
        . '<p>À bientôt sur le tatami,<br>aikido30</p>';

    wp_mail(
        $email,
        'Paiement confirmé — aikido30 — ' . $reference,
        $body,
        ['Content-Type: text/html; charset=UTF-8']
    );

    update_post_meta($post_id, '_a30_payment_confirmation_sent', '1');
}

add_action(
    'rest_api_init',
    static function (): void {
        register_rest_route(
            'aikido30/v1',
            '/helloasso',
            [
                'methods' => 'POST',
                'callback' => 'aikido30_handle_helloasso_webhook',
                'permission_callback' => '__return_true',
            ]
        );
    }
);

function aikido30_handle_helloasso_webhook(WP_REST_Request $request): WP_REST_Response
{
    $expected = aikido30_helloasso_webhook_token();
    $provided = (string) $request->get_param('token');

    if ($expected === '' || !hash_equals($expected, $provided)) {
        return new WP_REST_Response(['error' => 'unauthorized'], 401);
    }

    $payload = $request->get_json_params();

    if (!is_array($payload)) {
        return new WP_REST_Response(['error' => 'invalid'], 400);
    }

    $metadata = $payload['metadata'] ?? [];

    if (is_string($metadata)) {
        $metadata = json_decode($metadata, true);
    }

    if (!is_array($metadata)) {
        $metadata = [];
    }

    $post_id = (int) ($metadata['registration_id'] ?? 0);
    $registration = $post_id > 0 ? get_post($post_id) : null;

    if (!$registration instanceof WP_Post || $registration->post_type !== 'inscription') {
        $registration = aikido30_registration_by_reference((string) ($metadata['reference'] ?? ''));
        $post_id = $registration instanceof WP_Post ? $registration->ID : 0;
    }

    if ($post_id <= 0 || !$registration instanceof WP_Post) {
        return new WP_REST_Response(['error' => 'not_found'], 404);
    }

    if (!aikido30_helloasso_configured()) {
        return new WP_REST_Response(['status' => 'ignored'], 200);
    }

    if (aikido30_helloasso_verify_registration($post_id)) {
        return new WP_REST_Response(['status' => 'ok'], 200);
    }

    return new WP_REST_Response(['status' => 'pending'], 200);
}

/**
 * @return array<string, string>
 */
function aikido30_payment_statuses(): array
{
    return [
        'en_attente' => 'En attente',
        'paye' => 'Payé',
        'hors_ligne' => 'Hors ligne',
        'annule' => 'Annulé',
    ];
}

function aikido30_payment_status_label(string $status): string
{
    $statuses = aikido30_payment_statuses();

    return $statuses[$status] ?? $status;
}

/**
 * @return array<string, string>
 */
function aikido30_payment_choices(): array
{
    return [
        'cheques' => '3 chèques',
        'especes' => 'Espèces',
        'pass_sport' => 'Pass’Sport',
        'ancv' => 'Chèques ANCV',
    ];
}

/* -------------------------------------------------------------------------
 * Type de contenu « inscription »
 * ---------------------------------------------------------------------- */

add_action(
    'init',
    static function (): void {
        register_post_type(
            'inscription',
            [
                'labels' => [
                    'name' => __('Inscriptions', 'aikido30'),
                    'singular_name' => __('Inscription', 'aikido30'),
                    'menu_name' => __('Inscriptions', 'aikido30'),
                    'edit_item' => __('Modifier l’inscription', 'aikido30'),
                    'search_items' => __('Rechercher une inscription', 'aikido30'),
                    'not_found' => __('Aucune inscription', 'aikido30'),
                ],
                'public' => false,
                'show_ui' => true,
                'show_in_menu' => true,
                'show_in_rest' => false,
                'exclude_from_search' => true,
                'publicly_queryable' => false,
                'has_archive' => false,
                'rewrite' => false,
                'menu_icon' => 'dashicons-clipboard',
                'menu_position' => 21,
                'supports' => ['title'],
                'capability_type' => 'post',
                'map_meta_cap' => true,
            ]
        );
    }
);

add_filter(
    'manage_inscription_posts_columns',
    static function (array $columns): array
    {
        $new = [
            'cb' => $columns['cb'] ?? '<input type="checkbox" />',
            'title' => __('Référence', 'aikido30'),
            'a30_name' => __('Pratiquant', 'aikido30'),
            'a30_club' => __('Club', 'aikido30'),
            'a30_course' => __('Cours', 'aikido30'),
            'a30_amount' => __('Montant', 'aikido30'),
            'a30_payment' => __('Paiement', 'aikido30'),
            'date' => __('Date', 'aikido30'),
        ];

        return $new;
    }
);

add_action(
    'manage_inscription_posts_custom_column',
    static function (string $column, int $post_id): void {
        switch ($column) {
            case 'a30_name':
                echo esc_html(trim((string) get_post_meta($post_id, '_a30_first_name', true) . ' ' . (string) get_post_meta($post_id, '_a30_last_name', true)));
                break;
            case 'a30_club':
                echo esc_html((string) get_post_meta($post_id, '_a30_club_label', true));
                break;
            case 'a30_course':
                echo esc_html((string) get_post_meta($post_id, '_a30_course_label', true));
                break;
            case 'a30_amount':
                echo esc_html((string) get_post_meta($post_id, '_a30_amount_label', true));
                break;
            case 'a30_payment':
                echo esc_html(aikido30_payment_status_label((string) get_post_meta($post_id, '_a30_payment_status', true)));
                break;
        }
    },
    10,
    2
);

add_action(
    'add_meta_boxes',
    static function (): void {
        add_meta_box(
            'aikido30_inscription_details',
            __('Détails de l’inscription', 'aikido30'),
            'aikido30_render_inscription_meta_box',
            'inscription',
            'normal',
            'high'
        );
    }
);

function aikido30_render_inscription_meta_box(WP_Post $post): void
{
    wp_nonce_field('aikido30_inscription_meta', 'aikido30_inscription_meta_nonce');

    $fields = [
        'reference' => 'Référence',
        'season' => 'Saison',
        'first_name' => 'Prénom',
        'last_name' => 'Nom',
        'birthdate' => 'Date de naissance',
        'email' => 'Email',
        'phone' => 'Téléphone',
        'address' => 'Adresse',
        'postal_code' => 'Code postal',
        'city' => 'Ville',
        'emergency_name' => 'Contact d’urgence',
        'emergency_phone' => 'Téléphone d’urgence',
        'guardian_name' => 'Responsable légal',
        'guardian_email' => 'Email du responsable',
        'guardian_phone' => 'Téléphone du responsable',
        'club_label' => 'Club',
        'course_label' => 'Cours',
        'amount_label' => 'Montant',
        'payment_method' => 'Mode de paiement',
        'payment_choice' => 'Paiement hors ligne',
        'source' => 'Origine',
        'message' => 'Message',
        'consent_data' => 'Consentement données',
        'consent_health' => 'Certificat / QS-SPORT',
        'consent_image' => 'Droit à l’image',
        'newsletter' => 'Newsletter',
    ];

    echo '<table class="widefat striped"><tbody>';

    foreach ($fields as $key => $label) {
        $value = (string) get_post_meta($post->ID, '_a30_' . $key, true);

        if ($value === '') {
            $value = '—';
        }

        echo '<tr><th style="width:220px">' . esc_html($label) . '</th><td>' . esc_html($value) . '</td></tr>';
    }

    echo '</tbody></table>';

    $status = (string) get_post_meta($post->ID, '_a30_payment_status', true);
    $statuses = aikido30_payment_statuses();
    ?>
    <p style="margin-top:1.5rem">
        <label for="a30_payment_status"><strong>Statut du paiement</strong></label><br>
        <select name="a30_payment_status" id="a30_payment_status">
            <?php foreach ($statuses as $key => $label) : ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($status, $key); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <?php
}

add_action(
    'save_post_inscription',
    static function (int $post_id): void {
        if (!isset($_POST['aikido30_inscription_meta_nonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['aikido30_inscription_meta_nonce'])), 'aikido30_inscription_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        if (isset($_POST['a30_payment_status'])) {
            $status = sanitize_key(wp_unslash($_POST['a30_payment_status']));

            if (isset(aikido30_payment_statuses()[$status])) {
                update_post_meta($post_id, '_a30_payment_status', $status);
            }
        }
    }
);

/* -------------------------------------------------------------------------
 * Export CSV
 * ---------------------------------------------------------------------- */

add_action(
    'restrict_manage_posts',
    static function (string $post_type): void {
        if ($post_type !== 'inscription' || !current_user_can('edit_posts')) {
            return;
        }

        $url = wp_nonce_url(
            admin_url('admin-post.php?action=aikido30_export_inscriptions'),
            'aikido30_export'
        );

        echo '<a href="' . esc_url($url) . '" class="button" style="margin-left:.5rem">Exporter en CSV</a>';
    }
);

add_action(
    'admin_post_aikido30_export_inscriptions',
    static function (): void {
        if (!current_user_can('edit_posts')) {
            wp_die(esc_html__('Accès refusé.', 'aikido30'));
        }

        check_admin_referer('aikido30_export');

        $posts = get_posts([
            'post_type' => 'inscription',
            'numberposts' => -1,
            'post_status' => ['publish', 'private', 'draft'],
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $filename = 'inscriptions-aikido30-' . gmdate('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        if ($output === false) {
            exit;
        }

        fputcsv(
            $output,
            [
                'Référence',
                'Saison',
                'Nom',
                'Prénom',
                'Date de naissance',
                'Email',
                'Téléphone',
                'Adresse',
                'Code postal',
                'Ville',
                'Club',
                'Cours',
                'Montant',
                'Mode de paiement',
                'Paiement hors ligne',
                'Statut',
                'Origine',
                'Message',
                'Données',
                'Certificat',
                'Image',
                'Newsletter',
                'Date',
            ],
            ';'
        );

        foreach ($posts as $post) {
            $get = static fn (string $key): string => (string) get_post_meta($post->ID, '_a30_' . $key, true);

            fputcsv(
                $output,
                [
                    $get('reference'),
                    $get('season'),
                    $get('last_name'),
                    $get('first_name'),
                    $get('birthdate'),
                    $get('email'),
                    $get('phone'),
                    $get('address'),
                    $get('postal_code'),
                    $get('city'),
                    $get('club_label'),
                    $get('course_label'),
                    $get('amount_label'),
                    $get('payment_method'),
                    $get('payment_choice'),
                    aikido30_payment_status_label($get('payment_status')),
                    $get('source'),
                    $get('message'),
                    $get('consent_data'),
                    $get('consent_health'),
                    $get('consent_image'),
                    $get('newsletter'),
                    $post->post_date,
                ],
                ';'
            );
        }

        fclose($output);
        exit;
    }
);

/* -------------------------------------------------------------------------
 * Réglages des paiements
 * ---------------------------------------------------------------------- */

add_action(
    'admin_menu',
    static function (): void {
        add_submenu_page(
            'edit.php?post_type=inscription',
            __('Réglages des paiements', 'aikido30'),
            __('Réglages', 'aikido30'),
            'manage_options',
            'aikido30-inscription-settings',
            'aikido30_render_payment_settings_page'
        );
    }
);

function aikido30_render_payment_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $links = aikido30_payment_links();
    $catalog = aikido30_registration_catalog();
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Réglages des paiements', 'aikido30'); ?></h1>

        <?php if (isset($_GET['aikido30_settings']) && $_GET['aikido30_settings'] === 'updated') : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Réglages enregistrés.', 'aikido30'); ?></p></div>
        <?php endif; ?>

        <p>
            <?php esc_html_e('Configurez HelloAsso Checkout pour un paiement en ligne automatique, ou collez un lien de paiement par cours en secours.', 'aikido30'); ?>
        </p>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="aikido30_save_payment_settings">
            <?php wp_nonce_field('aikido30_payment_settings'); ?>

            <h2><?php esc_html_e('HelloAsso Checkout', 'aikido30'); ?></h2>
            <table class="form-table" role="presentation">
                <tbody>
                <tr>
                    <th scope="row"><label for="a30-ha-org"><?php esc_html_e('Slug de l’organisation', 'aikido30'); ?></label></th>
                    <td>
                        <input type="text" class="regular-text" id="a30-ha-org" name="aikido30_helloasso_org_slug" value="<?php echo esc_attr(aikido30_helloasso_org_slug()); ?>" placeholder="mon-association">
                        <p class="description"><?php esc_html_e('Dans l’URL HelloAsso : helloasso.com/associations/mon-association.', 'aikido30'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="a30-ha-id"><?php esc_html_e('Client ID', 'aikido30'); ?></label></th>
                    <td><input type="text" class="regular-text" id="a30-ha-id" name="aikido30_helloasso_client_id" value="<?php echo esc_attr(aikido30_helloasso_client_id()); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="a30-ha-secret"><?php esc_html_e('Client secret', 'aikido30'); ?></label></th>
                    <td>
                        <input type="password" class="regular-text" id="a30-ha-secret" name="aikido30_helloasso_client_secret" value="<?php echo esc_attr(aikido30_helloasso_client_secret()); ?>" autocomplete="new-password">
                        <p class="description"><?php esc_html_e('Créé dans HelloAsso > Mon Compte > Intégrations et API, avec le privilège Checkout. L’association doit être vérifiée. Les constantes AIKIDO30_HELLOASSO_* de wp-config.php sont prioritaires.', 'aikido30'); ?></p>
                    </td>
                </tr>
                </tbody>
            </table>

            <p>
                <strong><?php esc_html_e('Statut', 'aikido30'); ?> :</strong>
                <?php if (aikido30_helloasso_configured()) : ?>
                    <span style="color:#1f6b45;font-weight:600"><?php esc_html_e('Configuré', 'aikido30'); ?></span>
                <?php else : ?>
                    <span style="color:#b00020;font-weight:600"><?php esc_html_e('Non configuré', 'aikido30'); ?></span> — <?php esc_html_e('le paiement en ligne sera masqué.', 'aikido30'); ?>
                <?php endif; ?>
            </p>

            <p>
                <strong><?php esc_html_e('URL de notification webhook', 'aikido30'); ?> :</strong><br>
                <input type="text" readonly class="large-text code" value="<?php echo esc_attr(aikido30_helloasso_webhook_url()); ?>" onclick="this.select();">
            </p>
            <p class="description"><?php esc_html_e('À coller dans HelloAsso > Mon Compte > Intégrations et API > URL de notification. Elle contient un jeton secret.', 'aikido30'); ?></p>

            <h2><?php esc_html_e('Liens de paiement par cours (secours)', 'aikido30'); ?></h2>
            <p><?php esc_html_e('Utilisés uniquement si HelloAsso Checkout n’est pas configuré. Vous pouvez y coller un lien de formulaire HelloAsso ou un Stripe Payment Link.', 'aikido30'); ?></p>

            <?php foreach ($catalog as $club_key => $club_data) : ?>
                <h2><?php echo esc_html($club_data['label']); ?></h2>
                <table class="form-table" role="presentation">
                    <tbody>
                    <?php foreach ($club_data['courses'] as $course_key => $course_data) : ?>
                        <tr>
                            <th scope="row">
                                <label for="a30-link-<?php echo esc_attr($club_key . '-' . $course_key); ?>">
                                    <?php echo esc_html($course_data['label']); ?>
                                </label>
                            </th>
                            <td>
                                <input
                                    type="url"
                                    class="regular-text"
                                    id="a30-link-<?php echo esc_attr($club_key . '-' . $course_key); ?>"
                                    name="aikido30_payment_links[<?php echo esc_attr($club_key); ?>][<?php echo esc_attr($course_key); ?>]"
                                    value="<?php echo esc_attr((string) ($links[$club_key][$course_key] ?? '')); ?>"
                                    placeholder="https://www.helloasso.com/..."
                                >
                                <p class="description">
                                    <?php echo $course_data['price'] === null ? esc_html__('Cours sur devis : paiement en ligne désactivé.', 'aikido30') : esc_html__('Laisser vide pour désactiver le paiement en ligne.', 'aikido30'); ?>
                                </p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>

            <h2><?php esc_html_e('Stripe (alternative)', 'aikido30'); ?></h2>
            <p>
                <?php if (aikido30_stripe_secret() !== '') : ?>
                    <span style="color:#1f6b45;font-weight:600"><?php esc_html_e('Clé Stripe configurée.', 'aikido30'); ?></span>
                <?php else : ?>
                    <span style="color:#b00020;font-weight:600"><?php esc_html_e('Aucune clé Stripe configurée.', 'aikido30'); ?></span>
                    <?php esc_html_e('Option de secours, non retenue pour aikido30. Définir AIKIDO30_STRIPE_SECRET dans wp-config.php pour l’activer.', 'aikido30'); ?>
                <?php endif; ?>
            </p>

            <?php submit_button(__('Enregistrer les réglages', 'aikido30')); ?>
        </form>
    </div>
    <?php
}

add_action(
    'admin_post_aikido30_save_payment_settings',
    static function (): void {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Accès refusé.', 'aikido30'));
        }

        check_admin_referer('aikido30_payment_settings');

        update_option('aikido30_helloasso_org_slug', sanitize_text_field(wp_unslash($_POST['aikido30_helloasso_org_slug'] ?? '')));
        update_option('aikido30_helloasso_client_id', sanitize_text_field(wp_unslash($_POST['aikido30_helloasso_client_id'] ?? '')));
        update_option('aikido30_helloasso_client_secret', sanitize_text_field(wp_unslash($_POST['aikido30_helloasso_client_secret'] ?? '')), false);
        delete_transient('aikido30_helloasso_token');
        aikido30_helloasso_webhook_token();

        $submitted = isset($_POST['aikido30_payment_links']) && is_array($_POST['aikido30_payment_links'])
            ? wp_unslash($_POST['aikido30_payment_links'])
            : [];

        $links = [];
        $catalog = aikido30_registration_catalog();

        foreach ($catalog as $club_key => $club_data) {
            foreach ($club_data['courses'] as $course_key => $course_data) {
                if ($course_data['price'] === null) {
                    continue;
                }

                $url = isset($submitted[$club_key][$course_key])
                    ? esc_url_raw((string) $submitted[$club_key][$course_key])
                    : '';

                if ($url !== '') {
                    $links[$club_key][$course_key] = $url;
                }
            }
        }

        update_option('aikido30_payment_links', $links);

        wp_safe_redirect(
            add_query_arg(
                [
                    'post_type' => 'inscription',
                    'page' => 'aikido30-inscription-settings',
                    'aikido30_settings' => 'updated',
                ],
                admin_url('edit.php')
            )
        );
        exit;
    }
);

/* -------------------------------------------------------------------------
 * Formulaire
 * ---------------------------------------------------------------------- */

add_shortcode('aikido30_inscription', 'aikido30_render_registration_form');

function aikido30_render_registration_form(): string
{
    if (isset($_GET['inscription']) && in_array($_GET['inscription'], ['success', 'helloasso_return'], true)) {
        return aikido30_render_success_panel();
    }

    if (isset($_GET['inscription']) && $_GET['inscription'] === 'cancel') {
        return aikido30_render_cancel_panel();
    }

    if (isset($_GET['inscription']) && $_GET['inscription'] === 'helloasso_error') {
        return aikido30_render_payment_error_panel();
    }

    $state = [];
    $errors = [];

    if (isset($_GET['inscription'], $_GET['token']) && $_GET['inscription'] === 'error') {
        $token = sanitize_key(wp_unslash($_GET['token']));
        $stored = get_transient('aikido30_reg_error_' . $token);

        if (is_array($stored)) {
            $state = is_array($stored['data'] ?? null) ? $stored['data'] : [];
            $errors = is_array($stored['errors'] ?? null) ? $stored['errors'] : [];
            delete_transient('aikido30_reg_error_' . $token);
        }
    }

    $catalog = aikido30_registration_catalog();
    $requested_club = isset($_GET['club']) ? sanitize_key(wp_unslash($_GET['club'])) : '';
    $club_selected = (string) ($state['club'] ?? ($requested_club !== '' ? $requested_club : 'poulx'));

    if (!isset($catalog[$club_selected])) {
        $club_selected = 'poulx';
    }

    $course_selected = (string) ($state['course'] ?? '');

    if (!isset($catalog[$club_selected]['courses'][$course_selected])) {
        $course_selected = '';
    }

    $any_online = false;

    foreach ($catalog as $club_key => $club_data) {
        foreach ($club_data['courses'] as $course_key => $course_data) {
            if (aikido30_online_payment_available($club_key, $course_key)) {
                $any_online = true;
            }
        }
    }

    $start_step = 1;
    $step_map = [
        'club' => 1,
        'course' => 1,
        'first_name' => 2,
        'last_name' => 2,
        'birthdate' => 2,
        'email' => 2,
        'phone' => 2,
        'address' => 2,
        'postal_code' => 2,
        'city' => 2,
        'emergency_name' => 2,
        'emergency_phone' => 2,
        'guardian_name' => 2,
        'guardian_email' => 2,
        'guardian_phone' => 2,
        'consent_data' => 3,
        'consent_health' => 3,
        'payment_method' => 3,
        'payment_choice' => 3,
    ];

    foreach (array_keys($errors) as $error_key) {
        if (isset($step_map[$error_key])) {
            $start_step = $step_map[$error_key];
            break;
        }
    }

    $selected_course_data = $course_selected !== '' ? ($catalog[$club_selected]['courses'][$course_selected] ?? null) : null;
    $selected_amount = $selected_course_data['price'] ?? null;

    wp_enqueue_script(
        'aikido30-registration',
        get_theme_file_uri('assets/js/registration.js'),
        [],
        (string) wp_get_theme()->get('Version'),
        true
    );

    ob_start();
    ?>
    <div class="a30-registration-wrap">
        <?php if ($errors !== []) : ?>
            <div class="a30-panel a30-panel--error a30-form-error" role="alert" tabindex="-1">
                <h3><?php esc_html_e('Vérifiez les informations saisies', 'aikido30'); ?></h3>
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo esc_html($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="a30-registration" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate data-start-step="<?php echo esc_attr((string) $start_step); ?>">
            <input type="hidden" name="action" value="aikido30_register">
            <input type="hidden" name="a30_season" value="<?php echo esc_attr(AIKIDO30_SEASON); ?>">
            <input type="hidden" name="a30_started" value="<?php echo esc_attr((string) time()); ?>">
            <?php wp_nonce_field('aikido30_register', 'aikido30_register_nonce'); ?>

            <div class="a30-hp" aria-hidden="true">
                <label for="a30_hp">Ne pas remplir</label>
                <input type="text" id="a30_hp" name="a30_hp" value="" tabindex="-1" autocomplete="off">
            </div>

            <ol class="a30-progress" aria-label="<?php esc_attr_e('Étapes de l’inscription', 'aikido30'); ?>">
                <li data-progress="1" class="is-active"><span>01</span> <?php esc_html_e('Le cours', 'aikido30'); ?></li>
                <li data-progress="2"><span>02</span> <?php esc_html_e('Le pratiquant', 'aikido30'); ?></li>
                <li data-progress="3"><span>03</span> <?php esc_html_e('Paiement', 'aikido30'); ?></li>
            </ol>

            <fieldset class="a30-step<?php echo $start_step === 1 ? ' is-active' : ''; ?>" data-step="1">
                <legend><?php esc_html_e('Votre cours', 'aikido30'); ?></legend>

                <div class="a30-grid">
                    <div class="a30-field">
                        <label for="a30_club"><?php esc_html_e('Club', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <select name="a30_club" id="a30_club" required>
                            <?php foreach ($catalog as $club_key => $club_data) : ?>
                                <option value="<?php echo esc_attr($club_key); ?>" <?php selected($club_selected, $club_key); ?>><?php echo esc_html($club_data['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="a30-field">
                        <label for="a30_course"><?php esc_html_e('Cours', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <select name="a30_course" id="a30_course" required>
                            <option value=""><?php esc_html_e('Choisir un cours', 'aikido30'); ?></option>
                            <?php foreach ($catalog as $club_key => $club_data) : ?>
                                <optgroup label="<?php echo esc_attr($club_data['label']); ?>" data-club="<?php echo esc_attr($club_key); ?>">
                                    <?php foreach ($club_data['courses'] as $course_key => $course_data) : ?>
                                        <?php
                                        $online = aikido30_online_payment_available($club_key, $course_key) ? '1' : '0';
                                        $price_label = $course_data['price'] === null ? 'Sur devis' : $course_data['price'] . ' €';
                                        ?>
                                        <option
                                            value="<?php echo esc_attr($club_key . ':' . $course_key); ?>"
                                            data-club="<?php echo esc_attr($club_key); ?>"
                                            data-price="<?php echo esc_attr($course_data['price'] === null ? '' : (string) $course_data['price']); ?>"
                                            data-price-label="<?php echo esc_attr($price_label); ?>"
                                            data-label="<?php echo esc_attr($course_data['label']); ?>"
                                            data-online="<?php echo esc_attr($online); ?>"
                                            <?php selected($club_selected === $club_key && $course_selected === $course_key); ?>
                                        ><?php echo esc_html($course_data['label']); ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="a30-field a30-field--full">
                        <div class="a30-price" data-price-display>
                            <?php echo esc_html($selected_amount === null ? 'Sélectionnez un cours' : aikido30_registration_amount_label($selected_amount)); ?>
                        </div>
                    </div>
                </div>

                <div class="a30-actions">
                    <span></span>
                    <button type="button" class="a30-button a30-next"><?php esc_html_e('Continuer', 'aikido30'); ?></button>
                </div>
            </fieldset>

            <fieldset class="a30-step<?php echo $start_step === 2 ? ' is-active' : ''; ?>" data-step="2">
                <legend><?php esc_html_e('Le pratiquant', 'aikido30'); ?></legend>

                <div class="a30-grid">
                    <div class="a30-field">
                        <label for="a30_first_name"><?php esc_html_e('Prénom', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_first_name" name="a30_first_name" value="<?php echo esc_attr(aikido30_form_value($state, 'first_name')); ?>" required autocomplete="given-name">
                    </div>
                    <div class="a30-field">
                        <label for="a30_last_name"><?php esc_html_e('Nom', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_last_name" name="a30_last_name" value="<?php echo esc_attr(aikido30_form_value($state, 'last_name')); ?>" required autocomplete="family-name">
                    </div>
                    <div class="a30-field">
                        <label for="a30_birthdate"><?php esc_html_e('Date de naissance', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="date" id="a30_birthdate" name="a30_birthdate" value="<?php echo esc_attr(aikido30_form_value($state, 'birthdate')); ?>" max="<?php echo esc_attr(gmdate('Y-m-d')); ?>" required autocomplete="bday">
                    </div>
                    <div class="a30-field">
                        <label for="a30_email"><?php esc_html_e('Email', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="email" id="a30_email" name="a30_email" value="<?php echo esc_attr(aikido30_form_value($state, 'email')); ?>" required autocomplete="email">
                    </div>
                    <div class="a30-field">
                        <label for="a30_phone"><?php esc_html_e('Téléphone', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="tel" id="a30_phone" name="a30_phone" value="<?php echo esc_attr(aikido30_form_value($state, 'phone')); ?>" required autocomplete="tel">
                    </div>
                    <div class="a30-field a30-field--full">
                        <label for="a30_address"><?php esc_html_e('Adresse', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_address" name="a30_address" value="<?php echo esc_attr(aikido30_form_value($state, 'address')); ?>" required autocomplete="street-address">
                    </div>
                    <div class="a30-field">
                        <label for="a30_postal_code"><?php esc_html_e('Code postal', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_postal_code" name="a30_postal_code" value="<?php echo esc_attr(aikido30_form_value($state, 'postal_code')); ?>" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" required autocomplete="postal-code">
                    </div>
                    <div class="a30-field">
                        <label for="a30_city"><?php esc_html_e('Ville', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_city" name="a30_city" value="<?php echo esc_attr(aikido30_form_value($state, 'city')); ?>" required autocomplete="address-level2">
                    </div>
                    <div class="a30-field">
                        <label for="a30_emergency_name"><?php esc_html_e('Contact d’urgence', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="text" id="a30_emergency_name" name="a30_emergency_name" value="<?php echo esc_attr(aikido30_form_value($state, 'emergency_name')); ?>" required>
                    </div>
                    <div class="a30-field">
                        <label for="a30_emergency_phone"><?php esc_html_e('Téléphone d’urgence', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <input type="tel" id="a30_emergency_phone" name="a30_emergency_phone" value="<?php echo esc_attr(aikido30_form_value($state, 'emergency_phone')); ?>" required>
                    </div>
                </div>

                <fieldset class="a30-guardian" data-guardian hidden>
                    <legend><?php esc_html_e('Responsable légal', 'aikido30'); ?></legend>
                    <p class="a30-help"><?php esc_html_e('Le pratiquant est mineur : renseignez le responsable légal.', 'aikido30'); ?></p>
                    <div class="a30-grid">
                        <div class="a30-field">
                            <label for="a30_guardian_name"><?php esc_html_e('Nom du responsable', 'aikido30'); ?></label>
                            <input type="text" id="a30_guardian_name" name="a30_guardian_name" value="<?php echo esc_attr(aikido30_form_value($state, 'guardian_name')); ?>">
                        </div>
                        <div class="a30-field">
                            <label for="a30_guardian_email"><?php esc_html_e('Email du responsable', 'aikido30'); ?></label>
                            <input type="email" id="a30_guardian_email" name="a30_guardian_email" value="<?php echo esc_attr(aikido30_form_value($state, 'guardian_email')); ?>">
                        </div>
                        <div class="a30-field">
                            <label for="a30_guardian_phone"><?php esc_html_e('Téléphone du responsable', 'aikido30'); ?></label>
                            <input type="tel" id="a30_guardian_phone" name="a30_guardian_phone" value="<?php echo esc_attr(aikido30_form_value($state, 'guardian_phone')); ?>">
                        </div>
                    </div>
                </fieldset>

                <div class="a30-grid">
                    <div class="a30-field a30-field--full">
                        <label for="a30_source"><?php esc_html_e('Comment nous avez-vous connu ?', 'aikido30'); ?></label>
                        <select name="a30_source" id="a30_source">
                            <option value=""><?php esc_html_e('Choisir', 'aikido30'); ?></option>
                            <?php foreach (['Bouche à oreille', 'Site web', 'Réseaux sociaux', 'Forum des associations', 'Presse', 'Autre'] as $source) : ?>
                                <option value="<?php echo esc_attr($source); ?>" <?php selected(aikido30_form_value($state, 'source'), $source); ?>><?php echo esc_html($source); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="a30-field a30-field--full">
                        <label for="a30_message"><?php esc_html_e('Informations complémentaires', 'aikido30'); ?></label>
                        <textarea id="a30_message" name="a30_message" rows="4" maxlength="1000"><?php echo esc_textarea(aikido30_form_value($state, 'message')); ?></textarea>
                    </div>
                </div>

                <div class="a30-actions">
                    <button type="button" class="a30-button a30-button--ghost a30-prev"><?php esc_html_e('Retour', 'aikido30'); ?></button>
                    <button type="button" class="a30-button a30-next"><?php esc_html_e('Continuer', 'aikido30'); ?></button>
                </div>
            </fieldset>

            <fieldset class="a30-step<?php echo $start_step === 3 ? ' is-active' : ''; ?>" data-step="3">
                <legend><?php esc_html_e('Paiement et validation', 'aikido30'); ?></legend>

                <div class="a30-summary" aria-live="polite">
                    <div><span><?php esc_html_e('Club', 'aikido30'); ?></span><strong data-summary="club"><?php echo esc_html($catalog[$club_selected]['label']); ?></strong></div>
                    <div><span><?php esc_html_e('Cours', 'aikido30'); ?></span><strong data-summary="course"><?php echo esc_html($selected_course_data['label'] ?? 'À choisir'); ?></strong></div>
                    <div><span><?php esc_html_e('Montant', 'aikido30'); ?></span><strong data-summary="amount"><?php echo esc_html($selected_amount === null ? 'Sur devis' : aikido30_registration_amount_label($selected_amount)); ?></strong></div>
                    <div><span><?php esc_html_e('Pratiquant', 'aikido30'); ?></span><strong data-summary="name"><?php echo esc_html(trim(aikido30_form_value($state, 'first_name') . ' ' . aikido30_form_value($state, 'last_name'))); ?></strong></div>
                </div>

                <div class="a30-consents">
                    <label class="a30-check">
                        <input type="checkbox" name="a30_consent_data" value="1" required <?php checked(aikido30_form_value($state, 'consent_data'), '1'); ?>>
                        <span><span class="a30-required">*</span> <?php esc_html_e('J’ai lu la politique de confidentialité et j’accepte le traitement de mes données pour l’inscription.', 'aikido30'); ?></span>
                    </label>
                    <label class="a30-check">
                        <input type="checkbox" name="a30_consent_health" value="1" required <?php checked(aikido30_form_value($state, 'consent_health'), '1'); ?>>
                        <span><span class="a30-required">*</span> <?php esc_html_e('Je fournirai un certificat médical ou un QS-SPORT au premier cours.', 'aikido30'); ?></span>
                    </label>
                    <label class="a30-check">
                        <input type="checkbox" name="a30_consent_image" value="1" <?php checked(aikido30_form_value($state, 'consent_image'), '1'); ?>>
                        <span><?php esc_html_e('J’autorise la prise de photos/vidéos et leur diffusion sur le site et les réseaux du club (facultatif).', 'aikido30'); ?></span>
                    </label>
                    <label class="a30-check">
                        <input type="checkbox" name="a30_newsletter" value="1" <?php checked(aikido30_form_value($state, 'newsletter'), '1'); ?>>
                        <span><?php esc_html_e('Je souhaite recevoir la newsletter (facultatif).', 'aikido30'); ?></span>
                    </label>
                </div>

                <p class="a30-help">
                    <a href="<?php echo esc_url(home_url('/confidentialite/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('Lire la politique de confidentialité', 'aikido30'); ?></a>
                </p>

                <fieldset class="a30-payment">
                    <legend><?php esc_html_e('Paiement', 'aikido30'); ?></legend>

                    <div class="a30-radio-cards">
                        <?php if ($any_online) : ?>
                            <label class="a30-radio-card" data-online-option>
                                <input type="radio" name="a30_payment_method" value="online" <?php checked(aikido30_form_value($state, 'payment_method'), 'online'); ?>>
                                <span>
                                    <strong><?php esc_html_e('Payer en ligne', 'aikido30'); ?></strong>
                                    <small><?php echo aikido30_helloasso_configured() ? esc_html__('Carte bancaire, via HelloAsso.', 'aikido30') : esc_html__('Carte bancaire, via une plateforme sécurisée.', 'aikido30'); ?></small>
                                </span>
                            </label>
                        <?php endif; ?>

                        <label class="a30-radio-card">
                            <input type="radio" name="a30_payment_method" value="offline" <?php checked(aikido30_form_value($state, 'payment_method') !== 'online', true); ?> required>
                            <span>
                                <strong><?php esc_html_e('Payer sur place', 'aikido30'); ?></strong>
                                <small><?php esc_html_e('3 chèques, espèces, Pass’Sport ou ANCV.', 'aikido30'); ?></small>
                            </span>
                        </label>
                    </div>

                    <div class="a30-field a30-offline-choice" data-offline-choice>
                        <label for="a30_payment_choice"><?php esc_html_e('Moyen de paiement sur place', 'aikido30'); ?> <span class="a30-required">*</span></label>
                        <select name="a30_payment_choice" id="a30_payment_choice">
                            <?php foreach (aikido30_payment_choices() as $key => $label) : ?>
                                <option value="<?php echo esc_attr($key); ?>" <?php selected(aikido30_form_value($state, 'payment_choice'), $key); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <p class="a30-help">
                        <?php esc_html_e('Aucune donnée de carte ne transite ni n’est stockée sur ce site. Le paiement est traité par la plateforme choisie.', 'aikido30'); ?>
                    </p>
                </fieldset>

                <div class="a30-actions">
                    <button type="button" class="a30-button a30-button--ghost a30-prev"><?php esc_html_e('Retour', 'aikido30'); ?></button>
                    <button type="submit" class="a30-button"><?php esc_html_e('Envoyer mon inscription', 'aikido30'); ?></button>
                </div>
            </fieldset>
        </form>
    </div>
    <?php

    return (string) ob_get_clean();
}

function aikido30_form_value(array $state, string $key): string
{
    return isset($state[$key]) ? (string) $state[$key] : '';
}

/* -------------------------------------------------------------------------
 * Traitement
 * ---------------------------------------------------------------------- */

add_action('admin_post_nopriv_aikido30_register', 'aikido30_handle_registration');
add_action('admin_post_aikido30_register', 'aikido30_handle_registration');

function aikido30_handle_registration(): void
{
    if (!isset($_POST['aikido30_register_nonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['aikido30_register_nonce'])), 'aikido30_register')) {
        wp_die(esc_html__('La session a expiré. Rechargez la page et réessayez.', 'aikido30'));
    }

    $honeypot = isset($_POST['a30_hp']) ? trim((string) wp_unslash($_POST['a30_hp'])) : '';
    $started = isset($_POST['a30_started']) ? absint($_POST['a30_started']) : 0;

    if ($honeypot !== '' || ($started > 0 && (time() - $started) < 2)) {
        aikido30_registration_error_redirect(['spam' => 'La demande n’a pas pu être traitée.'], []);
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $rate_key = 'aikido30_reg_rate_' . md5($ip);

    $rate = get_transient($rate_key);
    $rate_count = is_array($rate) ? (int) ($rate['count'] ?? 0) : (int) ($rate ? 1 : 0);

    if ($rate_count >= 5) {
        aikido30_registration_error_redirect(['rate' => 'Trop de demandes. Merci de réessayer dans quelques minutes.'], []);
    }

    $club = isset($_POST['a30_club']) ? sanitize_key(wp_unslash($_POST['a30_club'])) : '';
    $course_value = isset($_POST['a30_course']) ? sanitize_text_field(wp_unslash($_POST['a30_course'])) : '';
    $course_parts = explode(':', $course_value, 2);
    $club_from_course = sanitize_key($course_parts[0] ?? '');
    $course = sanitize_key($course_parts[1] ?? '');

    if ($club === '' || $club !== $club_from_course) {
        aikido30_registration_error_redirect(['course' => 'Le club et le cours ne correspondent pas.'], []);
    }

    $club_data = aikido30_registration_club($club);
    $course_data = aikido30_registration_course($club, $course);

    if ($club_data === null || $course_data === null) {
        aikido30_registration_error_redirect(['club' => 'Choisissez un club et un cours valides.'], []);
    }

    $first_name = isset($_POST['a30_first_name']) ? sanitize_text_field(wp_unslash($_POST['a30_first_name'])) : '';
    $last_name = isset($_POST['a30_last_name']) ? sanitize_text_field(wp_unslash($_POST['a30_last_name'])) : '';
    $birthdate = isset($_POST['a30_birthdate']) ? sanitize_text_field(wp_unslash($_POST['a30_birthdate'])) : '';
    $email = isset($_POST['a30_email']) ? sanitize_email(wp_unslash($_POST['a30_email'])) : '';
    $phone = isset($_POST['a30_phone']) ? sanitize_text_field(wp_unslash($_POST['a30_phone'])) : '';
    $address = isset($_POST['a30_address']) ? sanitize_text_field(wp_unslash($_POST['a30_address'])) : '';
    $postal_code = isset($_POST['a30_postal_code']) ? sanitize_text_field(wp_unslash($_POST['a30_postal_code'])) : '';
    $city = isset($_POST['a30_city']) ? sanitize_text_field(wp_unslash($_POST['a30_city'])) : '';
    $emergency_name = isset($_POST['a30_emergency_name']) ? sanitize_text_field(wp_unslash($_POST['a30_emergency_name'])) : '';
    $emergency_phone = isset($_POST['a30_emergency_phone']) ? sanitize_text_field(wp_unslash($_POST['a30_emergency_phone'])) : '';
    $guardian_name = isset($_POST['a30_guardian_name']) ? sanitize_text_field(wp_unslash($_POST['a30_guardian_name'])) : '';
    $guardian_email = isset($_POST['a30_guardian_email']) ? sanitize_email(wp_unslash($_POST['a30_guardian_email'])) : '';
    $guardian_phone = isset($_POST['a30_guardian_phone']) ? sanitize_text_field(wp_unslash($_POST['a30_guardian_phone'])) : '';
    $source = isset($_POST['a30_source']) ? sanitize_text_field(wp_unslash($_POST['a30_source'])) : '';
    $message = isset($_POST['a30_message']) ? sanitize_textarea_field(wp_unslash($_POST['a30_message'])) : '';
    $consent_data = isset($_POST['a30_consent_data']) ? '1' : '';
    $consent_health = isset($_POST['a30_consent_health']) ? '1' : '';
    $consent_image = isset($_POST['a30_consent_image']) ? '1' : '';
    $newsletter = isset($_POST['a30_newsletter']) ? '1' : '';
    $payment_method = isset($_POST['a30_payment_method']) ? sanitize_key(wp_unslash($_POST['a30_payment_method'])) : 'offline';
    $payment_choice = isset($_POST['a30_payment_choice']) ? sanitize_key(wp_unslash($_POST['a30_payment_choice'])) : '';

    $errors = [];

    if ($first_name === '') {
        $errors['first_name'] = 'Le prénom est obligatoire.';
    }

    if ($last_name === '') {
        $errors['last_name'] = 'Le nom est obligatoire.';
    }

    if ($birthdate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdate)) {
        $errors['birthdate'] = 'La date de naissance est invalide.';
        $age = null;
    } else {
        $age = aikido30_age_from_birthdate($birthdate);

        if ($age === null || $age < 3 || $age > 99) {
            $errors['birthdate'] = 'La date de naissance est invalide.';
        }
    }

    if ($email === '' || !is_email($email)) {
        $errors['email'] = 'L’email est invalide.';
    }

    if ($phone === '' || !preg_match('/^[0-9+().\s-]{6,20}$/', $phone)) {
        $errors['phone'] = 'Le téléphone est invalide.';
    }

    if ($address === '') {
        $errors['address'] = 'L’adresse est obligatoire.';
    }

    if (!preg_match('/^\d{5}$/', $postal_code)) {
        $errors['postal_code'] = 'Le code postal doit contenir 5 chiffres.';
    }

    if ($city === '') {
        $errors['city'] = 'La ville est obligatoire.';
    }

    if ($emergency_name === '' || $emergency_phone === '') {
        $errors['emergency_name'] = 'Le contact d’urgence est obligatoire.';
    }

    $is_minor = $age !== null && $age < 18;

    if ($is_minor) {
        if ($guardian_name === '' || $guardian_email === '' || $guardian_phone === '') {
            $errors['guardian_name'] = 'Les coordonnées du responsable légal sont obligatoires pour un mineur.';
        }

        if ($guardian_email !== '' && !is_email($guardian_email)) {
            $errors['guardian_email'] = 'L’email du responsable légal est invalide.';
        }
    }

    if ($consent_data === '') {
        $errors['consent_data'] = 'Vous devez accepter le traitement de vos données.';
    }

    if ($consent_health === '') {
        $errors['consent_health'] = 'Vous devez confirmer la fourniture du certificat médical ou du QS-SPORT.';
    }

    if (!in_array($payment_method, ['online', 'offline'], true)) {
        $errors['payment_method'] = 'Le mode de paiement est invalide.';
    }

    if ($payment_method === 'online' && !aikido30_online_payment_available($club, $course)) {
        $errors['payment_method'] = 'Le paiement en ligne n’est pas disponible pour ce cours.';
    }

    if ($payment_method === 'offline' && !isset(aikido30_payment_choices()[$payment_choice])) {
        $errors['payment_choice'] = 'Choisissez un moyen de paiement.';
    }

    $data = [
        'club' => $club,
        'course' => $course,
        'club_label' => $club_data['label'],
        'course_label' => $course_data['label'],
        'amount' => $course_data['price'],
        'first_name' => $first_name,
        'last_name' => $last_name,
        'birthdate' => $birthdate,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'postal_code' => $postal_code,
        'city' => $city,
        'emergency_name' => $emergency_name,
        'emergency_phone' => $emergency_phone,
        'guardian_name' => $is_minor ? $guardian_name : '',
        'guardian_email' => $is_minor ? $guardian_email : '',
        'guardian_phone' => $is_minor ? $guardian_phone : '',
        'source' => $source,
        'message' => $message,
        'consent_data' => $consent_data,
        'consent_health' => $consent_health,
        'consent_image' => $consent_image,
        'newsletter' => $newsletter,
        'payment_method' => $payment_method,
        'payment_choice' => $payment_choice,
    ];

    if ($errors !== []) {
        aikido30_registration_error_redirect($errors, $data);
    }

    $amount = $course_data['price'] === null ? null : (int) $course_data['price'];
    $status = $payment_method === 'offline' ? 'hors_ligne' : 'en_attente';
    $reference = '';

    $post_id = wp_insert_post(
        [
            'post_type' => 'inscription',
            'post_status' => 'publish',
            'post_title' => sprintf('Inscription — %s %s', $first_name, $last_name),
        ],
        true
    );

    if (is_wp_error($post_id)) {
        aikido30_registration_error_redirect(['general' => 'L’inscription n’a pas pu être enregistrée. Merci de réessayer.'], $data);
    }

    $reference = 'A30-' . substr(AIKIDO30_SEASON, 0, 4) . '-' . str_pad((string) $post_id, 5, '0', STR_PAD_LEFT);

    wp_update_post([
        'ID' => $post_id,
        'post_title' => sprintf('Inscription — %s %s — %s', $first_name, $last_name, $reference),
    ]);

    $meta = [
        'reference' => $reference,
        'season' => AIKIDO30_SEASON,
        'club' => $club,
        'course' => $course,
        'club_label' => $club_data['label'],
        'course_label' => $course_data['label'],
        'amount' => $amount === null ? '' : (string) $amount,
        'amount_label' => aikido30_registration_amount_label($amount),
        'first_name' => $first_name,
        'last_name' => $last_name,
        'birthdate' => $birthdate,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'postal_code' => $postal_code,
        'city' => $city,
        'emergency_name' => $emergency_name,
        'emergency_phone' => $emergency_phone,
        'guardian_name' => $data['guardian_name'],
        'guardian_email' => $data['guardian_email'],
        'guardian_phone' => $data['guardian_phone'],
        'source' => $source,
        'message' => $message,
        'consent_data' => $consent_data,
        'consent_health' => $consent_health,
        'consent_image' => $consent_image,
        'newsletter' => $newsletter,
        'payment_method' => $payment_method,
        'payment_choice' => $payment_choice,
        'payment_status' => $status,
    ];

    foreach ($meta as $key => $value) {
        update_post_meta($post_id, '_a30_' . $key, $value);
    }

    set_transient($rate_key, ['count' => $rate_count + 1], 10 * MINUTE_IN_SECONDS);

    aikido30_send_registration_emails($post_id, $data, $reference, $amount, $status);

    if ($payment_method === 'online') {
        if (aikido30_helloasso_configured()) {
            $helloasso_url = aikido30_helloasso_create_checkout($post_id, $reference, $data, $amount);

            if (!is_wp_error($helloasso_url) && $helloasso_url !== '') {
                wp_redirect(esc_url_raw($helloasso_url), 303);
                exit;
            }

            if (is_wp_error($helloasso_url)) {
                update_post_meta($post_id, '_a30_payment_error', $helloasso_url->get_error_message());
            }
        }

        $payment_url = aikido30_payment_url($club, $course);

        if ($payment_url !== '') {
            wp_redirect(esc_url_raw($payment_url), 303);
            exit;
        }

        $stripe_url = aikido30_stripe_create_session($post_id, $reference, $amount ?? 0, $email, $club_data['label'] . ' — ' . $course_data['label']);

        if (!is_wp_error($stripe_url) && $stripe_url !== '') {
            wp_redirect(esc_url_raw($stripe_url), 303);
            exit;
        }
    }

    wp_safe_redirect(
        add_query_arg(
            [
                'inscription' => 'success',
                'ref' => $reference,
            ],
            home_url('/inscription/')
        )
    );
    exit;
}

function aikido30_registration_error_redirect(array $errors, array $data): void
{
    $token = wp_generate_password(24, false, false);

    set_transient(
        'aikido30_reg_error_' . $token,
        [
            'errors' => $errors,
            'data' => $data,
        ],
        15 * MINUTE_IN_SECONDS
    );

    wp_safe_redirect(
        add_query_arg(
            [
                'inscription' => 'error',
                'token' => $token,
            ],
            home_url('/inscription/')
        )
    );
    exit;
}

function aikido30_age_from_birthdate(string $birthdate): ?int
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $birthdate);

    if ($date === false) {
        return null;
    }

    $today = new DateTimeImmutable('today');
    $diff = $date->diff($today);

    return $diff->y;
}

/* -------------------------------------------------------------------------
 * Emails
 * ---------------------------------------------------------------------- */

function aikido30_send_registration_emails(int $post_id, array $data, string $reference, ?int $amount, string $status): void
{
    $admin_email = (string) get_option('admin_email');
    $amount_label = aikido30_registration_amount_label($amount);
    $course = $data['club_label'] . ' — ' . $data['course_label'];
    $edit_link = get_edit_post_link($post_id, '');

    $admin_body = '<h2>Nouvelle inscription</h2>';
    $admin_body .= '<p><strong>Référence :</strong> ' . esc_html($reference) . '</p>';
    $admin_body .= '<p><strong>Pratiquant :</strong> ' . esc_html($data['first_name'] . ' ' . $data['last_name']) . '<br>';
    $admin_body .= '<strong>Naissance :</strong> ' . esc_html($data['birthdate']) . '<br>';
    $admin_body .= '<strong>Email :</strong> ' . esc_html($data['email']) . '<br>';
    $admin_body .= '<strong>Téléphone :</strong> ' . esc_html($data['phone']) . '<br>';
    $admin_body .= '<strong>Adresse :</strong> ' . esc_html($data['address'] . ', ' . $data['postal_code'] . ' ' . $data['city']) . '</p>';
    $admin_body .= '<p><strong>Club / cours :</strong> ' . esc_html($course) . '<br>';
    $admin_body .= '<strong>Montant :</strong> ' . esc_html($amount_label) . '<br>';
    $admin_body .= '<strong>Paiement :</strong> ' . esc_html($data['payment_method'] === 'online' ? 'En ligne' : 'Sur place — ' . (aikido30_payment_choices()[$data['payment_choice']] ?? $data['payment_choice'])) . '<br>';
    $admin_body .= '<strong>Statut :</strong> ' . esc_html(aikido30_payment_status_label($status)) . '</p>';

    if ($data['guardian_name'] !== '') {
        $admin_body .= '<p><strong>Responsable légal :</strong> ' . esc_html($data['guardian_name']) . '<br>';
        $admin_body .= esc_html($data['guardian_email']) . ' — ' . esc_html($data['guardian_phone']) . '</p>';
    }

    if ($data['message'] !== '') {
        $admin_body .= '<p><strong>Message :</strong><br>' . nl2br(esc_html($data['message'])) . '</p>';
    }

    if ($edit_link) {
        $admin_body .= '<p><a href="' . esc_url($edit_link) . '">Ouvrir la fiche dans l’administration</a></p>';
    }

    wp_mail(
        $admin_email,
        'Nouvelle inscription — ' . $data['first_name'] . ' ' . $data['last_name'] . ' — ' . $data['club_label'],
        $admin_body,
        [
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . $data['email'],
        ]
    );

    $user_body = '<h2>Votre inscription à aikido30</h2>';
    $user_body .= '<p>Bonjour ' . esc_html($data['first_name']) . ',</p>';
    $user_body .= '<p>Nous avons bien reçu votre demande d’inscription. Voici le récapitulatif :</p>';
    $user_body .= '<p><strong>Référence :</strong> ' . esc_html($reference) . '<br>';
    $user_body .= '<strong>Club :</strong> ' . esc_html($data['club_label']) . '<br>';
    $user_body .= '<strong>Cours :</strong> ' . esc_html($data['course_label']) . '<br>';
    $user_body .= '<strong>Montant :</strong> ' . esc_html($amount_label) . '</p>';

    if ($data['payment_method'] === 'online') {
        $user_body .= '<p>Si le paiement en ligne n’a pas été finalisé, nous vous recontacterons pour le régler.</p>';
    } else {
        $user_body .= '<p><strong>Paiement sur place :</strong> ' . esc_html(aikido30_payment_choices()[$data['payment_choice']] ?? $data['payment_choice']) . '. Nous vous recontactons pour finaliser.</p>';
    }

    $user_body .= '<p><strong>Adresse du dojo :</strong> ' . esc_html(aikido30_registration_club($data['club'])['address'] ?? '') . '</p>';
    $user_body .= '<p>À bientôt sur le tatami,<br>aikido30</p>';

    wp_mail(
        $data['email'],
        'Votre inscription à aikido30 — ' . $reference,
        $user_body,
        [
            'Content-Type: text/html; charset=UTF-8',
        ]
    );
}

/* -------------------------------------------------------------------------
 * Stripe Checkout
 * ---------------------------------------------------------------------- */

/**
 * @return string|WP_Error
 */
function aikido30_stripe_create_session(int $post_id, string $reference, int $amount, string $email, string $label)
{
    $secret = aikido30_stripe_secret();

    if ($secret === '') {
        return new WP_Error('aikido30_stripe', 'Stripe n’est pas configuré.');
    }

    $success_url = home_url('/inscription/') . '?inscription=success&ref=' . rawurlencode($reference) . '&session_id={CHECKOUT_SESSION_ID}';
    $cancel_url = home_url('/inscription/') . '?inscription=cancel&ref=' . rawurlencode($reference);

    $response = wp_remote_post(
        'https://api.stripe.com/v1/checkout/sessions',
        [
            'timeout' => 20,
            'headers' => [
                'Authorization' => 'Bearer ' . $secret,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'body' => [
                'mode' => 'payment',
                'success_url' => $success_url,
                'cancel_url' => $cancel_url,
                'customer_email' => $email,
                'client_reference_id' => $reference,
                'metadata[registration_id]' => (string) $post_id,
                'metadata[reference]' => $reference,
                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => 'eur',
                'line_items[0][price_data][unit_amount]' => $amount * 100,
                'line_items[0][price_data][product_data][name]' => 'Inscription aikido30 — ' . $label,
            ],
        ]
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    $body = json_decode((string) wp_remote_retrieve_body($response), true);

    if ($code >= 300 || !is_array($body) || empty($body['url'])) {
        return new WP_Error('aikido30_stripe', is_array($body) ? (string) ($body['error']['message'] ?? 'Erreur Stripe.') : 'Erreur Stripe.');
    }

    if (!empty($body['id'])) {
        update_post_meta($post_id, '_a30_stripe_session_id', sanitize_text_field((string) $body['id']));
    }

    return esc_url_raw((string) $body['url']);
}

/**
 * @return array<string, mixed>|null
 */
function aikido30_stripe_get_session(string $session_id): ?array
{
    $secret = aikido30_stripe_secret();

    if ($secret === '' || $session_id === '') {
        return null;
    }

    $response = wp_remote_get(
        'https://api.stripe.com/v1/checkout/sessions/' . rawurlencode($session_id),
        [
            'timeout' => 20,
            'headers' => [
                'Authorization' => 'Bearer ' . $secret,
            ],
        ]
    );

    if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) >= 300) {
        return null;
    }

    $body = json_decode((string) wp_remote_retrieve_body($response), true);

    return is_array($body) ? $body : null;
}

/* -------------------------------------------------------------------------
 * Pages de confirmation
 * ---------------------------------------------------------------------- */

function aikido30_render_success_panel(): string
{
    $reference = isset($_GET['ref']) ? sanitize_text_field(wp_unslash($_GET['ref'])) : '';
    $session_id = isset($_GET['session_id']) ? sanitize_text_field(wp_unslash($_GET['session_id'])) : '';
    $checkout_intent_id = isset($_GET['checkoutIntentId']) ? absint($_GET['checkoutIntentId']) : 0;
    $paid = false;

    if ($session_id !== '') {
        $session = aikido30_stripe_get_session($session_id);

        if (is_array($session) && ($session['payment_status'] ?? '') === 'paid') {
            $registration = aikido30_registration_by_stripe_session($session_id);

            if ($registration instanceof WP_Post) {
                update_post_meta($registration->ID, '_a30_payment_status', 'paye');
                aikido30_send_payment_confirmation($registration->ID);
                $paid = true;
            }
        }
    }

    $registration = $reference !== '' ? aikido30_registration_by_reference($reference) : null;
    $summary = '';

    if ($registration instanceof WP_Post) {
        $summary = sprintf(
            '%s — %s — %s',
            (string) get_post_meta($registration->ID, '_a30_club_label', true),
            (string) get_post_meta($registration->ID, '_a30_course_label', true),
            (string) get_post_meta($registration->ID, '_a30_amount_label', true)
        );
    }

    if (!$paid && $checkout_intent_id > 0 && $registration instanceof WP_Post && aikido30_helloasso_configured()) {
        $paid = aikido30_helloasso_verify_registration($registration->ID, $checkout_intent_id);
    }

    ob_start();
    ?>
    <div class="a30-panel a30-panel--success" role="status">
        <p class="eyebrow">Inscription</p>
        <h2><?php echo $paid ? esc_html__('Paiement confirmé', 'aikido30') : esc_html__('Inscription enregistrée', 'aikido30'); ?></h2>
        <p><?php echo $paid ? esc_html__('Votre paiement a bien été reçu. Un email de confirmation vous a été envoyé.', 'aikido30') : esc_html__('Votre demande a bien été enregistrée. Un email de confirmation vous a été envoyé avec les prochaines étapes.', 'aikido30'); ?></p>

        <?php if ($reference !== '') : ?>
            <p><strong><?php esc_html_e('Référence', 'aikido30'); ?> :</strong> <?php echo esc_html($reference); ?></p>
        <?php endif; ?>

        <?php if ($summary !== '') : ?>
            <p><?php echo esc_html($summary); ?></p>
        <?php endif; ?>

        <p><?php esc_html_e('Une question ? Écrivez-nous à aikido30@aikido30.fr ou appelez le 06 72 78 63 10.', 'aikido30'); ?></p>

        <p>
            <a class="a30-button" href="<?php echo esc_url(home_url('/clubs/')); ?>"><?php esc_html_e('Voir les clubs', 'aikido30'); ?></a>
            <a class="a30-button a30-button--ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Retour à l’accueil', 'aikido30'); ?></a>
        </p>
    </div>
    <?php

    return (string) ob_get_clean();
}

function aikido30_render_cancel_panel(): string
{
    ob_start();
    ?>
    <div class="a30-panel a30-panel--warning" role="status">
        <p class="eyebrow">Paiement</p>
        <h2><?php esc_html_e('Paiement annulé', 'aikido30'); ?></h2>
        <p><?php esc_html_e('Votre inscription est bien enregistrée. Vous pouvez régler sur place ou nous contacter pour finaliser le paiement.', 'aikido30'); ?></p>
        <p>
            <a class="a30-button" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Nous contacter', 'aikido30'); ?></a>
            <a class="a30-button a30-button--ghost" href="<?php echo esc_url(home_url('/inscription/')); ?>"><?php esc_html_e('Revenir au formulaire', 'aikido30'); ?></a>
        </p>
    </div>
    <?php

    return (string) ob_get_clean();
}

function aikido30_render_payment_error_panel(): string
{
    ob_start();
    ?>
    <div class="a30-panel a30-panel--warning" role="status">
        <p class="eyebrow">Paiement</p>
        <h2><?php esc_html_e('Le paiement n’a pas abouti', 'aikido30'); ?></h2>
        <p><?php esc_html_e('Votre inscription est bien enregistrée. Vous pouvez réessayer le paiement ou régler sur place.', 'aikido30'); ?></p>
        <p>
            <a class="a30-button" href="<?php echo esc_url(home_url('/inscription/')); ?>"><?php esc_html_e('Réessayer', 'aikido30'); ?></a>
            <a class="a30-button a30-button--ghost" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Nous contacter', 'aikido30'); ?></a>
        </p>
    </div>
    <?php

    return (string) ob_get_clean();
}

function aikido30_registration_by_reference(string $reference): ?WP_Post
{
    if ($reference === '') {
        return null;
    }

    $posts = get_posts([
        'post_type' => 'inscription',
        'numberposts' => 1,
        'post_status' => ['publish', 'private'],
        'meta_key' => '_a30_reference',
        'meta_value' => $reference,
    ]);

    return $posts[0] ?? null;
}

function aikido30_registration_by_stripe_session(string $session_id): ?WP_Post
{
    if ($session_id === '') {
        return null;
    }

    $posts = get_posts([
        'post_type' => 'inscription',
        'numberposts' => 1,
        'post_status' => ['publish', 'private'],
        'meta_key' => '_a30_stripe_session_id',
        'meta_value' => $session_id,
    ]);

    return $posts[0] ?? null;
}

/* -------------------------------------------------------------------------
 * Conservation des données
 * ---------------------------------------------------------------------- */

add_action(
    'init',
    static function (): void {
        if (!wp_next_scheduled('aikido30_cleanup_inscriptions')) {
            wp_schedule_event(time() + DAY_IN_SECONDS, 'daily', 'aikido30_cleanup_inscriptions');
        }
    }
);

add_action(
    'aikido30_cleanup_inscriptions',
    static function (): void {
        $cutoff = gmdate('Y-m-d', strtotime('-3 years'));
        $posts = get_posts([
            'post_type' => 'inscription',
            'numberposts' => -1,
            'post_status' => 'any',
            'fields' => 'ids',
            'date_query' => [
                [
                    'before' => $cutoff,
                ],
            ],
        ]);

        foreach ($posts as $post_id) {
            wp_delete_post((int) $post_id, true);
        }
    }
);
