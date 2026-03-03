<?php

declare(strict_types=1);

namespace Pdfzus\PdfMerge\Tests;

use Pdfzus\PdfMerge\Cli\Application;
use Pdfzus\PdfMerge\PdfMerger;
use PHPUnit\Framework\TestCase;

final class ApplicationTest extends TestCase
{
  public function testRunCreatesOutputPdf(): void
  {
    $tmp = sys_get_temp_dir() . "/pdfzus-packagist-cli-" . uniqid();
    mkdir($tmp, 0777, true);

    $a = $tmp . "/a.pdf";
    $b = $tmp . "/b.pdf";
    $out = $tmp . "/out.pdf";

    $this->createPdf($a, 1);
    $this->createPdf($b, 1);

    $app = new Application(new PdfMerger());
    $code = $app->run(["pdfzus-merge", "-o", $out, $a, $b]);

    self::assertSame(0, $code);
    self::assertFileExists($out);
  }

  public function testRunFailsOnMissingOutput(): void
  {
    $app = new Application(new PdfMerger());

    $code = $app->run(["pdfzus-merge", "a.pdf", "b.pdf"]);

    self::assertSame(2, $code);
  }

  private function createPdf(string $path, int $pages): void
  {
    $pdf = new \FPDF();
    for ($i = 0; $i < $pages; $i++) {
      $pdf->AddPage();
      $pdf->SetFont("Arial", "", 12);
      $pdf->Cell(0, 10, "Page " . ($i + 1));
    }
    $pdf->Output("F", $path);
  }
}
