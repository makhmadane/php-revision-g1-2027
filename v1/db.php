<?php

$db = new PDO(
    'mysql:host=localhost;dbname=php_revision_g1',
    'root', '',
    [
        PDO::ATTR_ERRMODE =>
            PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE =>
            PDO::FETCH_ASSOC,
    ]
);
