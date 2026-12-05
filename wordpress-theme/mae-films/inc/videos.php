<?php
/**
 * "Videos" in wp-admin: one entry per film, shown by the Video gallery block.
 *
 * Mae adds a film with Videos > Add New: title, a YouTube or Vimeo link
 * (or an uploaded video file), a category and a short description.
 *
 * The fields are an ACF (free) field group stored in acf-json/. Without ACF the
 * theme shows a built-in box with the same fields, so the site never breaks.
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

const MAE_FILMS_CPT = 'mae_video';
const MAE_FILMS_TAX = 'mae_video_type';

/**
 * Post type, taxonomy and meta.
 */
add_action(
	'init',
	function () {
		register_post_type(
			MAE_FILMS_CPT,
			array(
				'labels'              => array(
					'name'               => __( 'Videos', 'mae-films' ),
					'singular_name'      => __( 'Video', 'mae-films' ),
					'add_new'            => __( 'Add new video', 'mae-films' ),
					'add_new_item'       => __( 'Add new video', 'mae-films' ),
					'edit_item'          => __( 'Edit video', 'mae-films' ),
					'new_item'           => __( 'New video', 'mae-films' ),
					'search_items'       => __( 'Search videos', 'mae-films' ),
					'not_found'          => __( 'No videos yet.', 'mae-films' ),
					'not_found_in_trash' => __( 'No videos in the bin.', 'mae-films' ),
					'all_items'          => __( 'All videos', 'mae-films' ),
					'menu_name'          => __( 'Videos', 'mae-films' ),
					'featured_image'        => __( 'Cover image (optional)', 'mae-films' ),
					'set_featured_image'    => __( 'Set cover image', 'mae-films' ),
					'remove_featured_image' => __( 'Remove cover image', 'mae-films' ),
					'use_featured_image'    => __( 'Use as cover image', 'mae-films' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => true,
				'menu_position'       => 5,
				'menu_icon'           => 'dashicons-video-alt3',
				'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
				'has_archive'         => false,
				'rewrite'             => false,
			)
		);

		register_taxonomy(
			MAE_FILMS_TAX,
			MAE_FILMS_CPT,
			array(
				'labels'            => array(
					'name'          => __( 'Categories', 'mae-films' ),
					'singular_name' => __( 'Category', 'mae-films' ),
					'add_new_item'  => __( 'Add new category', 'mae-films' ),
					'edit_item'     => __( 'Edit category', 'mae-films' ),
					'menu_name'     => __( 'Categories', 'mae-films' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
				'meta_box_cb'       => false, // Chosen from a dropdown in the Video details box instead.
				'rewrite'           => false,
			)
		);

		$meta = array(
			'mae_video_url'  => 'string',
			'mae_video_file' => 'integer',
			'mae_year'       => 'string',
			'mae_roles'      => 'string',
			'mae_client'     => 'string',
			'mae_blurb'      => 'string',
			'mae_featured'   => 'boolean',
			'mae_mature'     => 'boolean',
		);
		foreach ( $meta as $key => $type ) {
			register_post_meta(
				MAE_FILMS_CPT,
				$key,
				array(
					'type'          => $type,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}

		register_term_meta(
			MAE_FILMS_TAX,
			'mae_order',
			array(
				'type'         => 'integer',
				'single'       => true,
				'show_in_rest' => true,
			)
		);
		register_term_meta(
			MAE_FILMS_TAX,
			'mae_large',
			array(
				'type'         => 'boolean',
				'single'       => true,
				'show_in_rest' => true,
			)
		);
	}
);

/**
 * A plain form is easier than the block editor for a list of films.
 */
add_filter(
	'use_block_editor_for_post_type',
	function ( $use, $post_type ) {
		return MAE_FILMS_CPT === $post_type ? false : $use;
	},
	10,
	2
);

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return MAE_FILMS_CPT === $post->post_type ? __( 'Film title', 'mae-films' ) : $text;
	},
	10,
	2
);

/**
 * Works out where a link points: YouTube, Vimeo, or nothing usable.
 *
 * @param string $url Link pasted by the editor.
 * @return array{provider:string,id:string}|null
 */
function mae_films_parse_video_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return null;
	}
	if ( preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return array(
			'provider' => 'youtube',
			'id'       => $m[1],
		);
	}
	if ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $url ) ) {
		return array(
			'provider' => 'youtube',
			'id'       => $url,
		);
	}
	if ( preg_match( '~vimeo\.com/(?:.*?/)?(?:video/)?(\d{6,})(?:/([0-9a-f]{6,}))?~', $url, $m ) ) {
		return array(
			'provider' => 'vimeo',
			'id'       => $m[1] . ( ! empty( $m[2] ) ? ':' . $m[2] : '' ),
		);
	}
	return null;
}

