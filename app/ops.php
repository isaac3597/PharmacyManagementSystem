<?php
function val(PDO $p,string $sql,array $a=[]){return run($p,$sql,$a)->fetchColumn();}
function migrate_ops(PDO $p):void{
 if(val($p,"SELECT 1 FROM settings WHERE name='v5'"))return;
 $p->exec("ALTER TABLE sales MODIFY payment_method ENUM('Cash','M-Pesa','Card','Insurance','Credit') DEFAULT 'Cash'");
 add_column($p,'customers','credit_limit','DECIMAL(12,2) NOT NULL DEFAULT 0');
 $u="id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
 $p->exec("CREATE TABLE IF NOT EXISTS cashups($u,expected DECIMAL(12,2),counted DECIMAL(12,2),note VARCHAR(255))");
 $p->exec("CREATE TABLE IF NOT EXISTS returns($u,sale_id INT,drawer_id INT,medicine_id INT,quantity INT,amount DECIMAL(12,2),method VARCHAR(20),reason VARCHAR(255),restocked TINYINT)");
 $p->exec("CREATE TABLE IF NOT EXISTS stocktakes($u,medicine_id INT,batch_id INT,system_qty INT,counted INT,value_lost DECIMAL(12,2),reason VARCHAR(255))");
 $p->exec("CREATE TABLE IF NOT EXISTS credit_payments($u,customer_id INT,amount DECIMAL(12,2),method VARCHAR(20))");
 $p->exec("INSERT INTO settings VALUES('v5','1')");
}
function owed(PDO $p,int $c):float{return (float)val($p,"SELECT COALESCE((SELECT SUM(total) FROM sales WHERE customer_id=? AND payment_method='Credit' AND voided_at IS NULL),0)-COALESCE((SELECT SUM(amount) FROM credit_payments WHERE customer_id=?),0)",[$c,$c]);}
function expected_cash(PDO $p,int $u):float{
 $from=val($p,'SELECT MAX(created_at) FROM cashups WHERE user_id=?',[$u])?:date('Y-m-d 00:00:00');
 return (float)val($p,"SELECT
 COALESCE((SELECT SUM(s.total+COALESCE((SELECT SUM(amount) FROM returns r WHERE r.sale_id=s.id),0)) FROM sales s WHERE payment_method='Cash' AND user_id=? AND created_at>?),0)
 -COALESCE((SELECT SUM(total) FROM sales WHERE payment_method='Cash' AND user_id=? AND voided_at>?),0)
 -COALESCE((SELECT SUM(amount) FROM returns WHERE method='Cash' AND drawer_id=? AND created_at>?),0)
 +COALESCE((SELECT SUM(amount) FROM credit_payments WHERE method='Cash' AND user_id=? AND created_at>?),0)",[$u,$from,$u,$from,$u,$from,$u,$from]);
}
function ops_actions(PDO $p,string $page):void{
 if($_SERVER['REQUEST_METHOD']!=='POST'||!in_array($page,['cashup','credit','stocktake','return_item'],true))return;
 $me=(int)$_SESSION['user']['id'];$back=$page;
 try{$p->beginTransaction();
  if($page==='cashup'){
   $c=(float)$_POST['counted']-(float)$_POST['float'];$e=expected_cash($p,$me);
   run($p,'INSERT INTO cashups(user_id,expected,counted,note) VALUES(?,?,?,?)',[$me,$e,$c,trim($_POST['note'])]);
   $d=round($c-$e,2);$msg=$d==0?'Cash balances.':($d<0?'Shortage of ':'Excess of ').money(abs($d));
  }elseif($page==='credit'){
   $c=(int)$_POST['customer_id'];run($p,'SELECT id FROM customers WHERE id=? FOR UPDATE',[$c]);
   if(isset($_POST['limit'])){if(role()!=='Admin')throw new Exception('Only an admin can set limits.');run($p,'UPDATE customers SET credit_limit=? WHERE id=?',[max(0,(float)$_POST['limit']),$c]);$msg='Credit limit saved.';}
   else{$a=round((float)$_POST['amount'],2);$m=$_POST['method'];if($a<=0||$a>owed($p,$c)+0.001||!in_array($m,['Cash','M-Pesa','Card'],true))throw new Exception('Enter an amount up to the balance owed.');run($p,'INSERT INTO credit_payments(user_id,customer_id,amount,method) VALUES(?,?,?,?)',[$me,$c,$a,$m]);$msg='Payment recorded.';}
  }elseif($page==='stocktake'){
   $n=0;$skip=0;foreach($_POST['count']??[] as $id=>$c){if($c==='')continue;
    $b=run($p,'SELECT * FROM batches WHERE id=? FOR UPDATE',[(int)$id])->fetch();if(!$b)continue;$c=max(0,(int)$c);
    if((int)$b['quantity']!==(int)$_POST['seen'][$id]){$skip++;continue;}
    $why=trim($_POST['why'][$id]??'');if($c!==(int)$b['quantity']&&$why==='')throw new Exception('Give a reason for every difference. Nothing was saved.');
    run($p,'INSERT INTO stocktakes(user_id,medicine_id,batch_id,system_qty,counted,value_lost,reason) VALUES(?,?,?,?,?,?,?)',[$me,$b['medicine_id'],$b['id'],$b['quantity'],$c,($b['quantity']-$c)*$b['buy_price'],$why]);
    run($p,'UPDATE batches SET quantity=? WHERE id=?',[$c,$b['id']]);sync_stock($p,(int)$b['medicine_id']);$n++;}
   $msg="$n count(s) saved.".($skip?" $skip changed while you were counting: recount them.":'');
  }else{
   if(role()!=='Admin')throw new Exception('Only an admin can process returns.');
   $sid=(int)$_POST['sale_id'];$back='receipt&id='.$sid;$q=(int)$_POST['qty'];$why=trim($_POST['reason']);
   $s=run($p,'SELECT * FROM sales WHERE id=? AND voided_at IS NULL FOR UPDATE',[$sid])->fetch();
   $i=run($p,'SELECT * FROM sale_items WHERE id=? AND sale_id=?',[(int)$_POST['item_id'],$sid])->fetch();
   if(!$s||!$i||$q<1||$q>$i['quantity']||$why==='')throw new Exception('Check the quantity and reason.');
   $last=$q==$i['quantity']&&!val($p,'SELECT 1 FROM sale_items WHERE sale_id=? AND id<>? AND quantity>0',[$sid,$i['id']]);
   $gross=$q*$i['unit_price'];$amt=$last?(float)$s['total']:min((float)$s['total'],round($gross*$s['total']/max(0.01,$s['subtotal']),2));
   run($p,'UPDATE sale_items SET quantity=quantity-?,line_total=line_total-? WHERE id=?',[$q,$gross,$i['id']]);
   run($p,'UPDATE sales SET subtotal=subtotal-?,total=total-?,discount=discount-? WHERE id=?',[$gross,$amt,$gross-$amt,$sid]);
   $rs=empty($_POST['restock'])?0:1;$mid=(int)$i['medicine_id'];
   if($rs){$left=$q;foreach(run($p,'SELECT * FROM sale_batches WHERE sale_id=? AND medicine_id=? AND quantity>0',[$sid,$mid])->fetchAll() as $x){$k=min($left,(int)$x['quantity']);if(!$k)break;run($p,'UPDATE batches SET quantity=quantity+? WHERE id=?',[$k,$x['batch_id']]);run($p,'UPDATE sale_batches SET quantity=quantity-? WHERE sale_id=? AND batch_id=?',[$k,$sid,$x['batch_id']]);$left-=$k;}
    if($left)throw new Exception('This older sale has no batch record. Untick return to stock.');sync_stock($p,$mid);}
   else run($p,"INSERT INTO expired_stock_removals(medicine_id,medicine_name,sku,quantity_removed,buy_price,expiry_date,reason,removed_by) SELECT id,name,sku,?,?,CURDATE(),'Returned goods discarded',? FROM medicines WHERE id=?",[$q,$i['buy_price'],$me,$mid]);
   run($p,'INSERT INTO returns(user_id,sale_id,drawer_id,medicine_id,quantity,amount,method,reason,restocked) VALUES(?,?,?,?,?,?,?,?,?)',[$me,$sid,$s['user_id'],$mid,$q,$amt,$s['payment_method'],$why,$rs]);
   $msg=$s['payment_method']==='Credit'?'Return saved and debt reduced.':'Return saved. Refund '.money($amt).'.';
  }
  $p->commit();audit($p,ucfirst($page),$msg);flash($msg);
 }catch(Exception $e){$p->rollBack();flash($e->getMessage(),'error');}
 redirect($back);
}
