<?php
/**
 * Classement des étiquettes énergie et climat.
 *
 * Aucune dépendance WordPress : ce fichier peut être chargé par le script de test.
 * Seuils : arrêté du 25 mars 2024 (JORFTEXT000049446315).
 * Le coefficient électrique 1,9 du 1er janvier 2026 ne modifie pas ces seuils.
 * La consommation saisie doit déjà être l'énergie primaire du DPE ou de l'attestation ADEME.
 */

/**
 * Interprète une saisie DPE ou GES.
 *
 * @param mixed $value Lettre, nombre, ou chaîne avec virgule.
 * @return array{kind:string,value:mixed,display:string}
 */
function wpdpeges_parse_measure( $value ) {
	if ( is_string( $value ) ) {
		$value = str_replace( ' ', '', trim( $value ) );
		$value = str_replace( ',', '.', $value );
	}

	if ( null === $value || false === $value || '' === $value ) {
		return array(
			'kind'    => 'empty',
			'value'   => '',
			'display' => '',
		);
	}

	if ( is_string( $value ) && preg_match( '/^[A-Ga-g]$/', $value ) ) {
		$letter = strtoupper( $value );
		return array(
			'kind'    => 'letter',
			'value'   => $letter,
			'display' => $letter,
		);
	}

	if ( is_numeric( $value ) ) {
		$number = (float) $value;
		return array(
			'kind'    => 'number',
			'value'   => (int) floor( $number ),
			'display' => wpdpeges_format_number( $number ),
		);
	}

	return array(
		'kind'    => 'empty',
		'value'   => '',
		'display' => '',
	);
}

/**
 * Affiche un nombre sans zéros inutiles.
 *
 * @param float $number Nombre déjà converti.
 * @return string
 */
function wpdpeges_format_number( $number ) {
	if ( (float) (int) $number === (float) $number ) {
		return (string) (int) $number;
	}
	return rtrim( rtrim( sprintf( '%.4F', $number ), '0' ), '.' );
}

/**
 * La zone relève-t-elle du correctif d'altitude (H1b, H1c, H2d) ?
 *
 * @param string $zone Zone climatique saisie.
 * @return bool
 */
function wpdpeges_zone_is_altitude_exception( $zone ) {
	$zone  = strtoupper( trim( (string) $zone ) );
	$zones = array( 'H1B', 'H1C', 'H2D' );
	$match = in_array( $zone, $zones, true );
	if ( function_exists( 'apply_filters' ) ) {
		$match = (bool) apply_filters( 'wpdpeges_en_zones_climatiques', $match, $zone, $zones );
	}
	return $match;
}

/**
 * Tables de seuils pour une surface inférieure ou égale à 40 m².
 * Chaque ligne : CEP_a, EGES_a, CEP_b, EGES_b, CEP_c, EGES_c, CEP_d, EGES_d, CEP_e, EGES_e, CEP_f, EGES_f.
 *
 * @return array
 */
