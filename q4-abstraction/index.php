<?php
// Name: Bright Bortey Sackey | Student ID: 22468444 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exporters.php';

chdir(__DIR__); // keep the output folder inside this question's folder

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 88],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 74],
    ['Student ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
