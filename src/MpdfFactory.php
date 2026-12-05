<?php

declare(strict_types=1);

namespace ADT\Mpdf;

use Mpdf\Mpdf;

final class MpdfFactory
{
	/** Overridable by the config passed to create(). */
	public const DEFAULT_CONFIG = [
		// Default is ['http', 'https', 'file'] - an img src could read the internal network or
		// local files. `data:` URIs need no wrapper, they keep working.
		'whitelistStreamWrappers' => [],
		// The X-Generator header without the exact version of mPDF.
		'exposeVersion' => false,
	];

	/**
	 * mPDF that fetches nothing: images and stylesheets of the document have to be `data:`
	 * URIs or local files (with a wrapper allowed in `whitelistStreamWrappers`).
	 */
	public static function create(array $config = []): Mpdf
	{
		return new Mpdf($config + self::DEFAULT_CONFIG, OfflineHttpClient::createContainer());
	}
}