function wpdpeges_threshold_tables() {
	$below_800 = array(
		8  => array( 146, 11, 186, 16, 386, 44, 505, 68, 622, 90, 739, 122 ),
		9  => array( 134, 11, 174, 16, 355, 42, 464, 65, 574, 87, 685, 118 ),
		10 => array( 124, 10, 164, 15, 329, 40, 428, 62, 533, 84, 640, 115 ),
		11 => array( 117, 10, 157, 15, 311, 39, 403, 61, 503, 82, 607, 113 ),
		12 => array( 112, 9, 152, 14, 296, 38, 381, 59, 478, 81, 578, 111 ),
		13 => array( 108, 9, 148, 14, 283, 37, 363, 58, 456, 79, 554, 110 ),
		14 => array( 104, 9, 144, 14, 273, 37, 348, 58, 437, 78, 532, 108 ),
		15 => array( 100, 8, 140, 13, 263, 36, 333, 56, 421, 76, 514, 107 ),
		16 => array( 97, 8, 137, 13, 255, 35, 325, 55, 412, 76, 504, 106 ),
		17 => array( 95, 8, 135, 13, 248, 35, 318, 55, 404, 75, 496, 105 ),
		18 => array( 92, 8, 132, 13, 241, 34, 311, 54, 397, 75, 489, 105 ),
		19 => array( 90, 8, 130, 13, 235, 34, 305, 54, 390, 74, 482, 105 ),
		20 => array( 88, 8, 128, 13, 230, 34, 300, 54, 385, 74, 476, 104 ),
		21 => array( 87, 8, 127, 13, 225, 33, 295, 53, 380, 74, 471, 104 ),
		22 => array( 85, 7, 125, 12, 221, 33, 291, 53, 375, 73, 466, 103 ),
		23 => array( 84, 7, 124, 12, 217, 33, 287, 53, 371, 73, 462, 103 ),
		24 => array( 82, 7, 122, 12, 214, 33, 284, 53, 367, 73, 458, 103 ),
		25 => array( 81, 7, 121, 12, 210, 32, 280, 52, 363, 73, 454, 103 ),
		26 => array( 80, 7, 120, 12, 207, 32, 277, 52, 360, 72, 451, 103 ),
		27 => array( 79, 7, 119, 12, 204, 32, 274, 52, 357, 72, 447, 102 ),
		28 => array( 78, 7, 118, 12, 202, 32, 272, 52, 354, 72, 444, 102 ),
		29 => array( 77, 7, 117, 12, 199, 32, 269, 52, 351, 72, 442, 102 ),
		30 => array( 76, 7, 116, 12, 197, 32, 267, 52, 349, 72, 439, 102 ),
		31 => array( 76, 7, 116, 12, 195, 31, 265, 51, 346, 72, 437, 102 ),
		32 => array( 75, 7, 115, 12, 193, 31, 263, 51, 344, 71, 434, 101 ),
		33 => array( 74, 7, 114, 12, 191, 31, 261, 51, 342, 71, 432, 101 ),
		34 => array( 74, 7, 114, 12, 189, 31, 259, 51, 340, 71, 430, 101 ),
		35 => array( 73, 7, 113, 12, 188, 31, 258, 51, 338, 71, 428, 101 ),
		36 => array( 72, 7, 112, 12, 186, 31, 256, 51, 337, 71, 427, 101 ),
		37 => array( 72, 7, 112, 12, 185, 31, 255, 51, 335, 71, 425, 101 ),
		38 => array( 71, 7, 111, 12, 183, 31, 253, 51, 333, 71, 423, 101 ),
		39 => array( 71, 7, 111, 12, 182, 31, 252, 51, 332, 71, 422, 101 ),
		40 => array( 70, 6, 110, 11, 180, 30, 250, 50, 330, 70, 420, 100 ),
	);

	$above_800 = array(
		8  => array( 146, 11, 186, 16, 386, 44, 505, 68, 682, 100, 819, 132 ),
		9  => array( 134, 11, 174, 16, 355, 42, 464, 65, 634, 97, 765, 128 ),
		10 => array( 124, 10, 164, 15, 329, 40, 428, 62, 593, 94, 720, 125 ),
		11 => array( 117, 10, 157, 15, 311, 39, 403, 61, 563, 92, 687, 123 ),
		12 => array( 112, 9, 152, 14, 296, 38, 381, 59, 538, 91, 658, 121 ),
		13 => array( 108, 9, 148, 14, 283, 37, 363, 58, 516, 89, 634, 120 ),
		14 => array( 104, 9, 144, 14, 273, 37, 348, 58, 497, 88, 612, 118 ),
		15 => array( 100, 8, 140, 13, 263, 36, 333, 56, 481, 86, 594, 117 ),
		16 => array( 97, 8, 137, 13, 255, 35, 325, 55, 472, 86, 584, 116 ),
		17 => array( 95, 8, 135, 13, 248, 35, 318, 55, 464, 85, 576, 115 ),
		18 => array( 92, 8, 132, 13, 241, 34, 311, 54, 457, 85, 569, 115 ),
		19 => array( 90, 8, 130, 13, 235, 34, 305, 54, 450, 84, 562, 115 ),
		20 => array( 88, 8, 128, 13, 230, 34, 300, 54, 445, 84, 556, 114 ),
		21 => array( 87, 8, 127, 13, 225, 33, 295, 53, 440, 84, 551, 114 ),
		22 => array( 85, 7, 125, 12, 221, 33, 291, 53, 435, 83, 546, 113 ),
		23 => array( 84, 7, 124, 12, 217, 33, 287, 53, 431, 83, 542, 113 ),
		24 => array( 82, 7, 122, 12, 214, 33, 284, 53, 427, 83, 538, 113 ),
		25 => array( 81, 7, 121, 12, 210, 32, 280, 52, 423, 83, 534, 113 ),
		26 => array( 80, 7, 120, 12, 207, 32, 277, 52, 420, 82, 531, 113 ),
		27 => array( 79, 7, 119, 12, 204, 32, 274, 52, 417, 82, 527, 112 ),
		28 => array( 78, 7, 118, 12, 202, 32, 272, 52, 414, 82, 524, 112 ),
		29 => array( 77, 7, 117, 12, 199, 32, 269, 52, 411, 82, 522, 112 ),
		30 => array( 76, 7, 116, 12, 197, 32, 267, 52, 409, 82, 519, 112 ),
		31 => array( 76, 7, 116, 12, 195, 31, 265, 51, 406, 82, 517, 112 ),
		32 => array( 75, 7, 115, 12, 193, 31, 263, 51, 404, 81, 514, 111 ),
		33 => array( 74, 7, 114, 12, 191, 31, 261, 51, 402, 81, 512, 111 ),
		34 => array( 74, 7, 114, 12, 189, 31, 259, 51, 400, 81, 510, 111 ),
		35 => array( 73, 7, 113, 12, 188, 31, 258, 51, 398, 81, 508, 111 ),
		36 => array( 72, 7, 112, 12, 186, 31, 256, 51, 397, 81, 507, 111 ),
		37 => array( 72, 7, 112, 12, 185, 31, 255, 51, 395, 81, 505, 111 ),
		38 => array( 71, 7, 111, 12, 183, 31, 253, 51, 393, 81, 503, 111 ),
		39 => array( 71, 7, 111, 12, 182, 31, 252, 51, 392, 81, 502, 111 ),
		40 => array( 70, 6, 110, 11, 180, 30, 250, 50, 390, 80, 500, 110 ),
	);

	return array( $below_800, $above_800 );
}

