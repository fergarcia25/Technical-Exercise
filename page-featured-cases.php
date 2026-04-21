<?php
/**
 * Template Name: Featured Cases Page
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<div class="fct-container">
		<h1 class="fct-page-title"><?php the_title(); ?></h1>

		<?php
		$featured_cases = new WP_Query([
			'post_type'      => 'featured_case',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'orderby'        => 'date',
			'order'          => 'DESC',
		]);

		$gradients = [
			'fct-card--green',
			'fct-card--purple',
			'fct-card--pink',
		];
		?>

		<?php if ($featured_cases->have_posts()) : ?>
			<section class="fct-grid">
				<?php $i = 0; ?>
				<?php while ($featured_cases->have_posts()) : $featured_cases->the_post(); ?>
					<?php
					$case_type = get_post_meta(get_the_ID(), '_fct_case_type', true);
					$settlement_amount = get_post_meta(get_the_ID(), '_fct_settlement_amount', true);
					$card_class = $gradients[$i % count($gradients)];
					$i++;
					?>
					<article class="fct-card <?php echo esc_attr($card_class); ?>">
						<p class="fct-card__meta">
							
							<?php echo esc_html($case_type ?: 'N/A'); ?>
						</p>
						<h2 class="fct-card__title"><?php the_title(); ?></h2>

						

						<div class="fct-card__amount">
							Settlement: <span><?php echo esc_html($settlement_amount ?: 'N/A'); ?></span>
						</div>
					</article>
				<?php endwhile; ?>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p><?php esc_html_e('No featured cases found.', 'featured-cases-theme'); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();