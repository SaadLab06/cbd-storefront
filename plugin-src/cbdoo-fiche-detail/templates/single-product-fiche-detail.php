<?php
/**
 * Fiche produit détail — template dédié (mobile-first, responsive PC).
 *
 * Reproduit le design "Fiche Produit Mobile - standalone.html".
 * Activé par produit via le champ ACF "fiche_detail_active" (cf. inc/fiche-detail.php).
 *
 * Données réelles : galerie WooCommerce, variations pa_quantite (grille de formats),
 * caractéristiques ACF, ventes croisées, produits liés, widget avis (Société des Avis Garantis).
 *
 * @package Cbdoo
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $product;
if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product instanceof WC_Product ) {
	get_footer();
	return;
}

$pid          = $product->get_id();
$cart_action  = esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) );
$formats      = cbdoo_fd_formats( $product );
$caracs       = cbdoo_fd_caracteristiques( $pid );
$related_ids  = wc_get_related_products( $pid, 4 ); // 4 = même nombre que la page produit standard
// Note + nb d'avis : source Société des Avis Garantis (mêmes chiffres que le widget), fallback WooCommerce.
if ( function_exists( 'wcsag_get_ratings' ) ) {
	$sag_r        = wcsag_get_ratings( $pid );
	$avg          = (float) $sag_r['average'];
	$review_count = (int) $sag_r['count'];
} else {
	$avg          = (float) $product->get_average_rating();
	$review_count = (int) $product->get_review_count();
}
$short_desc   = apply_filters( 'woocommerce_short_description', $product->get_short_description() );
$free_amount  = function_exists( 'get_field' ) ? (float) get_field( 'free_delivery_amount', 'option' ) : 0;
$free_amount  = $free_amount > 0 ? $free_amount : 50;
$deliv_date   = cbdoo_fd_delivery_date();
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';

// Galerie : image principale + galerie. Fallback placeholder.
$image_ids = array();
if ( $product->get_image_id() ) {
	$image_ids[] = $product->get_image_id();
}
$image_ids = array_merge( $image_ids, $product->get_gallery_image_ids() );
$image_ids = array_values( array_unique( array_filter( $image_ids ) ) );

// Format par défaut (le plus petit) pour la barre sticky.
$default_fmt = $formats[0] ?? null;

// Étoiles pleines (arrondi).
$full_stars = (int) round( $avg ?: 5 );
$star_svg   = static function ( $size, $fill ) {
	return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="' . $fill . '"><path d="M12 2l2.9 6.3 6.9.7-5.2 4.6 1.5 6.8L12 17.3 5.9 20.4l1.5-6.8L2.2 9l6.9-.7z"></path></svg>';
};
?>

<style>
/* ===== FICHE PRODUIT DÉTAIL ===== */
#fd-page * { box-sizing: border-box; }
#fd-page {
	background: #fff;
	color: #2b2b2b;
	font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
	-webkit-font-smoothing: antialiased;
	line-height: 1.6;
	padding-bottom: 90px; /* place pour la barre sticky mobile */
	overflow-x: clip; /* bloque le scroll horizontal parasite sur mobile ; clip (et non hidden) pour ne pas casser position:sticky de la galerie desktop */
}
#fd-page img { max-width: 100%; height: auto; }
.fd-shell { max-width: 480px; margin: 0 auto; padding: 0 16px; } /* marges latérales mobile */
.fd-below { max-width: 480px; margin: 0 auto 36px; padding: 0 16px; } /* + espace avant le footer */
/* Prix injecté par le thème sous la grille : doublon des cartes de format → masqué (JS du thème peut ré-afficher, d'où !important). */
#fd-page .single_variation { display: none !important; }
[data-fd-noscroll] { scrollbar-width: none; -ms-overflow-style: none; }
[data-fd-noscroll]::-webkit-scrollbar { display: none; }

/* Widget livechat (lanceur thème .livechat-container + vrai widget LiveChat #chat-widget-container).
   MOBILE : remonté en permanence (la barre achat ET la bannière Klaviyo le couvrent tout le temps).
   DESKTOP : position normale du thème au repos ; remonté UNIQUEMENT quand la barre sticky est
   visible (au scroll), via la classe fd-sticky-on posée sur <body> par l'IntersectionObserver. */
.livechat-container, #chat-widget-container { transition: bottom .3s ease; }

/* Mobile (< 992px) : toujours au-dessus de la barre (~64px) et de la bannière Klaviyo. */
@media (max-width: 991.98px) {
	.livechat-container, #chat-widget-container {
		bottom: 84px !important;
		right: 12px !important;
		z-index: 999992 !important;   /* devant barre achat (99990), Klaviyo (90000), badge Avis Garantis (99999) ; sous l'overlay menu (999999) */
	}
}

/* Desktop (>= 992px) : aucune remontée au repos (position du thème) ; seulement quand la barre apparaît au scroll. */
@media (min-width: 992px) {
	body.fd-sticky-on .livechat-container,
	body.fd-sticky-on #chat-widget-container {
		bottom: 84px !important;       /* barre desktop ~68px + jour */
		z-index: 999992 !important;
	}
}

/* Barre sticky : conteneur interne (mobile-first ; élargi sur desktop).
   padding-left 82px : dégage le badge flottant "Avis Garantis" (74px, bas gauche). */
