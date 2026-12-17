<?php
/**
 * Template controller
 *
 * @author    Pronamic
 * @copyright 2005-2026 Pronamic
 * @license   GPL-2.0-or-later
 * @package   Pronamic\Orbis\Products
 */

declare(strict_types=1);

namespace Pronamic\Orbis\Products;

/**
 * Template controller class
 */
final class TemplateController {
	/**
	 * Construct.
	 */
	public function __construct() {
		\add_filter( 'template_include', $this->template_include( ... ) );

		\add_action( 'orbis_before_side_content', $this->maybe_include_product_details( ... ) );
	}

	/**
	 * Template include.
	 *
	 * Uses the archive template of this plugin, unless the theme has one.
	 *
	 * @param string $template Template.
	 * @return string
	 */
	private function template_include( $template ) {
		if ( ! \is_post_type_archive( 'orbis_product' ) ) {
			return $template;
		}

		if ( '' !== \locate_template( 'archive-orbis_product.php' ) ) {
			return $template;
		}

		return __DIR__ . '/../templates/archive-orbis_product.php';
	}

	/**
	 * Maybe include product details.
	 *
	 * @return void
	 */
	private function maybe_include_product_details(): void {
		if ( ! \is_singular( 'orbis_product' ) ) {
			return;
		}

		include __DIR__ . '/../templates/product-details.php';
	}
}
