<?php
/**
 * Title: Hero d'accueil
 * Slug: aikido30/hero-home
 * Categories: featured, banner
 * Viewport Width: 1400
 * Description: Bandeau d'accueil plein cadre, photographie traitée en noir et blanc, titre éditorial et chiffres clés.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('assets/images/hero-aikido.jpg')); ?>","dimRatio":0,"overlayColor":"ink","minHeight":92,"minHeightUnit":"vh","isDark":true,"align":"full","className":"hero"} -->
<div class="wp-block-cover alignfull is-dark hero" style="min-height:92vh"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('assets/images/hero-aikido.jpg')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"hero__content","layout":{"type":"default"}} -->
	<div class="wp-block-group hero__content">
		<!-- wp:group {"className":"hero__top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group hero__top">
			<!-- wp:paragraph {"className":"eyebrow eyebrow--light"} -->
			<p class="eyebrow eyebrow--light">aikido30 · Gard</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"hero__kanji"} -->
			<p class="hero__kanji">合気道</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:heading {"level":1,"className":"hero__title"} -->
		<h1 class="wp-block-heading hero__title">L'aïkido<br>dans le <span class="hero__accent">Gard</span></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"hero__lead"} -->
		<p class="hero__lead">Deux dojos, deux disciplines, un même art du mouvement. Venez pousser la porte, le premier cours est offert.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"hero__actions"} -->
		<div class="wp-block-buttons hero__actions">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/clubs/">Trouver mon club</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline hero-outline"} -->
			<div class="wp-block-button is-style-outline hero-outline"><a class="wp-block-button__link wp-element-button" href="/inscription/">Essayer un cours</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:group {"className":"hero__footer","layout":{"type":"default"}} -->
		<div class="wp-block-group hero__footer">
			<!-- wp:group {"className":"hero-stats","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group hero-stats">
				<!-- wp:group {"className":"hero-stat","layout":{"type":"constrained"}} -->
				<div class="wp-block-group hero-stat">
					<!-- wp:paragraph {"className":"hero-stat__number"} --><p class="hero-stat__number">02</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"hero-stat__label"} --><p class="hero-stat__label">clubs</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"className":"hero-stat","layout":{"type":"constrained"}} -->
				<div class="wp-block-group hero-stat">
					<!-- wp:paragraph {"className":"hero-stat__number"} --><p class="hero-stat__number">02</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"hero-stat__label"} --><p class="hero-stat__label">disciplines</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"className":"hero-stat","layout":{"type":"constrained"}} -->
				<div class="wp-block-group hero-stat">
					<!-- wp:paragraph {"className":"hero-stat__number"} --><p class="hero-stat__number">1<sup>er</sup></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"hero-stat__label"} --><p class="hero-stat__label">cours offert</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"hero__scroll"} -->
			<p class="hero__scroll"><a href="#aikido30-piliers">Découvrir</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
