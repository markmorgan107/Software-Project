<?php
require 'data.php';
header('Content-Type: application/json');
session_write_close();
if($post){
    $body=field('payload',60000);
    $info=json_decode($body,true);
    if(!in_array($info['type']??'', ['ready','offer','answer','leave','relay','accept'],true))deny();
    if($info['type']==='ready')queryDB('DELETE FROM signals WHERE meeting=? AND sender=?',$target,$uid);
    queryDB('DELETE FROM signals WHERE sent<NOW()-INTERVAL 2 MINUTE');
    queryDB('INSERT INTO signals(meeting,sender,payload) VALUES(?,?,?)',$target,$uid,$body);
    echo '{}';
}else{
    echo json_encode(rows('SELECT id,payload FROM signals WHERE meeting=? AND sender<>? AND id>? AND sent>NOW()-INTERVAL 2 MINUTE ORDER BY id',$target,$uid,(int)($_GET['after']??0)));
}
