<?php
/**
 * Rendu HTML des étiquettes. Dépend de WordPress et des gabarits du shortcode.
 */

require_once __DIR__ . '/etiquette.php';

/**
 * Valeur directe, ou meta du contenu en cours si une clé est fournie.
 *
 * @param mixed  $direct   Valeur saisie.
 * @param string $meta_key Clé de champ personnalisé.
 * @return mixed
 */
function wpdpeges_read_value( $direct, $meta_key ) {
	$meta_key = is_string( $meta_key ) ? trim( $meta_key ) : '';
	if ( '' === $meta_key || ! preg_match( '/^[A-Za-z0-9_\-]+$/', $meta_key ) ) {
		return $direct;
	}
	if ( ! function_exists( 'get_the_ID' ) || ! function_exists( 'get_post_meta' ) ) {
		return $direct;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	return get_post_meta( $post_id, $meta_key, true );
}

/**
 * @param mixed $value Valeur brute ou meta.
 * @return bool
 */
function wpdpeges_is_truthy( $value ) {
	if ( is_bool( $value ) ) {
		return $value;
	}
	if ( is_int( $value ) || is_float( $value ) ) {
		return 0 != $value;
	}
	$value = strtolower( trim( (string) $value ) );
	return in_array( $value, array( '1', 'true', 'yes', 'on', 'oui' ), true );
}

/**
 * true / false explicites, ou une meta qui retourne un booléen.
 *
 * @param mixed $value Attribut not_subject.
 * @return bool
 */
function wpdpeges_resolve_not_subject( $value ) {
	if ( true === $value || false === $value || is_int( $value ) || is_float( $value ) ) {
		return wpdpeges_is_truthy( $value );
	}
	$value = trim( (string) $value );
	if ( '' === $value || 'false' === strtolower( $value ) || '0' === $value ) {
		return false;
	}
	if ( 'true' === strtolower( $value ) || '1' === $value ) {
		return true;
	}
	return wpdpeges_is_truthy( wpdpeges_read_value( '', $value ) );
}

/**
 * @param mixed $value Montant saisi.
 * @return string
 */
function wpdpeges_sanitize_money( $value ) {
	if ( null === $value || false === $value ) {
		return '';
	}
	$value = str_replace( array( ' ', "\xc2\xa0" ), '', trim( (string) $value ) );
	if ( ! preg_match( '/^\d+([.,]\d+)?$/', $value ) ) {
		return '';
	}
	return $value;
}

/**
 * @param mixed $value Année des prix.
 * @return string
 */
function wpdpeges_sanitize_year( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^(19|20)\d{2}$/', $value ) ) {
		return $value;
	}
	return '';
}

/**
 * Accepte AAAA-MM-JJ et JJ/MM/AAAA. Une date illisible ne bascule pas vers l'ancien barème.
 *
 * @param mixed $date Date brute.
 * @return string Date normalisée, ou chaîne vide.
 */
function wpdpeges_normalize_date( $date ) {
	$date = trim( (string) $date );
	if ( '' === $date ) {
		return '';
	}
	if ( function_exists( 'apply_filters' ) ) {
		$date = trim( (string) apply_filters( 'wpdpeges_date_diagnostic', $date ) );
	}
	if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches ) ) {
		if ( checkdate( (int) $matches[2], (int) $matches[3], (int) $matches[1] ) ) {
			return $date;
		}
		return '';
	}
	if ( preg_match( '/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})$/', $date, $matches ) ) {
		$day   = (int) $matches[1];
		$month = (int) $matches[2];
		$year  = (int) $matches[3];
		if ( checkdate( $month, $day, $year ) ) {
			return sprintf( '%04d-%02d-%02d', $year, $month, $day );
		}
	}
	return '';
}

/**
 * L'ancien barème ne s'applique que si la date est valable et antérieure au 1er juillet 2021.
 *
 * @param mixed $date Date brute.
 * @return bool
 */
function wpdpeges_is_legacy_diagnostic( $date ) {
	$normalized = wpdpeges_normalize_date( $date );
	if ( '' === $normalized ) {
		return false;
	}
	$timestamp = strtotime( $normalized . ' 00:00:00 UTC' );
	$cutoff    = strtotime( '2021-07-01 00:00:00 UTC' );
	if ( ! $timestamp || ! $cutoff ) {
		return false;
	}
	$legacy = $cutoff > $timestamp;
	if ( function_exists( 'apply_filters' ) ) {
		$legacy = (bool) apply_filters( 'wpdpeges_ancien_dpeges', $legacy, $cutoff, $timestamp );
	}
	return $legacy;
}

/**
 * Mention obligatoire des annonces. Les montants viennent du DPE, ils ne sont pas recalculés.
 *
 * @param mixed $min  Borne basse.
 * @param mixed $max  Borne haute.
 * @param mixed $year Année des prix.
 * @return string
 */
