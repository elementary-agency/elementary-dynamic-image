<?php
/**
 * Plugin Name:       Elementary Dynamic Image – Custom Field Image for FSE
 * Plugin URI:        https://github.com/elementary-agency/elementary-dynamic-image
 * Description:       [Discontinued — Moved to Elementary Blocks] Display high-resolution dynamic images from custom post meta fields in Full Site Editing templates and Query Loops.
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Elementary Agency
 * Author URI:        https://elementary.com.tr
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       elementary-dynamic-image
 *
 * @package ElementaryDynamicImage
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'ELEMENTARY_DYNAMIC_IMAGE_VERSION' ) ) {
	define( 'ELEMENTARY_DYNAMIC_IMAGE_VERSION', '1.0.1' );
}

if ( ! defined( 'ELEMENTARY_DYNAMIC_IMAGE_PATH' ) ) {
	define( 'ELEMENTARY_DYNAMIC_IMAGE_PATH', plugin_dir_path( __FILE__ ) );
}

/**
 * Registers the shared "Elementary" block category if not already present.
 *
 * @param array $categories Existing block categories.
 * @return array Modified block categories.
 */
function elementary_dynamic_image_register_category( $categories ) {
	if ( ! is_array( $categories ) ) {
		return array();
	}

	$existing_slugs = wp_list_pluck( $categories, 'slug' );

	if ( in_array( 'elementary', $existing_slugs, true ) ) {
		return $categories;
	}

	return array_merge(
		array(
			array(
				'slug'  => 'elementary',
				'title' => __( 'Elementary', 'elementary-dynamic-image' ),
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'elementary_dynamic_image_register_category', 10, 1 );

/**
 * Registers the Elementary Dynamic Image block from metadata.
 */
function elementary_dynamic_image_register_block() {
	register_block_type(
		ELEMENTARY_DYNAMIC_IMAGE_PATH . 'blocks/dynamic-image',
		array(
			'render_callback' => 'elementary_dynamic_image_render_block',
		)
	);
}
add_action( 'init', 'elementary_dynamic_image_register_block' );

/**
 * Resolves a raw post meta value into a Media Library attachment ID.
 *
 * @param mixed $raw_value Value stored in post meta.
 * @return int Attachment ID or 0.
 */
function elementary_dynamic_image_resolve_id( $raw_value ) {
	if ( empty( $raw_value ) ) {
		return 0;
	}

	if ( is_numeric( $raw_value ) ) {
		return absint( $raw_value );
	}

	if ( is_array( $raw_value ) ) {
		if ( isset( $raw_value['ID'] ) && is_numeric( $raw_value['ID'] ) ) {
			return absint( $raw_value['ID'] );
		}
		if ( isset( $raw_value['id'] ) && is_numeric( $raw_value['id'] ) ) {
			return absint( $raw_value['id'] );
		}
		if ( isset( $raw_value['url'] ) && is_string( $raw_value['url'] ) ) {
			$clean_url = esc_url_raw( trim( $raw_value['url'] ) );
			return '' !== $clean_url ? absint( attachment_url_to_postid( $clean_url ) ) : 0;
		}
		if ( isset( $raw_value[0] ) && is_numeric( $raw_value[0] ) ) {
			return absint( $raw_value[0] );
		}
	}

	if ( is_string( $raw_value ) ) {
		$trimmed = trim( $raw_value );
		if ( 0 === strpos( $trimmed, 'http://' ) || 0 === strpos( $trimmed, 'https://' ) ) {
			$clean_url = esc_url_raw( $trimmed );
			return '' !== $clean_url ? absint( attachment_url_to_postid( $clean_url ) ) : 0;
		}
	}

	return 0;
}

/**
 * Server-side render callback for the Dynamic Image block.
 *
 * @param array         $attributes Block attributes.
 * @param string        $content    Block default content.
 * @param WP_Block|null $block      Block instance.
 * @return string Rendered HTML or empty string.
 */
function elementary_dynamic_image_render_block( $attributes, $content, $block ) {
	if ( ! is_array( $attributes ) ) {
		return '';
	}

	$meta_key = ( isset( $attributes['metaKey'] ) && is_string( $attributes['metaKey'] ) )
		? sanitize_text_field( trim( $attributes['metaKey'] ) )
		: '';

	if ( '' === $meta_key || 0 === strpos( $meta_key, '_' ) || is_protected_meta( $meta_key, 'post' ) ) {
		return '';
	}

	$post_id = 0;
	if ( $block instanceof WP_Block && isset( $block->context['postId'] ) && absint( $block->context['postId'] ) > 0 ) {
		$post_id = absint( $block->context['postId'] );
	} elseif ( get_the_ID() ) {
		$post_id = absint( get_the_ID() );
	}

	if ( 0 === $post_id ) {
		return '';
	}

	$target_post = get_post( $post_id );
	if (
		! ( $target_post instanceof WP_Post ) ||
		! is_post_type_viewable( $target_post->post_type ) ||
		post_password_required( $target_post )
	) {
		return '';
	}

	if ( 'publish' !== $target_post->post_status && ! current_user_can( 'read_post', $post_id ) ) {
		return '';
	}

	$raw_meta      = get_post_meta( $post_id, $meta_key, true );
	$attachment_id = elementary_dynamic_image_resolve_id( $raw_meta );

	if ( 0 === $attachment_id ) {
		return '';
	}

	$attachment_post = get_post( $attachment_id );
	if (
		! ( $attachment_post instanceof WP_Post ) ||
		'attachment' !== $attachment_post->post_type ||
		! in_array( $attachment_post->post_status, array( 'inherit', 'publish' ), true ) ||
		! wp_attachment_is_image( $attachment_post )
	) {
		return '';
	}

	$allowed_ratios = array( 'auto', '1-1', '4-5', '3-4', '4-3', '16-9' );
	$aspect_ratio   = ( isset( $attributes['aspectRatio'] ) && in_array( $attributes['aspectRatio'], $allowed_ratios, true ) )
		? $attributes['aspectRatio']
		: 'auto';

	$allowed_fits = array( 'cover', 'contain' );
	$object_fit   = ( isset( $attributes['objectFit'] ) && in_array( $attributes['objectFit'], $allowed_fits, true ) )
		? $attributes['objectFit']
		: 'cover';

	$allowed_sizes = array( 'full', 'large', 'medium_large', 'medium' );
	$image_size    = ( isset( $attributes['imageSize'] ) && in_array( $attributes['imageSize'], $allowed_sizes, true ) )
		? $attributes['imageSize']
		: 'full';

	$allowed_loading = array( 'lazy', 'eager' );
	$loading_mode    = ( isset( $attributes['loadingMode'] ) && in_array( $attributes['loadingMode'], $allowed_loading, true ) )
		? $attributes['loadingMode']
		: 'lazy';

	$img_attr = array(
		'class'    => 'eldi-img',
		'decoding' => 'async',
		'loading'  => $loading_mode,
	);

	if ( 'eager' === $loading_mode ) {
		$img_attr['fetchpriority'] = 'high';
	}

	$image_html = wp_get_attachment_image( $attachment_id, $image_size, false, $img_attr );

	if ( '' === $image_html ) {
		return '';
	}

	$wrapper_classes = array( 'eldi-container' );

	if ( 'auto' !== $aspect_ratio ) {
		$wrapper_classes[] = 'eldi-has-ratio';
		$wrapper_classes[] = 'eldi-ratio-' . $aspect_ratio;
		$wrapper_classes[] = 'eldi-fit-' . $object_fit;
	}

	$wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => implode( ' ', $wrapper_classes ),
		)
	);

	return sprintf(
		'<figure %1$s>%2$s</figure>',
		$wrapper_attributes,
		$image_html
	);
}

/**
 * Displays a deprecation notice on the Plugins screen directing administrators to Elementary Blocks.
 */
if ( ! function_exists( 'elementary_dynamic_image_deprecation_admin_notice' ) ) {
	function elementary_dynamic_image_deprecation_admin_notice() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'plugins' !== $screen->id || ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		$install_url = admin_url( 'plugin-install.php?s=Elementary+Blocks&tab=search&type=term' );
		?>
		<div class="notice notice-warning is-dismissible">
			<p>
				<strong><?php echo esc_html( 'Elementary Dynamic Image' ); ?>:</strong>
				<?php echo esc_html__( 'Standalone development of this plugin has ended and continues as Elementary Blocks.', 'elementary-dynamic-image' ); ?>
				<a href="<?php echo esc_url( $install_url ); ?>"><?php echo esc_html__( 'Install Elementary Blocks', 'elementary-dynamic-image' ); ?></a>
				|
				<a href="<?php echo esc_url( 'https://wordpress.org/plugins/elementary-blocks/' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'WordPress.org', 'elementary-dynamic-image' ); ?></a>
				|
				<a href="<?php echo esc_url( 'https://github.com/elementary-agency/elementary-blocks' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'GitHub', 'elementary-dynamic-image' ); ?></a>
			</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'elementary_dynamic_image_deprecation_admin_notice' );
