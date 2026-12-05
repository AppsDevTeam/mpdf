<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

Tester\Environment::setup();
Tester\Environment::setupFunctions();


/** Directory of mPDF's temporary files - the default one is in vendor/. */
function tempDir(): string
{
	return sys_get_temp_dir() . '/adt-mpdf-tests';
}
