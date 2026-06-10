<?php

$db = new SQLite3('bloodbank.db');

$db->exec("
CREATE TABLE IF NOT EXISTS donors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    age INTEGER,
    gender TEXT,
    blood_group TEXT,
    phone TEXT,
    address TEXT
)
");

echo "Database and table created successfully!";

?>