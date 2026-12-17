<?php
/**
 * Archive products
 *
 * @author    Pronamic
 * @copyright 2005-2026 Pronamic
 * @license   GPL-2.0-or-later
 * @package   Pronamic\Orbis\Products
 */

declare(strict_types=1);

namespace Pronamic\Orbis\Products;

use Pronamic\WordPress\Money\Money;

if ( ! \defined( 'ABSPATH' ) ) {
	exit;
}

$format_price = static function ( int $product_id, string $key ): string {
	$value = \get_post_meta( $product_id, $key, true );

	if ( ! \is_numeric( $value ) ) {
		return '—';
	}

	return ( new Money( $value, 'EUR' ) )->format_i18n();
};

\get_header();

?>
<div class="card">
	<?php \get_template_part( 'templates/search_form' ); ?>

	<?php if ( \have_posts() ) : ?>

		<div class="table-responsive">
			<table class="table table-striped table-condense table-hover">
				<thead>
					<tr>
						<th><?php \esc_html_e( 'Title', 'orbis-products' ); ?></th>
						<th><?php \esc_html_e( 'Price', 'orbis-products' ); ?></th>
						<th><?php \esc_html_e( 'Cost Price', 'orbis-products' ); ?></th>
						<th><span class="visually-hidden"><?php \esc_html_e( 'Actions', 'orbis-products' ); ?></span></th>
					</tr>
				</thead>
				<tbody>
					<?php

					while ( \have_posts() ) :
						\the_post();

						$product_id = (int) \get_the_ID();

						$badges = [];

						if ( '' !== \get_post_meta( $product_id, '_orbis_product_deprecated', true ) ) {
							$badges[] = [
								'variation' => 'warning',
								'content'   => \__( 'Deprecated', 'orbis-products' ),
							];
						}

						if ( '' !== \get_post_meta( $product_id, '_orbis_archived_at', true ) ) {
							$badges[] = [
								'variation' => 'secondary',
								'content'   => \__( 'Archived', 'orbis-products' ),
							];
						}

						?>

						<tr id="post-<?php \the_ID(); ?>" <?php \post_class(); ?>>
							<td>
								<a href="<?php \the_permalink(); ?>"><?php \the_title(); ?></a>

								<?php

								foreach ( $badges as $badge ) {
									\printf(
										'<span class="%s">%s</span> ',
										\esc_attr( 'badge text-bg-' . $badge['variation'] ),
										\esc_html( $badge['content'] )
									);
								}

								\get_template_part( 'templates/table-cell-comments' );

								?>
							</td>
							<td>
								<?php echo \esc_html( $format_price( $product_id, '_orbis_product_price' ) ); ?>
							</td>
							<td>
								<?php echo \esc_html( $format_price( $product_id, '_orbis_product_cost_price' ) ); ?>
							</td>
							<td class="text-nowrap">
								<?php \get_template_part( 'templates/table-cell-actions' ); ?>
							</td>
						</tr>

					<?php endwhile; ?>
				</tbody>
			</table>
		</div>

	<?php else : ?>

		<div class="card-body">
			<?php \get_template_part( 'templates/content-none' ); ?>
		</div>

	<?php endif; ?>
</div>

<?php

if ( \function_exists( 'orbis_content_nav' ) ) {
	\orbis_content_nav();
} else {
	\the_posts_pagination();
}

\get_footer();
