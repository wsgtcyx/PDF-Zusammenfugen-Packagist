<?php

declare(strict_types=1);

namespace Pdfzus\PdfMerge\Cli;

use InvalidArgumentException;
use Pdfzus\PdfMerge\PdfMerger;
use Throwable;

final class Application
{
  public function __construct(private readonly PdfMerger $merger)
  {
  }

  /**
   * @param list<string> $argv
   */
  public function run(array $argv): int
  {
    $args = array_slice($argv, 1);

    if ($this->containsHelpFlag($args)) {
      $this->printHelp();
      return 0;
    }

    [$output, $inputs, $parseError] = $this->parseArgs($args);

    if ($parseError !== null) {
      fwrite(STDERR, "Fehler: {$parseError}" . PHP_EOL);
      $this->printHelp();
      return 2;
    }

    try {
      $result = $this->merger->merge($inputs, $output);
      fwrite(STDOUT, "Merged PDF erstellt: {$result}" . PHP_EOL);
      return 0;
    } catch (InvalidArgumentException $e) {
      fwrite(STDERR, "Fehler: {$e->getMessage()}" . PHP_EOL);
      return 2;
    } catch (Throwable $e) {
      fwrite(STDERR, "Unerwarteter Fehler: {$e->getMessage()}" . PHP_EOL);
      return 1;
    }
  }

  /**
   * @param list<string> $args
   * @return array{0:string,1:list<string>,2:?string}
   */
  private function parseArgs(array $args): array
  {
    $output = "";
    $inputs = [];

    for ($i = 0, $len = count($args); $i < $len; $i++) {
      $arg = $args[$i];

      if ($arg === "-o" || $arg === "--output") {
        $next = $args[$i + 1] ?? null;
        if ($next === null || str_starts_with($next, "-")) {
          return ["", [], "Parameter -o/--output braucht einen Wert."];
        }
        $output = $next;
        $i++;
        continue;
      }

      if (str_starts_with($arg, "-")) {
        return ["", [], "Unbekannter Parameter: {$arg}"];
      }

      $inputs[] = $arg;
    }

    if ($output === "") {
      return ["", [], "Output-Datei fehlt (-o oder --output)."];
    }

    if (count($inputs) < 2) {
      return ["", [], "Mindestens zwei Input-PDFs sind erforderlich."];
    }

    return [$output, $inputs, null];
  }

  /**
   * @param list<string> $args
   */
  private function containsHelpFlag(array $args): bool
  {
    return in_array("-h", $args, true) || in_array("--help", $args, true);
  }

  private function printHelp(): void
  {
    $help = <<<TXT
Verwendung:
  pdfzus-merge -o <output.pdf> <input1.pdf> <input2.pdf> [input3.pdf ...]

Beispiele:
  pdfzus-merge -o merged.pdf a.pdf b.pdf
  pdfzus-merge --output out/gesamt.pdf teil1.pdf teil2.pdf teil3.pdf
TXT;

    fwrite(STDOUT, $help . PHP_EOL);
  }
}
