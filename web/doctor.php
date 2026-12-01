<?php
// 이미지 직접 출력용 (리다이렉트 X)
include_once('./_common.php'); // DB 연결만 필요. 출력 금지!

$code = isset($_GET['code']) && is_string($_GET['code']) ? preg_replace('/[^A-Za-z0-9_-]/', '', $_GET['code']) : '';
if (!is_string($_GET['code'] ?? '') || !$code) { http_response_code(400); exit; }

// 1) wr_code -> wr_id
$row = sql_fetch("SELECT wr_id FROM g5_write_3_1 WHERE wr_code = '".sql_real_escape_string($code)."' LIMIT 1");
if (!$row || !$row['wr_id']) { http_response_code(404); exit; }
$wr_id = (int)$row['wr_id'];

// 2) 첫 이미지 첨부(원본 파일명) 조회
$bo_table = '3_1';
$file = sql_fetch("
    SELECT bf_file
    FROM g5_board_file
    WHERE bo_table = '{$bo_table}'
      AND wr_id = {$wr_id}
      AND LOWER(SUBSTRING_INDEX(bf_file,'.',-1)) IN ('jpg','jpeg','png','gif','webp')
    ORDER BY bf_no ASC
    LIMIT 1
");
if (!$file || !$file['bf_file']) { http_response_code(404); exit; }

// 3) 실제 파일 경로
$base_path = realpath(G5_DATA_PATH.'/file/'.$bo_table);
$path = realpath($base_path.'/'.$file['bf_file']);
if (!$base_path || !$path || strpos($path, $base_path.DIRECTORY_SEPARATOR) !== 0) { http_response_code(404); exit; }
if (!is_file($path) || !is_readable($path)) { http_response_code(404); exit; }

// 4) 헤더 및 캐시
$mtime = filemtime($path);
$last_modified = gmdate('D, d M Y H:i:s', $mtime).' GMT';

// If-Modified-Since 처리(있으면 304 반환)
if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && $_SERVER['HTTP_IF_MODIFIED_SINCE'] === $last_modified) {
    header('HTTP/1.1 304 Not Modified');
    exit;
}

// 버퍼 정리(어떤 출력도 나오면 이미지가 깨짐)
while (ob_get_level()) ob_end_clean();

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
if (!in_array($mime, array('image/jpeg', 'image/png', 'image/gif', 'image/webp'), true)) { http_response_code(404); exit; }

// 헤더 전송
header('Content-Type: '.$mime);
header('Content-Length: '.filesize($path));
header('Cache-Control: public, max-age=604800, immutable'); // 7일
header('Last-Modified: '.$last_modified);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="'.basename($path).'"');

// 파일 전송
$fp = fopen($path, 'rb');
fpassthru($fp);
fclose($fp);
exit;
