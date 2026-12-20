/**
 * SocietyPress: PDF preview pictures made in the browser.
 *
 * WHY: WordPress shows a picture of a PDF's first page only when the web
 * server has Imagick and Ghostscript. Many hosts have neither, and every PDF
 * then appears as a plain document icon. When that is so, the volunteer's own
 * browser draws page one with PDF.js and sends the picture to the site, which
 * stores it exactly where WordPress would have.
 *
 * It runs for PDFs as they finish uploading, and works through PDFs uploaded
 * earlier a few at a time on each admin page, so a library of old PDFs fills
 * in without anyone doing anything.
 */
( function () {
	'use strict';

	var cfg = window.spPdfPreview || {};
	var lib = null;
	var queue = Promise.resolve();
	var started = {};

	function loadLibrary() {
		if ( ! lib ) {
			// Loaded only when there is a PDF to draw, so ordinary admin pages
			// never download the 1.8 MB library.
			lib = import( cfg.lib ).then( function ( pdfjs ) {
				pdfjs.GlobalWorkerOptions.workerSrc = cfg.worker;
				return pdfjs;
			} );
		}
		return lib;
	}

	function drawFirstPage( url ) {
		var task = null;
		return loadLibrary().then( function ( pdfjs ) {
			task = pdfjs.getDocument( { url: url, isEvalSupported: false } );
			return task.promise;
		} ).then( function ( doc ) {
			return doc.getPage( 1 ).then( function ( page ) {
				// The same width WordPress gives server-made previews.
				var scale = Math.min( 4, cfg.width / page.getViewport( { scale: 1 } ).width );
				var viewport = page.getViewport( { scale: scale } );
				var canvas = document.createElement( 'canvas' );
				canvas.width = Math.floor( viewport.width );
				canvas.height = Math.floor( viewport.height );
				return page.render( { canvas: canvas, viewport: viewport, background: '#ffffff' } ).promise.then( function () {
					// Frees the PDF's memory before the next one starts.
					task.destroy();
					return new Promise( function ( resolve, reject ) {
						canvas.toBlob( function ( blob ) {
							if ( blob ) {
								resolve( blob );
							} else {
								reject( new Error( 'no image' ) );
							}
						}, 'image/jpeg', 0.85 );
					} );
				} );
			} );
		} );
	}

	function send( id, blob ) {
		var data = new FormData();
		data.append( 'action', 'sp_save_pdf_preview' );
		data.append( '_ajax_nonce', cfg.nonce );
		data.append( 'attachment_id', id );
		if ( blob ) {
			data.append( 'preview', blob, 'preview.jpg' );
		} else {
			// A PDF that cannot be drawn is marked so it is not retried forever.
			data.append( 'failed', '1' );
		}
		return fetch( cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( r ) {
			return r.json();
		} );
	}

	function showNewPicture( id ) {
		var media = window.wp && window.wp.media;
		if ( media && media.model && media.model.Attachment ) {
			var attachment = media.model.Attachment.get( id );
			if ( attachment && attachment.fetch ) {
				attachment.fetch();
			}
		}
	}

	/**
	 * Make the preview for one PDF. Resolves when it is saved, or quietly when
	 * it could not be made. One at a time, so a big batch never swamps the page.
	 */
	function make( id, url ) {
		id = parseInt( id, 10 );
		if ( ! id || ! url ) {
			return Promise.resolve();
		}
		if ( ! started[ id ] ) {
			started[ id ] = queue = queue.then( function () {
				return drawFirstPage( url ).then( function ( blob ) {
					return send( id, blob );
				}, function ( err ) {
					window.console && console.warn( 'SocietyPress PDF preview, attachment ' + id + ':', err );
					// Only a PDF that is itself unreadable is marked as failed.
					// Anything else (a dropped connection, a browser hiccup)
					// is simply tried again on a later page.
					if ( err && /^(InvalidPDF|Password|MissingPDF)Exception$/.test( err.name || '' ) ) {
						return send( id, null );
					}
				} ).then( function () {
					showNewPicture( id );
				} );
			} ).catch( function () {} );
		}
		return started[ id ];
	}

	window.spPdfPreview = Object.assign( cfg, { make: make } );

	function watchUploads() {
		var uploader = window.wp && window.wp.Uploader;
		if ( ! uploader || ! uploader.queue || ! uploader.queue.on ) {
			return;
		}
		uploader.queue.on( 'change:uploading', function ( attachment ) {
			var sizes = attachment.get( 'sizes' );
			if ( ! attachment.get( 'uploading' ) && 'application/pdf' === attachment.get( 'mime' ) && ! ( sizes && sizes.full ) ) {
				make( attachment.get( 'id' ), attachment.get( 'url' ) );
			}
		} );
	}

	window.addEventListener( 'load', function () {
		watchUploads();
		( cfg.pending || [] ).forEach( function ( pdf ) {
			make( pdf.id, pdf.url );
		} );
	} );
}() );