function wpdpeges_energy_cost_markup( $min, $max, $year ) {
	$min  = wpdpeges_sanitize_money( $min );
	$max  = wpdpeges_sanitize_money( $max );
	$year = wpdpeges_sanitize_year( $year );
	if ( '' === $min || '' === $max || '' === $year ) {
		return '';
	}
	$left  = (float) str_replace( ',', '.', $min );
	$right = (float) str_replace( ',', '.', $max );
	if ( $left > $right ) {
		$swap = $min;
		$min  = $max;
		$max  = $swap;
	}
	$sentence = sprintf(
		'Montant estimé des dépenses annuelles d\'énergie pour un usage standard : entre %s € et %s € par an. Prix moyens des énergies indexés au 1er janvier %s (abonnements compris).',
		esc_html( $min ),
		esc_html( $max ),
		esc_html( $year )
	);
	$min_display = esc_html( wpdpeges_format_money_display( $min ) );
	$max_display = esc_html( wpdpeges_format_money_display( $max ) );
	return '<aside class="dpeges-energy-cost">'
		. '<p class="dpeges-energy-cost-label">Estimation des coûts annuels d\'énergie du logement</p>'
		. '<div class="dpeges-energy-cost-range">'
		. '<span class="dpeges-energy-cost-lead" aria-hidden="true"></span>'
		. '<span class="dpeges-energy-cost-span">'
		. '<span class="dpeges-energy-cost-value" aria-hidden="true">entre <strong class="dpeges-energy-cost-amount">' . $min_display . ' €</strong> et <strong class="dpeges-energy-cost-amount">' . $max_display . ' €</strong> par an</span>'
		. '<span class="dpeges-energy-cost-bar" aria-hidden="true"></span>'
		. '</span>'
		. '<span class="dpeges-energy-cost-lead" aria-hidden="true"></span>'
		. '</div>'
		. '<p class="dpeges-energy-cost-note">' . $sentence . '</p>'
		. '</aside>';
}

/**
 * Résumé hors écran : la lettre et la valeur sont dans un diagramme masqué aux lecteurs d'écran.
 *
 * @param string $letter Lettre A à G.
 * @param string $value  Valeur affichée.
 * @param string $unit   Unité déjà traduite.
 * @return string
 */
function wpdpeges_sr_measure( $letter, $value, $unit ) {
	if ( '' === $letter ) {
		return '';
	}
	return '<p class="dpeges-sr">' . esc_html(
		sprintf(
			/* translators: 1: class letter, 2: measured value, 3: unit */
			__( 'Class %1$s, %2$s %3$s', 'wpdpeges' ),
			$letter,
			$value,
			$unit
		)
	) . '</p>';
}

/**
 * Mention Géorisques des annonces immobilières. Désactivée tant qu'elle n'est pas demandée.
 *
 * @param bool $enabled Afficher la mention.
 * @return string
 */
function wpdpeges_georisques_markup( $enabled ) {
	if ( empty( $enabled ) ) {
		return '';
	}
	$url = 'https://www.georisques.gouv.fr';
	return '<p class="dpeges-georisques">Les informations sur les risques auxquels ce bien est exposé sont disponibles sur le site Géorisques : <a href="' . esc_url( $url ) . '">' . esc_html( $url ) . '</a></p>';
}

/**
 * Affiche un montant avec un séparateur de milliers.
 *
 * @param string $value Montant déjà validé.
 * @return string
 */
function wpdpeges_format_money_display( $value ) {
	$normalized = str_replace( ',', '.', $value );
	if ( ! is_numeric( $normalized ) ) {
		return $value;
	}
	$number = (float) $normalized;
	if ( (float) (int) $number === $number ) {
		return number_format( $number, 0, ',', "\xc2\xa0" );
	}
	return number_format( $number, 2, ',', "\xc2\xa0" );
}

/**
 * @param string $file Nom du gabarit dans shortcode/.
 * @param string $slug Identifiant transmis au filtre.
 * @return string
 */
function wpdpeges_locate_template( $file, $slug ) {
	$path = plugin_dir_path( WPDPEGES_PLUGIN_FILE ) . 'shortcode/' . $file;
	if ( function_exists( 'apply_filters' ) ) {
		$path = apply_filters( 'wpdpeges_shortcode_template', $path, $slug );
	}
	return $path;
}

/**
 * @param array $args Arguments de rendu.
 * @return string
 */
function wpdpeges_render_current( $args ) {
	$etiquette    = wpdpeges_etiquette( $args['dpe'], $args['ges'], $args['surface'], $args['altitude'], $args['zone'] );
	$dpe_value    = $etiquette['dpe_display'];
	$ges_value    = $etiquette['ges_display'];
	$lettre_dpe   = $etiquette['lettre_dpe'];
	$lettre_ges   = $etiquette['lettre_ges'];
	$notSubject   = ! empty( $args['not_subject'] );
	$display_inline = ! empty( $args['inline'] );
	$display_dpe  = ! isset( $args['display_dpe'] ) || ! empty( $args['display_dpe'] );
	$display_ges  = ! isset( $args['display_ges'] ) || ! empty( $args['display_ges'] );

	ob_start();
	include wpdpeges_locate_template( 'newdpeges-template.php', 'newdpeges' );
	return ob_get_clean()
		. wpdpeges_energy_cost_markup( $args['cout_min'], $args['cout_max'], $args['annee_reference'] )
		. wpdpeges_georisques_markup( ! empty( $args['georisques'] ?? null ) );
}

