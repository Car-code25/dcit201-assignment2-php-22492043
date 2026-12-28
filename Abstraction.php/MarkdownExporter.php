<?php

class MarkdownExporter
{


    public function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n| " . implode(" | ", $columns) . " |\n| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
    }

    public function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function formatFooter(int $count): string
    {
        return "\nTotal rows: " . $count;
    }

    public function getExtension(): string
    {
        return "md";
    }


}