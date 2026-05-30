<?php
$db_hostname = getenv('DB_HOST')     ?: '127.0.0.1';
$db_database = getenv('DB_NAME')     ?: 'appnutricion';
$db_username = getenv('DB_USER')     ?: 'root';
$db_password = getenv('DB_PASSWORD') ?: '';
$db_port     = getenv('DB_PORT')     ?: 3306;
?>