/**
 * Normalise une surface ou une altitude. Retourne null si la valeur est absente.
 *
 * @param mixed $value Valeur brute.
 * @return float|null
 */
function wpdpeges_parse_context_number( $value ) {
	if ( null === $value || false === $value || '' === $value ) {
		return null;
	}
	if ( is_string( $value ) ) {
		$value = str_replace( ' ', '', trim( $value ) );
		$value = str_replace( ',', '.', $value );
	}
	if ( ! is_numeric( $value ) ) {
		return null;
	}
	return (float) $value;
}

/**
 * Seuils applicables à un bien.
 *
 * @param mixed  $surface          Surface de référence en m². Au-delà de 40, ou si absente : barème standard.
 * @param mixed  $altitude         Altitude en mètres.
 * @param string $zone_climatique  Zone 3CL.
 * @return float[]
 */
function wpdpeges_seuils( $surface = null, $altitude = null, $zone_climatique = '' ) {
	$surface  = wpdpeges_parse_context_number( $surface );
	$altitude = wpdpeges_parse_context_number( $altitude );
	if ( null === $surface ) {
		$surface = 40;
	}
	if ( null === $altitude ) {
		$altitude = 100;
	}

	$high_altitude = ( $altitude >= 800 && wpdpeges_zone_is_altitude_exception( $zone_climatique ) );

	if ( $surface > 40 ) {
		if ( $high_altitude ) {
			return array( 70, 6, 110, 11, 180, 30, 250, 50, 390, 80, 500, 110 );
		}
		return array( 70, 6, 110, 11, 180, 30, 250, 50, 330, 70, 420, 100 );
	}

	list( $below_800, $above_800 ) = wpdpeges_threshold_tables();
	return wpdpeges_interpolate_row( $high_altitude ? $above_800 : $below_800, $surface );
}

/**
 * Interpolation linéaire entre deux surfaces entières. En dessous de 8 m², la ligne 8 s'applique.
 *
 * @param array $table   Table indexée par la surface entière.
 * @param float $surface Surface de référence.
 * @return float[]
 */
