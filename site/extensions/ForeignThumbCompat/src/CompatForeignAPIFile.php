<?php
namespace MediaWiki\Extension\ForeignThumbCompat;

use ForeignAPIFile;
use MediaHandler;
use MediaWiki\Title\Title;

class CompatForeignAPIFile extends ForeignAPIFile {
	/**
	 * Same as the parent, which hardcodes "new self".
	 * @inheritDoc
	 */
	public static function newFromTitle( Title $title, $repo ) {
		$data = $repo->fetchImageQuery( [
			'titles' => 'File:' . $title->getDBkey(),
			'prop' => 'imageinfo',
			'iiprop' => self::getProps(),
			'iimetadataversion' => MediaHandler::getMetadataVersion(),
			'iiextmetadatamultilang' => 1,
		] );
		$info = $repo->getImageInfo( $data );
		if ( !$info ) {
			return null;
		}
		$last = count( $data['query']['redirects'] ?? [] ) - 1;
		if ( $last >= 0 ) {
			$img = new self( Title::newFromText( $data['query']['redirects'][$last]['to'] ), $repo, $info, true );
			$img->redirectedFrom( $title->getDBkey() );
			return $img;
		}
		return new self( $title, $repo, $info, true );
	}

	/** @inheritDoc */
	public function getThumbUrlFromInfo( $width, $height, &$result = null, $otherParams = '' ) {
		$url = parent::getThumbUrlFromInfo( $width, $height, $result, $otherParams );
		if ( $url !== false || $width <= 0 ) {
			return $url;
		}
		// The remote wiki does not know thumburls: ask for this exact size, as 1.43.1 did.
		$info = $this->repo->getImageInfo( $this->repo->fetchImageQuery( [
			'titles' => 'File:' . $this->getName(),
			'prop' => 'imageinfo',
			'iiprop' => 'url|timestamp',
			'iiurlwidth' => $width,
			'iiurlparam' => $otherParams,
		] ) );
		if ( !$info || !isset( $info['thumburl'] ) ) {
			return false;
		}
		$result = [ 'timestamp' => $info['timestamp'] ];
		return $info['thumburl'];
	}
}
