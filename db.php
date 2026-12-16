<?php
if (!defined('CAMPUS')) exit;
function connectDB(bool $install=false): PDO {
    $host=getenv('CG_HOST') ?: '127.0.0.1';
    $port=(int)(getenv('CG_PORT') ?: 3306);
    $db=new PDO("mysql:host=$host;port=$port;charset=utf8mb4",getenv('CG_USER') ?: 'root',getenv('CG_PASSWORD') ?: '',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    if ($install) $db->exec('CREATE DATABASE IF NOT EXISTS campusguide CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $db->exec('USE campusguide');
    $db->exec("SET SESSION sql_mode='STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE'");
    return $db;
}
function queryDB($sql,...$args) {
    global $db;
    $q=$db->prepare($sql);
    $q->execute($args);
    return $q;
}
function rows($sql,...$args){return queryDB($sql,...$args)->fetchAll();}
function one($sql,...$args){return queryDB($sql,...$args)->fetch();}
