/**
 * Pagina Sostienici: pulsante "Copia" accanto ai paragrafi con classe amis-copiabile (IBAN, causale).
 * Caricato solo nelle pagine che contengono quella classe (vedi functions.php).
 */
( function () {
	if ( ! navigator.clipboard ) {
		return;
	}
	document.querySelectorAll( '.amis-copiabile' ).forEach( function ( p ) {
		var testo = p.textContent.trim();
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'amis-copia';
		b.textContent = 'Copia';
		b.setAttribute( 'aria-label', 'Copia ' + testo );
		b.addEventListener( 'click', function () {
			navigator.clipboard.writeText( testo ).then( function () {
				b.textContent = 'Copiato';
				setTimeout( function () { b.textContent = 'Copia'; }, 1600 );
			} );
		} );
		p.appendChild( b );
	} );
}() );