.fd-sticky-inner { background: #fff; border-top: 1px solid #ecebe5; box-shadow: 0 -8px 28px rgba(0,0,0,0.12); padding: 11px 12px 11px 82px; display: flex; align-items: center; gap: 8px; max-width: 480px; margin: 0 auto; }
.fd-sticky-prod { display: none; } /* vignette + titre + note : desktop uniquement */
/* Mobile : display:contents = wrappers transparents, le layout historique (validé client)
   reste identique. Desktop : deviennent de vrais groupes flex (cf. media query). */
.fd-sticky-actions, .fd-sticky-pricecol { display: contents; }
.fd-sticky-perg-desk { display: none; } /* €/g sous le prix : desktop uniquement */
/* Bouton : « Ajouter » (court) en mobile — design d'origine voulu par le client ; « Ajouter au panier » (long) en desktop, inchangé.
   Deux libellés séparés, un seul visible par média (display) : chacun est une phrase complète → Weglot traduit chaque bloc sans « ADD ADD TO CART ». */
.fd-sticky-btn-label { display: none; }      /* libellé long : desktop uniquement */
.fd-sticky-btn-label-m { display: inline; }  /* libellé court « Ajouter » : mobile uniquement (design d'origine) */

/* Onglets */
.fd-tabpane { display: none; }
.fd-tabpane.is-active { display: block; }

/* Miniatures galerie (base mobile). Taille + ombre gérées ici pour éviter que
   l'ombre soit rognée : le conteneur [data-fd-thumbs] a un padding suffisant. */
.fd-thumb { width: 114px; height: 114px; } /* +50 % vs 76px (demande client) */
/* Transporteurs dans le bloc « Livraison 1 à 2 jours » : en mobile, pleine largeur SOUS le texte. */
.fd-deliv2-carriers { flex: 1 1 100%; margin-top: 10px; justify-content: flex-start; }

/* ===== DESKTOP (s'adapte au PC, dispo 2 colonnes) ===== */
@media (min-width: 992px) {
	#fd-page { padding-bottom: 0; }
	.fd-shell {
		max-width: 1320px;
		display: grid;
		grid-template-columns: minmax(0, 5fr) minmax(0, 6fr);
		gap: 48px;
		align-items: start;
		padding: 8px 20px 0; /* remonte le bloc produit : réduit l'espace sous le fil d'ariane */
	}
	.fd-media { position: sticky; top: 110px; } /* décalage sous le header fixe du thème ; ajuster si la hauteur du header change */
	.fd-summary { padding-top: 4px; }
	.fd-below { max-width: 1320px; padding: 0 20px; }
	/* Rythme vertical compacté sur desktop : remonte le bloc livraison
	   (« Commandez maintenant… ») au-dessus de la ligne de flottaison d'un
	   MacBook Air 13" (viewport ~1440×820). */
	.fd-buy-wrap  { padding-top: 22px !important; padding-bottom: 10px !important; } /* +10px avant ET après le bouton (demande client) */
	.fd-shortdesc { margin-top: 8px !important; }
	.fd-thumb { width: 138px; height: 138px; } /* +50 % vs 92px (demande client) */
	/* Desktop : logos transporteurs à droite du texte, sur la même ligne. */
	.fd-deliv2-carriers { flex: 0 0 auto; margin-top: 0; margin-left: auto; }
	#fd-page .fd-stats { margin-top: 10px; }
	#fd-page .fd-stat { padding-top: 7px !important; padding-bottom: 7px !important; }
	#fd-page .fd-formwrap { padding-top: 20px !important; } /* +10px avant « Choisissez votre format » (demande client) */
	#fd-page .fd-formlabel { margin-bottom: 8px !important; }
	#fd-page .fd-shortdesc { font-size: 15px; line-height: 1.45; }
	#fd-page [data-fd-card] { padding: 7px 14px !important; }
	#fd-page .fd-deliv { margin-top: 10px !important; padding-top: 10px; padding-bottom: 10px; }
	/* Barre sticky achat rapide : désormais aussi sur desktop (mécanisme type Stormrock :
	   visible seulement quand le bouton d'achat principal est hors écran).
	   padding-left 100px : dégage le badge flottant "Avis Garantis" (bas gauche). */
	/* Conteneur aligné sur .fd-shell (1320px centré). padding-left dynamique : ≥96px tant
	   que le badge « Avis Garantis » (fixe, bas gauche, ~84px) mord dans le conteneur,
	   puis retombe à 20px sur écran large (contenu aligné avec la page). */
	.fd-sticky-inner { max-width: 1320px; padding: 10px 20px; padding-left: min(96px, max(20px, calc(96px - (100vw - 1320px) / 2))); gap: 18px; }
	.fd-sticky-prod { display: flex; align-items: center; gap: 12px; min-width: 0; }
	.fd-sticky-prod img { width: 44px; height: 44px; border-radius: 8px; border: 1px solid #ecebe5; object-fit: cover; flex-shrink: 0; }
	.fd-sticky-title { font-size: 15px; font-weight: 800; color: #0b4d3c; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 340px; }
	/* Groupe actions compact à droite : select · prix · bouton, UN seul espace flexible
	   dans la barre (entre identité et actions) au lieu d'éléments éparpillés. */
	.fd-sticky-actions { display: flex; align-items: center; gap: 14px; margin-left: auto; }
	.fd-sticky-pricecol { display: flex; flex-direction: column; align-items: flex-end; line-height: 1.25; }
	#fd-page [data-fd-sticky-price] { margin: 0 !important; } /* neutralise margin-left:auto + margin-right inline ; le gap du groupe s'en charge */
	.fd-sticky-fmt [data-fd-sticky-perg] { display: none; } /* €/g affiché sous le prix, pas sous le select */
	.fd-sticky-perg-desk { display: block; font-size: 12px; color: #9aa09a; }
	.fd-sticky-btn-label { display: inline; }
	.fd-sticky-btn-label-m { display: none; }
	/* !important : le select porte des styles inline (border:none, padding:0...) côté mobile. */
	#fd-page select[data-fd-sticky-select] { border: 1px solid #dcdcd4 !important; border-radius: 10px !important; padding: 7px 10px !important; font-size: 14px !important; max-width: 170px !important; }
	.fd-stats { overflow: hidden; }
	.fd-stat { min-width: 0; }
	/* Cartes de format : 3 colonnes, contenu sur 2 lignes (taille+prix barré / prix au g+prix),
	   cf. maquette client. display:contents neutralise les 2 blocs empilés du mobile. */
	#fd-page .variation-options { grid-template-columns: repeat(3, 1fr) !important; }
	#fd-page [data-fd-card] { display: grid !important; grid-template-columns: 1fr auto; grid-template-rows: auto auto; row-gap: 3px; column-gap: 8px; align-items: center; padding: 12px 14px; }
	#fd-page [data-fd-card-top], #fd-page [data-fd-card-bottom] { display: contents; }
	#fd-page [data-fd-size]  { grid-area: 1 / 1; justify-self: start; font-size: 17px !important; }
	#fd-page [data-fd-perg]  { grid-area: 2 / 1; justify-self: start; margin-top: 0 !important; }
	#fd-page [data-fd-old]   { grid-area: 1 / 2; justify-self: end; margin-bottom: 0 !important; }
	#fd-page [data-fd-price] { grid-area: 2 / 2; justify-self: end; }
}
@media (min-width: 992px) {
	.fd-breadcrumb { max-width: 1320px; margin: 0 auto; padding: 8px 28px 0; }
}
.fd-breadcrumb { display: block; padding: 8px 16px 2px; font-size: 13px; color: #9aa09a; }

/* Bandeau stats */
.fd-stats { display: flex; margin: 16px 0 0; border: 1px solid #ecebe5; border-radius: 16px; overflow-x: auto; background: #fbfbf9; }
.fd-stat { flex: 1; min-width: 92px; padding: 14px 6px; text-align: center; border-right: 1px solid #f0efe9; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 5px; }
.fd-stat:last-child { border-right: none; }
.fd-stat small { font-size: 12px; letter-spacing: .06em; color: #9aa09a; text-transform: uppercase; line-height: 1.1; }
.fd-stat em { font-style: normal; font-size: 16px; font-weight: 800; color: #1f2421; line-height: 1.2; }
.fd-stat-num em { font-size: 19px; }
.fd-stat .fd-ico { display: flex; align-items: center; justify-content: center; height: 22px; }

/* Bouton d'achat : petit « wiggle » périodique pour attirer l'œil (comme tealerlab). */
@keyframes fd-wiggle {
	0%, 95%, 100% { transform: rotate(0); }
	96% { transform: rotate(-2.5deg); }
	97% { transform: rotate(2.5deg); }
	98% { transform: rotate(-1.5deg); }
	99% { transform: rotate(1deg); }
}
#fd-page .single_add_to_cart_button { animation: fd-wiggle 8.5s ease-in-out infinite; transform-origin: center; }
#fd-page .single_add_to_cart_button:hover { animation-play-state: paused; }
@media (prefers-reduced-motion: reduce) { #fd-page .single_add_to_cart_button { animation: none; } }

/* Notices WooCommerce (panier / erreurs) : affichées + purgées sur cette page
   pour ne pas « fuir » sur la page suivante. */
.fd-notices { max-width: 480px; margin: 10px auto 0; padding: 0 16px; }
.fd-notices:empty { display: none; }
@media (min-width: 992px) { .fd-notices { max-width: 1320px; padding: 0 20px; } }

/* Étiquette produit : le composant du thème est en position:absolute (top:-10px,
   translateX centré) ; sans ancêtre positionné il « s'échappe » en haut de page.
   On la place en overlay, centrée sur le haut de l'image (mobile + desktop). */
#fd-page .fd-product-label {
	position: absolute; top: -10px; left: 50%; transform: translateX(-50%);
	z-index: 3; text-align: center; width: max-content; max-width: 92%;
}
#fd-page .fd-product-label .custom-label {
	position: static; top: auto; left: auto; right: auto;
	transform: none; width: auto; max-width: 100%; display: inline-block;
}
</style>

<div id="fd-page">

	<!-- Fil d'ariane (affiché mobile + desktop) -->
	<div class="fd-breadcrumb">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '', 'wrap_after' => '', 'before' => '', 'after' => '' ) ); ?>
	</div>

	<!-- Notices WooCommerce (ex : « produit ajouté au panier ») : rendues ici, donc purgées de la session et non répétées sur la page suivante. -->
	<?php if ( function_exists( 'woocommerce_output_all_notices' ) ) : ?>
		<div class="fd-notices"><?php woocommerce_output_all_notices(); ?></div>
	<?php endif; ?>

	<div class="fd-shell">

		<!-- ===== GALERIE ===== -->
		<div class="fd-media">
			<div style="position:relative;margin:8px 0 12px">
				<?php
				// Etiquette(s) produit - composant du theme, centree a cheval sur le haut de l'image
				// (hors du conteneur overflow:hidden pour ne pas etre rognee), comme la fiche actuelle.
				if ( class_exists( '\CBDOO\WC\Product' ) && function_exists( 'cbdoo_get_template_part' ) ) : ?>
					<div class="fd-product-label">
						<?php cbdoo_get_template_part( 'template-parts/catalog/product/miniature/custom-labels', null, array( 'product' => $product ) ); ?>
					</div>
				<?php endif; ?>
				<div style="position:relative;border-radius:18px;overflow:hidden;background:#f3f4f1;border:1px solid #e2e1db">
					<div data-fd-hero data-fd-noscroll style="display:flex;overflow-x:auto;scroll-snap-type:x mandatory">
						<?php if ( $image_ids ) : ?>
							<?php foreach ( $image_ids as $img_id ) : ?>
								<div style="flex:0 0 100%;scroll-snap-align:center">
									<?php echo wp_get_attachment_image( $img_id, 'large', false, array( 'style' => 'width:100%;height:auto;display:block;aspect-ratio:1/1;object-fit:cover' ) ); ?>
								</div>
							<?php endforeach; ?>
						<?php else : ?>
							<div style="flex:0 0 100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;color:#9aa09a">Photo produit</div>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( count( $image_ids ) > 1 ) : ?>
					<!-- Miniatures sous l'image principale : clic ou swipe (pas de boutons gauche/droite). -->
					<div data-fd-thumbs data-fd-noscroll style="display:flex;gap:12px;overflow-x:auto;justify-content:center;margin-top:10px;padding:12px 12px 20px">
						<?php foreach ( $image_ids as $i => $img_id ) : ?>
							<button type="button" data-fd-thumb="<?php echo (int) $i; ?>" class="fd-thumb" style="flex:0 0 auto;border-radius:12px;overflow:hidden;padding:0;cursor:pointer;background:#f3f4f1;box-shadow:0 4px 12px rgba(0,0,0,0.14);border:2px solid <?php echo 0 === $i ? '#0b4d3c' : '#e7e6e2'; ?>;transition:border-color .2s">
								<?php echo wp_get_attachment_image( $img_id, 'thumbnail', false, array( 'style' => 'width:100%;height:100%;object-fit:cover;display:block' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- ===== RÉSUMÉ (titre, note, desc, stats, formats, achat...) ===== -->
		<div class="fd-summary">

			<!-- Titre + note -->
			<div style="padding:0 2px">
				<h1 style="margin:0;font-size:25px;font-weight:800;letter-spacing:.01em;color:#0b4d3c;text-transform:uppercase"><?php echo esc_html( $product->get_name() ); ?></h1>
				<?php
				// Note au format Société des Avis Garantis (cocarde + étoiles jaunes proportionnelles + nb d'avis),
				// même rendu que le widget de la fiche produit actuelle.
				$sag_stars = static function ( $fill ) {
					$svg = '<svg width="100" height="20" viewBox="0 0 100 20" xmlns="http://www.w3.org/2000/svg"><g fill="' . $fill . '">';
					for ( $x = 10; $x <= 90; $x += 20 ) {
						$svg .= '<polygon points="' . $x . ',1 ' . ( $x + 2.5 ) . ',7 ' . ( $x + 9 ) . ',7.5 ' . ( $x + 4 ) . ',12 ' . ( $x + 5.5 ) . ',18.5 ' . $x . ',15 ' . ( $x - 5.5 ) . ',18.5 ' . ( $x - 4 ) . ',12 ' . ( $x - 9 ) . ',7.5 ' . ( $x - 2.5 ) . ',7"/>';
					}
					return $svg . '</g></svg>';
				};
				$sag_pct = max( 0, min( 100, (int) round( ( $avg ?: 5 ) / 5 * 100 ) ) );
				?>
				<?php if ( $review_count > 0 ) : // pas d'avis => on n'affiche aucun élément de notation (cocarde + étoiles). ?>
				<a href="#fd-reviews" data-fd-reviews-link class="av-rating-wrapper av-rating--single" style="display:flex;align-items:center;gap:8px;margin-top:7px;text-decoration:none;color:inherit;cursor:pointer">
					<img src="https://widgets.guaranteed-reviews.com/static/assets/img/cockade/fr.svg" alt="Avis Vérifiés" width="24" height="24" loading="lazy" class="av-rating-logo">
					<span class="av-rating-stars" style="position:relative;display:inline-block;width:100px;height:20px;line-height:0">
						<span class="av-stars-empty" style="position:absolute;top:0;left:0"><?php echo $sag_stars( '#e0e0e0' ); // phpcs:ignore ?></span>
						<span class="av-stars-filled" style="position:absolute;top:0;left:0;height:20px;overflow:hidden;width:<?php echo (int) $sag_pct; ?>%"><?php echo $sag_stars( '#f5d700' ); // phpcs:ignore ?></span>
					</span>
					<span class="av-rating-count" style="font-size:14px;color:#8a8f8a;border-bottom:1px dotted #c0c4bf"><?php echo esc_html( $review_count . ' avis' ); ?></span>
				</a>
				<?php endif; ?>
				<?php if ( $short_desc ) : ?>
					<div class="fd-shortdesc" style="margin:14px 0 0;font-size:16px;line-height:1.6;color:#444"><?php echo wp_kses_post( $short_desc ); ?></div>
				<?php endif; ?>
			</div>

			<!-- Bandeau stats -->
			<?php
			$fd_stat_icons = array(
				'cbd'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/></svg>',
				'thc'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M5.64 5.64l12.72 12.72"/></svg>',
				'culture'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21v-8"/><path d="M12 13C12 9 9 7 4 7c0 4 3 6 8 6z"/><path d="M12 12c0-3.3 3-5 8-5 0 3.3-3 5-8 5z"/></svg>',
				'genetique' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3c0 5 8 6 8 9s-8 4-8 9"/><path d="M16 3c0 5-8 6-8 9s8 4 8 9"/><path d="M9 6h6M9 18h6M10 8.5h4M10 15.5h4"/></svg>',
				'gout'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5s6 6 6 10.5a6 6 0 11-12 0C6 9.5 12 3.5 12 3.5z"/></svg>',
			);
			$fd_stat_labels = array(
				'cbd'       => 'CBD',
				'thc'       => 'THC',
				'culture'   => 'Culture',
				'genetique' => 'Génétique',
				'gout'      => 'Goût',
			);
			$fd_stat_num = array( 'cbd' => true, 'thc' => true );
			$fd_by_key   = array();
			foreach ( $caracs as $c ) {
				$fd_by_key[ $c['key'] ] = $c;
			}
			$fd_cells = array();
			foreach ( array( 'cbd', 'thc', 'culture', 'genetique', 'gout' ) as $ck ) {
				$val = isset( $fd_by_key[ $ck ] ) ? trim( (string) $fd_by_key[ $ck ]['value'] ) : '';
				if ( 'thc' === $ck && '' === $val ) {
					$val = '< 0,3%';
				}
				if ( '' === $val ) {
					continue;
				}
				$fd_cells[ $ck ] = $val;
			}
			if ( $fd_cells ) : ?>
				<div class="fd-stats" data-fd-noscroll>
					<?php foreach ( $fd_cells as $ck => $val ) : ?>
						<div class="fd-stat<?php echo isset( $fd_stat_num[ $ck ] ) ? ' fd-stat-num' : ' fd-stat-ico'; ?>">
							<span class="fd-ico"><?php echo $fd_stat_icons[ $ck ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- icône SVG statique ?></span>
							<small><?php echo esc_html( $fd_stat_labels[ $ck ] ); ?></small>
							<em><?php echo esc_html( $val ); ?></em>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $formats ) : ?>
				<!-- ===== FORMAT + ACHAT (formulaire variations WooCommerce) ===== -->
				<form class="variations_form cart" action="<?php echo $cart_action; ?>" method="post" enctype="multipart/form-data"
					data-product_id="<?php echo absint( $pid ); ?>"
					data-product_variations="<?php echo wc_esc_json( wp_json_encode( $product->get_available_variations() ) ); ?>">

					<div class="fd-formwrap" style="padding:22px 0 0">
						<div class="fd-formlabel" style="font-size:13px;font-weight:700;letter-spacing:.1em;color:#9aa09a;text-transform:uppercase;margin-bottom:12px">Choisissez votre format</div>
						<div class="variations">
							<div class="variation-group">
								<div class="variation-options" style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
									<?php foreach ( $formats as $k => $f ) :
										$on = 0 === $k; ?>
										<label data-fd-card="<?php echo esc_attr( $f['slug'] ); ?>" style="cursor:pointer;position:relative;border-radius:14px;overflow:visible;background:#fff;display:block;border:<?php echo $on ? '2px solid #c2924f' : '2px solid #e7e6e2'; ?>;box-shadow:<?php echo $on ? '0 5px 14px rgba(194,146,79,0.22)' : '0 1px 3px rgba(0,0,0,0.05)'; ?>;transition:all .15s">
											<input type="radio" class="variation-radio" name="attribute_pa_quantite" value="<?php echo esc_attr( $f['slug'] ); ?>" <?php checked( $on ); ?> style="position:absolute;opacity:0;pointer-events:none">
											<?php if ( $f['disc'] > 0 ) : ?>
												<div style="position:absolute;top:-7px;right:-5px;z-index:2;background:#0d3f37;color:#fff;font-size:12px;font-weight:800;padding:3px 7px;border-radius:8px;box-shadow:0 2px 5px rgba(13,63,55,0.3)">-<?php echo (int) $f['disc']; ?>%</div>
											<?php endif; ?>
											<div data-fd-card-top style="background:<?php echo $on ? '#cfe0d2' : '#e3ece5'; ?>;padding:11px 10px 10px;text-align:center;border-radius:12px 12px 0 0">
												<div data-fd-size style="font-size:14px;font-weight:800;letter-spacing:.02em;color:#2b2b2b"><?php echo esc_html( $f['short'] ); ?></div>
												<div data-fd-perg style="font-size:13px;color:#5e6b60;margin-top:2px"><?php echo esc_html( cbdoo_fd_eur( $f['perg'] ) ); ?>/g</div>
											</div>
											<div data-fd-card-bottom style="background:#fff;padding:9px 8px 12px;text-align:center;border-radius:0 0 12px 12px">
												<?php if ( $f['old'] > $f['price'] + 0.005 ) : /* barré si prix de référence (promo ou 1 g × qté) > prix affiché */ ?>
													<div data-fd-old style="font-size:13px;color:#d0342c;text-decoration:line-through;line-height:1;margin-bottom:5px"><?php echo esc_html( cbdoo_fd_eur( $f['old'] ) ); ?></div>
												<?php endif; ?>
												<div data-fd-price style="font-size:18px;font-weight:800;line-height:1;color:#0b4d3c"><?php echo esc_html( cbdoo_fd_eur( $f['price'] ) ); ?></div>
											</div>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>

					<div class="single_variation" style="display:none"></div>

					<!-- Bouton d'achat principal — placé AU-DESSUS de la livraison (ordre demandé par le client). -->
					<div class="fd-buy-wrap" style="padding:22px 0 0">
						<button type="submit" name="add-to-cart" value="<?php echo absint( $pid ); ?>" class="single_add_to_cart_button" style="width:100%;border:none;border-radius:14px;background:#0b4d3c;color:#fff;padding:17px;font-size:16px;font-weight:800;letter-spacing:.02em;display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;box-shadow:0 6px 18px rgba(11,77,60,0.28)">
							<svg viewBox="0 0 960 960" width="19" height="23" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><g fill="#fff"><path d="M202 833 c-12 -2 -29 -15 -37 -27 -17 -26 -115 -369 -115 -403 0 -26 12 -35 58 -42 32 -6 36 -11 83 -121 27 -63 58 -124 70 -135 18 -19 33 -20 219 -20 186 0 201 1 219 20 12 11 43 72 70 135 47 110 51 115 83 121 45 7 58 16 58 42 0 22 -83 332 -102 381 -20 51 -50 56 -330 55 -139 -1 -263 -4 -276 -6z m582 -215 c21 -79 41 -151 44 -160 4 -17 -17 -18 -348 -18 -331 0 -352 1 -348 18 3 9 23 81 44 160 l38 142 266 0 266 0 38 -142z m-49 -278 c-3 -10 -21 -54 -40 -97 l-34 -78 -181 0 -181 0 -34 78 c-19 43 -37 87 -40 97 -6 20 0 20 255 20 255 0 261 0 255 -20z"/><path d="M290 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 42 -16 70 -40 70 -11 0 -24 -9 -30 -19z"/><path d="M450 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 42 -16 70 -40 70 -11 0 -24 -9 -30 -19z"/><path d="M610 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 62 -46 96 -70 51z"/></g></svg>
							Ajouter au panier
						</button>
					</div>

					<!-- ===== LIVRAISON — placée SOUS le bouton (ordre demandé par le client).
					     « Livraison GRATUITE » en tête, « Commandez maintenant… » en dessous. ===== -->
					<div class="fd-deliv" style="margin:14px 0 0;background:#f4f6f2;border-radius:14px;padding:13px 15px">
						<div style="display:flex;align-items:center;gap:9px;font-size:15px;color:#2b2b2b"><span style="font-size:14px">⏳</span><span><strong>Livraison GRATUITE dès <?php echo esc_html( cbdoo_fd_eur( $free_amount ) ); ?></strong></span></div>
						<div style="display:flex;align-items:center;gap:9px;font-size:14px;color:#6b726d;margin-top:6px"><span style="font-size:14px">⚡</span><span>Commandez maintenant pour une livraison à partir du <strong data-fd-deliv-date><?php echo esc_html( $deliv_date ); ?></strong>.</span></div>
					</div>
				</form>
			<?php else : ?>
				<!-- Produit simple : formulaire standard -->
				<div class="fd-buy-wrap" style="padding:24px 0 0">
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>
			<?php endif; ?>

			<div data-fd-buy-sentinel style="height:1px"></div>

			<!-- ===== RÉASSURANCE ===== -->
			<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;padding:18px 0 0">
				<div style="display:flex;align-items:center;gap:9px;font-size:14px;color:#444">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.5"><rect x="5" y="10" width="14" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 018 0v3"></path></svg>
					<span>Paiement sécurisé</span>
				</div>
				<div style="display:flex;align-items:center;gap:9px;font-size:14px;color:#444">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.5"><rect x="4" y="9" width="16" height="11" rx="1.5"></rect><path d="M2 9h20v3H2zM12 9v11" stroke-linecap="round"></path><path d="M12 9C9 9 8.5 4 12 6c3.5-2 3 3 0 3z"></path></svg>
					<span>Cadeau dans chaque colis</span>
				</div>
			</div>

			<!-- ===== RÉASSURANCE (style Stormrock) : lignes + transporteurs ===== -->
			<div style="margin:16px 0 0;border:1px solid #ecebe5;border-radius:14px;overflow:hidden">
				<div style="display:flex;align-items:center;gap:11px;padding:12px 14px;border-bottom:1px solid #f2f1ec;background:#fbfbf9">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h7l-1 8 10-12h-7z"/></svg>
					<div style="line-height:1.3"><div style="font-size:15px;font-weight:800;color:#1f2421">Échantillons offerts</div><div style="font-size:14px;color:#6b726d">Dans chaque commande</div></div>
				</div>
				<div class="fd-deliv2" style="display:flex;align-items:center;gap:11px;padding:12px 14px;flex-wrap:wrap">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0b4d3c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="6" width="13" height="10" rx="1.5"/><path d="M14 9h4l3 3v4h-7z"/><circle cx="6" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
					<div style="line-height:1.25"><div style="font-size:15px;font-weight:800;color:#1f2421">Livraison dès 24h chrono</div><div style="font-size:14px;color:#6b726d">Expédiée le jour même si commande avant 14h00</div></div>
					<div class="fd-deliv2-carriers" style="display:flex;align-items:center;gap:10px">
						<?php
						// Logos transporteurs (mêmes PNG que le thème), boîtes homogènes 58×26 + object-fit:contain.
						$fd_carriers = array( 'chronopost' => 'Chronopost', 'colissimo' => 'Colissimo', 'GLS' => 'GLS' );
						foreach ( $fd_carriers as $file => $alt ) :
							$src = get_theme_file_uri( 'assets/img/shipping/' . $file . '.png' );
							?>
							<span style="display:flex;align-items:center;justify-content:center;width:58px;height:26px">
								<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" style="max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain">
							</span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

		</div><!-- /.fd-summary -->
	</div><!-- /.fd-shell -->

	<div class="fd-below">

		<!-- ===== ONGLETS ===== -->
		<div style="margin:24px auto 0"><?php /* Conteneur pleine largeur : seule l'onglet Caractéristiques est limité (max-width sur son panneau) ; Description & Légalité reprennent la pleine largeur du thème (retour client). */ ?>
			<div style="display:flex;border-bottom:1px solid #ecebe5">
				<?php
				$tabs = array( 'carac' => 'Caractéristiques', 'desc' => 'Description', 'legal' => 'Légalité' );
				$first = true;
				foreach ( $tabs as $tk => $tl ) :
					$active = $first; ?>
					<div data-fd-tab="<?php echo esc_attr( $tk ); ?>" style="flex:1;text-align:center;padding:11px 0;font-size:15px;font-weight:700;cursor:pointer;color:<?php echo $active ? '#0b4d3c' : '#9aa09a'; ?>;border-bottom:2px solid <?php echo $active ? '#0b4d3c' : 'transparent'; ?>;margin-bottom:-1px"><?php echo esc_html( $tl ); ?></div>
				<?php $first = false; endforeach; ?>
			</div>
			<div style="padding:6px 2px 0">

				<div class="fd-tabpane is-active" data-fd-pane="carac" style="max-width:520px;margin:0 auto"><?php /* seule la liste des caractéristiques reste dans un conteneur restreint (évite l'écartement libellé/valeur sur desktop) ; centré sous les onglets. */ ?>
					<?php if ( $caracs ) : ?>
						<?php foreach ( $caracs as $c ) : ?>
							<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 2px;border-bottom:1px solid #f2f1ec">
								<span style="font-size:15px;color:#6b726d;display:flex;align-items:center;gap:9px"><span style="font-size:15px;line-height:1"><?php echo esc_html( $c['emoji'] ); ?></span><?php echo esc_html( $c['label'] ); ?></span>
								<span style="font-size:15px;font-weight:600;text-align:right"><?php echo esc_html( $c['value'] ); ?></span>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<p style="padding:14px 0;font-size:16px;color:#6b726d">Caractéristiques à venir.</p>
					<?php endif; ?>
				</div>

				<div class="fd-tabpane" data-fd-pane="desc">
					<!-- entry-content prose : « prose » = classe typographique Tailwind du thème (interlignes, espacement des paragraphes p+p, titres). Sans elle, les paragraphes sont collés (margin:0 du reset). -->
					<div class="entry-content prose" style="padding:14px 0 2px">
						<?php
						$full = $product->get_description();
						echo $full ? apply_filters( 'the_content', $full ) : '<p>Description à venir.</p>'; // phpcs:ignore
						?>
					</div>
				</div>

				<div class="fd-tabpane" data-fd-pane="legal">
					<div style="padding:14px 0 2px;font-size:16px;line-height:1.6;color:#0f6157"><?php /* couleur alignée sur l'onglet Description (.prose p = text-primary-dark #0f6157), demande client */ ?>
						<?php
						$fd_legal = function_exists( 'get_field' ) ? trim( (string) get_field( 'fd_legal_text', $pid ) ) : '';
						if ( '' === $fd_legal ) {
							$fd_legal = 'Nos fleurs contiennent moins de 0,3 % de THC, conformément à la réglementation européenne en vigueur. Produit non destiné à un usage médical. Tenir hors de portée des enfants. Déconseillé aux femmes enceintes et allaitantes. Ne pas conduire après consommation.';
						}
						echo nl2br( esc_html( $fd_legal ) );
						?>
					</div>
				</div>

			</div>
		</div>

		<!-- ===== AVIS (widget existant, inchangé) ===== -->
		<?php
		$sag = $review_count > 0 ? do_shortcode( '[wcsag_reviews]' ) : '';
		if ( '' !== trim( $sag ) ) : // pas d'avis => on masque tout le bloc « Avis clients ». ?>
			<div id="fd-reviews" style="margin:22px 0 0;scroll-margin-top:90px">
				<div style="font-size:17px;font-weight:800;padding:0 2px 12px">Avis clients</div>
				<?php echo $sag; // phpcs:ignore -- sortie du plugin Société des Avis Garantis ?>
			</div>
		<?php endif; ?>

		<!-- ===== PRODUITS SIMILAIRES — rendu natif du thème (h2.fleur + content-product.php),
		     identique à la page produit standard : titre centré + logo feuille, cartes avec
		     ajout au panier direct (select de variation + icône panier). ===== -->
		<?php
		$fd_related = array_filter( array_map( 'wc_get_product', $related_ids ), 'wc_products_array_filter_visible' );
		if ( $fd_related ) : ?>
			<section class="related products mb-xl" style="margin-top:26px">
				<h2 class="fleur mb-md">Produits similaires</h2>
				<ul class="products grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-default md:gap-5xl">
					<?php foreach ( $fd_related as $fd_rp ) :
						$fd_post = get_post( $fd_rp->get_id() );
						setup_postdata( $GLOBALS['post'] =& $fd_post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
						$GLOBALS['product'] = $fd_rp;
						$args = array( 'product' => $fd_rp ); // content-product.php lit $args['product']
						include locate_template( 'woocommerce/content-product.php' );
					endforeach; ?>
				</ul>
			</section>
			<?php
			wp_reset_postdata();
			$GLOBALS['product'] = $product; // restaure le produit courant (barre sticky / footer)
			?>
		<?php endif; ?>

	</div><!-- /.fd-below -->

	<!-- ===== BARRE STICKY ACHAT RAPIDE (mobile) ===== -->
	<?php if ( $formats && $default_fmt ) : ?>
		<div class="fd-sticky" data-fd-sticky style="position:fixed;bottom:0;left:0;right:0;z-index:99990;transform:translateY(150%);transition:transform .38s cubic-bezier(.2,.85,.25,1)">
			<div class="fd-sticky-inner"><?php /* padding-left (voir CSS .fd-sticky-inner) : dégage le badge flottant "Avis Garantis" (.agJsWidget, 74px, en bas à gauche) mesuré sur cbdoo.fr. Retrait de env(safe-area-inset-bottom) : évitait le home indicator iOS mais créait un espace blanc jugé inutile (retour client). */ ?>
				<div class="fd-sticky-prod"><?php /* vignette + titre + note, affichés sur desktop uniquement (cf. CSS). */ ?>
					<?php echo $image_ids ? wp_get_attachment_image( $image_ids[0], 'thumbnail' ) : ''; // phpcs:ignore ?>
					<div style="min-width:0">
						<div class="fd-sticky-title"><?php echo esc_html( $product->get_name() ); ?></div>
						<?php if ( $review_count > 0 ) : ?>
						<div style="display:flex;align-items:center;gap:6px;margin-top:2px">
							<span style="position:relative;display:inline-block;width:100px;height:20px;line-height:0">
								<span style="position:absolute;top:0;left:0"><?php echo $sag_stars( '#e0e0e0' ); // phpcs:ignore ?></span>
								<span style="position:absolute;top:0;left:0;height:20px;overflow:hidden;width:<?php echo (int) $sag_pct; ?>%"><?php echo $sag_stars( '#f5d700' ); // phpcs:ignore ?></span>
							</span>
							<span style="font-size:13px;color:#8a8f8a"><?php echo esc_html( $review_count . ' avis' ); ?></span>
						</div>
						<?php endif; ?>
					</div>
				</div>
				<div class="fd-sticky-actions"><?php /* display:contents en mobile (layout historique), groupe flex compact à droite sur desktop. */ ?>
				<div class="fd-sticky-fmt" style="display:flex;flex-direction:column;line-height:1.3;min-width:0">
					<select data-fd-sticky-select aria-label="Choisir le format" style="font-size:15px;font-weight:800;border:none;background:transparent;padding:0;max-width:130px;color:#1f2421;cursor:pointer">
						<?php foreach ( $formats as $k => $f ) : ?>
							<option value="<?php echo esc_attr( $f['slug'] ); ?>" <?php selected( 0 === $k ); ?>><?php echo esc_html( $f['short'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<span data-fd-sticky-perg style="font-size:13px;color:#9aa09a;padding-left:1px"><?php echo esc_html( cbdoo_fd_eur( $default_fmt['perg'] ) ); ?>/g</span>
				</div>
				<div class="fd-sticky-pricecol">
					<div data-fd-sticky-price style="margin-left:auto;font-size:18px;font-weight:800;margin-right:8px"><?php echo esc_html( cbdoo_fd_eur( $default_fmt['price'] ) ); ?></div>
					<span data-fd-sticky-perg class="fd-sticky-perg-desk"><?php echo esc_html( cbdoo_fd_eur( $default_fmt['perg'] ) ); ?>/g</span>
				</div>
				<button type="button" data-fd-sticky-buy aria-label="Ajouter au panier" style="background:#0b4d3c;color:#fff;border:none;border-radius:12px;padding:11px 16px;font-size:14px;font-weight:800;display:flex;align-items:center;gap:7px;cursor:pointer;flex-shrink:0">
					<span class="fd-sticky-btn-label-m">Ajouter</span><span class="fd-sticky-btn-label">Ajouter au panier</span>
					<svg viewBox="0 0 960 960" width="15" height="18" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><g fill="#fff"><path d="M202 833 c-12 -2 -29 -15 -37 -27 -17 -26 -115 -369 -115 -403 0 -26 12 -35 58 -42 32 -6 36 -11 83 -121 27 -63 58 -124 70 -135 18 -19 33 -20 219 -20 186 0 201 1 219 20 12 11 43 72 70 135 47 110 51 115 83 121 45 7 58 16 58 42 0 22 -83 332 -102 381 -20 51 -50 56 -330 55 -139 -1 -263 -4 -276 -6z m582 -215 c21 -79 41 -151 44 -160 4 -17 -17 -18 -348 -18 -331 0 -352 1 -348 18 3 9 23 81 44 160 l38 142 266 0 266 0 38 -142z m-49 -278 c-3 -10 -21 -54 -40 -97 l-34 -78 -181 0 -181 0 -34 78 c-19 43 -37 87 -40 97 -6 20 0 20 255 20 255 0 261 0 255 -20z"/><path d="M290 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 42 -16 70 -40 70 -11 0 -24 -9 -30 -19z"/><path d="M450 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 42 -16 70 -40 70 -11 0 -24 -9 -30 -19z"/><path d="M610 651 c-24 -46 -5 -121 30 -121 24 0 40 28 40 70 0 62 -46 96 -70 51z"/></g></svg>
				</button>
				</div><!-- /.fd-sticky-actions -->
			</div>
		</div>
	<?php endif; ?>

</div><!-- /#fd-page -->

<script>
( function () {
	var page = document.getElementById( 'fd-page' );
	if ( ! page ) { return; }

	/* ---- Date de livraison : recalcul côté client (contourne le cache NitroPack).
	   Même règle que le PHP : avant 14h -> J+1, sinon J+2 ; dimanche -> lundi.
	   Ancré sur l'heure de Paris, indépendant de l'horloge du visiteur. ---- */
	var delivEl = page.querySelector( '[data-fd-deliv-date]' );
	if ( delivEl && window.Intl ) {
		var now = new Date();
		var hourParis = parseInt( new Intl.DateTimeFormat( 'en-GB', {
			timeZone: 'Europe/Paris', hour: '2-digit', hour12: false
		} ).format( now ), 10 ) % 24;
		var parts = new Intl.DateTimeFormat( 'en-CA', {
			timeZone: 'Europe/Paris', year: 'numeric', month: '2-digit', day: '2-digit'
		} ).formatToParts( now );
		var p = {};
		parts.forEach( function ( x ) { p[ x.type ] = x.value; } );
		var base = Date.UTC( +p.year, +p.month - 1, +p.day, 12, 0, 0 );
		var offset = hourParis >= 14 ? 2 : 1;
		var target = new Date( base + offset * 86400000 );
		var wd = new Intl.DateTimeFormat( 'en-US', {
			timeZone: 'Europe/Paris', weekday: 'short'
		} ).format( target );
		if ( wd === 'Sun' ) { target = new Date( target.getTime() + 86400000 ); }
		/* Locale de sortie = langue de la page (Weglot pose <html lang>) : /en -> anglais, sinon fr-FR ; fallback fr-FR si absente/invalide. */
		var outLang = document.documentElement.lang || 'fr-FR';
		var delivOpts = { timeZone: 'Europe/Paris', weekday: 'long', day: 'numeric', month: 'long' };
		var delivFmt;
		try {
			delivFmt = new Intl.DateTimeFormat( [ outLang, 'fr-FR' ], delivOpts );
		} catch ( e ) {
			delivFmt = new Intl.DateTimeFormat( 'fr-FR', delivOpts );
		}
		delivEl.textContent = delivFmt.format( target );
	}

	/* ---- Galerie : image principale + miniatures (swipe, sans flèches) ---- */
	var hero = page.querySelector( '[data-fd-hero]' );
	if ( hero ) {
		var thumbs = Array.prototype.slice.call( page.querySelectorAll( '[data-fd-thumb]' ) );
		function setActiveThumb( i ) {
			thumbs.forEach( function ( t, k ) {
				t.style.borderColor = k === i ? '#0b4d3c' : '#e7e6e2';
			} );
		}
		hero.addEventListener( 'scroll', function () {
			if ( ! hero.clientWidth ) { return; }
			setActiveThumb( Math.round( hero.scrollLeft / hero.clientWidth ) );
		}, { passive: true } );
		thumbs.forEach( function ( t ) {
			t.addEventListener( 'click', function () {
				var i = parseInt( t.getAttribute( 'data-fd-thumb' ), 10 );
				hero.scrollTo( { left: i * hero.clientWidth, behavior: 'smooth' } );
				setActiveThumb( i );
				t.scrollIntoView( { block: 'nearest', inline: 'nearest' } );
			} );
		} );
	}

	/* ---- Clic sur la note (sous le titre) -> défilement vers les avis ---- */
	var revLink = page.querySelector( '[data-fd-reviews-link]' );
	if ( revLink ) {
		revLink.addEventListener( 'click', function ( e ) {
			var target = document.getElementById( 'fd-reviews' );
			if ( target ) {
				e.preventDefault();
				target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		} );
	}

	/* ---- Onglets ---- */
	page.querySelectorAll( '[data-fd-tab]' ).forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			var key = tab.getAttribute( 'data-fd-tab' );
			page.querySelectorAll( '[data-fd-tab]' ).forEach( function ( t ) {
				var on = t === tab;
				t.style.color = on ? '#0b4d3c' : '#9aa09a';
				t.style.borderBottom = '2px solid ' + ( on ? '#0b4d3c' : 'transparent' );
			} );
			page.querySelectorAll( '[data-fd-pane]' ).forEach( function ( p ) {
				p.classList.toggle( 'is-active', p.getAttribute( 'data-fd-pane' ) === key );
			} );
		} );
	} );

	/* ---- Sélection format : surbrillance carte + maj barre sticky ---- */
	var form = page.querySelector( '.variations_form' );
	function highlight( slug ) {
		page.querySelectorAll( '[data-fd-card]' ).forEach( function ( card ) {
			var on = card.getAttribute( 'data-fd-card' ) === slug;
			card.style.border = on ? '2px solid #c2924f' : '2px solid #e7e6e2';
			card.style.boxShadow = on ? '0 5px 14px rgba(194,146,79,0.22)' : '0 1px 3px rgba(0,0,0,0.05)';
			var top = card.querySelector( '[data-fd-card-top]' );
			if ( top ) { top.style.background = on ? '#cfe0d2' : '#e3ece5'; }
		} );
	}
	function fmtEur( n ) {
		return n.toLocaleString( 'fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 } ) + ' €';
	}
	if ( form ) {
		// L'événement est émis par SingleProduct.js du thème.
		form.addEventListener( 'variation_selected', function ( e ) {
			var v = e.detail && e.detail.variation;
			if ( ! v ) { return; }
			var slug = v.attributes && v.attributes.attribute_pa_quantite;
			if ( slug ) { highlight( slug ); }
			var ssel = page.querySelector( '[data-fd-sticky-select]' );
			if ( ssel && slug && ssel.value !== slug ) { ssel.value = slug; }
			var card = slug ? page.querySelector( '[data-fd-card="' + slug + '"]' ) : null;
			var sps = page.querySelectorAll( '[data-fd-sticky-perg]' ); /* 2 exemplaires : sous le select (mobile) et sous le prix (desktop) */
			var spr = page.querySelector( '[data-fd-sticky-price]' );
			var price = parseFloat( v.display_price );
			var grams = card ? parseFloat( ( card.getAttribute( 'data-fd-card' ).match( /[\d.]+/ ) || [ '1' ] )[ 0 ] ) : 0;
			if ( spr && ! isNaN( price ) ) { spr.textContent = fmtEur( price ); }
			if ( ! isNaN( price ) && grams > 0 ) { sps.forEach( function ( el ) { el.textContent = fmtEur( price / grams ) + '/g'; } ); }
		} );
		// Filet de sécurité : surbrillance au clic radio.
		form.querySelectorAll( '.variation-radio' ).forEach( function ( r ) {
			r.addEventListener( 'change', function () { if ( r.checked ) { highlight( r.value ); } } );
		} );
		// Choix du format depuis la barre sticky : coche la radio → le thème met tout à jour.
		var stickySelect = page.querySelector( '[data-fd-sticky-select]' );
		if ( stickySelect ) {
			stickySelect.addEventListener( 'change', function () {
				var r = form.querySelector( '.variation-radio[value="' + stickySelect.value + '"]' );
				if ( r ) { r.checked = true; r.dispatchEvent( new Event( 'change', { bubbles: true } ) ); }
			} );
		}
	}

	/* ---- Barre sticky : révélée quand le bouton d'achat sort de l'écran ---- */
	var sticky = page.querySelector( '[data-fd-sticky]' );
	/* On observe le bouton d'achat lui-même (et non le sentinel 1px placé ~40px plus bas) :
	   sinon la barre apparaît dès le chargement quand la ligne de flottaison tombe entre les deux. */
	var sentinel = page.querySelector( '.single_add_to_cart_button' ) || page.querySelector( '[data-fd-buy-sentinel]' );
	/* Header du theme fixe sur desktop (~110px, cf. .fd-media top:110px) : on decale le bord
	   haut de detection d'autant. Sinon le bouton passe SOUS le header sans declencher la barre
	   -> zone morte avant son apparition (retour client desktop). Mobile : header non fixe -> 0, inchange. */
	var fdHeaderInset = window.matchMedia( '(min-width: 992px)' ).matches ? 110 : 0;
	if ( sticky && sentinel && 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				sticky.style.transform = en.isIntersecting ? 'translateY(150%)' : 'translateY(0)';
				/* La bulle livechat du thème se remonte au-dessus de la barre via cette classe (cf. CSS). */
				document.body.classList.toggle( 'fd-sticky-on', ! en.isIntersecting );
			} );
		}, { rootMargin: fdHeaderInset ? '-' + fdHeaderInset + 'px 0px 0px 0px' : '0px 0px 0px 0px' } ).observe( sentinel ); /* rootMargin haut = header fixe desktop : la barre apparait pile quand le bouton passe sous le header (fin de la zone morte). Mobile : 0px = inchange. NB : -110% (ancien) rendait la barre visible au chargement, pas -110px. */
	}
	var stickyBuy = page.querySelector( '[data-fd-sticky-buy]' );
	if ( stickyBuy && form ) {
		stickyBuy.addEventListener( 'click', function () {
			var btn = form.querySelector( '.single_add_to_cart_button' );
			if ( btn ) { btn.click(); }
		} );
	}
} )();
</script>

<?php
get_footer();
