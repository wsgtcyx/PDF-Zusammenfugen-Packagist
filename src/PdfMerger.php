<?php

declare(strict_types=1);

namespace Pdfzus\PdfMerge;

use InvalidArgumentException;
use RuntimeException;
use setasign\Fpdi\Fpdi;

final class PdfMerger
{
  /**
   * @param list<string> $inputs
   */
  public function merge(array $inputs, string $output): string
  {
    if (count($inputs) < 2) {
      throw new InvalidArgumentException("Mindestens zwei Input-PDFs sind erforderlich.");
    }

    $normalizedInputs = [];
    foreach ($inputs as $rawPath) {
      $path = trim($rawPath);
      if ($path == "") {
        throw new InvalidArgumentException("Leerer Dateipfad ist nicht erlaubt.");
      }
      if (!is_file($path)) {
        throw new InvalidArgumentException("Input-Datei existiert nicht: {$path}");
      }
      if (strtolower((string) pathinfo($path, PATHINFO_EXTENSION)) !== "pdf") {
        throw new InvalidArgumentException("Input ist keine PDF-Datei: {$path}");
      }
      $normalizedInputs[] = $path;
    }

    if (strtolower((string) pathinfo($output, PATHINFO_EXTENSION)) !== "pdf") {
      throw new InvalidArgumentException("Output-Datei muss auf .pdf enden.");
    }

    $outputDir = dirname($output);
    if ($outputDir !== "." && !is_dir($outputDir)) {
      if (!mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Output-Verzeichnis konnte nicht erstellt werden: {$outputDir}");
      }
    }

    $pdf = new Fpdi();

    foreach ($normalizedInputs as $inputPath) {
      $pageCount = $pdf->setSourceFile($inputPath);

      for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
        $templateId = $pdf->importPage($pageNo);
        $size = $pdf->getTemplateSize($templateId);

        $orientation = $size["orientation"] ?? ((float) $size["width"] > (float) $size["height"] ? "L" : "P");
        $pdf->AddPage($orientation, [(float) $size["width"], (float) $size["height"]]);
        $pdf->useTemplate($templateId);
      }
    }

    $pdf->Output("F", $output);

    if (!is_file($output)) {
      throw new RuntimeException("Output-Datei wurde nicht erstellt.");
    }

    return $output;
  }
}
