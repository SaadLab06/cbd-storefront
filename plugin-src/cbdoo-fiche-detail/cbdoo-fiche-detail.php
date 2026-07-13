<?php
/**
 * Plugin Name:       CBDOO · Fiche produit détail
 * Description:       Nouveau template de fiche produit dédié (mobile-first, responsive PC). S'active produit par produit via un interrupteur ACF. Add-on pour le thème CBDOO.
 * Version:           1.30.0
 * Author:            CBDOO
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 *
 * Dépendances (déjà présentes sur le site) : thème « cbdoo » actif (classe \CBDOO\WC\Product + assets/js/SingleProduct.js),
 * WooCommerce, ACF Pro, et le plugin d'avis « Société des Avis Garantis ».
 *
 * @package Cbdoo\FicheDetail
 */

defined( 'ABSPATH' ) || exit;

define( 'CBDOO_FD_DIR', plugin_dir_path( __FILE__ ) );

/* ─────────────────────────────────────────────────────────────
 * 1. Routing : un produit « activé » charge le template dédié.
 *    Priorité 10000 pour passer après le snippet « pack exclusivité » (9999).
 * ───────────────────────────────────────────────────────────── */
add_filter( 'template_include', function ( $template ) {
	if ( ! function_exists( 'is_product' ) || ! is_product() || ! function_exists( 'get_field' ) ) {
		return $template;
	}
	$id = get_queried_object_id();
	if ( $id && get_field( 'fiche_detail_active', $id ) ) {
		$custom = CBDOO_FD_DIR . 'templates/single-product-fiche-detail.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
}, 10000 );

/* ─────────────────────────────────────────────────────────────
 * 1b. Ajout au panier depuis une fiche détail : Post/Redirect/Get.
 *     WooCommerce ne redirige pas par défaut après « add-to-cart » :
 *     la page produit est rendue en réponse au POST, ce qui provoque
 *     (a) l'avertissement « Confirmer le renvoi du formulaire » au
 *     rechargement / retour, et (b) des notices non purgées qui
 *     réapparaissent sur la page suivante. En renvoyant une URL, on
 *     force wp_safe_redirect() -> la requête devient un GET propre et
 *     la notice s'affiche (puis se purge) sur la fiche elle-même.
 * ───────────────────────────────────────────────────────────── */
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	// Ne pas interférer si une redirection est déjà prévue (ex : option « rediriger vers le panier »).
	if ( $url || ! function_exists( 'get_field' ) ) {
		return $url;
	}
	if ( 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ) {
		return $url;
	}
	// On se base sur le produit ajouté (le formulaire poste sur sa propre URL, donc wp_get_referer()
	// renvoie false ici — inutilisable). Si ce produit est en fiche détail, on recharge sa page en GET.
	$pid = isset( $_REQUEST['add-to-cart'] ) ? absint( wp_unslash( $_REQUEST['add-to-cart'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $pid && 'product' === get_post_type( $pid ) && get_field( 'fiche_detail_active', $pid ) ) {
		return get_permalink( $pid ); // PRG : POST -> 302 -> GET, plus d'avertissement de renvoi de formulaire.
	}
	return $url;
}, 20 );

/* ─────────────────────────────────────────────────────────────
 * 2. Champs ACF (activation + caractéristiques)
 * ───────────────────────────────────────────────────────────── */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$carac = array(
		array( 'thc',                  'THC',                  '🚫' ),
		array( 'cbd',                  'CBD',                  '💚' ),
		array( 'gout',                 'Goût',                 '👅' ),
		array( 'puissance_aromatique', 'Puissance aromatique', '💨' ),
		array( 'culture',              'Culture',              '🏠' ),
		array( 'genetique',            'Génétique',            '🧬' ),
		array( 'parents',              'Parents',              '🌿' ),
		array( 'manucure',             'Manucure',             '✂️' ),
		array( 'temps_sechage',        'Temps de séchage',     '⏳' ),
		array( 'curing',               'Curing',               '🫙' ),
		array( 'taille_tetes',         'Taille des têtes',     '🥦' ),
		array( 'texture',              'Texture',              '🤚' ),
		array( 'effets',               'Effets',               '😌' ),
	);

	$fields = array(
		array(
			'key'          => 'field_fd_active',
			'label'        => 'Activer la nouvelle fiche détail',
			'name'         => 'fiche_detail_active',
			'type'         => 'true_false',
			'instructions' => 'Affiche ce produit avec le nouveau template « Fiche produit détail ».',
			'ui'           => 1,
			'ui_on_text'   => 'Activée',
			'ui_off_text'  => 'Standard',
		),
	);

	foreach ( $carac as $c ) {
		$fields[] = array(
			'key'               => 'field_fd_' . $c[0],
			'label'             => $c[2] . ' ' . $c[1],
			'name'              => 'fd_' . $c[0],
			'type'              => 'text',
			'instructions'      => '',
			'placeholder'       => 'fr-ex: ' . ( 'thc' === $c[0] ? '< 0,3%' : '' ),
			'conditional_logic' => array(
				array(
					array( 'field' => 'field_fd_active', 'operator' => '==', 'value' => '1' ),
				),
			),
		);
	}

	// Onglet « Légalité » : texte éditable par produit. Vide = texte par défaut (géré dans le template).
	$fields[] = array(
		'key'               => 'field_fd_legal_text',
		'label'             => '⚖️ Texte onglet « Légalité »',
		'name'              => 'fd_legal_text',
		'type'              => 'textarea',
		'instructions'      => 'Contenu de l’onglet « Légalité » de la fiche. Laisser vide pour afficher le texte réglementaire par défaut.',
		'rows'              => 4,
		'new_lines'         => '', // retours à la ligne gérés côté template (nl2br)
		'placeholder'       => 'Nos fleurs contiennent moins de 0,3 % de THC, conformément à la réglementation européenne en vigueur…',
		'conditional_logic' => array(
			array(
				array( 'field' => 'field_fd_active', 'operator' => '==', 'value' => '1' ),
			),
		),
	);

	acf_add_local_field_group( array(
		'key'         => 'group_fiche_detail',
		'title'       => 'Fiche produit détail',
		'fields'      => $fields,
		'location'    => array(
			array(
				array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ),
			),
		),
		'menu_order'  => 0,
		'position'    => 'side',
		'style'       => 'default',
		'active'      => true,
		'description' => 'Caractéristiques affichées dans la nouvelle fiche produit détail.',
	) );
} );

