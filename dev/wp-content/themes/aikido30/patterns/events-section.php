<?php
/**
 * Title: Prochains rendez-vous
 * Slug: aikido30/events-section
 * Categories: featured
 * Viewport Width: 1400
 * Description: Section d'accueil avec les trois prochains événements.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"section section--washi","layout":{"type":"constrained","wideSize":"1200px"}} -->
<section class="wp-block-group alignfull section section--washi">
	<!-- wp:group {"className":"section__inner","layout":{"type":"constrained","wideSize":"1200px"}} -->
	<div class="wp-block-group section__inner">
	<!-- wp:group {"className":"section-header section-header--split","layout":{"type":"constrained"}} -->
	<div class="wp-block-group section-header section-header--split">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"eyebrow"} -->
			<p class="eyebrow"><span class="eyebrow__num">04</span> Agenda</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Prochains rendez-vous</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead"} -->
			<p class="is-style-lead">Stages, passages de grades, forums : retrouvez les prochaines dates des clubs.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:paragraph {"className":"section-header__link"} -->
		<p class="section-header__link"><a href="/agenda/">Tout l'agenda →</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":30,"query":{"perPage":3,"postType":"evenement","orderBy":"date","order":"asc","offset":0},"className":"event-grid"} -->
	<div class="wp-block-query event-grid">
		<!-- wp:post-template -->
			<!-- wp:group {"className":"event-card","layout":{"type":"default"}} -->
			<div class="wp-block-group event-card">
				<!-- wp:aikido30/event-date /-->
				<!-- wp:post-title {"isLink":true,"level":3} /-->
				<!-- wp:group {"className":"event-card__terms","layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-group event-card__terms">
					<!-- wp:post-terms {"term":"category","className":"card-category"} /-->
					<!-- wp:post-terms {"term":"post_tag","className":"card-tags","separator":" · "} /-->
				</div>
				<!-- /wp:group -->
				<!-- wp:post-excerpt {"excerptLength":16} /-->
				<!-- wp:read-more {"content":"En savoir plus"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
