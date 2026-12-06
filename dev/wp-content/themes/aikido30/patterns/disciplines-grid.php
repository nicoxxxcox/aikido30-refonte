<?php
/**
 * Title: Grille des disciplines
 * Slug: aikido30/disciplines-grid
 * Categories: featured
 * Viewport Width: 1400
 * Description: Les deux disciplines en tuiles photographiques.
 */

$disciplines = [
    [
        'slug' => 'aikido',
        'num' => '01',
        'kanji' => '合',
        'title' => 'Aïkido',
        'meta' => 'Ados et adultes',
        'url' => '/decouvrir/aikido/',
        'image' => 'discipline-aikido.jpg',
    ],
    [
        'slug' => 'jeunes',
        'num' => '02',
        'kanji' => '子',
        'title' => 'Aïkido jeunes',
        'meta' => '6–13 ans',
        'url' => '/decouvrir/aikido-jeunes/',
        'image' => 'discipline-jeunes.jpg',
    ],
];
?>
<!-- wp:group {"className":"card-grid card-grid--2 disciplines-grid","layout":{"type":"default"}} -->
<div class="wp-block-group card-grid card-grid--2 disciplines-grid">
<?php foreach ($disciplines as $discipline) : ?>
	<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('assets/images/' . $discipline['image'])); ?>","dimRatio":0,"overlayColor":"ink","minHeight":430,"minHeightUnit":"px","isDark":true,"className":"disc-card disc-card--<?php echo esc_attr($discipline['slug']); ?>"} -->
	<div class="wp-block-cover is-dark disc-card disc-card--<?php echo esc_attr($discipline['slug']); ?>" style="min-height:430px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('assets/images/' . $discipline['image'])); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
		<!-- wp:group {"className":"disc-card__top","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"flex-start"}} -->
		<div class="wp-block-group disc-card__top">
			<!-- wp:paragraph {"className":"disc-card__index"} --><p class="disc-card__index"><?php echo esc_html($discipline['num']); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"disc-card__kanji"} --><p class="disc-card__kanji"><?php echo esc_html($discipline['kanji']); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"disc-card__body","layout":{"type":"default"}} -->
		<div class="wp-block-group disc-card__body">
			<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="<?php echo esc_url($discipline['url']); ?>"><?php echo esc_html($discipline['title']); ?></a></h3><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"disc-card__meta"} --><p class="disc-card__meta"><?php echo esc_html($discipline['meta']); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"disc-card__link"} --><p class="disc-card__link"><a href="<?php echo esc_url($discipline['url']); ?>">Découvrir <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div></div>
	<!-- /wp:cover -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
