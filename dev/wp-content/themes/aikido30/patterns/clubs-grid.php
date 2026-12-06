<?php
/**
 * Title: Grille des clubs
 * Slug: aikido30/clubs-grid
 * Categories: featured
 * Viewport Width: 1400
 * Description: Les deux clubs sous forme de grandes cartes éditoriales.
 */

$clubs = [
    [
        'slug' => 'poulx',
        'num' => 'Dojo 01',
        'city' => 'Poulx',
        'title' => 'Aïkido Poulx',
        'address' => 'Dojo, impasse des Micocouliers<br>30320 Poulx',
        'days' => 'Lundi · Mercredi · Jeudi',
        'url' => '/clubs/poulx/',
        'image' => 'club-poulx.jpg',
    ],
    [
        'slug' => 'gervasy',
        'num' => 'Dojo 02',
        'city' => 'Saint-Gervasy',
        'title' => 'Aïkido Saint-Gervasy',
        'address' => 'Dojo, 1 avenue de St Didier<br>30320 Saint-Gervasy',
        'days' => 'Jeudi',
        'url' => '/clubs/saint-gervasy/',
        'image' => 'club-gervasy.jpg',
    ],
];
?>
<!-- wp:group {"className":"clubs-grid","layout":{"type":"default"}} -->
<div class="wp-block-group clubs-grid">
<?php foreach ($clubs as $club) : ?>
	<!-- wp:group {"className":"club-card","layout":{"type":"default"}} -->
	<div class="wp-block-group club-card">
		<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('assets/images/' . $club['image'])); ?>","dimRatio":0,"overlayColor":"ink","minHeight":560,"minHeightUnit":"px","isDark":true,"className":"club-card__media club-card__media--<?php echo esc_attr($club['slug']); ?>"} -->
		<div class="wp-block-cover is-dark club-card__media club-card__media--<?php echo esc_attr($club['slug']); ?>" style="min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('assets/images/' . $club['image'])); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
			<!-- wp:paragraph {"className":"club-card__kicker"} --><p class="club-card__kicker"><?php echo esc_html($club['num']); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"club-card__city"} --><p class="club-card__city"><?php echo esc_html($club['city']); ?></p><!-- /wp:paragraph -->
		</div></div>
		<!-- /wp:cover -->

		<!-- wp:group {"className":"club-card__body","layout":{"type":"default"}} -->
		<div class="wp-block-group club-card__body">
			<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="<?php echo esc_url($club['url']); ?>"><?php echo esc_html($club['title']); ?></a></h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p><?php echo wp_kses_post($club['address']); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"club-card__days"} --><p class="club-card__days"><?php echo esc_html($club['days']); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"club-card__link"} --><p class="club-card__link"><a href="<?php echo esc_url($club['url']); ?>">Voir le club <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
