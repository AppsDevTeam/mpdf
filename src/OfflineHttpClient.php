<?php

declare(strict_types=1);

namespace ADT\Mpdf;

use Mpdf\Container\SimpleContainer;
use Mpdf\Http\ClientInterface;
use Mpdf\PsrHttpMessageShim\Response;
use Psr\Http\Message\RequestInterface;

/**
 * HTTP client of mPDF that never fetches anything.
 *
 * `whitelistStreamWrappers => []` blocks only schemes PHP has a stream wrapper for (http, ftp,
 * file, php ...). Any other scheme in an img src or CSS url() - gopher://, dict://, ldap://,
 * smb://, telnet:// - goes on to this client, and the default one passes it to curl, which
 * connects: `gopher://redis:6379/_FLUSHALL` sends the command to an internal Redis.
 *
 * Answers 403 instead of throwing: mPDF only logs a failed response and skips the image, so
 * the document is still rendered, just without it.
 */
final class OfflineHttpClient implements ClientInterface
{
	/** Service container of mPDF with this client, the second argument of `new Mpdf()`. */
	public static function createContainer(): SimpleContainer
	{
		return new SimpleContainer(['httpClient' => new self()]);
	}

	public function sendRequest(RequestInterface $request): Response
	{
		return new Response(403);
	}
}
