<?php

function db_connect() {
    $host = getenv("DB_HOST");
    $port = getenv("DB_PORT");
    $databaseName = getenv("DB_NAME");
    $username = getenv("DB_USERNAME");
    $password = getenv("DB_PASSWORD");
    $connectionString = "host=$host port=$port dbname=$databaseName user=$username password=$password";

    $db = pg_connect($connectionString);
    if (!$db) {
        echo "Error: Database connection can't be established.";
        exit;
    }
    return $db;
}

function db_query($db, $sql) {
    $result = pg_query($db, $sql);
    if (!$result) {
        echo pg_last_error($db);
        pg_close($db);
        exit;
    }
    return $result;
}