/**
 * Everything the gallery needs about one video, or null when it has no playable source.
 *
 * @param WP_Post $post Video post.
 * @return array|null
 */
function mae_films_video_data( $post ) {
	$link     = (string) get_post_meta( $post->ID, 'mae_video_url', true );
	$file_id  = (int) get_post_meta( $post->ID, 'mae_video_file', true );
	$parsed   = mae_films_parse_video_url( $link );
	$terms    = get_the_terms( $post, MAE_FILMS_TAX );
	$term     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$thumb    = get_the_post_thumbnail_url( $post, 'large' );
	$fallback = '';

	if ( $file_id && wp_get_attachment_url( $file_id ) ) {
		$provider = 'file';
		$vid      = wp_get_attachment_url( $file_id );
		$open     = '';
	} elseif ( $parsed ) {
		$provider = $parsed['provider'];
		$vid      = $parsed['id'];
		$open     = 'youtube' === $provider ? 'https://youtu.be/' . $vid : 'https://vimeo.com/' . str_replace( ':', '/', $vid );
		if ( ! $thumb && 'youtube' === $provider ) {
			$thumb    = 'https://img.youtube.com/vi/' . $vid . '/maxresdefault.jpg';
			$fallback = 'https://img.youtube.com/vi/' . $vid . '/hqdefault.jpg';
		}
		if ( ! $thumb && 'vimeo' === $provider ) {
			$thumb = (string) get_post_meta( $post->ID, '_mae_vimeo_thumb', true );
		}
	} else {
		return null;
	}

	return array(
		'key'      => (int) $post->ID,
		'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
		'cat'      => $term ? html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) : __( 'Films', 'mae-films' ),
		'year'     => (string) get_post_meta( $post->ID, 'mae_year', true ),
		'roles'    => (string) get_post_meta( $post->ID, 'mae_roles', true ),
		'client'   => (string) get_post_meta( $post->ID, 'mae_client', true ),
		'blurb'    => (string) get_post_meta( $post->ID, 'mae_blurb', true ),
		'featured' => (bool) get_post_meta( $post->ID, 'mae_featured', true ),
		'mature'   => (bool) get_post_meta( $post->ID, 'mae_mature', true ),
		'provider' => $provider,
		'vid'      => $vid,
		'open'     => $open,
		'thumb'    => (string) $thumb,
		'fallback' => $fallback,
		'date'     => get_the_date( 'Y-m-d', $post ),
	);
}

/**
 * Categories in their display order, with whether each uses large cards.
 *
 * @return array<int,array{name:string,large:bool}>
 */
function mae_films_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => MAE_FILMS_TAX,
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		function ( $a, $b ) {
			return (int) get_term_meta( $a->term_id, 'mae_order', true ) <=> (int) get_term_meta( $b->term_id, 'mae_order', true );
		}
	);
	return array_map(
		function ( $t ) {
			return array(
				'name'  => html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ),
				'large' => (bool) get_term_meta( $t->term_id, 'mae_large', true ),
			);
		},
		$terms
	);
}

/* ---------------------------------------------------------------
 * ACF: field group lives in the theme's acf-json folder
 * ------------------------------------------------------------- */

/**
 * True when ACF (free or Pro) is active and handles the Video details fields.
 */
function mae_films_uses_acf() {
	return function_exists( 'acf_add_local_field_group' );
}

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = get_template_directory() . '/acf-json';
		return $paths;
	}
);

// Field group edits made in Custom Fields are saved back into the theme.
add_filter(
	'acf/settings/save_json/key=group_mae_video_details',
	function () {
		return get_template_directory() . '/acf-json';
	}
);

