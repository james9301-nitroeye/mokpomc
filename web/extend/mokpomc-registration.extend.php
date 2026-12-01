<?php
if (!defined('_GNUBOARD_')) exit;
// Preserve the original site's disabled self-service registration form.
$mokpomc_script = $_SERVER['SCRIPT_NAME'] ?? '';
if (in_array($mokpomc_script, array('/bbs/register_form.php', '/bbs/register_form_update.php'), true)) {
    http_response_code(403);
    exit('회원가입 및 회원정보 변경은 관리자에게 문의해 주세요.');
}
if ($mokpomc_script === '/bbs/register.php'
    && !in_array($_SERVER['REMOTE_ADDR'] ?? '', array('221.144.12.3', '121.149.80.124', '114.30.180.174'), true)) {
    http_response_code(403);
    exit('접근 권한이 없습니다.');
}
