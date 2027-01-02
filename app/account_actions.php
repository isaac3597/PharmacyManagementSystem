<?php
if($_SERVER['REQUEST_METHOD']!=='POST') return;
$new=(string)($_POST['password']??'');
if($page==='account'){
  $q=$pdo->prepare('SELECT password FROM users WHERE id=?');$q->execute([$_SESSION['user']['id']]);
  if(!password_verify($_POST['current']??'',(string)$q->fetchColumn())) flash('Current password is wrong.','error');
  elseif(strlen($new)<8) flash('Use at least 8 characters.','error');
  else{$pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['user']['id']]);audit($pdo,'Password changed');flash('Password changed.');}
  redirect('account');
}
if($page==='save_user'){
  if(isset($_POST['toggle'])){
    $id=(int)$_POST['toggle'];
    if($id!==(int)$_SESSION['user']['id']){$pdo->prepare('UPDATE users SET active=1-active WHERE id=?')->execute([$id]);audit($pdo,'User enabled/disabled','User #'.$id);flash('User updated.');}
    else flash('You cannot disable yourself.','error');
  } else {
    $role=$_POST['role']??'';$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($new)<8||!in_array($role,['Admin','Pharmacist','Cashier'],true)) flash('Enter a name, valid email, role and a password of 8+ characters.','error');
    else try{$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([$name,$email,password_hash($new,PASSWORD_DEFAULT),$role]);audit($pdo,'User added',$email);flash('User added.');}
    catch(PDOException $e){flash('That email is already registered.','error');}
  }
  redirect('users');
}
