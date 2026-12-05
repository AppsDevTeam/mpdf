<?php

declare(strict_types=1);

namespace ADT\Mpdf;

use Mpdf\Container\SimpleContainer;
use Mpdf\Http\ClientInterface;
use Mpdf\PsrHttpMessageShim\Response;
use Psr\Http\Message\RequestInterface;

/**
 * HTTP client of mPDF that never fetches anything - restricting stream wrappers does not cover
 * every way a reference in the rendered HTML can reach the network.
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
