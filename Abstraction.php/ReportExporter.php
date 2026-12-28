<?php

abstract class ReportExporter implements Exportable
{
    protected $title;
    private $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    public abstract function formatHeader(array $columns);
    public abstract function formatRow(array $row);

    public abstract function formatFooter(int $count);

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = [];

        $output[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output[] = $this->formatRow($row);
        }

        $output[] = $this->formatFooter(count($rows));

        return implode("\n", $output);
    }
}