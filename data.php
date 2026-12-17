<?php
define('CAMPUS',true);
require __DIR__.'/db.php';
ini_set('display_errors','0');
set_exception_handler(function($ex){
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Could not load CampusGuide. Check the server log and database configuration.');
});
date_default_timezone_set(getenv('CG_TZ') ?: 'UTC');
session_name('campusguide');
session_start(['use_strict_mode'=>1,'cookie_httponly'=>1,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function deny(){http_response_code(403);exit('Access denied');}
function redirect($url){header('Location: '.$url,true,303);exit;}
function check($ok,$msg='Check the submitted values.'){if(!$ok)throw new DomainException($msg);}
function field($key,$max=10000,$optional=false){
    $v=$_POST[$key]??'';
    check(is_string($v) && strlen($v)<=$max && ($optional || trim($v)!==''));
    return trim($v);
}
function choice($key,$list){$v=field($key);check(in_array($v,$list,true));return $v;}
function ident($key){$v=field($key,40);check(preg_match('/^[A-Za-z0-9_-]+$/D',$v));return $v;}
function number($key,$max=1000000000){
    $v=filter_var(field($key),FILTER_VALIDATE_INT);check($v>0 && $v<=$max);return $v;
}
function day($key){
    $v=field($key,10);$d=DateTime::createFromFormat('!Y-m-d',$v);
    check($d && $d->format('Y-m-d')===$v && $v>='1000-01-01');return $v;
}
function csrf(){echo '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
$db=connectDB();
$page=basename($_SERVER['SCRIPT_FILENAME']);
$post=$_SERVER['REQUEST_METHOD']==='POST';
$_SESSION['csrf']??=bin2hex(random_bytes(32));
if($post && (!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])))deny();
$me=one('SELECT * FROM users WHERE id=? AND version=?',$_SESSION['uid']??'',$_SESSION['version']??0);
if($me && !hash_equals($_SESSION['key']??'',hash('sha256',$me['hash'])))$me=false;
$role=$me['role']??'guest';
$uid=$me['id']??'';
$userName=$me['name']??'';
$error='';
if($page==='logout.php'){
    if(!$post)deny();
    $_SESSION=[];session_destroy();redirect('index.php');
}
if($page==='index.php'){
    queryDB('DELETE FROM media_chunks WHERE sent<NOW()-INTERVAL 30 SECOND');
    queryDB('DELETE FROM signals WHERE sent<NOW()-INTERVAL 2 MINUTE');
    if($me)redirect($role.'-dashboard.php');
    if($post){
        $db->exec('CREATE TABLE IF NOT EXISTS login_attempts (id int AUTO_INCREMENT PRIMARY KEY, ip varchar(45) NOT NULL, attempted_at timestamp DEFAULT CURRENT_TIMESTAMP, INDEX idx_ip_time (ip, attempted_at)) ENGINE=InnoDB');
        $ip=$_SERVER['REMOTE_ADDR']??'unknown';
        queryDB('DELETE FROM login_attempts WHERE attempted_at<NOW()-INTERVAL 5 MINUTE');
        $fails=(int)(one('SELECT COUNT(*) c FROM login_attempts WHERE ip=?',$ip)['c']??0);
        if($fails>=5){
            $error='Too many failed login attempts. Please wait 5 minutes and try again.';
        }else{
            $selectedRole=is_string($_POST['role']??null)?$_POST['role']:'';
            $account=one('SELECT * FROM users WHERE id=?',is_string($_POST['username']??null)?trim($_POST['username']):'');
            if($account && is_string($_POST['password']??null) && password_verify($_POST['password'],$account['hash'])){
                if($account['role']!==$selectedRole){
                    queryDB('INSERT INTO login_attempts(ip) VALUES(?)',$ip);
                    $error='You are not allowed to log in as '.ucfirst($selectedRole).'.';
                }else{
                    queryDB('DELETE FROM login_attempts WHERE ip=?',$ip);
                    session_regenerate_id(true);
                    $_SESSION=['key'=>hash('sha256',$account['hash']),'uid'=>$account['id'],'version'=>$account['version'],'csrf'=>bin2hex(random_bytes(32))];
                    redirect($account['role'].'-dashboard.php');
                }
            }else{
                queryDB('INSERT INTO login_attempts(ip) VALUES(?)',$ip);
                $error='Invalid ID, role or password.';
            }
        }
    }
    return;
}
$routes=[
 'student'=>['student-profile','student-dashboard','courses','degree-progress','appointments','requests','messages','virtual-room','signal','media'],
 'advisor'=>['advisor-student','advisor-students','advisor-dashboard','appointments','requests','messages','virtual-room','signal','media'],
 'admin'=>['admin-dashboard']
];
if($role==='guest')redirect('index.php');
if(!in_array(basename($page,'.php'),$routes[$role]??[],true))deny();
const GRADES=['A'=>4,'A-'=>3.7,'B+'=>3.3,'B'=>3,'B-'=>2.7,'C+'=>2.3,'C'=>2,'C-'=>1.7,'D+'=>1.3,'D'=>1,'F'=>0];
function academic($s){
    $points=$attempted=$earned=0;
    foreach(rows('SELECT grade,credits FROM records JOIN courses USING(code) WHERE student=? AND grade IS NOT NULL',$s['id']) as $r){
        $attempted+=$r['credits'];
        $points+=GRADES[$r['grade']]*$r['credits'];
        if($r['grade']!=='F')$earned+=$r['credits'];
    }
    $s['credits_earned']=$earned;
    $rawGpa=$attempted?($points/$attempted):null;
    $s['gpa']=$attempted?number_format($rawGpa,2):'—';
    $s['risk']=!$attempted?'Unrated':($rawGpa<2.5?'High':'Low');
    return $s;
}
function catalog($id){
    return rows("SELECT c.*,r.term,r.study_load,COALESCE(r.grade,'-') grade,
    CASE WHEN r.student IS NULL OR grade='F' THEN 'Remaining' WHEN grade IS NULL THEN 'Planned' ELSE 'Completed' END status
    FROM courses c LEFT JOIN records r ON c.code=r.code AND r.student=? ORDER BY c.code",$id);
}
$target=is_string($_GET['id']??null)?$_GET['id']:'';
if(in_array($page,['virtual-room.php','signal.php','media.php'])){
    if(!ctype_digit($target))deny();
    $room=one("SELECT a.*,s.name student_name,u.name advisor FROM appointments a JOIN users s ON s.id=a.student JOIN users u ON u.id=a.advisor_id WHERE a.id=? AND a.status='Confirmed' AND a.type='Online' AND (a.student=? OR a.advisor_id=?)",$target,$uid,$uid);
    if(!$room)deny();
    $target=$room['id'];
    if(in_array($page,['signal.php','media.php']))return;
    $private=one('SELECT body FROM room_notes WHERE meeting=? AND owner=?',$target,$uid)['body']??'';
}
if($role==='student'){
    $student=academic($me);
    $peer=one("SELECT id,name FROM users WHERE id=? AND role='advisor'",$me['advisor_id']);
    $student['advisor']=$peer['name']??'Unassigned';
    $courses=catalog($uid);
    $advisors=rows("SELECT id,name FROM users WHERE role='advisor' ORDER BY name");
}else{
    $students=array_map('academic',rows("SELECT id,name,email,major,year,credits_required,advisor_id FROM users WHERE role='student'".($role==='advisor'?' AND advisor_id=?':'').' ORDER BY name',...($role==='advisor'?[$uid]:[])));
    if($role==='admin'){
        $advisors=rows("SELECT id,name,dept,email FROM users WHERE role='advisor'");
        $courses=rows('SELECT * FROM courses');
    }elseif(in_array($page,['advisor-student.php','messages.php','requests.php'])){
        $selected=$peer=array_column($students,null,'id')[$target]??null;
        if(!$peer)deny();
        $courses=catalog($target);
        $advisingNotes=rows('SELECT * FROM notes WHERE student=? ORDER BY date DESC,id DESC',$target);
    }
}
$notice=$_SESSION['notice']??'';
unset($_SESSION['notice']);
if($post){
    $db->beginTransaction();
    try{
        require __DIR__.'/actions.php';
        $db->commit();
        $_SESSION['notice']='Saved successfully.';
        redirect($page.($target!==''?'?id='.rawurlencode($target):''));
    }catch(Throwable $ex){
        $db->rollBack();
        if($ex instanceof DomainException)$notice=$ex->getMessage();
        elseif($ex instanceof PDOException && $ex->getCode()==='23000')$notice='Duplicate entry, occupied time slot or record still in use.';
        else throw $ex;
        http_response_code(422);
    }
}
$announcements=rows('SELECT * FROM announcements ORDER BY id DESC');
if(in_array($page,['appointments.php','advisor-dashboard.php','student-dashboard.php'])){
    $appointments=rows("SELECT a.*,u.name advisor,s.name student_name FROM appointments a JOIN users u ON u.id=a.advisor_id JOIN users s ON s.id=a.student WHERE a.".($role==='student'?'student':'advisor_id')."=? ORDER BY starts",$uid);
    foreach($appointments as &$item){
        $item['date']=date('M j, Y',strtotime($item['starts']));
        $item['time']=substr($item['starts'],11,5);
        $item['link']=$item['type']==='Online'?'virtual-room.php?id='.$item['id']:'';
    }
    unset($item);
    $upcoming=array_values(array_filter($appointments,fn($a)=>$a['starts']>=date('Y-m-d H:i:s') && in_array($a['status'],['Confirmed','Pending'])));
}
if($page==='requests.php')$tickets=$role==='student'
    ?rows('SELECT * FROM tickets WHERE student=? ORDER BY id DESC',$uid)
    :rows('SELECT * FROM tickets WHERE student=? AND advisor_id=? ORDER BY id DESC',$target,$uid);
if($page==='messages.php')$thread=rows('SELECT m.*,u.name FROM messages m JOIN users u ON u.id=m.sender WHERE (sender=? AND recipient=?) OR (sender=? AND recipient=?) ORDER BY m.id',$uid,$peer['id'],$peer['id'],$uid);
