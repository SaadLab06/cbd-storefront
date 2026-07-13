<?php
/**
 * Plugin Name: CBDOO - Mode Sombre (PC)
 * Description: Bouton clair / sombre pour cbdoo.fr, ordinateur uniquement (>= 1024px). Preference memorisee par visiteur, sans flash au chargement.
 * Version:     1.0.0
 * Author:      Saad
 * Text Domain: cbdoo-dark-mode
 *
 * Autonome : n'edite pas le theme (Tailwind, deploye par l'agence). Se contente
 * d'injecter une feuille de style de surcharge + un bouton bascule. Tout est
 * limite au desktop (>=1024px) : le mobile n'est jamais touche.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CBDOO_DM_VER', '1.0.0' );

/**
 * Anti-flash : on positionne data-theme sur <html> le plus tot possible dans le
 * <head>, avant le premier rendu. Uniquement si l'ecran est un PC (>=1024px),
 * pour garantir « mode sombre sur PC seulement ».
 */
add_action( 'wp_head', function () {
	?>
<script>(function(){try{if(localStorage.getItem('cbdoo-theme')==='dark'&&window.matchMedia('(min-width:1024px)').matches){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();</script>
	<?php
}, 0 );

/**
 * Feuille de style (surcharge sombre) + script de la bascule.
 * Priorite 99 : charge apres le theme pour gagner la cascade.
 */
add_action( 'wp_enqueue_scripts', function () {
	$base = plugin_dir_url( __FILE__ );
	wp_enqueue_style( 'cbdoo-dark-mode', $base . 'assets/dark.css', array(), CBDOO_DM_VER );
	wp_enqueue_script( 'cbdoo-dark-mode', $base . 'assets/dark.js', array(), CBDOO_DM_VER, true );
}, 99 );
