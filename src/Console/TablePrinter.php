<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Console;

use Symfony\Component\Console\Output\OutputInterface;

/**
 * Table Printer Utility
 * 
 * Formats and prints data in table format to the console.
 */
final class TablePrinter
{
    private OutputInterface $output;

    public function __construct(OutputInterface $output)
    {
        $this->output = $output;
    }

    /**
     * Print a table with headers and rows
     * 
     * @param array<string> $headers
     * @param array<array<string>> $rows
     */
    public function print(array $headers, array $rows): void
    {
        if (empty($headers) || empty($rows)) {
            return;
        }

        $columnWidths = $this->calculateColumnWidths($headers, $rows);

        $this->printSeparator($columnWidths);
        $this->printRow($headers, $columnWidths, true);
        $this->printSeparator($columnWidths);

        foreach ($rows as $row) {
            $this->printRow($row, $columnWidths);
        }

        $this->printSeparator($columnWidths);
    }

    /**
     * Calculate maximum width for each column
     * 
     * @param array<string> $headers
     * @param array<array<string>> $rows
     * @return array<int>
     */
    private function calculateColumnWidths(array $headers, array $rows): array
    {
        $widths = array_map('strlen', $headers);

        foreach ($rows as $row) {
            foreach ($row as $index => $cell) {
                $widths[$index] = max($widths[$index] ?? 0, strlen($cell));
            }
        }

        return $widths;
    }

    /**
     * Print table separator
     * 
     * @param array<int> $columnWidths
     */
    private function printSeparator(array $columnWidths): void
    {
        $separator = '+';

        foreach ($columnWidths as $width) {
            $separator .= str_repeat('-', $width + 2) . '+';
        }

        $this->output->writeln(Color::gray($separator));
    }

    /**
     * Print a table row
     * 
     * @param array<string> $cells
     * @param array<int> $columnWidths
     */
    private function printRow(array $cells, array $columnWidths, bool $isHeader = false): void
    {
        $row = '|';

        foreach ($cells as $index => $cell) {
            $width = $columnWidths[$index] ?? 0;
            $paddedCell = str_pad($cell, $width);

            if ($isHeader) {
                $row .= ' ' . Color::bold($paddedCell) . ' |';
            } else {
                $row .= ' ' . $paddedCell . ' |';
            }
        }

        $this->output->writeln($row);
    }

    /**
     * Print a simple key-value table
     * 
     * @param array<string, string> $data
     */
    public function printKeyValue(array $data): void
    {
        if (empty($data)) {
            return;
        }

        $maxKeyLength = max(array_map('strlen', array_keys($data)));

        foreach ($data as $key => $value) {
            $paddedKey = str_pad($key, $maxKeyLength);
            $this->output->writeln(
                Color::cyan($paddedKey) . ' : ' . $value
            );
        }
    }
}
