<?php
$sub_menu='100960';
include_once('./_common.php');
auth_check_menu($auth,$sub_menu,'r');
if ($is_admin!=='super') alert('최고관리자만 접근 가능합니다.');
$g5['title']='이전 관리자 로그 조회';
include_once(G5_ADMIN_PATH.'/admin.head.php');
$exists=sql_fetch("SELECT COUNT(*) AS n FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='g5_admin_log'");
if (!$exists['n']) {
    echo '<div class="local_desc01 local_desc"><p>제공된 DB 백업에 관리자 로그 테이블이 없습니다. 이전 기록을 조회하려면 기존 서버의 로그 테이블 백업이 필요합니다.</p></div>';
} else {
    $fields=array('ip'=>'IP','path'=>'경로','menu'=>'메뉴');
    $field=isset($fields[$_GET['sfl'] ?? '']) ? $_GET['sfl'] : 'ip';
    $search=is_string($_GET['stx'] ?? '') ? $_GET['stx'] ?? '' : '';
    $where=$search!=='' ? " WHERE ".$field." LIKE '%".sql_real_escape_string(stripslashes($search))."%'" : '';
    $page=max(1,(int)($_GET['page'] ?? 1));$offset=($page-1)*50;
    echo '<form method="get"><select name="sfl">';foreach($fields as $key=>$label) echo '<option value="'.$key.'"'.($field===$key?' selected':'').'>'.$label.'</option>';
    echo '</select><input name="stx" value="'.htmlspecialchars(stripslashes($search),ENT_QUOTES,'UTF-8').'"><button>검색</button></form>';
    echo '<div class="tbl_head01 tbl_wrap"><table><thead><tr><th>번호</th><th>IP</th><th>경로</th><th>메뉴</th><th>접근시간</th></tr></thead><tbody>';
    $rs=sql_query('SELECT idx,ip,path,menu,regdate FROM g5_admin_log'.$where.' ORDER BY idx DESC LIMIT '.$offset.',50');
    while($row=sql_fetch_array($rs)) {echo '<tr>';foreach($row as $value) echo '<td>'.htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8').'</td>';echo '</tr>';}
    echo '</tbody></table></div>';
    $count=sql_fetch('SELECT COUNT(*) AS n FROM g5_admin_log'.$where);
    echo get_paging(10,$page,(int)ceil($count['n']/50),'./admin_log.php?sfl='.rawurlencode($field).'&amp;stx='.rawurlencode(stripslashes($search)).'&amp;page=');
}
include_once(G5_ADMIN_PATH.'/admin.tail.php');
