<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Build the same self-referencing and translated links for XML and All in One SEO.
 *
 * @param string $url Original URL.
 * @return array List of language and location pairs.
 */
function wplng_sitemap_get_languages( $url ) {

	if ( empty( $url ) || ! wplng_url_is_translatable( $url ) ) {
		return array();
	}

	$language_website_id  = wplng_get_language_website_id();
	$languages_target_ids = wplng_get_languages_target_ids();

	if ( empty( $language_website_id ) || empty( $languages_target_ids ) ) {
		return array();
	}

	$languages = array(
		array(
			'language' => $language_website_id,
			'location' => $url,
		),
	);

	foreach ( $languages_target_ids as $language_id ) {
		$translated_url = wplng_url_translate( $url, $language_id );

		if ( ! empty( $translated_url ) && filter_var( $translated_url, FILTER_VALIDATE_URL ) ) {
			$languages[] = array(
				'language' => $language_id,
				'location' => $translated_url,
			);
		}
	}

	return $languages;
}


/**
 * Add hreflang links to an XML sitemap and optionally apply the wpLingua stylesheet.
 *
 * @param string $content Original XML content.
 * @return string
 */
function wplng_sitemap_add_hreflang_links( $content ) {

	if ( empty( $content )
		|| ! class_exists( 'DOMDocument' )
		|| ! wplng_get_language_website_id()
		|| ! wplng_get_languages_target_ids()
	) {
		return $content;
	}

	$dom                     = new DOMDocument( '1.0', 'UTF-8' );
	$dom->preserveWhiteSpace = false;
	$dom->formatOutput       = true;

	$previous = libxml_use_internal_errors( true );
	$loaded   = $dom->loadXML( $content, LIBXML_NONET );

	if ( ! $loaded && WPLNG_DEBUG_XML ) {
		foreach ( libxml_get_errors() as $error ) {
			error_log( 'wpLingua XML debug: ' . $error->message );
		}
	}

	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	if ( ! $loaded || ! in_array( $dom->documentElement->localName, array( 'urlset', 'sitemapindex' ), true ) ) {
		return $content;
	}

	if ( get_option( 'wplng_sitemap_xsl_override', false ) ) {
		$xsl_url = plugins_url( 'assets/sitemap.xsl', __DIR__ );
		$xsl     = $dom->createProcessingInstruction(
			'xml-stylesheet',
			'type="text/xsl" href="' . esc_url( $xsl_url ) . '"'
		);

		// Replace the provider's stylesheet, or add one if none was supplied.
		foreach ( $dom->childNodes as $node ) {
			if ( XML_PI_NODE === $node->nodeType && 'xml-stylesheet' === $node->target ) {
				$dom->removeChild( $node );
				break;
			}
		}

		$dom->insertBefore( $xsl, $dom->documentElement );
	}

	// Declare the XHTML namespace once, even on large sitemaps.
	$xhtml = 'http://www.w3.org/1999/xhtml';
	if ( 'urlset' === $dom->documentElement->localName && ! $dom->documentElement->hasAttribute( 'xmlns:xhtml' ) ) {
		$dom->documentElement->setAttributeNS( 'http://www.w3.org/2000/xmlns/', 'xmlns:xhtml', $xhtml );
	}

	$xpath = new DOMXPath( $dom );
	$xpath->registerNamespace( 'sm', 'http://www.sitemaps.org/schemas/sitemap/0.9' );
	$xpath->registerNamespace( 'xhtml', $xhtml );

	// Support sitemaps with and without a default namespace. Leave index entries alone.
	foreach ( $xpath->query( '/sm:urlset/sm:url | /urlset/url' ) as $url_node ) {
		$loc = $xpath->query( 'sm:loc | loc', $url_node )->item( 0 );

		if ( ! $loc ) {
			continue;
		}

		$languages = wplng_sitemap_get_languages( trim( $loc->textContent ) );

		// Keep any language alternatives already provided by the sitemap generator.
		$existing = array();
		foreach ( $xpath->query( 'xhtml:link[@rel="alternate"]', $url_node ) as $link ) {
			$existing[] = $link->getAttribute( 'hreflang' );
		}

		foreach ( $languages as $language ) {
			if ( in_array( $language['language'], $existing, true ) ) {
				continue;
			}

			$link = $dom->createElementNS( $xhtml, 'xhtml:link' );
			$link->setAttribute( 'rel', 'alternate' );
			$link->setAttribute( 'hreflang', $language['language'] );
			$link->setAttribute( 'href', esc_url_raw( $language['location'] ) );
			$url_node->appendChild( $link );
		}
	}

	$sitemap = $dom->saveXML();

	if ( empty( $sitemap ) ) {
		return $content;
	}

	return $sitemap . '<!-- XML Sitemap is made multilingual by wpLingua -->' . PHP_EOL;
}


/**
 * Add multilingual links to an All in One SEO post entry.
 */
function wplng_aioseo_filter_sitemap_post( $entry, $post_id ) {
	$languages = wplng_sitemap_get_languages( get_permalink( $post_id ) );

	if ( ! empty( $languages ) ) {
		$entry['language']  = $languages[0]['language'];
		$entry['languages'] = $languages;
	}

	return $entry;
}


/**
 * Add multilingual links to an All in One SEO term entry.
 */
function wplng_aioseo_filter_sitemap_term( $entry, $term_id ) {
	$term = get_term( $term_id );

	if ( is_wp_error( $term ) || empty( $term ) ) {
		return $entry;
	}

	$url = get_term_link( $term );

	if ( is_wp_error( $url ) ) {
		return $entry;
	}

	$languages = wplng_sitemap_get_languages( $url );

	if ( ! empty( $languages ) ) {
		$entry['language']  = $languages[0]['language'];
		$entry['languages'] = $languages;
	}

	return $entry;
}
