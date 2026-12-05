<?php

declare(strict_types=1);

use ADT\Mpdf\MpdfFactory;
use Mpdf\Mpdf;
use Tester\Assert;

require __DIR__ . '/bootstrap.php';


// A server the document would reach. The connection waits in its backlog, so it can be
// checked after rendering without answering.
$server = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($server, false);

$connected = function () use ($server): bool {
	$connection = @stream_socket_accept($server, 0);
	if ($connection) {
		fclose($connection);
	}

	return (bool) $connection;
};

// gopher:// has no PHP stream wrapper, so whitelistStreamWrappers does not block it
$html = '<p>Text</p><img src="gopher://' . $address . '/_PING"><div style="background-image: url(dict://' . $address . '/info)">x</div>';
$config = ['tempDir' => tempDir(), 'curlTimeout' => 1, 'curlExecutionTimeout' => 1];


test('mPDF of the factory connects nowhere and still renders the document', function () use ($html, $config, $connected) {
	$mpdf = MpdfFactory::create($config);
	$mpdf->WriteHTML($html);

	Assert::true(str_starts_with($mpdf->Output('', 'S'), '%PDF'));
	Assert::false($connected());
});


test('without it whitelistStreamWrappers alone lets mPDF connect', function () use ($html, $config, $connected) {
	if (!in_array('gopher', curl_version()['protocols'], true)) {
		Tester\Environment::skip('curl without gopher');
	}

	$mpdf = new Mpdf($config + MpdfFactory::DEFAULT_CONFIG);
	$mpdf->WriteHTML($html);
	$mpdf->Output('', 'S');

	Assert::true($connected());
});


test('config overrides the defaults', function () {
	$mpdf = MpdfFactory::create(['tempDir' => tempDir(), 'exposeVersion' => true]);

	Assert::true($mpdf->exposeVersion);
	Assert::same([], $mpdf->whitelistStreamWrappers);
});
