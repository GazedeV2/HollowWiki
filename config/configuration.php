<?php
    $host='localhost';
    $port=3306;
    $dbname='hollowwiki';
    $user='root';
    $password='';
    $encodage='utf8';
    
    // Data Source Name
    $dsn='mysql:host='.$host.';port='.$port.';dbname='.$dbname;
    // Options
    $options=array(PDO::MYSQL_ATTR_INIT_COMMAND => 
    'SET NAMES '.$encodage);
    // Options PDO
    $options = array(
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES '.$encodage,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // pour afficher les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC   // fetch assoc par défaut
);
    
?>