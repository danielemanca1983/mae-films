<?php
/**
 * Video gallery block: filters, film grid and pop-up player.
 *
 * The first view ("All") is rendered here so it shows without JavaScript and in
 * the editor; view.js takes over for filtering and the player.
 *
 * @package mae-films
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$mae_posts = get_posts(
	array(
		'post_type'      => MAE_FILMS_CPT,
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	)
);

$mae_works = array_values( array_filter( array_map( 'mae_films_video_data', $mae_posts ) ) );
$mae_cats  = mae_films_categories();
$mae_order = array();
$mae_large = array();
foreach ( $mae_cats as $i => $c ) {
	$mae_order[ $c['name'] ] = $i;
	if ( $c['large'] ) {
		$mae_large[] = $c['name'];
	}
}

// Category order first, featured film first within each, otherwise the "Order" field (stable sort).
usort(
	$mae_works,
	function ( $a, $b ) use ( $mae_order ) {
		$ca = $mae_order[ $a['cat'] ] ?? 999;
		$cb = $mae_order[ $b['cat'] ] ?? 999;
		return ( $ca <=> $cb ) ?: ( (int) $b['featured'] <=> (int) $a['featured'] );
	}
);

$mae_all_label     = '' !== trim( (string) ( $attributes['allLabel'] ?? '' ) ) ? $attributes['allLabel'] : __( 'All', 'mae-films' );
$mae_divider_label = (string) ( $attributes['dividerLabel'] ?? '' );
$mae_uid           = wp_unique_id( 'mae-player-' );

if ( ! function_exists( 'mae_films_credit_line' ) ) {
	/**
	 * "Roles — for Client, Year".
	 *
	 * @param array $w Video data.
	 */
	function mae_films_credit_line( $w ) {
		$tail = implode( ', ', array_filter( array( $w['client'] ? 'for ' . $w['client'] : '', $w['year'] ) ) );
		return implode( ' — ', array_filter( array( $w['roles'], $tail ) ) );
	}
}

