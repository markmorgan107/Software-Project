<?php
if(!defined('CAMPUS'))exit;
if(($_POST['action']??'')==='change_password' && in_array($role,['student','advisor'],true)){
    $cur=$_POST['current_password']??'';
    $new=$_POST['new_password']??'';
    $confirm=$_POST['confirm_password']??'';
    check(is_string($cur) && password_verify($cur,$me['hash']),'Current password is incorrect.');
    check(is_string($new) && strlen($new)>=10 && strlen($new)<=72,'Use a password of 10–72 bytes.');
    check($new===$confirm,'New passwords do not match.');
    $hash=password_hash($new,PASSWORD_DEFAULT);
    queryDB('UPDATE users SET hash=?,version=version+1 WHERE id=?',$hash,$uid);
    $_SESSION['key']=hash('sha256',$hash);
    $_SESSION['version']=(int)$me['version']+1;
    return;
}
switch($page){
case 'admin-dashboard.php':
    $action=field('action');
    if(in_array($action,['add_student','add_advisor','edit_student','edit_advisor'])){
        [$mode,$kind]=explode('_',$action);
        $id=ident('id');$name=field('name',120);$email=field('email',180);
        check(filter_var($email,FILTER_VALIDATE_EMAIL),'Enter a valid email.');
        $major=$year=$dept=$advisor=null;$required=120;
        if($kind==='student'){
            $major=field('major',120);$year=field('year',40);$required=number('credits_required',1000);
            $advisor=ident('advisor_id');
            check(one("SELECT id FROM users WHERE role='advisor' AND id=? FOR UPDATE",$advisor),'Register an advisor first.');
        }else $dept=field('dept',120);
        $pw=$_POST['password']??'';
        check(is_string($pw) && (($mode==='edit' && $pw==='') || (strlen($pw)>=10 && strlen($pw)<=72)),'Use a password of 10–72 bytes.');
        $hash=$pw!==''?password_hash($pw,PASSWORD_DEFAULT):null;
        $args=[$name,$email,$major,$year,$required,$advisor,$dept,$hash,$id,$kind];
        if($mode==='add')
            queryDB('INSERT INTO users(name,email,major,year,credits_required,advisor_id,dept,hash,id,role) VALUES(?,?,?,?,?,?,?,?,?,?)',...$args);
        else{
            $old=one('SELECT * FROM users WHERE id=? AND role=? FOR UPDATE',$id,$kind);
            check($old);
            if($old['advisor_id']!==$advisor)
                check(!one('SELECT id FROM tickets WHERE student=? AND answer IS NULL',$id),'Resolve pending requests before reassignment.');
            queryDB('UPDATE users SET name=?,email=?,major=?,year=?,credits_required=?,advisor_id=?,dept=?,hash=COALESCE(?,hash),version=version+1 WHERE id=? AND role=?',...$args);
        }
    }elseif(in_array($action,['delete_student','delete_advisor'])){
        check(queryDB('DELETE FROM users WHERE id=? AND role=?',ident('id'),substr($action,7))->rowCount());
    }elseif($action==='add_course'||$action==='edit_course'){
        $sql=$action==='add_course'?'INSERT INTO courses(title,credits,code) VALUES(?,?,?)':'UPDATE courses SET title=?,credits=? WHERE code=?';
        queryDB($sql,field('title',180),number('credits',60),ident('code'));
    }elseif($action==='delete_course'){
        check(queryDB('DELETE FROM courses WHERE code=?',ident('code'))->rowCount());
    }elseif($action==='grade'||$action==='remove_record'){
        $id=ident('student');$code=ident('code');
        check(one("SELECT id FROM users WHERE role='student' AND id=? FOR UPDATE",$id));
        if($action==='remove_record')check(queryDB('DELETE FROM records WHERE student=? AND code=?',$id,$code)->rowCount());
        else queryDB('INSERT INTO records(student,code,term,grade) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE grade=VALUES(grade),term=VALUES(term),study_load=NULL',$id,$code,field('term',60),choice('grade',array_keys(GRADES)));
    }elseif($action==='publish'){
        queryDB('INSERT INTO announcements(title,message) VALUES(?,?)',field('title',180),field('message'));
    }elseif($action==='revise'){
        queryDB('UPDATE announcements SET title=?,message=? WHERE id=?',field('title',180),field('message'),number('id'));
    }elseif($action==='withdraw'){
        check(queryDB('DELETE FROM announcements WHERE id=?',number('id'))->rowCount());
    }else deny();
    break;
case 'courses.php':
    $term=field('term',60);
    $load=choice('study_load',['Full time','Part time']);
    $codes=$_POST['courses']??[];
    check(is_array($codes));
    one('SELECT id FROM users WHERE id=? FOR UPDATE',$uid);
    queryDB('DELETE FROM records WHERE student=? AND term=? AND grade IS NULL',$uid,$term);
    foreach($codes as $code){
        check(is_string($code) && !one("SELECT code FROM records WHERE student=? AND code=? AND (grade IS NULL OR grade<>'F')",$uid,$code),'A course is graded or already planned for another term.');
        queryDB('INSERT INTO records(student,code,term,study_load) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE term=VALUES(term),study_load=VALUES(study_load),grade=NULL',$uid,$code,$term,$load);
    }
    break;
case 'appointments.php':
    if(isset($_POST['status'])){
        $next=choice('status',['Confirmed','Completed','Cancelled']);
        if($role==='student' && $next!=='Cancelled')deny();
        $col=$role==='student'?'student':'advisor_id';
        $from=match($next){'Confirmed'=>"('Pending')",'Completed'=>"('Confirmed')",default=>"('Pending','Confirmed')"};
        $id=number('meeting');
        check(queryDB("UPDATE appointments SET status=? WHERE id=? AND $col=? AND status IN $from",$next,$id,$uid)->rowCount(),'Appointment unavailable or already changed.');
        if($next!=='Confirmed')queryDB('DELETE FROM media_chunks WHERE meeting=?',$id);
        if($next!=='Confirmed')queryDB('DELETE FROM signals WHERE meeting=?',$id);
    }else{
        if($role!=='student')deny();
        $advisor=ident('advisor');
        check(one("SELECT id FROM users WHERE id=? AND role='advisor'",$advisor));
        $time=field('time',5);
        $start=day('date').' '.$time;
        check(preg_match('/^([01][0-9]|2[0-3]):(00|30)$/D',$time) && $start>date('Y-m-d H:i'),'Choose a future half-hour slot.');
        queryDB('INSERT INTO appointments(student,advisor_id,starts,type) VALUES(?,?,?,?)',$uid,$advisor,$start,choice('type',['Online','On campus']));
    }
    break;
case 'advisor-student.php':
    $id=field('note_id',10,true);
    if($id!==''){
        check(one('SELECT id FROM notes WHERE id=? AND student=? AND advisor_id=? FOR UPDATE',$id,$target,$uid));
        if(isset($_POST['delete'])){queryDB('DELETE FROM notes WHERE id=?',$id);break;}
    }
    $args=[day('note_date'),choice('note_topic',['Semester planning','Degree progress','Academic support']),field('note'),field('follow_up',10000,true)];
    check($args[0]<=date('Y-m-d'),'Meeting date cannot be in the future.');
    if($id==='')queryDB('INSERT INTO notes(date,topic,note,follow_up,student,advisor_id) VALUES(?,?,?,?,?,?)',...array_merge($args,[$target,$uid]));
    else queryDB('UPDATE notes SET date=?,topic=?,note=?,follow_up=? WHERE id=?',...array_merge($args,[$id]));
    break;
case 'requests.php':
    if($role==='student')queryDB('INSERT INTO tickets(student,advisor_id,topic,subject,details) VALUES(?,?,?,?,?)',$uid,$peer['id'],choice('topic',['Course selection','Graduation requirements','Academic policies','Other']),field('subject',180),field('details'));
    else check(queryDB('UPDATE tickets SET answer=? WHERE id=? AND student=? AND advisor_id=? AND answer IS NULL',field('answer'),number('ticket'),$target,$uid)->rowCount());
    break;
case 'messages.php':
    queryDB('INSERT INTO messages(sender,recipient,subject,message) VALUES(?,?,?,?)',$uid,$peer['id'],field('subject',180),field('message'));
    break;
case 'virtual-room.php':
    queryDB('INSERT INTO room_notes(meeting,owner,body) VALUES(?,?,?) ON DUPLICATE KEY UPDATE body=VALUES(body)',$target,$uid,field('body',10000,true));
    break;
default: deny();
}
