<?php
function getDB() {
    $dbPath = __DIR__ . '/../db/meditrack.db';
    
    try {
        $db = new PDO('sqlite:' . $dbPath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON;');
        return $db;
    } catch (PDOException $e) {
        die(json_encode([
            'error' => 'Database connection failed: ' . $e->getMessage()
        ]));
    }
}