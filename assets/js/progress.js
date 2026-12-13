/* Novelette: reading progress bar for single stories. */
( function () {
	var story = document.querySelector( '.novelette-story' );
	if ( ! story ) {
		return;
	}
	var bar = document.createElement( 'div' );
	bar.className = 'novelette-progress';
	bar.setAttribute( 'aria-hidden', 'true' );
	bar.appendChild( document.createElement( 'span' ) );
	document.body.appendChild( bar );

	var ticking = false;
	function update() {
		var rect = story.getBoundingClientRect();
		var total = rect.height - window.innerHeight * 0.6;
		var read = Math.min( Math.max( -rect.top + window.innerHeight * 0.4, 0 ), Math.max( total, 1 ) );
		bar.style.setProperty( '--novelette-progress', ( read / Math.max( total, 1 ) ).toFixed( 4 ) );
		ticking = false;
	}
	function onScroll() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	update();
}() );
