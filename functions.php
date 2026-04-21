<?php

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Theme setup.
 */
function fct_theme_setup(): void
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'fct_theme_setup');

/**
 * Enqueue theme styles.
 */
function fct_enqueue_assets(): void
{
	wp_enqueue_style(
		'fct-theme-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get('Version')
	);
}
add_action('wp_enqueue_scripts', 'fct_enqueue_assets');

/**
 * Register Featured Case Custom Post Type.
 */
function fct_register_featured_case_cpt(): void
{
	$labels = [
		'name'               => __('Featured Cases', 'featured-cases-theme'),
		'singular_name'      => __('Featured Case', 'featured-cases-theme'),
		'menu_name'          => __('Featured Cases', 'featured-cases-theme'),
		'add_new'            => __('Add New', 'featured-cases-theme'),
		'add_new_item'       => __('Add New Featured Case', 'featured-cases-theme'),
		'edit_item'          => __('Edit Featured Case', 'featured-cases-theme'),
		'new_item'           => __('New Featured Case', 'featured-cases-theme'),
		'view_item'          => __('View Featured Case', 'featured-cases-theme'),
		'all_items'          => __('All Featured Cases', 'featured-cases-theme'),
		'search_items'       => __('Search Featured Cases', 'featured-cases-theme'),
		'not_found'          => __('No featured cases found.', 'featured-cases-theme'),
		'not_found_in_trash' => __('No featured cases found in Trash.', 'featured-cases-theme'),
	];

	$args = [
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-awards',
		'supports'     => ['title', 'editor'],
		'rewrite'      => ['slug' => 'featured-cases'],
	];

	register_post_type('featured_case', $args);
}
add_action('init', 'fct_register_featured_case_cpt');

/**
 * Add meta box for Featured Case details.
 */
function fct_add_featured_case_meta_box(): void
{
	add_meta_box(
		'fct_featured_case_details',
		__('Case Details', 'featured-cases-theme'),
		'fct_render_featured_case_meta_box',
		'featured_case',
		'normal',
		'default'
	);
}
add_action('add_meta_boxes', 'fct_add_featured_case_meta_box');

/**
 * Render meta box fields.
 */
function fct_render_featured_case_meta_box(WP_Post $post): void
{
	wp_nonce_field('fct_save_featured_case_meta', 'fct_featured_case_nonce');

	$case_type = get_post_meta($post->ID, '_fct_case_type', true);
	$settlement_amount = get_post_meta($post->ID, '_fct_settlement_amount', true);
	?>
	<p>
		<label for="fct_case_type">
			<strong><?php esc_html_e('Case Type', 'featured-cases-theme'); ?></strong>
		</label>
		<br>
		<input
			type="text"
			id="fct_case_type"
			name="fct_case_type"
			value="<?php echo esc_attr($case_type); ?>"
			class="widefat"
			placeholder="e.g. Car Accident"
		>
	</p>

	<p>
		<label for="fct_settlement_amount">
			<strong><?php esc_html_e('Settlement Amount', 'featured-cases-theme'); ?></strong>
		</label>
		<br>
		<input
			type="text"
			id="fct_settlement_amount"
			name="fct_settlement_amount"
			value="<?php echo esc_attr($settlement_amount); ?>"
			class="widefat"
			placeholder="e.g. $25,000"
		>
	</p>
	<?php
}

/**
 * Save meta box fields.
 */
function fct_save_featured_case_meta(int $post_id): void
{
	if (!isset($_POST['fct_featured_case_nonce'])) {
		return;
	}

	$nonce = sanitize_text_field(wp_unslash($_POST['fct_featured_case_nonce']));

	if (!wp_verify_nonce($nonce, 'fct_save_featured_case_meta')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	if (isset($_POST['fct_case_type'])) {
		update_post_meta(
			$post_id,
			'_fct_case_type',
			sanitize_text_field(wp_unslash($_POST['fct_case_type']))
		);
	}

	if (isset($_POST['fct_settlement_amount'])) {
		update_post_meta(
			$post_id,
			'_fct_settlement_amount',
			sanitize_text_field(wp_unslash($_POST['fct_settlement_amount']))
		);
	}
}
add_action('save_post_featured_case', 'fct_save_featured_case_meta');

/**
 * Seed dummy posts on theme activation.
 */
function fct_seed_featured_cases(): void
{
	$existing_cases = get_posts([
		'post_type'      => 'featured_case',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
	]);

	if (!empty($existing_cases)) {
		return;
	}

	$cases = [
		[
			'title'   => 'Car Accident Settlement',
			'type'    => 'Car Accident',
			'amount'  => '$25,000',
		],
		[
			'title'   => 'Workplace Injury Claim',
			'type'    => 'Work Injury',
			'amount'  => '$40,000',
		],
		[
			'title'   => 'Slip and Fall Case',
			'type'    => 'Premises Liability',
			'amount'  => '$18,500',
		],
	];

	foreach ($cases as $case) {
		$post_id = wp_insert_post([
			'post_type'    => 'featured_case',
			'post_status'  => 'publish',
			'post_title'   => $case['title'],
		]);

		if (!is_wp_error($post_id)) {
			update_post_meta($post_id, '_fct_case_type', $case['type']);
			update_post_meta($post_id, '_fct_settlement_amount', $case['amount']);
		}
	}
}
add_action('after_switch_theme', 'fct_seed_featured_cases');