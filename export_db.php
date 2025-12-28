<?php
require_once 'config/db.php';

// output file
$backupFile = 'database_data.sql';
$handle = fopen($backupFile, 'w');

// Tables to export data from
$tables = ['users', 'movies', 'theatres', 'shows', 'bookings', 'reviews'];

fwrite($handle, "-- Database Export: " . date('Y-m-d H:i:s') . "\n");
fwrite($handle, "-- This file contains data for the movie booking system.\n\n");

foreach ($tables as $table) {
    $stmt = $pdo->query("SELECT * FROM $table");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) > 0) {
        fwrite($handle, "-- Data for table `$table`\n");
        
        foreach ($rows as $row) {
            $cols = array_keys($row);
            $vals = array_values($row);

            $quotedVals = array_map(function($val) use ($pdo) {
                if ($val === null) return 'NULL';
                return $pdo->quote($val);
            }, $vals);

            $sql = "INSERT INTO `$table` (`" . implode('`, `', $cols) . "`) VALUES (" . implode(', ', $quotedVals) . ");\n";
            fwrite($handle, $sql);
        }
        fwrite($handle, "\n");
        echo "Exported " . count($rows) . " rows from $table.\n";
    } else {
        echo "No data in $table.\n";
    }
}

fclose($handle);
echo "\nSuccess! Data exported to: " . realpath($backupFile);
?>
