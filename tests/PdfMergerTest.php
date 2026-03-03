<?php

declare(strict_types=1);

namespace Pdfzus\PdfMerge\Tests;

use InvalidArgumentException;
use Pdfzus\PdfMerge\PdfMerger;
use PHPUnit\Framework\TestCase;
use setasign\Fpdi\Fpdi;

final class PdfMergerTest extends TestCase
{
  public function testMergeCreatesPdfWithExpectedPageCount(): void
  {
    $tmp = sys_get_temp_dir() . "/pdfzus-packagist-" . uniqid();
    mkdir($tmp, 0777, true);

    $a = $tmp . "/a.pdf";
    $b = $tmp . "/b.pdf";
    $out = $tmp . "/merged.pdf";

    $this->createPdf($a, 1);
    $this->createPdf($b, 2);

    $merger = new PdfMerger();
    $result = $merger->merge([$a, $b], $out);

    self::assertSame($out, $result);
    self::assertFileExists($out);

    $reader = new Fpdi();
    $pageCount = $reader->setSourceFile($out);
    self::assertSame(3, $pageCount);
  }

  public function testMergeRequiresAtLeastTwoInputs(): void
  {
    $merger = new PdfMerger();

    $this->expectException(InvalidArgumentException::class);
    $merger->merge(["one.pdf"], "out.pdf");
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
