# pdf-zusammenfuegen-cli

`pdf-zusammenfuegen-cli` ist ein praktisches PHP-Paket, um mehrere PDFs in definierter Reihenfolge zusammenzufuegen.

Homepage: https://pdfzus.de/

## Features

- Mehrere PDFs in exakter Reihenfolge zusammenfuegen
- Nutzt FPDI/FPDF fuer stabile PDF-Ausgabe
- CLI fuer Terminal-Workflows
- Klare Input-Validierung und nachvollziehbare Exit-Codes

## Installation

```bash
composer require pdfzus/pdf-zusammenfuegen-cli
```

## CLI Nutzung

```bash
pdfzus-merge -o merged.pdf a.pdf b.pdf c.pdf
```

## PHP Nutzung

```php
<?php

declare(strict_types=1);

use Pdfzus\PdfMerge\PdfMerger;

$merger = new PdfMerger();
$out = $merger->merge(["a.pdf", "b.pdf"], "merged.pdf");

echo $out . PHP_EOL;
```

## Exit-Codes

- `0`: Erfolg
- `2`: Ungueltige Eingaben
- `1`: Unerwarteter Laufzeitfehler

## Lokale Entwicklung

```bash
composer install
composer validate --strict
composer test
./bin/pdfzus-merge --help
```
