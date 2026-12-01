<?php

use MediaWiki\Content\Content;
use MediaWiki\Output\OutputPage;
use MediaWiki\Parser\ParserOutput;
use MediaWiki\Title\Title;

class MagicNoCacheHooks {

	/**
	 * Register __NOCACHE__ as a behavior switch. Both the legacy parser and
	 * Parsoid remove it from the output and set a 'nocache' page property on
	 * any page that uses it.
	 *
	 * @param string[] &$doubleUnderscoreIDs
	 */
	public static function onGetDoubleUnderscoreIDs( array &$doubleUnderscoreIDs ) {
		$doubleUnderscoreIDs[] = 'nocache';
	}

	/**
	 * Keep pages that use __NOCACHE__ out of the parser cache.
	 *
	 * @param Content $content
	 * @param Title $title
	 * @param ParserOutput $parserOutput
	 */
	public static function onContentAlterParserOutput(
		Content $content, Title $title, ParserOutput $parserOutput
	) {
		if ( $parserOutput->getPageProperty( 'nocache' ) !== null ) {
			$parserOutput->updateCacheExpiry( 0 );
		}
	}

	/**
	 * Keep pages that use __NOCACHE__ out of the browser cache.
	 *
	 * @param OutputPage $out
	 * @param ParserOutput $parserOutput
	 */
	public static function onOutputPageParserOutput( OutputPage $out, ParserOutput $parserOutput ) {
		if ( $parserOutput->getPageProperty( 'nocache' ) !== null ) {
			$out->disableClientCache();
		}
	}

}