/* ---------------------------------------------------------------
 * Edit screen without ACF (fallback)
 * ------------------------------------------------------------- */

add_action(
	'add_meta_boxes_' . MAE_FILMS_CPT,
	function () {
		if ( mae_films_uses_acf() ) {
			return;
		}
		add_meta_box( 'mae-video-details', __( 'Video details', 'mae-films' ), 'mae_films_render_meta_box', MAE_FILMS_CPT, 'normal', 'high' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( mae_films_uses_acf() || ! $screen || MAE_FILMS_CPT !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'mae-films-video-admin', get_theme_file_uri( 'assets/js/video-admin.js' ), array( 'jquery' ), MAE_FILMS_VERSION, true );
		wp_enqueue_style( 'mae-films-video-admin', get_theme_file_uri( 'assets/css/video-admin.css' ), array(), MAE_FILMS_VERSION );
	}
);

/**
 * The "Video details" box.
 *
 * @param WP_Post $post Video post.
 */
function mae_films_render_meta_box( $post ) {
	wp_nonce_field( 'mae_video_save', 'mae_video_nonce' );
	$get      = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$file_id  = (int) $get( 'mae_video_file' );
	$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
	$terms    = get_the_terms( $post, MAE_FILMS_TAX );
	$current  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->term_id : 0;
	$cats     = get_terms(
		array(
			'taxonomy'   => MAE_FILMS_TAX,
			'hide_empty' => false,
		)
	);
	?>
	<div class="mae-fields">
		<p class="mae-field">
			<label for="mae_video_url"><?php esc_html_e( 'YouTube or Vimeo link', 'mae-films' ); ?></label>
			<input type="url" id="mae_video_url" name="mae_video_url" class="widefat" value="<?php echo esc_attr( $get( 'mae_video_url' ) ); ?>" placeholder="https://www.youtube.com/watch?v=…">
			<span class="description"><?php esc_html_e( 'Paste the address of the video page. The thumbnail is taken from YouTube automatically.', 'mae-films' ); ?></span>
		</p>

		<div class="mae-field">
			<span class="mae-label"><?php esc_html_e( 'Or upload a video file', 'mae-films' ); ?></span>
			<input type="hidden" id="mae_video_file" name="mae_video_file" value="<?php echo esc_attr( $file_id ? $file_id : '' ); ?>">
			<span class="mae-file-name" id="mae_video_file_name"><?php echo $file_url ? esc_html( wp_basename( $file_url ) ) : esc_html__( 'No file chosen', 'mae-films' ); ?></span>
			<button type="button" class="button" id="mae_video_file_pick"><?php esc_html_e( 'Choose or upload video', 'mae-films' ); ?></button>
			<button type="button" class="button-link mae-remove" id="mae_video_file_clear" <?php echo $file_id ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'mae-films' ); ?></button>
			<span class="description"><?php esc_html_e( 'Use this instead of a link for an .mp4 file. Keep files small (under about 100 MB) and set a cover image on the right, as uploaded files have no automatic thumbnail.', 'mae-films' ); ?></span>
		</div>

		<p class="mae-field">
			<label for="mae_video_type"><?php esc_html_e( 'Category', 'mae-films' ); ?></label>
			<select id="mae_video_type" name="mae_video_type">
				<?php foreach ( $cats as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $current, $cat->term_id ); ?>><?php echo esc_html( $cat->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>

		<div class="mae-row">
			<p class="mae-field">
				<label for="mae_roles"><?php esc_html_e( 'Your roles', 'mae-films' ); ?></label>
				<input type="text" id="mae_roles" name="mae_roles" class="widefat" value="<?php echo esc_attr( $get( 'mae_roles' ) ); ?>" placeholder="Director · Videographer · Editor">
			</p>
			<p class="mae-field">
				<label for="mae_year"><?php esc_html_e( 'Year (optional)', 'mae-films' ); ?></label>
				<input type="text" id="mae_year" name="mae_year" class="widefat" value="<?php echo esc_attr( $get( 'mae_year' ) ); ?>" placeholder="2025">
			</p>
			<p class="mae-field">
				<label for="mae_client"><?php esc_html_e( 'Made for (optional)', 'mae-films' ); ?></label>
				<input type="text" id="mae_client" name="mae_client" class="widefat" value="<?php echo esc_attr( $get( 'mae_client' ) ); ?>" placeholder="Client or project name">
			</p>
		</div>

		<p class="mae-field">
			<label for="mae_blurb"><?php esc_html_e( 'Short description (optional)', 'mae-films' ); ?></label>
			<textarea id="mae_blurb" name="mae_blurb" class="widefat" rows="3"><?php echo esc_textarea( $get( 'mae_blurb' ) ); ?></textarea>
			<span class="description"><?php esc_html_e( 'One or two sentences. Shown on the large cards and in the player.', 'mae-films' ); ?></span>
		</p>

		<p class="mae-field mae-checks">
			<label><input type="checkbox" name="mae_featured" value="1" <?php checked( (bool) $get( 'mae_featured' ) ); ?>> <?php esc_html_e( 'Show first in its category', 'mae-films' ); ?></label>
			<label><input type="checkbox" name="mae_mature" value="1" <?php checked( (bool) $get( 'mae_mature' ) ); ?>> <?php esc_html_e( 'Add a "Contains mature themes" note', 'mae-films' ); ?></label>
		</p>
		<p class="description"><?php esc_html_e( 'Order: new videos appear first in their category. To move one, change "Order" in the box on the right (lower numbers come first).', 'mae-films' ); ?></p>
	</div>
	<?php
}

add_action(
	'save_post_' . MAE_FILMS_CPT,
	function ( $post_id ) {
		if ( ! isset( $_POST['mae_video_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mae_video_nonce'] ) ), 'mae_video_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$url = isset( $_POST['mae_video_url'] ) ? esc_url_raw( trim( wp_unslash( $_POST['mae_video_url'] ) ) ) : '';
		update_post_meta( $post_id, 'mae_video_url', $url );
		update_post_meta( $post_id, 'mae_video_file', isset( $_POST['mae_video_file'] ) ? absint( $_POST['mae_video_file'] ) : 0 );

		foreach ( array( 'mae_year', 'mae_roles', 'mae_client' ) as $key ) {
			update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		update_post_meta( $post_id, 'mae_blurb', isset( $_POST['mae_blurb'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mae_blurb'] ) ) : '' );
		update_post_meta( $post_id, 'mae_featured', ! empty( $_POST['mae_featured'] ) );
		update_post_meta( $post_id, 'mae_mature', ! empty( $_POST['mae_mature'] ) );

		if ( ! empty( $_POST['mae_video_type'] ) ) {
			wp_set_object_terms( $post_id, array( absint( $_POST['mae_video_type'] ) ), MAE_FILMS_TAX );
		}
	}
);

/**
 * Vimeo has no fixed thumbnail address, so ask its oEmbed endpoint once per save
 * and keep the answer. Runs after either form (ACF or built-in) has saved.
 *
 * @param int $post_id Video post ID.
 */
function mae_films_refresh_vimeo_thumb( $post_id ) {
	if ( MAE_FILMS_CPT !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	$url    = (string) get_post_meta( $post_id, 'mae_video_url', true );
	$parsed = mae_films_parse_video_url( $url );
	delete_post_meta( $post_id, '_mae_vimeo_thumb' );
	if ( ! $parsed || 'vimeo' !== $parsed['provider'] ) {
		return;
	}
	$response = wp_remote_get( 'https://vimeo.com/api/oembed.json?width=1280&url=' . rawurlencode( $url ), array( 'timeout' => 8 ) );
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! empty( $data['thumbnail_url'] ) ) {
			update_post_meta( $post_id, '_mae_vimeo_thumb', esc_url_raw( $data['thumbnail_url'] ) );
		}
	}
}
add_action( 'acf/save_post', 'mae_films_refresh_vimeo_thumb', 20 );
add_action(
	'save_post_' . MAE_FILMS_CPT,
	function ( $post_id ) {
		if ( ! mae_films_uses_acf() ) {
			mae_films_refresh_vimeo_thumb( $post_id );
		}
	},
	20
);

/**
 * Warn on the edit screen when a saved video has nothing to play.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'post' !== $screen->base || MAE_FILMS_CPT !== $screen->post_type ) {
			return;
		}
		global $post;
		if ( ! $post || 'auto-draft' === $post->post_status ) {
			return;
		}
		if ( null === mae_films_video_data( $post ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'This video is hidden on the site until it has a YouTube or Vimeo link, or an uploaded file.', 'mae-films' ) . '</p></div>';
		}
	}
);

/* ---------------------------------------------------------------
 * Video list: thumbnail column, order by "Order"
 * ------------------------------------------------------------- */

add_filter(
	'manage_' . MAE_FILMS_CPT . '_posts_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$new['mae_thumb'] = '';
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['mae_order'] = __( 'Order', 'mae-films' );
			}
		}
		unset( $new['date'] );
		return $new;
	}
);

add_action(
	'manage_' . MAE_FILMS_CPT . '_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'mae_thumb' === $column ) {
			$data = mae_films_video_data( get_post( $post_id ) );
			if ( $data && $data['thumb'] ) {
				printf( '<img src="%s" alt="" style="width:96px;height:54px;object-fit:cover;border-radius:2px;display:block">', esc_url( $data['fallback'] ? $data['fallback'] : $data['thumb'] ) );
			}
		}
		if ( 'mae_order' === $column ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	},
	10,
	2
);

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() && $query->is_main_query() && MAE_FILMS_CPT === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				)
			);
		}
	}
);

