<?php
/**
 * Plugin Name:       CBDOO · Page Pro (B2B)
 * Description:        Sert la landing page B2B « revendeur » à l'adresse /b2b, avec le header et le footer du thème cbdoo.
 * Version:           1.7.0
 * Author:            Saad
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Slug de la page. Pour changer l'URL, modifiez cette valeur (la réactivation du
// plugin renomme automatiquement la page existante — voir le hook ci-dessous).
const CBDOO_PRO_SLUG = 'b2b';

// Ancien slug : migré vers CBDOO_PRO_SLUG à la réactivation.
const CBDOO_PRO_OLD_SLUGS = array( 'devenir-revendeur', 'pro' );

/**
 * À l'activation :
 *  - si une ancienne page (devenir-revendeur / pro) existe, on la renomme en /b2b ;
 *  - sinon, si la page /b2b n'existe pas encore, on la crée.
 * Le contenu reste vide — c'est le template du plugin qui affiche la page.
 */
register_activation_hook( __FILE__, function () {
	if ( get_page_by_path( CBDOO_PRO_SLUG ) ) {
		return; // déjà à jour
	}
	foreach ( CBDOO_PRO_OLD_SLUGS as $old ) {
		if ( $page = get_page_by_path( $old ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_name' => CBDOO_PRO_SLUG ) );
			return; // page existante renommée -> /b2b
		}
	}
	wp_insert_post( array(
		'post_title'   => 'CBDOO Pro',
		'post_name'    => CBDOO_PRO_SLUG,
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_content' => '', // rendu par templates/page-pro.php
	) );
} );

/**
 * Auto-réparation : le hook d'activation ne tourne QUE lors d'une (ré)activation.
 * Un simple upload du zip par-dessus le plugin ne le déclenche pas, donc le
 * renommage de slug ne se ferait jamais. On rejoue donc le renommage à chaque
 * chargement — no-op dès que la page /b2b existe (retour immédiat).
 * ponytail: get_page_by_path est mis en cache ; aucun écriture après migration.
 */
add_action( 'init', function () {
	if ( get_page_by_path( CBDOO_PRO_SLUG ) ) {
		return; // déjà à jour
	}
	foreach ( CBDOO_PRO_OLD_SLUGS as $old ) {
		if ( $page = get_page_by_path( $old ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_name' => CBDOO_PRO_SLUG ) );
			return; // page existante renommée -> /b2b
		}
	}
} );

/**
 * Sert le template de la page /pro. Le template appelle get_header() et
 * get_footer(), donc le header et le footer du thème actif sont utilisés —
 * ils s'ajoutent automatiquement une fois le plugin installé sur le site.
 */
/**
 * Ajoute le lien "B2B" (vers /b2b) dans la colonne CBDOO du footer.
 * Le footer du theme est code en dur (aucun hook PHP) et ne rend PAS ce lien,
 * donc on l'injecte cote client : reperer le <ul> sous le <h5>CBDOO</h5> et y
 * ajouter un <span class="obflink"> identique aux autres (data-o = base64 permalink),
 * avec son propre handler de clic (l'init obflink du theme ne scanne qu'au chargement).
 * ponytail: injection JS faute de hook footer cote theme.
 */
add_action( 'wp_footer', function () {
	if ( ! ( $pro_page = get_page_by_path( CBDOO_PRO_SLUG ) ) ) {
		return;
	}
	$o = base64_encode( get_permalink( $pro_page ) );
	?>
<script>(function(){
	var o = <?php echo wp_json_encode( $o ); ?>;
	var hs = document.querySelectorAll('h5'), h = null, i;
	for (i = 0; i < hs.length; i++) { if (hs[i].textContent.trim() === 'CBDOO') { h = hs[i]; break; } }
	if (!h) return;
	var ul = h.parentNode.querySelector('ul');
	if (!ul || ul.querySelector('[data-o="' + o + '"]')) return;
	var li = document.createElement('li'), s = document.createElement('span');
	s.className = 'obflink';
	s.setAttribute('data-o', o);
	s.textContent = 'B2B';
	s.style.cursor = 'pointer';
	s.addEventListener('click', function () { window.location.href = atob(o); });
	li.appendChild(s);
	ul.appendChild(li);
})();</script>
	<?php
} );

add_filter( 'template_include', function ( $template ) {
	if ( is_page( CBDOO_PRO_SLUG ) ) {
		$custom = __DIR__ . '/templates/page-pro.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
} );
