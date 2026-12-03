<?php
/**
 * Script dependencies for Elementary Dynamic Image editor script.
 *
 * @package ElementaryDynamicImage
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-element',
		'wp-block-editor',
		'wp-components',
		'wp-i18n',
	),
	'version'      => '1.0.0',
);