/* ---------------------------------------------------------------
 * Category screen: order and card size
 * ------------------------------------------------------------- */

add_action(
	MAE_FILMS_TAX . '_add_form_fields',
	function () {
		?>
		<div class="form-field">
			<label for="mae_order"><?php esc_html_e( 'Position', 'mae-films' ); ?></label>
			<input type="number" name="mae_order" id="mae_order" value="10">
			<p><?php esc_html_e( 'Lower numbers come first in the filter buttons.', 'mae-films' ); ?></p>
		</div>
		<div class="form-field">
			<label><input type="checkbox" name="mae_large" value="1"> <?php esc_html_e( 'Show as large cards with the description', 'mae-films' ); ?></label>
		</div>
		<?php
	}
);

add_action(
	MAE_FILMS_TAX . '_edit_form_fields',
	function ( $term ) {
		?>
		<tr class="form-field">
			<th scope="row"><label for="mae_order"><?php esc_html_e( 'Position', 'mae-films' ); ?></label></th>
			<td><input type="number" name="mae_order" id="mae_order" value="<?php echo esc_attr( (int) get_term_meta( $term->term_id, 'mae_order', true ) ); ?>">
			<p class="description"><?php esc_html_e( 'Lower numbers come first in the filter buttons.', 'mae-films' ); ?></p></td>
		</tr>
		<tr class="form-field">
			<th scope="row"><?php esc_html_e( 'Card size', 'mae-films' ); ?></th>
			<td><label><input type="checkbox" name="mae_large" value="1" <?php checked( (bool) get_term_meta( $term->term_id, 'mae_large', true ) ); ?>> <?php esc_html_e( 'Show as large cards with the description', 'mae-films' ); ?></label></td>
		</tr>
		<?php
	}
);

