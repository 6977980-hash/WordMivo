<?php
/**
 * "Useful next": up to three links to the tools and guides that help most after this page.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

$next = Pages::next_steps( Pages::current() );
if ( $next ) :
	?>
	<nav class="wm-section wm-prose wm-next" aria-labelledby="wm-next">
		<h2 id="wm-next">Useful next</h2>
		<ul>
			<?php foreach ( $next as $url => $item ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item[0] ); ?></a>: <?php echo esc_html( $item[1] ); ?></li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
endif;