if ( ! function_exists( 'mae_films_card_html' ) ) {
	/**
	 * One card. Mirrors cardHTML() in view.js.
	 *
	 * @param array  $w      Video data.
	 * @param int    $index  Position in the current list.
	 * @param bool   $large  Large editorial card.
	 * @param string $layout Layout class.
	 * @param int    $order  Reveal stagger.
	 */
	function mae_films_card_html( $w, $index, $large, $layout, $order ) {
		$label = sprintf( /* translators: %s: film title */ __( 'Play %s', 'mae-films' ), $w['title'] . ( $w['year'] ? ', ' . $w['year'] : '' ) );
		ob_start();
		?>
		<li class="reveal <?php echo esc_attr( $layout ); ?>" style="--i:<?php echo (int) min( $order, 5 ); ?>">
			<article class="card">
				<button class="card__btn" type="button" data-play="<?php echo (int) $index; ?>" aria-label="<?php echo esc_attr( $label ); ?>">
					<span class="frame"><span class="frame__img">
						<?php if ( $w['thumb'] ) : ?>
							<img src="<?php echo esc_url( $w['thumb'] ); ?>" <?php echo $w['fallback'] ? 'data-fallback="' . esc_url( $w['fallback'] ) . '"' : ''; ?> alt="" width="1280" height="720" loading="lazy" decoding="async">
						<?php endif; ?>
						<span class="play<?php echo $large ? '' : ' play--sm'; ?>"><svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3 1.5v15l13-7.5z" fill="currentColor"/></svg></span>
					</span></span>
				</button>
				<div class="card__body">
					<div class="card__tags">
						<span class="tag"><?php echo esc_html( $w['cat'] ); ?></span>
						<?php if ( $w['mature'] ) : ?>
							<span class="tag tag--mature"><?php esc_html_e( 'Contains mature themes', 'mae-films' ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="card__title"><?php echo esc_html( $w['title'] ); ?></h3>
					<p class="mono card__credit"><?php echo esc_html( mae_films_credit_line( $w ) ); ?></p>
					<?php if ( $large && $w['blurb'] ) : ?>
						<p class="card__blurb"><?php echo esc_html( $w['blurb'] ); ?></p>
					<?php endif; ?>
				</div>
			</article>
		</li>
		<?php
		return ob_get_clean();
	}
}

// Split into large editorial cards and the compact grid.
$mae_big   = array_values( array_filter( $mae_works, fn( $w ) => in_array( $w['cat'], $mae_large, true ) ) );
$mae_small = array_values( array_filter( $mae_works, fn( $w ) => ! in_array( $w['cat'], $mae_large, true ) ) );
// A film with mature themes is never the first card.
if ( count( $mae_big ) > 1 && $mae_big[0]['mature'] ) {
	foreach ( $mae_big as $i => $w ) {
		if ( ! $w['mature'] ) {
			array_unshift( $mae_big, array_splice( $mae_big, $i, 1 )[0] );
			break;
		}
	}
}

$mae_has_lead = 1 === count( $mae_big ) % 2;
$mae_feature  = '';
foreach ( $mae_big as $i => $w ) {
	$layout = 'work--lead';
	if ( ! ( $mae_has_lead && 0 === $i ) ) {
		$n      = $mae_has_lead ? $i - 1 : $i;
		$pair   = intdiv( $n, 2 );
		$first  = 0 === $n % 2;
		$layout = ( ( 0 === $pair % 2 ) === $first ) ? 'work--wide' : 'work--narrow';
	}
	$mae_feature .= mae_films_card_html( $w, $i, true, $layout, $i % 2 );
}
$mae_compact = '';
foreach ( $mae_small as $i => $w ) {
	$mae_compact .= mae_films_card_html( $w, count( $mae_big ) + $i, false, '', $i % 3 );
}

// Filter buttons: only categories that have films.
$mae_chips = array( array( $mae_all_label, '__all', count( $mae_works ) ) );
foreach ( $mae_cats as $c ) {
	$n = count( array_filter( $mae_works, fn( $w ) => $w['cat'] === $c['name'] ) );
	if ( $n ) {
		$mae_chips[] = array( $c['name'], $c['name'], $n );
	}
}

$mae_data = array(
	'works'        => $mae_works,
	'large'        => $mae_large,
	'labels'       => array(
		'mature'     => __( 'Contains mature themes', 'mae-films' ),
		'play'       => __( 'Play %s', 'mae-films' ),
		'showing'    => __( 'Showing %1$d %2$s', 'mae-films' ),
		'film'       => __( 'film', 'mae-films' ),
		'films'      => __( 'films', 'mae-films' ),
		'in'         => __( 'in %s', 'mae-films' ),
		'openOn'     => __( 'Open on %s', 'mae-films' ),
		'newTab'     => __( '(opens in a new tab)', 'mae-films' ),
	),
);

$mae_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array_map(
		function ( $w ) {
			$item = array(
				'@type'        => 'VideoObject',
				'name'         => $w['title'],
				'description'  => $w['blurb'] ? $w['blurb'] : $w['title'] . ' — ' . mae_films_credit_line( $w ),
				'thumbnailUrl' => $w['fallback'] ? $w['fallback'] : $w['thumb'],
				'uploadDate'   => $w['date'],
				'genre'        => $w['cat'],
				'creator'      => array( '@id' => home_url( '/#mae' ) ),
			);
			if ( 'youtube' === $w['provider'] ) {
				$item['embedUrl']   = 'https://www.youtube-nocookie.com/embed/' . $w['vid'];
				$item['contentUrl'] = $w['open'];
			} elseif ( 'vimeo' === $w['provider'] ) {
				$item['embedUrl'] = 'https://player.vimeo.com/video/' . strtok( $w['vid'], ':' );
			} else {
				$item['contentUrl'] = $w['vid'];
			}
			return $item;
		},
		array_values( array_filter( $mae_works, fn( $w ) => '' !== $w['thumb'] ) )
	),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mae-gallery' ) ); ?>>
	<?php if ( ! $mae_works ) : ?>
		<p class="lead"><?php esc_html_e( 'No films yet. Add one under Videos in the dashboard.', 'mae-films' ); ?></p>
	<?php else : ?>
		<div class="filters reveal" role="group" aria-label="<?php esc_attr_e( 'Filter work by type', 'mae-films' ); ?>">
			<?php foreach ( $mae_chips as $chip ) : ?>
				<button class="chip" type="button" data-cat="<?php echo esc_attr( $chip[1] ); ?>" aria-pressed="<?php echo '__all' === $chip[1] ? 'true' : 'false'; ?>"><?php echo esc_html( $chip[0] ); ?><span class="chip__n" aria-hidden="true"><?php echo (int) $chip[2]; ?></span></button>
			<?php endforeach; ?>
		</div>
		<p class="sr-only filter-status" role="status" aria-live="polite"></p>

		<div class="grids">
			<ul class="grid grid--feature" role="list" <?php echo $mae_big ? '' : 'hidden'; ?>><?php echo $mae_feature; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mae_films_card_html(). ?></ul>
			<p class="mono grid-divider" <?php echo ( $mae_big && $mae_small && '' !== $mae_divider_label ) ? '' : 'hidden'; ?>><?php echo esc_html( $mae_divider_label ); ?></p>
			<ul class="grid grid--compact" role="list" <?php echo $mae_small ? '' : 'hidden'; ?>><?php echo $mae_compact; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul>
		</div>

		<dialog class="modal on-dark" aria-labelledby="<?php echo esc_attr( $mae_uid ); ?>-title">
			<button class="modal__close mono with-icon" type="button"><?php esc_html_e( 'Close', 'mae-films' ); ?> <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M3.5 3.5l9 9M12.5 3.5l-9 9"/></svg></button>
			<div class="modal__panel">
				<div class="modal__video"></div>
				<div class="modal__meta">
					<div>
						<p class="mono modal__credit"></p>
						<h2 class="modal__title" id="<?php echo esc_attr( $mae_uid ); ?>-title"></h2>
						<p class="modal__blurb"></p>
					</div>
					<a class="text-link mono modal__yt with-icon" href="#" target="_blank" rel="noopener"><span class="modal__yt-label"></span> <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M4.5 11.5l7-7M5.5 4.5h6v6"/></svg></a>
				</div>
				<div class="modal__nav">
					<button class="modal__arrow mono with-icon modal__prev" type="button"><svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M13 8H3M7.5 3.5L3 8l4.5 4.5"/></svg> <?php esc_html_e( 'Previous', 'mae-films' ); ?></button>
					<p class="mono modal__count" aria-live="polite"></p>
					<button class="modal__arrow mono with-icon modal__next" type="button"><?php esc_html_e( 'Next', 'mae-films' ); ?> <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M8.5 3.5L13 8l-4.5 4.5"/></svg></button>
				</div>
			</div>
		</dialog>

		<script type="application/json" class="mae-gallery-data"><?php echo wp_json_encode( $mae_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		<script type="application/ld+json"><?php echo wp_json_encode( $mae_schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
	<?php endif; ?>
</div>
