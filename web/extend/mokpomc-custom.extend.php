<?php
if (!defined('_GNUBOARD_')) exit;
function mokpomc_password_error($password) {
    if (strlen($password)<15 || !preg_match('/(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9])/', $password)) return '비밀번호는 영문 대소문자, 숫자, 특수문자를 혼합하여 15자 이상 입력해 주세요.';
    if (preg_match('/(.)\1{3,}/', $password)) return '동일 문자를 4번 이상 반복할 수 없습니다.';
    if (preg_match('/(1234|2345|3456|4567|5678|6789|7890|9876|8765|7654|6543|5432|4321|abcd)/i', $password)) return '연속된 문자나 숫자를 4개 이상 사용할 수 없습니다.';
    return '';
}
function mokpomc_before_write($board, $wr_id, $w) {
    global $is_guest, $is_admin;
    $password = $_POST['wr_password'] ?? '';
    if (!is_string($password)) alert('비밀번호를 확인해 주세요.');
    if (($is_guest && $w !== 'u') || ($w === 'u' && $password !== '')) {
        $error=mokpomc_password_error(stripslashes($password));if ($error) alert($error);
    }
    $allowed=array(
        'jpg'=>array('image/jpeg'),'jpeg'=>array('image/jpeg'),'png'=>array('image/png'),'gif'=>array('image/gif'),
        'pdf'=>array('application/pdf'),'doc'=>array('application/msword','application/x-ole-storage'),
        'docx'=>array('application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        'hwp'=>array('application/x-hwp','application/haansofthwp','application/CDFV2-corrupt','application/x-ole-storage'),
        'xls'=>array('application/vnd.ms-excel','application/vnd.ms-office','application/msexcel','application/x-msexcel','application/x-ms-excel','application/x-excel','application/x-dos_ms_excel','application/octet-stream','application/x-ole-storage'),
        'xlsx'=>array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
    );
    foreach (($_FILES['bf_file']['tmp_name'] ?? array()) as $i=>$temp) {
        if (!is_string($temp) || !is_uploaded_file($temp)) continue;
        $ext=strtolower(pathinfo($_FILES['bf_file']['name'][$i],PATHINFO_EXTENSION));
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($temp);
        if (!isset($allowed[$ext]) || !in_array($mime,$allowed[$ext],true)) alert('잘못된 파일 형식입니다. 이미지·PDF·Word·한글·Excel 문서를 첨부해 주세요.');
    }
    if (in_array($board['bo_table'], array('5_1','1_4'), true) && isset($_POST['wr_datetime']) && $_POST['wr_datetime'] !== '') {
        if (!$is_admin) alert('작성일 변경은 관리자만 가능합니다.');
        $value=$_POST['wr_datetime'];
        if (is_string($value) && preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/',$value)) $value.=' 00:00:00';
        $date=is_string($value) ? DateTime::createFromFormat('!Y-m-d H:i:s',$value) : false;
        if (!$date || $date->format('Y-m-d H:i:s') !== $value) alert('작성일은 YYYY-MM-DD HH:MM:SS 형식으로 입력하세요.');
        $_POST['wr_datetime']=$value;
    }
}
function mokpomc_after_write($board, $wr_id, $w) {
    global $is_admin, $g5;
    if (!$is_admin || !in_array($board['bo_table'], array('5_1','1_4'), true) || empty($_POST['wr_datetime'])) return;
    $date=sql_real_escape_string($_POST['wr_datetime']);
    sql_query("UPDATE ".$g5['write_prefix'].$board['bo_table']." SET wr_datetime='".$date."' WHERE wr_id=".(int)$wr_id);
}
function mokpomc_member_updated($w,$mb_id) {
    global $g5;
    if ($w==='u' && isset($_POST['mb_intercept_date']) && $_POST['mb_intercept_date']==='') {
        sql_query("UPDATE ".$g5['member_table']." SET mb_10='' WHERE mb_id='".sql_real_escape_string($mb_id)."'");
    }
}
add_event('write_update_before','mokpomc_before_write',10,3);
add_event('write_update_after','mokpomc_after_write',10,3);
add_event('admin_member_form_update','mokpomc_member_updated',10,2);
function mokpomc_member_form_label($mb,$w,$position) {
    if ($position !== 'table') return;
    echo '<script>jQuery(function($){$("label[for=mb_10]").text("로그인 시도 횟수");$("#mb_10").prop("readonly",true).after("<span> 접근차단일자를 해제하면 초기화됩니다.</span>");});</script>';
}
add_event('admin_member_form_add','mokpomc_member_form_label',10,3);
