<?php
/**
 * Title: Dernières actualités
 * Slug: aikido30/posts-section
 * Categories: featured
 * Viewport Width: 1400
 * Description: Section d'accueil avec les trois derniers articles.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--white","layout":{"type":"constrained","wideSize":"1200px"}} -->
<section class="wp-block-group alignfull section section--white">
	<!-- wp:group {"className":"section__inner","layout":{"type":"constrained","wideSize":"1200px"}} -->
	<div class="wp-block-group section__inner">
	<!-- wp:group {"className":"section-header section-header--split","layout":{"type":"constrained"}} -->
	<div class="wp-block-group section-header section-header--split">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow"><span class="eyebrow__num">05</span> Actualités</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading">La vie des clubs</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead"} -->
			<p class="is-style-lead">Stages, résultats, temps forts : les dernières nouvelles d'aikido30.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:paragraph {"className":"section-header__link"} -->
		<p class="section-header__link"><a href="/actualites/">Toutes les actualités →</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":40,"query":{"perPage":3,"postType":"post","orderBy":"date","order":"desc","offset":0},"className":"post-grid"} -->
	<div class="wp-block-query post-grid">
		<!-- wp:post-template -->
			<!-- wp:group {"className":"post-card","layout":{"type":"default"}} -->
			<div class="wp-block-group post-card">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
				<!-- wp:group {"className":"post-card__body","layout":{"type":"default"}} -->
				<div class="wp-block-group post-card__body">
					<!-- wp:post-terms {"term":"category","className":"card-category"} /-->
					<!-- wp:post-title {"isLink":true,"level":3} /-->
					<!-- wp:post-date /-->
					<!-- wp:post-terms {"term":"post_tag","className":"card-tags","separator":" · "} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
