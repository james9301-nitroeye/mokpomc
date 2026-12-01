<?php
$sub_menu = '100930';
include_once('./_common.php');
auth_check_menu($auth, $sub_menu, 'r');
if ($is_admin !== 'super') alert('최고관리자만 접근 가능합니다.');
$g5['title'] = '의료진 근무 일정관리';
$directory = realpath(G5_DATA_PATH.'/doctor');
function mokpomc_schedule_file($directory, $name) {
    if (!$directory || !is_string($name) || $name !== basename($name)) return false;
    $path = realpath($directory.'/'.$name);
    return $path && dirname($path) === $directory && is_file($path) && !is_link($directory.'/'.$name) ? $path : false;
}
function mokpomc_h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['action'] ?? '') : ($_GET['action'] ?? '');
$name = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['file_name'] ?? '') : ($_GET['file_name'] ?? '');
if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST 요청이 필요합니다.'); }
    auth_check_menu($auth, $sub_menu, 'd');
    check_admin_token();
    $path = mokpomc_schedule_file($directory, $name);
    if (!$path) alert('파일을 찾을 수 없습니다.');
    if (!unlink($path)) alert('파일을 삭제하지 못했습니다.');
    goto_url('./config_schedule.php');
}
if (in_array($action, array('view_csv', 'download'), true)) {
    $path = mokpomc_schedule_file($directory, $name);
    if (!$path) { http_response_code(404); exit('파일을 찾을 수 없습니다.'); }
    if ($action === 'download') {
        while (ob_get_level()) ob_end_clean();
        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename*=UTF-8''".rawurlencode($name));
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: '.filesize($path));
        readfile($path); exit;
    }
    if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'csv') alert('CSV 파일만 미리볼 수 있습니다.');
    include_once(G5_ADMIN_PATH.'/admin.head.php');
    echo '<h2>'.mokpomc_h($name).'</h2><div class="tbl_head01 tbl_wrap"><table><tbody>';
    $fp=fopen($path,'r');
    while (($row=fgetcsv($fp,0,',','"','\\')) !== false) {
        echo '<tr>';foreach ($row as $cell) echo '<td>'.mokpomc_h($cell ?? '').'</td>';echo '</tr>';
    }
    fclose($fp);echo '</tbody></table></div>';
    include_once(G5_ADMIN_PATH.'/admin.tail.php');exit;
}
$token = get_admin_token();
include_once(G5_ADMIN_PATH.'/admin.head.php');
$files = array();
if ($directory) foreach (scandir($directory) as $name) {
    $path=mokpomc_schedule_file($directory,$name);
    if ($path) $files[$name]=filemtime($path);
}
arsort($files);
echo '<p>총 '.count($files).'개 파일</p><div class="tbl_head01 tbl_wrap"><table><thead><tr><th>파일명</th><th>크기</th><th>수정일</th><th>다운로드</th><th>삭제</th></tr></thead><tbody>';
foreach ($files as $name=>$mtime) {
    $query='?file_name='.rawurlencode($name);
    echo '<tr><td><a href="'.$query.'&amp;action=view_csv">'.mokpomc_h($name).'</a></td><td>'.number_format(filesize($directory.'/'.$name)).' bytes</td><td>'.date('Y-m-d H:i:s',$mtime).'</td><td><a href="'.$query.'&amp;action=download">다운로드</a></td><td>';
    echo '<form method="post" onsubmit="return confirm(\'이 파일을 삭제하시겠습니까?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="token" value="'.mokpomc_h($token).'"><input type="hidden" name="file_name" value="'.mokpomc_h($name).'"><button type="submit" class="btn btn_02">삭제</button></form></td></tr>';
}
echo '</tbody></table></div>';
include_once(G5_ADMIN_PATH.'/admin.tail.php');
