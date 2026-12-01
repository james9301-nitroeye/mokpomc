<?php
include_once('./_common.php');
if ($is_admin !== 'super') { http_response_code(403); exit('관리자만 접근할 수 있습니다.'); }
// The original endpoint only listed today's files; it did not perform an update.
header('Content-Type: application/json; charset=UTF-8');
$files=glob(G5_DATA_PATH.'/doctor/'.date('Ymd').'*');
echo json_encode(array('date'=>date('Ymd'),'files'=>array_map('basename',$files ?: array())),JSON_UNESCAPED_UNICODE);