function wpdpeges_interpolate_row( $table, $surface ) {
	if ( $surface <= 8 ) {
		return $table[8];
	}

	$floor = (int) floor( $surface );
	$ceil  = (int) ceil( $surface );
	if ( $floor < 8 ) {
		$floor = 8;
	}
	if ( $ceil > 40 ) {
		$ceil = 40;
	}
	if ( $floor >= 40 || ! isset( $table[ $floor ] ) ) {
		return $table[40];
	}
	if ( $floor === $ceil || ! isset( $table[ $ceil ] ) ) {
		return $table[ $floor ];
	}

	$fraction = $surface - $floor;
	$row      = array();
	for ( $index = 0; $index < 12; $index++ ) {
		$low    = $table[ $floor ][ $index ];
		$high   = $table[ $ceil ][ $index ];
		$row[]  = $low + ( $high - $low ) * $fraction;
	}
	return $row;
}

/**
 * Classe A à G pour une valeur déjà arrondie à l'entier inférieur.
 * Les bornes sont les plafonds exclus : A si valeur < borne A, G si valeur >= borne F.
 *
 * @param int     $value  Valeur arrondie.
 * @param float[] $bounds Six plafonds, de A à F.
 * @return string
 */
function wpdpeges_class_from_bounds( $value, $bounds ) {
	$letters = array( 'A', 'B', 'C', 'D', 'E', 'F' );
	foreach ( $letters as $index => $letter ) {
		if ( $value < $bounds[ $index ] ) {
			return $letter;
		}
	}
	return 'G';
}

/**
 * Retient la moins bonne des deux lettres. Une lettre absente ne dégrade pas l'autre.
 *
 * @param string $left  Lettre ou chaîne vide.
 * @param string $right Lettre ou chaîne vide.
 * @return string
 */
function wpdpeges_worse_letter( $left, $right ) {
	$rank       = array( 'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'F' => 6, 'G' => 7 );
	$left_rank  = isset( $rank[ $left ] ) ? $rank[ $left ] : 0;
	$right_rank = isset( $rank[ $right ] ) ? $rank[ $right ] : 0;
	if ( 0 === $left_rank ) {
		return $right_rank ? $right : '';
	}
	if ( 0 === $right_rank ) {
		return $left;
	}
	return $left_rank >= $right_rank ? $left : $right;
}

/**
 * Lettres de l'étiquette énergie (la pire des deux) et de l'étiquette climat.
 *
 * @param mixed  $dpe              CEP ou lettre.
 * @param mixed  $ges              EGES ou lettre.
 * @param mixed  $surface          Surface de référence.
 * @param mixed  $altitude         Altitude.
 * @param string $zone_climatique  Zone climatique.
 * @return array{lettre_dpe:string,lettre_ges:string,dpe_display:string,ges_display:string}
 */
function wpdpeges_etiquette( $dpe, $ges, $surface = null, $altitude = null, $zone_climatique = '' ) {
	$dpe_parsed = wpdpeges_parse_measure( $dpe );
	$ges_parsed = wpdpeges_parse_measure( $ges );
	$energy     = '';
	$climate    = '';
	$seuils     = array();

	if ( 'number' === $dpe_parsed['kind'] || 'number' === $ges_parsed['kind'] ) {
		$seuils = wpdpeges_seuils( $surface, $altitude, $zone_climatique );
	}

	if ( 'number' === $dpe_parsed['kind'] ) {
		$energy = wpdpeges_class_from_bounds(
			$dpe_parsed['value'],
			array( $seuils[0], $seuils[2], $seuils[4], $seuils[6], $seuils[8], $seuils[10] )
		);
	} elseif ( 'letter' === $dpe_parsed['kind'] ) {
		$energy = $dpe_parsed['value'];
	}

	if ( 'number' === $ges_parsed['kind'] ) {
		$climate = wpdpeges_class_from_bounds(
			$ges_parsed['value'],
			array( $seuils[1], $seuils[3], $seuils[5], $seuils[7], $seuils[9], $seuils[11] )
		);
	} elseif ( 'letter' === $ges_parsed['kind'] ) {
		$climate = $ges_parsed['value'];
	}

	return array(
		'lettre_dpe'  => wpdpeges_worse_letter( $energy, $climate ),
		'lettre_ges'  => $climate,
		'dpe_display' => $dpe_parsed['display'],
		'ges_display' => $ges_parsed['display'],
	);
}
