# adt/mpdf

mPDF that reaches nothing outside of the document.

```
composer require adt/mpdf
```

```php
$mpdf = \ADT\Mpdf\MpdfFactory::create([
	'tempDir' => $tempDir,
	'format' => 'A4',
]);
```

`MpdfFactory::create()` takes the usual mPDF config and adds:

- `whitelistStreamWrappers => []` - no `http://`, `file://`, `php://` ... in an img src or CSS `url()`
  (default of mPDF is `['http', 'https', 'file']`). `data:` URIs need no wrapper and keep working.
- `exposeVersion => false` - the `X-Generator` header without the exact version. mPDF sends the header
  itself on `Output()` with `Destination::INLINE` / `DOWNLOAD`; to drop it entirely, buffer the output
  and call `header_remove('X-Generator')` before sending the body.
- `OfflineHttpClient` - the HTTP client of mPDF answers 403 to everything.

Both can be overridden by the config, the client cannot.

## Why the client

`whitelistStreamWrappers` blocks only schemes PHP has a stream wrapper for. Any other scheme goes on to
the HTTP client of mPDF and the default one hands it to curl, which supports many more:

```html
<img src="gopher://redis:6379/_FLUSHALL">
<div style="background-image: url(dict://memcached:11211/stats)"></div>
```

Rendering such HTML connects to the host and sends the bytes after the path - SSRF into the internal
network. It applies whenever the HTML can contain anything from a user (names, notes, rich text,
an uploaded SVG ...). With `OfflineHttpClient` mPDF only logs the failed fetch and renders the document
without the image.

Images of the document have to be `data:` URIs or local files then (a local file needs its wrapper,
e.g. `'whitelistStreamWrappers' => ['file']`, or a plain path).

Own construction of mPDF can use just the client:

```php
$mpdf = new \Mpdf\Mpdf($config, \ADT\Mpdf\OfflineHttpClient::createContainer());
```

## Tests

```
composer test
```

The test renders `gopher://` and `dict://` references to a local socket and checks nothing connected
(and that mPDF without the client does connect).
