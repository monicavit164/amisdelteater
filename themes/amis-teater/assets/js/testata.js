/**
 * Menu fisso (tema 1.7.0, prototipo prototipi/menu-fisso.html, variante B).
 *
 * - Appena si scorre la barra si abbassa (classe amis-ridotta).
 * - In Home, finché si è sul sipario la barra resta trasparente e senza logo;
 *   dopo il sipario diventa chiara e mostra il logo (classe amis-solida).
 * - Sul telefono (menu a scomparsa, sotto i 980 px) scorrendo verso il basso
 *   la barra si nasconde e ricompare appena si torna un po' su (classe amis-via).
 *
 * Per sapere quando si è superato il punto giusto usa un IntersectionObserver
 * (niente calcoli a ogni movimento); lo scorrimento serve solo alla variante
 * del telefono ed è limitato a un controllo per fotogramma.
 */
( function () {
	var barra = document.querySelector( '.amis-barra' );
	if ( ! barra || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	var sipario = barra.classList.contains( 'amis-testata-sipario' ) ? document.querySelector( '.amis-sipario' ) : null;

	// Un punto invisibile nella pagina: quando esce dallo schermo verso l'alto, la barra cambia.
	var spia = document.createElement( 'div' );
	spia.setAttribute( 'aria-hidden', 'true' );
	spia.style.cssText = 'position:absolute;left:0;width:1px;height:1px;pointer-events:none;';
	document.body.appendChild( spia );

	function posiziona() {
		var y = 40;
		if ( sipario ) {
			y = sipario.getBoundingClientRect().bottom + window.scrollY - barra.offsetHeight;
		}
		spia.style.top = Math.max( 1, Math.round( y ) ) + 'px';
	}
	posiziona();
	window.addEventListener( 'resize', posiziona );
	window.addEventListener( 'load', posiziona );

	new IntersectionObserver( function ( voci ) {
		var oltre = ! voci[ 0 ].isIntersecting && voci[ 0 ].boundingClientRect.top < 0;
		barra.classList.toggle( 'amis-ridotta', oltre );
		if ( sipario ) {
			barra.classList.toggle( 'amis-solida', oltre );
		}
	} ).observe( spia );

	// Telefono: si nasconde scorrendo verso il basso, ricompare scorrendo verso l'alto.
	var telefono = window.matchMedia( '(max-width: 979px)' );
	var ultimo = window.scrollY;
	var inAttesa = false;

	window.addEventListener( 'scroll', function () {
		if ( inAttesa ) {
			return;
		}
		inAttesa = true;
		window.requestAnimationFrame( function () {
			var y = window.scrollY;
			if ( ! telefono.matches || barra.querySelector( '.is-menu-open' ) ) {
				barra.classList.remove( 'amis-via' );
				ultimo = y;
			} else if ( Math.abs( y - ultimo ) > 6 ) {
				var soglia = sipario ? sipario.offsetHeight : barra.offsetHeight * 2;
				barra.classList.toggle( 'amis-via', y > ultimo && y > soglia );
				ultimo = y;
			}
			inAttesa = false;
		} );
	}, { passive: true } );

	// Chi naviga con la tastiera ritrova sempre la barra.
	barra.addEventListener( 'focusin', function () {
		barra.classList.remove( 'amis-via' );
	} );
}() );
