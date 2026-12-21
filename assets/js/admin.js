/**
 * Tapfolio admin helpers: copy shortcodes, show button fields only for the display "Button".
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		var code = event.target.closest( '.tapfolio-copy' );
		if ( ! code || ! navigator.clipboard ) {
			return;
		}
		navigator.clipboard.writeText( code.textContent ).then( function () {
			code.classList.add( 'is-copied' );
			window.setTimeout( function () {
				code.classList.remove( 'is-copied' );
			}, 1200 );
		} );
	} );

	var mode = document.getElementById( 'tapfolio-mode' );
	if ( ! mode ) {
		return;
	}

	var buttonFields = document.querySelectorAll(
		'.tapfolio-term-field--button_text, .tapfolio-term-field--button_class, .tapfolio-term-field--button_url'
	);

	function update() {
		var hidden = 'button' !== mode.value;
		buttonFields.forEach( function ( field ) {
			field.classList.toggle( 'is-hidden', hidden );
		} );
	}

	mode.addEventListener( 'change', update );
	update();
} )();
