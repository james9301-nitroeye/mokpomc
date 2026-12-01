<?php
include_once('./_common.php');
$co_id='2_5';
$g5['title']='비급여 전체 목록';
include_once('./_head.php');
$labels=array('num'=>'번호','bun1'=>'분류','name'=>'명칭','code'=>'코드','bg'=>'구분','price'=>'비용','price2'=>'최저비용','price3'=>'최대비용','poham'=>'치료재료대','poham2'=>'약제비','if'=>'특이사항','date2'=>'최종변경일');
echo '<div class="tbl_head01 tbl_wrap"><table><thead><tr>';
foreach ($labels as $label) echo '<th>'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</th>';
echo '</tr></thead><tbody>';
$rs=sql_query('SELECT * FROM bigup ORDER BY num');
while ($row=sql_fetch_array($rs)) {
    echo '<tr>';foreach ($labels as $key=>$label) echo '<td>'.htmlspecialchars((string)($row[$key] ?? ''),ENT_QUOTES,'UTF-8').'</td>';echo '</tr>';
}
echo '</tbody></table></div>';
include_once('./_tail.php');
