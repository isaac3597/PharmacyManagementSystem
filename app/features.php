<?php
function run(PDO $p,string $sql,array $a=[]):PDOStatement{$s=$p->prepare($sql);$s->execute($a);return $s;}
function sync_stock(PDO $p,int $m):void{run($p,'UPDATE medicines SET quantity=(SELECT COALESCE(SUM(quantity),0) FROM batches WHERE medicine_id=?),expiry_date=(SELECT MIN(expiry_date) FROM batches WHERE medicine_id=? AND quantity>0) WHERE id=?',[$m,$m,$m]);}
function add_batch(PDO $p,int $m,string $no,int $q,float $cost,?string $exp):void{run($p,'INSERT INTO batches(medicine_id,batch_no,quantity,buy_price,expiry_date) VALUES(?,?,?,?,?)',[$m,$no,$q,$cost,$exp]);}
function migrate(PDO $p):void{
 if($p->query("SELECT 1 FROM settings WHERE name='v3'")->fetch())return;
 $p->exec("CREATE TABLE IF NOT EXISTS batches(id INT AUTO_INCREMENT PRIMARY KEY,medicine_id INT NOT NULL,batch_no VARCHAR(60),quantity INT NOT NULL,buy_price DECIMAL(12,2) NOT NULL,expiry_date DATE NULL,FOREIGN KEY(medicine_id) REFERENCES medicines(id)) ENGINE=InnoDB");
 $p->exec("CREATE TABLE IF NOT EXISTS sale_batches(sale_id INT,medicine_id INT,batch_id INT,quantity INT) ENGINE=InnoDB");
 $p->exec("CREATE TABLE IF NOT EXISTS prescriptions(sale_id INT PRIMARY KEY,patient VARCHAR(150),prescriber VARCHAR(150),reg_no VARCHAR(60),rx_date DATE) ENGINE=InnoDB");
 $p->exec("CREATE TABLE IF NOT EXISTS mpesa_requests(id INT AUTO_INCREMENT PRIMARY KEY,checkout_id VARCHAR(100),phone VARCHAR(20),amount INT,sale_id INT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
 add_column($p,'medicines','rx','TINYINT NOT NULL DEFAULT 0');
 add_column($p,'sales','void_reason','VARCHAR(255) NULL');
 add_column($p,'sales','voided_at','DATETIME NULL');
 $p->exec("INSERT INTO batches(medicine_id,batch_no,quantity,buy_price,expiry_date) SELECT id,'OPENING',quantity,buy_price,expiry_date FROM medicines WHERE quantity>0 AND id NOT IN(SELECT medicine_id FROM batches)");
 $p->exec("INSERT INTO settings VALUES('v3','1')");
}
function backup(PDO $p):void{
 $dir=__DIR__.'/../backups';if(!is_dir($dir)){mkdir($dir,0700);file_put_contents("$dir/.htaccess","Require all denied\n");}
 $file="$dir/backup-".date('Y-m-d').'.sql';if(is_file($file))return;
 $out="SET FOREIGN_KEY_CHECKS=0;\n";$p->beginTransaction();
 foreach($p->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $t){
  $out.="DROP TABLE IF EXISTS `$t`;\n".$p->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1].";\n";
  foreach($p->query("SELECT * FROM `$t`") as $r)$out.="INSERT INTO `$t` VALUES(".implode(',',array_map(fn($v)=>$v===null?'NULL':$p->quote((string)$v),array_values($r))).");\n";
 }
 $p->commit();file_put_contents($file,$out."SET FOREIGN_KEY_CHECKS=1;\n",LOCK_EX);
 foreach(array_slice(array_reverse(glob("$dir/backup-*.sql")),30) as $old)unlink($old);
}
function daraja(string $path,array $body=null):array{
 $c=require __DIR__.'/integrations.php';if(!$c['key'])throw new Exception('M-Pesa is not configured in app/integrations.php.');
 $call=function($url,$head,$post=null){$h=curl_init($url);curl_setopt_array($h,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>$head,CURLOPT_TIMEOUT=>30]+($post?[CURLOPT_POSTFIELDS=>$post]:[]));$r=json_decode((string)curl_exec($h),true);if(!is_array($r))throw new Exception('Could not reach M-Pesa.');return $r;};
 $t=$call($c['base'].'/oauth/v1/generate?grant_type=client_credentials',['Authorization: Basic '.base64_encode($c['key'].':'.$c['secret'])])['access_token']??'';
 $ts=date('YmdHis');$body+=['BusinessShortCode'=>$c['shortcode'],'Timestamp'=>$ts,'Password'=>base64_encode($c['shortcode'].$c['passkey'].$ts)];
 if(isset($body['Amount']))$body+=['TransactionType'=>$c['type'],'PartyB'=>$c['shortcode'],'CallBackURL'=>$c['callback'],'AccountReference'=>'MediStock','TransactionDesc'=>'Sale'];
 return $call($c['base'].$path,["Authorization: Bearer $t",'Content-Type: application/json'],json_encode($body));
}
function stk_paid(string $id):bool{return (string)(daraja('/mpesa/stkpushquery/v1/query',['CheckoutRequestID'=>$id])['ResultCode']??'')==='0';}
function actions(PDO $p,string $page):void{
 if($_SERVER['REQUEST_METHOD']!=='POST')return;
 if($page==='stk'){header('Content-Type: application/json');try{
   if(!empty($_POST['check'])){$id=run($p,'SELECT checkout_id FROM mpesa_requests WHERE id=?',[(int)$_POST['check']])->fetchColumn();$m=$id&&stk_paid($id)?'Payment confirmed. Complete the sale.':'Not confirmed yet.';echo json_encode(['msg'=>$m]);exit;}
   $phone=preg_replace('/^(\+?254|0)/','254',preg_replace('/\s/','',$_POST['phone']??''));$amt=(float)($_POST['amount']??0);
   if(!preg_match('/^254\d{9}$/',$phone)||$amt<1||$amt!=floor($amt))throw new Exception('Enter a valid phone number. The total must be whole shillings.');
   $r=daraja('/mpesa/stkpush/v1/processrequest',['Amount'=>(int)$amt,'PartyA'=>$phone,'PhoneNumber'=>$phone]);
   if(($r['ResponseCode']??'')!=='0')throw new Exception($r['errorMessage']??'M-Pesa rejected the request.');
   run($p,'INSERT INTO mpesa_requests(checkout_id,phone,amount) VALUES(?,?,?)',[$r['CheckoutRequestID'],$phone,(int)$amt]);
   echo json_encode(['id'=>$p->lastInsertId(),'msg'=>'Request sent. Ask the customer to enter their PIN.']);
  }catch(Exception $e){echo json_encode(['msg'=>$e->getMessage()]);}exit;}
 if($page==='save_batch'){$b=run($p,'SELECT medicine_id FROM batches WHERE id=?',[(int)$_POST['id']])->fetchColumn();
  if($b){run($p,'UPDATE batches SET quantity=?,expiry_date=? WHERE id=?',[max(0,(int)$_POST['quantity']),$_POST['expiry_date']?:null,(int)$_POST['id']]);sync_stock($p,(int)$b);audit($p,'Batch corrected','Batch #'.(int)$_POST['id'].' qty '.(int)$_POST['quantity'].' expiry '.$_POST['expiry_date']);flash('Batch updated.');}
  redirect('medicines&edit='.(int)$b);}
 if($page==='void'){$id=(int)$_POST['id'];$do=$_POST['do']??'request';
  if($do==='request'){$why=trim($_POST['reason']??'');if($why!==''){run($p,'UPDATE sales SET void_reason=? WHERE id=? AND voided_at IS NULL',[$why,$id]);audit($p,'Void requested',"Sale #$id: $why");flash('Void sent for admin approval.');}}
  elseif(role()==='Admin'){$p->beginTransaction();
   $s=run($p,'SELECT * FROM sales WHERE id=? FOR UPDATE',[$id])->fetch();
   if($s&&$s['void_reason']!==null&&!$s['voided_at']){
    if($do==='approve'&&run($p,'SELECT 1 FROM returns WHERE sale_id=?',[$id])->fetch()){$p->rollBack();flash('Items were already returned. Return the rest one by one.','error');redirect('receipt&id='.$id);}
    if($do==='approve'){run($p,'UPDATE sales SET voided_at=NOW() WHERE id=?',[$id]);
     if(!empty($_POST['restock']))foreach(run($p,'SELECT * FROM sale_batches WHERE sale_id=?',[$id])->fetchAll() as $x){run($p,'UPDATE batches SET quantity=quantity+? WHERE id=?',[$x['quantity'],$x['batch_id']]);sync_stock($p,(int)$x['medicine_id']);}
    } else run($p,'UPDATE sales SET void_reason=NULL WHERE id=?',[$id]);
    audit($p,"Void $do","Sale #$id: ".$s['void_reason']);flash($do==='approve'?'Sale voided. Refund the customer '.money($s['total']).'.':'Void rejected.');}
   $p->commit();}
  redirect('receipt&id='.$id);}
}
