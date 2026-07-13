/**
 * CBDOO - Mode Sombre (PC uniquement).
 * Monte un bouton bascule clair/sombre dans l'entete desktop (#banner-desktop,
 * qui est deja `hidden lg:flex` => invisible sur mobile). Memorise le choix
 * dans localStorage et bascule l'attribut data-theme sur <html>.
 */
(function () {
	'use strict';

	var KEY = 'cbdoo-theme';
	var MQ  = window.matchMedia( '(min-width:1024px)' );

	var MOON = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>';
	var SUN  = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2v2.2M12 19.8V22M4.9 4.9l1.6 1.6M17.5 17.5l1.6 1.6M2 12h2.2M19.8 12H22M4.9 19.1l1.6-1.6M17.5 6.5l1.6-1.6"/></svg>';

	// Icones construites une fois a partir de chaines statiques (aucune donnee
	// utilisateur) via DOMParser -> pas d'affectation innerHTML.
	function svgNode( markup ) {
		return new DOMParser().parseFromString( markup, 'image/svg+xml' ).documentElement;
	}
	var ICON_MOON = svgNode( MOON );
	var ICON_SUN  = svgNode( SUN );

	function isDark() {
		return document.documentElement.getAttribute( 'data-theme' ) === 'dark';
	}

	function apply( dark ) {
		if ( dark ) {
			document.documentElement.setAttribute( 'data-theme', 'dark' );
		} else {
			document.documentElement.removeAttribute( 'data-theme' );
		}
	}

	function paint( btn ) {
		var dark = isDark();
		btn.replaceChildren( ( dark ? ICON_SUN : ICON_MOON ).cloneNode( true ) );
		btn.setAttribute( 'aria-pressed', dark ? 'true' : 'false' );
		btn.setAttribute( 'title', dark ? 'Passer en mode clair' : 'Passer en mode sombre' );
		btn.setAttribute( 'aria-label', dark ? 'Passer en mode clair' : 'Passer en mode sombre' );
	}

	function mount() {
		if ( ! MQ.matches ) { return; }                          // PC uniquement
		if ( document.getElementById( 'cbdoo-dm-toggle' ) ) { return; }

		var host = document.querySelector( '#banner-desktop .shrink-0:last-child' )
			|| document.querySelector( '#banner-desktop' );
		if ( ! host ) { return; }

		var btn = document.createElement( 'button' );
		btn.id        = 'cbdoo-dm-toggle';
		btn.type      = 'button';
		btn.className = 'cbdoo-dm-toggle';
		paint( btn );

		btn.addEventListener( 'click', function () {
			var next = ! isDark();
			apply( next );
			try { localStorage.setItem( KEY, next ? 'dark' : 'light' ); } catch ( e ) {}
			paint( btn );
		} );

		host.insertBefore( btn, host.firstChild );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', mount );
	} else {
		mount();
	}
})();
