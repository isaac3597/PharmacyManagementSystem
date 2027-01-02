<?php
if(role()!=='Admin') return;
$n=in_array((int)($_GET['months']??12),[6,12,24],true)?(int)($_GET['months']??12):12;
$start=date('Y-m-01',strtotime(date('Y-m-01').' -'.($n-1).' months'));
$data=[];for($i=0;$i<$n;$i++)$data[date('Y-m',strtotime("$start +$i months"))]=['rev'=>0,'cogs'=>0,'exp'=>0,'lost'=>0];
foreach(['rev'=>"SELECT DATE_FORMAT(created_at,'%Y-%m') m,SUM(total) v FROM sales WHERE voided_at IS NULL AND created_at>=? GROUP BY m",
 'cogs'=>"SELECT DATE_FORMAT(s.created_at,'%Y-%m') m,SUM(i.buy_price*i.quantity) v FROM sale_items i JOIN sales s ON s.id=i.sale_id WHERE s.voided_at IS NULL AND s.created_at>=? GROUP BY m",
 'exp'=>"SELECT DATE_FORMAT(expense_date,'%Y-%m') m,SUM(amount) v FROM expenses WHERE expense_date>=? GROUP BY m",
 'lost'=>"SELECT DATE_FORMAT(removed_at,'%Y-%m') m,SUM(quantity_removed*buy_price) v FROM expired_stock_removals WHERE removed_at>=? GROUP BY m",
 'take'=>"SELECT DATE_FORMAT(created_at,'%Y-%m') m,SUM(value_lost) v FROM stocktakes WHERE created_at>=? GROUP BY m"] as $k=>$sql)
 foreach(rows($pdo,$sql,[$start]) as $r) if(isset($data[$r['m']]))$data[$r['m']][$k==='take'?'lost':$k]+=(float)$r['v'];
foreach($data as &$d){$d['cost']=$d['cogs']+$d['exp']+$d['lost'];$d['net']=$d['rev']-$d['cost'];}unset($d);
$sum=fn($k)=>array_sum(array_column($data,$k));
function bars(array $data,array $series,string $label):void{
 $max=0;$min=0;foreach($data as $d)foreach($series as $k=>$c){$max=max($max,$d[$k]);$min=min($min,$d[$k]);}
 $span=($max-$min)?:1;$y=fn($v)=>20+($max-$v)/$span*200;$slot=700/count($data);$w=$slot*.7/count($series);
 echo '<div class="table-wrap"><svg viewBox="0 0 780 250" style="width:100%;min-width:600px" role="img" aria-label="'.e($label).'" font-size="10" fill="currentColor">';
 foreach(array_unique([$max,0,$min]) as $t)echo '<line x1="70" x2="770" y1="'.$y($t).'" y2="'.$y($t).'" stroke="currentColor" opacity=".25"/><text x="64" y="'.($y($t)+3).'" text-anchor="end">'.number_format($t).'</text>';
 $i=0;foreach($data as $m=>$d){$j=0;foreach($series as $k=>$c){$v=$d[$k];$col=$k==='net'&&$v<0?'#ef5b6b':$c;
   echo '<rect x="'.(70+$i*$slot+$slot*.15+$j*$w).'" y="'.min($y($v),$y(0)).'" width="'.$w.'" height="'.abs($y($v)-$y(0)).'" fill="'.$col.'"><title>'.date('M Y',strtotime("$m-01")).': '.e(money($v)).'</title></rect>';$j++;}
  if(count($data)<=12||$i%2===0)echo '<text x="'.(70+($i+.5)*$slot).'" y="240" text-anchor="middle">'.date('M y',strtotime("$m-01")).'</text>';$i++;}
 echo '</svg></div>';
}
$net=$sum('net');?>
<div class="panel"><form class="filter" method="get"><input type="hidden" name="page" value="analytics"><label>Period<select name="months" onchange="this.form.submit()"><?php foreach([6,12,24] as $o):?><option value="<?=$o?>" <?=$o===$n?'selected':''?>>Last <?=$o?> months</option><?php endforeach;?></select></label></form></div>
<div class="stats"><div class="stat"><span>Revenue</span><strong><?=money($sum('rev'))?></strong></div><div class="stat"><span>Total costs</span><strong><?=money($sum('cost'))?></strong></div><div class="stat"><span><?=$net<0?'Net loss':'Net profit'?></span><strong style="color:<?=$net<0?'#ef5b6b':'#25c5a0'?>"><?=money(abs($net))?></strong></div></div>
<div class="panel"><h3>Profit and loss by month</h3><p class="muted">Green is profit, red is loss. Hover over a bar for the amount.</p><?php bars($data,['net'=>'#25c5a0'],'Net profit or loss by month');?></div>
<div class="panel"><h3>Revenue (blue) against costs (orange)</h3><?php bars($data,['rev'=>'#4c8dff','cost'=>'#f2a33a'],'Revenue against costs by month');?></div>
<div class="panel"><h3>Monthly breakdown (KES)</h3><div class="table-wrap"><table><thead><tr><th>Month</th><th>Revenue</th><th>Cost of goods</th><th>Expenses</th><th>Stock losses</th><th>Profit / loss</th></tr></thead><tbody><?php foreach(array_reverse($data,true) as $m=>$d):?><tr><td><?=date('M Y',strtotime("$m-01"))?></td><?php foreach(['rev','cogs','exp','lost'] as $k):?><td><?=number_format($d[$k],2)?></td><?php endforeach;?><td><span class="tag <?=$d['net']<0?'danger':'good'?>"><?=number_format($d['net'],2)?></span></td></tr><?php endforeach;?></tbody></table></div></div>
