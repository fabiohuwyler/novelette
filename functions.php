<?php
/**
 * Novelette functions and definitions.
 *
 * @package Novelette
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function novelette_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'novelette', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'novelette_setup' );

/**
 * Front-end styles and the reading progress bar.
 */
function novelette_enqueue() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'novelette', get_template_directory_uri() . '/assets/css/theme.css', array(), $version );

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script( 'novelette-progress', get_template_directory_uri() . '/assets/js/progress.js', array(), $version, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'novelette_enqueue' );

/**
 * Block styles.
 */
function novelette_block_styles() {
	$styles = array(
		'core/paragraph' => array(
			'chip'  => __( 'Kicker', 'novelette' ),
			'label' => __( 'Small caps label', 'novelette' ),
			'dropcap-serif' => __( 'Story opening', 'novelette' ),
		),
		'core/group'     => array(
			'card'       => __( 'Ruled panel', 'novelette' ),
			'story-card' => __( 'Contents row', 'novelette' ),
		),
		'core/button'    => array(
			'accent' => __( 'Vermilion', 'novelette' ),
		),
		'core/image'     => array(
			'framed' => __( 'Offset frame', 'novelette' ),
		),
		'core/post-featured-image' => array(
			'framed' => __( 'Offset frame', 'novelette' ),
		),
		'core/list'      => array(
			'ruled' => __( 'Ruled, numbered', 'novelette' ),
		),
		'core/separator' => array(
			'dots' => __( 'Asterism', 'novelette' ),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'novelette_block_styles' );

/**
 * Pattern categories.
 */
function novelette_pattern_categories() {
	register_block_pattern_category( 'novelette', array( 'label' => __( 'Novelette', 'novelette' ) ) );
	register_block_pattern_category( 'novelette-pages', array( 'label' => __( 'Novelette: pages', 'novelette' ) ) );
}
add_action( 'init', 'novelette_pattern_categories' );

/**
 * Estimated reading time for a post, in minutes.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function novelette_reading_minutes( $post_id ) {
	$content = get_post_field( 'post_content', $post_id );
	$words   = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	/** This filter lets sites change the reading speed (words per minute). */
	$wpm     = (int) apply_filters( 'novelette_words_per_minute', 220 );
	return max( 1, (int) ceil( $words / max( 1, $wpm ) ) );
}

/**
 * Running number of a post among all published posts ("Story No. 12").
 *
 * @param int $post_id Post ID.
 * @return int
 */
function novelette_story_number( $post_id ) {
	global $wpdb;
	$post = get_post( $post_id );
	if ( ! $post || 'post' !== $post->post_type ) {
		return 0;
	}
	$cache_key = 'novelette_no_' . $post_id . '_' . wp_cache_get_last_changed( 'posts' );
	$number    = wp_cache_get( $cache_key, 'novelette' );
	if ( false === $number ) {
		$number = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(ID) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND ( post_date < %s OR ( post_date = %s AND ID <= %d ) )",
				$post->post_date,
				$post->post_date,
				$post->ID
			)
		);
		wp_cache_set( $cache_key, $number, 'novelette' );
	}
	return $number;
}

/**
 * Block bindings: reading time and story number, usable on any paragraph.
 */
function novelette_register_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'novelette/reading-time',
		array(
			'label'              => __( 'Reading time', 'novelette' ),
			'uses_context'       => array( 'postId' ),
			'get_value_callback' => function ( $args, $block ) {
				$post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
				if ( ! $post_id ) {
					return '';
				}
				$minutes = novelette_reading_minutes( $post_id );
				/* translators: %d: reading time in minutes. */
				return esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'novelette' ), $minutes ) );
			},
		)
	);

	register_block_bindings_source(
		'novelette/story-number',
		array(
			'label'              => __( 'Story number', 'novelette' ),
			'uses_context'       => array( 'postId' ),
			'get_value_callback' => function ( $args, $block ) {
				$post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
				$number  = $post_id ? novelette_story_number( $post_id ) : 0;
				if ( ! $number ) {
					return '';
				}
				if ( isset( $args['format'] ) && 'plain' === $args['format'] ) {
					return esc_html( sprintf( '%02d', $number ) );
				}
				/* translators: %d: running number of the story. */
				return esc_html( sprintf( __( 'No. %d', 'novelette' ), $number ) );
			},
		)
	);
}
add_action( 'init', 'novelette_register_bindings' );