/* ─────────────────────────────────────────────────────────────
 * 3. Helpers (gardes function_exists : ne casse pas si une copie
 *    « thème » de ces fonctions est aussi chargée).
 * ───────────────────────────────────────────────────────────── */

if ( ! function_exists( 'cbdoo_fd_eur' ) ) {
	/** Format prix FR : 3.9 -> "3,90 €" */
	function cbdoo_fd_eur( float $n ): string {
		return number_format( $n, 2, ',', ' ' ) . ' €';
	}
}

if ( ! function_exists( 'cbdoo_fd_grams_short' ) ) {
	/** Format grammage court : 5.0 -> "5 g", 0.5 -> "0,5 g" */
	function cbdoo_fd_grams_short( float $g ): string {
		$s = ( floor( $g ) === $g ) ? number_format( $g, 0, ',', '' ) : number_format( $g, 1, ',', '' );
		return $s . 'G'; // demande client : « 1G », pas « 1 gramme »
	}
}

if ( ! function_exists( 'cbdoo_fd_formats' ) ) {
	/**
	 * Construit la grille des formats à partir des variations pa_quantite.
	 * disc (badge -%) = économie du prix/g vs le 1 g (toujours). old (barré rouge) = prix AVANT promo
	 * si la variation est en promo WooCommerce, sinon prix/g du 1 g × grammes.
	 *
	 * @return array<int,array{variation_id:int,slug:string,grams:float,label:string,short:string,price:float,regular:float,perg:float,old:float,disc:int}>
	 */
	function cbdoo_fd_formats( WC_Product $product ): array {
		if ( ! $product->is_type( 'variable' ) ) {
			return array();
		}

		$rows = array();
		foreach ( $product->get_available_variations() as $v ) {
			$slug = $v['attributes']['attribute_pa_quantite'] ?? '';
			if ( '' === $slug ) {
				continue;
			}
			$term = get_term_by( 'slug', $slug, 'pa_quantite' );
			$name = ( $term && ! is_wp_error( $term ) ) ? $term->name : $slug; // "5 grammes"
			if ( ! preg_match( '/([\d]+(?:[.,][\d]+)?)/', $name, $m ) ) {
				continue;
			}
			$grams = (float) str_replace( ',', '.', $m[1] );
			$price   = (float) $v['display_price'];
			$regular = (float) ( $v['display_regular_price'] ?? $price );
			if ( $grams <= 0 || $price <= 0 ) {
				continue;
			}
			$rows[] = array(
				'variation_id' => (int) $v['variation_id'],
				'slug'         => $slug,
				'grams'        => $grams,
				'label'        => $name,
				'short'        => cbdoo_fd_grams_short( $grams ),
				'price'        => $price,
				'regular'      => $regular,
				'perg'         => $price / $grams,
			);
		}

		if ( ! $rows ) {
			return array();
		}

		usort( $rows, static fn( $a, $b ) => $a['grams'] <=> $b['grams'] );
		// Règles client (finales) :
		//  • disc (badge -%) = économie du prix/g vs le plus petit format (1 g). Toujours.
		//    Ex. Bangkok Blaze 4 g : 8,50 €/g vs 9,90 €/g = -14 %. Le 1 g a disc = 0 (pas de badge).
		//  • old (barré rouge) : variation en promo WooCommerce (regular > prix) -> prix AVANT promo (regular) ;
		//    sinon -> prix/g du 1 g x grammes (ex. WeNeed 1 g = 9,90 € -> 4 g barré 39,60 €).
		//  Le barré s'affiche tant que old > prix (cf. condition template) ; badge tant que disc > 0.
		$baseline = $rows[0]['perg'];
		foreach ( $rows as &$r ) {
			$on_promo  = $r['regular'] > $r['price'];
			$r['old']  = $on_promo ? $r['regular'] : $baseline * $r['grams'];
			$r['disc'] = $r['perg'] < $baseline ? (int) round( ( 1 - $r['perg'] / $baseline ) * 100 ) : 0;
		}
		unset( $r );

		return $rows;
	}
}

