<?php
if (PHP_SAPI!=='cli') exit;
define('CAMPUS',true);
require __DIR__.'/db.php';
$db=connectDB(true);
foreach(explode(';',file_get_contents(__DIR__.'/schema.sql')) as $sql)
    if(trim($sql)) $db->exec($sql);
if(!one("SELECT id FROM users WHERE role='admin'")){
    $pw=bin2hex(random_bytes(12));
    queryDB("INSERT INTO users(id,role,name,hash) VALUES('admin','admin','Administrator',?)",password_hash($pw,PASSWORD_DEFAULT));
    echo "Save this initial admin password securely: $pw\n";
}
echo "CampusGuide database ready.\n";
