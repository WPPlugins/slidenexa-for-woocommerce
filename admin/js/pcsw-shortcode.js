document.addEventListener( 'click', function( event ){
    
    // Select the shortcode when its input is clicked.
    const shortCodeInput = event.target.closest( '.pcsw-shortcode-input' );

    if( shortCodeInput ){
        shortCodeInput.select();
    }

    // Copy the shortcode when the button is clicked.
    const copyButton = event.target.closest( '.pcsw-copy-shortcode' );

    if( copyButton ){
        const metaBox = copyButton.closest( '.inside' );
        const input = metaBox
            ? metaBox.querySelector( '.pcsw-shortcode-input' )
            : null ;

        if( input ){
            input.select();
            
            if( navigator.clipboard && window.isSecureContext ){
                navigator.clipboard.writeText( input.value );
            }
        }
    }
});