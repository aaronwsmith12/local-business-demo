const toggle = document.querySelector( '.fh-toggle' );
const nav = document.querySelector( '.fh-nav' );
toggle?.addEventListener( 'click', () => {
	const open = nav.classList.toggle( 'is-open' );
	toggle.setAttribute( 'aria-expanded', open );
} );
