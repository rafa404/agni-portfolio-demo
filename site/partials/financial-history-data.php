<?php
// Illustrative labels only. This site contains no investor documents.
$archive = [];
$topics = ['Annual Report', 'Notice', 'Financial Statement', 'AGM', 'Proxy', 'Dividend'];
foreach (range(2026, 2012) as $year) {
    foreach ($topics as $i => $topic) {
        $archive[$year][] = [
            'date' => sprintf('01.%02d.%04d', 12 - $i, $year),
            'title' => "Sample $topic for $year",
        ];
    }
}
return $archive;
