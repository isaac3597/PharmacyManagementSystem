<?php
$t=function(array $head,array $body){echo '<div class="table-wrap"><table><thead><tr>';foreach($head as $h)echo "<th>$h</th>";echo '</tr></thead><tbody>';foreach($body as $r)echo '<tr><td>'.implode('</td><td>',$r).'</td></tr>';echo '</tbody></table></div>';};
$tok='<input type="hidden" name="csrf" value="'.csrf().'">';$print='<button type="button" class="btn secondary" onclick="window.print()">Print</button><style>@media print{@page{size:A4;margin:12mm}html,body{width:auto!important}}</style>';
if($page==='cashup'){
 echo '<div class="panel"><h3>Close your till</h3><p class="muted">Count the drawer. Covers cash since your last cash-up (or since midnight the first time).</p><form method="post" class="form-grid">'.$tok.'<label>Cash counted<input type="number" step=".01" min="0" name="counted" required></label><label>Opening float in drawer<input type="number" step=".01" min="0" name="float" value="0"></label><label>Note<input name="note"></label><button class="btn primary full">Submit cash-up</button></form></div><div class="panel"><h3>History</h3>';
 $a=role()==='Admin';$out=[];foreach(rows($pdo,'SELECT c.*,u.name FROM cashups c JOIN users u ON u.id=c.user_id'.($a?'':' WHERE c.user_id='.(int)$_SESSION['user']['id']).' ORDER BY c.id DESC LIMIT 100') as $r)$out[]=[e($r['created_at']),e($r['name']),money($r['expected']),money($r['counted']),money($r['counted']-$r['expected']),e($r['note'])];
 $t(['When','Cashier','Expected','Counted','Difference (− short)','Note'],$out);echo '</div>';
}elseif($page==='credit'){
 echo '<div class="panel"><h3>Customer accounts</h3>';$out=[];
 foreach(rows($pdo,'SELECT * FROM customers ORDER BY name') as $c){$o=owed($pdo,(int)$c['id']);$h='<form method="post" class="filter">'.$tok.'<input type="hidden" name="customer_id" value="'.$c['id'].'">';
  $out[]=[e($c['name']).'<small>'.e($c['phone']).'</small>',money($o),role()==='Admin'?$h.'<input type="number" min="0" name="limit" value="'.$c['credit_limit'].'"><button class="btn secondary">Set</button></form>':money($c['credit_limit']),$o>0?$h.'<input type="number" step=".01" min="0.01" name="amount" placeholder="Amount" required><select name="method"><option>Cash</option><option>M-Pesa</option><option>Card</option></select><button class="btn primary">Pay</button></form>':'—'];}
 $t(['Customer','Owes','Credit limit','Record payment'],$out);echo '</div><div class="panel"><h3>Credit history</h3>';$out=[];
 foreach(rows($pdo,"SELECT * FROM (SELECT s.created_at d,c.name,CONCAT('Sale ',s.invoice_no) what,s.total a FROM sales s JOIN customers c ON c.id=s.customer_id WHERE s.payment_method='Credit' AND s.voided_at IS NULL UNION ALL SELECT p.created_at,c.name,CONCAT('Paid by ',p.method),-p.amount FROM credit_payments p JOIN customers c ON c.id=p.customer_id) x ORDER BY d DESC LIMIT 200") as $r)$out[]=[e($r['d']),e($r['name']),e($r['what']),money($r['a'])];
 $t(['When','Customer','Entry','Amount'],$out);echo '</div>';
}elseif($page==='stocktake'){
 echo '<div class="panel"><h3>Stock take</h3><p class="muted">Enter shelf counts for the batches you counted. Leave the rest blank.</p><form method="post">'.$tok;$out=[];
 foreach(rows($pdo,'SELECT b.*,m.name FROM batches b JOIN medicines m ON m.id=b.medicine_id WHERE b.quantity>0 ORDER BY m.name,b.expiry_date') as $b){$i=$b['id'];$out[]=[e($b['name']),e($b['batch_no']).' · '.e($b['expiry_date']??'no expiry'),$b['quantity'].'<input type="hidden" name="seen['.$i.']" value="'.$b['quantity'].'">','<input type="number" min="0" name="count['.$i.']">','<input name="why['.$i.']" placeholder="If different">'];}
 $t(['Medicine','Batch','System','Shelf','Reason'],$out);echo '<button class="btn primary">Save counts</button></form></div><div class="panel"><h3>Differences found</h3>';$out=[];
 foreach(rows($pdo,'SELECT s.*,m.name FROM stocktakes s JOIN medicines m ON m.id=s.medicine_id WHERE counted<>system_qty ORDER BY s.id DESC LIMIT 100') as $r)$out[]=[e($r['created_at']),e($r['name']),$r['counted']-$r['system_qty'],money($r['value_lost']),e($r['reason'])];
 $t(['When','Medicine','Difference','Value lost','Reason'],$out);echo '</div>';
}else{
 $list=rows($pdo,"SELECT m.id,m.name,m.reorder_level,m.buy_price,s.name supplier,s.phone,s.email,
 COALESCE((SELECT SUM(quantity) FROM batches b WHERE b.medicine_id=m.id AND (expiry_date IS NULL OR expiry_date>=CURDATE())),0) stock,
 COALESCE((SELECT SUM(quantity*buy_price) FROM batches b WHERE b.medicine_id=m.id),0) value,
 COALESCE((SELECT SUM(i.quantity) FROM sale_items i JOIN sales x ON x.id=i.sale_id WHERE i.medicine_id=m.id AND x.voided_at IS NULL AND x.created_at>=CURDATE()-INTERVAL 30 DAY),0) d30,
 COALESCE((SELECT SUM(i.quantity) FROM sale_items i JOIN sales x ON x.id=i.sale_id WHERE i.medicine_id=m.id AND x.voided_at IS NULL AND x.created_at>=CURDATE()-INTERVAL 90 DAY),0) d90
 FROM medicines m LEFT JOIN suppliers s ON s.id=m.supplier_id ORDER BY s.name,m.name");
 if($page==='reorder'){
  $g=[];foreach($list as $m){$v=$m['d30']/30;if($m['stock']>$m['reorder_level']&&(!$v||$m['stock']/$v>=14))continue;$m['order']=max(1,(int)ceil($v*30)+$m['reorder_level']-$m['stock']);$g[$m['supplier']??'No supplier'][]=$m;}
  echo '<div class="panel"><h3>Reorder list</h3><p class="muted">At or below reorder level, or under 14 days of stock. Suggested order: 30 days of sales plus the reorder level.</p>'.$print.'</div>';
  foreach($g as $name=>$items){$msg="Order from ".APP_NAME.":\n";$out=[];foreach($items as $m){$msg.="- {$m['name']}: {$m['order']}\n";$out[]=[e($m['name']),$m['stock'],$m['d30'],$m['order']];}
   $ph=preg_replace('/^0/','254',preg_replace('/\D/','',(string)$items[0]['phone']));
   echo '<div class="panel"><h3>'.e($name).'</h3>';if($ph)echo '<a class="btn secondary" target="_blank" rel="noopener" href="https://wa.me/'.$ph.'?text='.rawurlencode($msg).'">WhatsApp</a> ';if($items[0]['email'])echo '<a class="btn secondary" href="mailto:'.e($items[0]['email']).'?subject=Order&amp;body='.rawurlencode($msg).'">Email</a>';
   $t(['Medicine','Sellable stock','Sold in 30 days','Order'],$out);echo '</div>';}
  if(!$g)echo '<div class="panel">Nothing needs reordering.</div>';
 }else{
  $out=[];foreach($list as $m){$v=$m['d90']/90;$ahead=0;$risk=0;
   foreach(rows($pdo,'SELECT quantity,expiry_date FROM batches WHERE medicine_id=? AND quantity>0 ORDER BY expiry_date IS NULL,expiry_date',[$m['id']]) as $b){if(!$b['expiry_date'])continue;$days=max(0,(strtotime($b['expiry_date'])-strtotime('today'))/86400);$can=max(0,(int)floor($v*$days)-$ahead);$sell=min($can,(int)$b['quantity']);$risk+=$b['quantity']-$sell;$ahead+=$sell;}
   $cover=$v?$m['stock']/$v:null;$flag=$m['value']<=0?'':(!$m['d90']?'Dead':($cover>180?'Slow':''));if(!$flag&&!$risk)continue;
   $out[(int)($m['value']*100).'.'.$m['id']]=[e($m['name']),$flag?:'Expiry risk',$m['stock'],money($m['value']),$m['d90'],$cover===null?'—':round($cover),$risk];}
  uksort($out,fn($a,$b)=>(float)$b<=>(float)$a);
  echo '<div class="panel"><h3>Slow and dead stock</h3><p class="muted">Dead: no sales in 90 days. Slow: over 180 days of stock. At risk: units unlikely to sell before expiry. Needs 90 days of sales history to be reliable.</p>'.$print;$t(['Medicine','Status','Stock','Cost tied up','Sold 90 days','Days of stock','Units at risk'],$out);echo '</div>';
 }
}