$mae_films_save_term = function ( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) || ! isset( $_POST['mae_order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- core verifies the term form nonce.
		return;
	}
	update_term_meta( $term_id, 'mae_order', (int) $_POST['mae_order'] ); // phpcs:ignore WordPress.Security.NonceVerification
	update_term_meta( $term_id, 'mae_large', ! empty( $_POST['mae_large'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
};
add_action( 'created_' . MAE_FILMS_TAX, $mae_films_save_term );
add_action( 'edited_' . MAE_FILMS_TAX, $mae_films_save_term );

/* ---------------------------------------------------------------
 * First activation: categories, the films from the static site and the Home page
 * ------------------------------------------------------------- */

add_action(
	'after_switch_theme',
	function () {
		if ( get_option( 'mae_films_seeded' ) ) {
			return;
		}
		// Taxonomy and post type are registered on init, which has already run.
		$cats = array(
			'Documentaries'  => array( 1, true ),
			'Shorts'         => array( 2, true ),
			'Trailers'       => array( 3, false ),
			'Online content' => array( 4, false ),
		);
		$ids  = array();
		foreach ( $cats as $name => $conf ) {
			$existing = term_exists( $name, MAE_FILMS_TAX );
			$term     = $existing ? $existing : wp_insert_term( $name, MAE_FILMS_TAX );
			if ( is_wp_error( $term ) ) {
				continue;
			}
			$ids[ $name ] = (int) $term['term_id'];
			update_term_meta( $ids[ $name ], 'mae_order', $conf[0] );
			update_term_meta( $ids[ $name ], 'mae_large', $conf[1] );
		}

		$existing_videos = get_posts(
			array(
				'post_type'      => MAE_FILMS_CPT,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! $existing_videos ) {
			$order = 1;
			foreach ( require get_template_directory() . '/inc/seed-videos.php' as $v ) {
				$post_id = wp_insert_post(
					array(
						'post_type'   => MAE_FILMS_CPT,
						'post_status' => 'publish',
						'post_title'  => $v['title'],
						'menu_order'  => $order++,
					)
				);
				if ( ! $post_id || is_wp_error( $post_id ) ) {
					continue;
				}
				update_post_meta( $post_id, 'mae_video_url', 'https://www.youtube.com/watch?v=' . $v['id'] );
				update_post_meta( $post_id, 'mae_roles', $v['roles'] );
				update_post_meta( $post_id, 'mae_year', $v['year'] ?? '' );
				update_post_meta( $post_id, 'mae_client', $v['client'] ?? '' );
				update_post_meta( $post_id, 'mae_blurb', $v['blurb'] ?? '' );
				update_post_meta( $post_id, 'mae_featured', ! empty( $v['featured'] ) );
				update_post_meta( $post_id, 'mae_mature', ! empty( $v['mature'] ) );
				if ( isset( $ids[ $v['cat'] ] ) ) {
					wp_set_object_terms( $post_id, array( $ids[ $v['cat'] ] ), MAE_FILMS_TAX );
				}
				mae_films_link_acf_keys( $post_id );
			}
		}
		// The one-page layout lives in a normal page, so Mae edits it from Pages > Home.
		if ( 'page' !== get_option( 'show_on_front' ) || ! get_post( (int) get_option( 'page_on_front' ) ) ) {
			ob_start();
			include get_theme_file_path( 'patterns/front-page.php' );
			kses_remove_filters(); // Theme-authored markup; this may run on a visitor's request.
			$home_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => __( 'Home', 'mae-films' ),
					'post_content' => trim( ob_get_clean() ),
				)
			);
			kses_init();
			if ( $home_id && ! is_wp_error( $home_id ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $home_id );
			}
		}

		update_option( 'mae_films_seeded', 1, false );
	}
);

/* ---------------------------------------------------------------
 * ACF field references for videos saved without ACF
 * ------------------------------------------------------------- */

/**
 * Adds ACF's hidden "_name => field_key" references, so values saved before ACF
 * (or by the first-run import) are recognised as ACF fields.
 *
 * @param int $post_id Video post ID.
 */
function mae_films_link_acf_keys( $post_id ) {
	$names = array( 'mae_video_url', 'mae_video_file', 'mae_video_type', 'mae_roles', 'mae_year', 'mae_client', 'mae_blurb', 'mae_featured', 'mae_mature' );
	foreach ( $names as $name ) {
		update_post_meta( $post_id, '_' . $name, 'field_' . $name );
	}
	$terms = wp_get_object_terms( $post_id, MAE_FILMS_TAX, array( 'fields' => 'ids' ) );
	if ( ! is_wp_error( $terms ) && $terms ) {
		update_post_meta( $post_id, 'mae_video_type', (int) $terms[0] );
	}
	foreach ( array( 'mae_featured', 'mae_mature' ) as $flag ) {
		update_post_meta( $post_id, $flag, get_post_meta( $post_id, $flag, true ) ? 1 : 0 );
	}
}

/**
 * Once ACF is active, link every existing video to the field group (runs once).
 */
add_action(
	'admin_init',
	function () {
		if ( ! mae_films_uses_acf() || get_option( 'mae_films_acf_linked' ) ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_type'      => MAE_FILMS_CPT,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		foreach ( $ids as $id ) {
			mae_films_link_acf_keys( $id );
		}
		update_option( 'mae_films_acf_linked', 1, false );
	}
);
