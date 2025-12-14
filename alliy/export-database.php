<?php
/**
 * Database Export Tool for InfinityFree Deployment
 * This script exports the entire aljumahtz_school database as SQL
 */

include 'config/db_config.php';

// Get database name from config
$dbname = 'aljumahtz_school';

// Create database backup
$backup_file = 'aljumahtz_backup_' . date('Y-m-d_H-i-s') . '.sql';

// Get all tables
$tables = array();
$result = $conn->query("SHOW TABLES FROM `$dbname`");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }
}

// Start building SQL backup
$sql_backup = "-- Aljumahtz School Database Backup\n";
$sql_backup .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql_backup .= "-- For: if0_40558878_aljumahtz\n\n";

// Add drop database and create database
$sql_backup .= "CREATE DATABASE IF NOT EXISTS `if0_40558878_aljumahtz`;\n";
$sql_backup .= "USE `if0_40558878_aljumahtz`;\n\n";

// Backup each table
foreach ($tables as $table) {
    // Drop table if exists
    $sql_backup .= "DROP TABLE IF EXISTS `$table`;\n";
    
    // Get create table statement
    $create_result = $conn->query("SHOW CREATE TABLE `$dbname`.`$table`");
    if ($create_result) {
        $create_row = $create_result->fetch_row();
        $sql_backup .= $create_row[1] . ";\n\n";
    }
    
    // Get table data
    $data_result = $conn->query("SELECT * FROM `$dbname`.`$table`");
    if ($data_result && $data_result->num_rows > 0) {
        // Get column names
        $fields = array();
        $field_result = $conn->query("SHOW COLUMNS FROM `$dbname`.`$table`");
        while ($field_row = $field_result->fetch_row()) {
            $fields[] = '`' . $field_row[0] . '`';
        }
        
        $columns = implode(', ', $fields);
        $sql_backup .= "INSERT INTO `$table` ($columns) VALUES\n";
        
        $row_count = 0;
        while ($data_row = $data_result->fetch_assoc()) {
            $values = array();
            foreach ($data_row as $value) {
                if ($value === null) {
                    $values[] = 'NULL';
                } else {
                    $values[] = "'" . $conn->real_escape_string($value) . "'";
                }
            }
            
            $sql_backup .= "(" . implode(', ', $values) . ")";
            
            if ($row_count < $data_result->num_rows - 1) {
                $sql_backup .= ",\n";
            } else {
                $sql_backup .= ";\n\n";
            }
            $row_count++;
        }
    }
}

// Close connection
$conn->close();

// Output as download
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="' . $backup_file . '"');
header('Content-Length: ' . strlen($sql_backup));

echo $sql_backup;
?>
