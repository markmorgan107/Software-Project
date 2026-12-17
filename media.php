<?php
require 'data.php';
session_write_close();
$token=$_GET['token']??'';
if(!is_string($token)||!preg_match('/^[a-f0-9-]{36}$/D',$token))deny();
if($post){
    if(isset($_POST['stop'])){
        queryDB('DELETE FROM media_chunks WHERE meeting=? AND sender=? AND token=?',$target,$uid,$token);
        exit;
    }
    $part=$_FILES['chunk']??null;
    if(!$part || $part['error']!==UPLOAD_ERR_OK || $part['size']>1000000)deny();
    $seq=(int)($_POST['seq']??-1);
    if($seq<0)deny();
    if($seq%5===0)queryDB('DELETE FROM media_chunks WHERE sent<NOW()-INTERVAL 30 SECOND');
    queryDB('INSERT INTO media_chunks(meeting,sender,token,seq,chunk) VALUES(?,?,?,?,?)',$target,$uid,$token,$seq,file_get_contents($part['tmp_name']));
}else{
    $q=one('SELECT id,chunk FROM media_chunks WHERE meeting=? AND sender<>? AND token=? AND seq=? ORDER BY id DESC LIMIT 1',$target,$uid,$token,(int)($_GET['seq']??0));
    if(!$q){http_response_code(204);exit;}
    queryDB('DELETE FROM media_chunks WHERE id=?',$q['id']);
    header('Content-Type: application/octet-stream');
    echo $q['chunk'];
}