/**
 * @param array $args Arguments de rendu.
 * @return string
 */
function wpdpeges_render_legacy( $args ) {
	$dpe_parsed   = wpdpeges_parse_measure( $args['dpe'] );
	$ges_parsed   = wpdpeges_parse_measure( $args['ges'] );
	$valueDPE     = $dpe_parsed['display'];
	$valueGES     = $ges_parsed['display'];
	$notSubject   = ! empty( $args['not_subject'] );
	$displayInline = ! empty( $args['inline'] );
	$displayDPE   = ! isset( $args['display_dpe'] ) || ! empty( $args['display_dpe'] );
	$displayGES   = ! isset( $args['display_ges'] ) || ! empty( $args['display_ges'] );
	$shortcode    = ! empty( $args['shortcode'] );

	ob_start();
	include wpdpeges_locate_template( 'dpeges-template.php', 'dpeges' );
	return ob_get_clean()
		. wpdpeges_energy_cost_markup( $args['cout_min'], $args['cout_max'], $args['annee_reference'] )
		. wpdpeges_georisques_markup( ! empty( $args['georisques'] ?? null ) );
}

/**
 * @param array $args Arguments normalisés.
 * @return string
 */
function wpdpeges_render_diagnostic( $args ) {
	$defaults = array(
		'dpe'              => '',
		'ges'              => '',
		'inline'           => true,
		'not_subject'      => false,
		'date'             => '',
		'surface'          => null,
		'altitude'         => null,
		'zone'             => '',
		'cout_min'         => '',
		'cout_max'         => '',
		'annee_reference'  => '',
		'georisques'       => false,
		'display_dpe'      => true,
		'display_ges'      => true,
		'force_legacy'     => false,
		'shortcode'        => true,
	);
	$args = array_merge( $defaults, $args );

	if ( ! empty( $args['force_legacy'] ) || wpdpeges_is_legacy_diagnostic( $args['date'] ) ) {
		return wpdpeges_render_legacy( $args );
	}
	return wpdpeges_render_current( $args );
}

/**
 * Rendu du bloc Gutenberg. Le HTML enregistré n'est plus utilisé.
 *
 * @param array $attributes Attributs du bloc.
 * @return string
 */
function wpdpeges_render_block( $attributes ) {
	if ( function_exists( 'wpdpeges_enqueue_style' ) ) {
		wpdpeges_enqueue_style();
	}
	$attributes = is_array( $attributes ) ? $attributes : array();
	$display_dpe = ! isset( $attributes['display_dpe'] ) || ! empty( $attributes['display_dpe'] );
	$display_ges = ! isset( $attributes['display_ges'] ) || ! empty( $attributes['display_ges'] );

	if ( ! $display_dpe && ! $display_ges ) {
		$inner = '<p class="WP-DPE-GES-message">' . esc_html__( 'You must display at least 1 value', 'wpdpeges' ) . '</p>';
	} else {
		$use_new = ! empty( $attributes['new_dpe'] );
		$inner   = wpdpeges_render_diagnostic(
			array(
				'dpe'             => isset( $attributes['dpe_value'] ) ? $attributes['dpe_value'] : '',
				'ges'             => isset( $attributes['ges_value'] ) ? $attributes['ges_value'] : '',
				'inline'          => ! isset( $attributes['display_inline'] ) || ! empty( $attributes['display_inline'] ),
				'not_subject'     => ! empty( $attributes['not_subject'] ),
				'date'            => isset( $attributes['date_diagnostic'] ) ? $attributes['date_diagnostic'] : '',
				'surface'         => isset( $attributes['surface'] ) ? $attributes['surface'] : null,
				'altitude'        => isset( $attributes['altitude'] ) ? $attributes['altitude'] : null,
				'zone'            => isset( $attributes['zone_climatique'] ) ? $attributes['zone_climatique'] : '',
				'cout_min'        => isset( $attributes['cout_min'] ) ? $attributes['cout_min'] : '',
				'cout_max'        => isset( $attributes['cout_max'] ) ? $attributes['cout_max'] : '',
				'annee_reference' => isset( $attributes['annee_reference'] ) ? $attributes['annee_reference'] : '',
				'georisques'      => ! empty( $attributes['georisques'] ),
				'display_dpe'     => $display_dpe,
				'display_ges'     => $display_ges,
				'force_legacy'    => ! $use_new,
				'shortcode'       => false,
			)
		);
	}

	$wrapper = function_exists( 'get_block_wrapper_attributes' ) ? get_block_wrapper_attributes() : 'class="wp-block-cgb-wp-dpe-ges"';
	return '<div ' . $wrapper . '>' . $inner . '</div>';
}