if ( ! function_exists( 'cbdoo_fd_caracteristiques' ) ) {
	/**
	 * Liste des caractéristiques renseignées (ACF), pour l'onglet + le bandeau stats.
	 *
	 * @return array<int,array{key:string,emoji:string,label:string,value:string}>
	 */
	function cbdoo_fd_caracteristiques( int $product_id ): array {
		$defs = array(
			array( 'thc', 'THC', '🚫' ),
			array( 'cbd', 'CBD', '💚' ),
			array( 'gout', 'Goût', '👅' ),
			array( 'puissance_aromatique', 'Puissance aromatique', '💨' ),
			array( 'culture', 'Culture', '🏠' ),
			array( 'genetique', 'Génétique', '🧬' ),
			array( 'parents', 'Parents', '🌿' ),
			array( 'manucure', 'Manucure', '✂️' ),
			array( 'temps_sechage', 'Temps de séchage', '⏳' ),
			array( 'curing', 'Curing', '🫙' ),
			array( 'taille_tetes', 'Taille des têtes', '🥦' ),
			array( 'texture', 'Texture', '🤚' ),
			array( 'effets', 'Effets', '😌' ),
		);

		$out = array();
		foreach ( $defs as $d ) {
			$val = function_exists( 'get_field' ) ? trim( (string) get_field( 'fd_' . $d[0], $product_id ) ) : '';
			if ( '' === $val && 'thc' === $d[0] ) {
				$val = '< 0,3%';
			}
			if ( '' === $val ) {
				continue;
			}
			$out[] = array( 'key' => $d[0], 'emoji' => $d[2], 'label' => $d[1], 'value' => $val );
		}
		return $out;
	}
}

if ( ! function_exists( 'cbdoo_fd_delivery_date' ) ) {
	/** Date de livraison estimée (avant 14h -> demain, sinon J+2). */
	function cbdoo_fd_delivery_date(): string {
		$offset = ( (int) wp_date( 'G' ) >= 14 ) ? 2 : 1;
		$ts     = strtotime( '+' . $offset . ' days' );
		// Pas de livraison le dimanche : on repousse au lundi.
		if ( '0' === wp_date( 'w', $ts ) ) {
			$ts = strtotime( '+1 day', $ts );
		}
		return wp_date( 'l j F', $ts );
	}
}
