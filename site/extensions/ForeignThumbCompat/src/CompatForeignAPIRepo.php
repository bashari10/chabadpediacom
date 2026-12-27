<?php
namespace MediaWiki\Extension\ForeignThumbCompat;

use ForeignAPIRepo;

class CompatForeignAPIRepo extends ForeignAPIRepo {
	/** @inheritDoc */
	protected $fileFactory = [ CompatForeignAPIFile::class, 'newFromTitle' ];
}
