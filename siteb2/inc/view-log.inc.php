<?php
$logFile = 'log/' . (defined('PATH_LOG') ? PATH_LOG : 'path.log');

if (file_exists($logFile)) {
    $lines = file($logFile);
    if (!empty($lines)) {
        echo "<ol>\n";
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line);
            $dt = isset($parts[0]) ? (int)$parts[0] : 0;
            $page = $parts[1] ?? '';
            $ref = $parts[2] ?? '';
            $dateFormatted = date('d-m-Y H:i:s', $dt);
            echo "  <li>$dateFormatted - $page &rarr; $ref</li>\n";
        }
        echo "</ol>\n";
    } else {
        echo "<p>Журнал посещений пуст.</p>\n";
    }
} else {
    echo "<p>Файл журнала не найден.</p>\n";
}
