<?php
/**
 * Title: Bandeau d'inscription
 * Slug: aikido30/cta
 * Categories: call-to-action
 * Viewport Width: 1400
 * Description: Bandeau sombre photographique avec un appel à l'inscription.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('assets/images/cta-dojo.jpg')); ?>","dimRatio":0,"overlayColor":"ink","minHeight":600,"minHeightUnit":"px","isDark":true,"align":"full","className":"section section--ink cta-band"} -->
<div class="wp-block-cover alignfull is-dark section section--ink cta-band" style="min-height:600px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('assets/images/cta-dojo.jpg')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"cta-band__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group cta-band__inner">
		<!-- wp:paragraph {"className":"eyebrow eyebrow--light"} -->
		<p class="eyebrow eyebrow--light"><span class="eyebrow__num">06</span> Rejoignez-nous</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Le premier cours est offert</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p>Venez essayer, sans engagement. Choisissez votre dojo et votre créneau, nous nous occupons du reste.</p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/inscription/">S'inscrire</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline hero-outline"} -->
			<div class="wp-block-button is-style-outline hero-outline"><a class="wp-block-button__link wp-element-button" href="/clubs/">Voir les clubs</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
