<?php
// ===================================================================================
// [페이지 기본 설정]
// ===================================================================================

$sub_menu = '100950';
include_once('./_common.php');
auth_check_menu($auth, $sub_menu, "r");

// ===================================================================================
// [데이터 조회 로직 - 최종 수정]
// ===================================================================================

$table_name = $g5['write_prefix'] . '3_1';

// [핵심 1] 출력하고 싶은 필드의 순서를 미리 정의
$desired_order = array(
    'wr_id','ca_name','wr_subject','wr_code',
    'wr_content','wr_seo_title','wr_link1','wr_link2'
);

// mbstring 미설치 대비(호스팅사 환경 안정화)
if (!function_exists('mb_strlen')) { function mb_strlen($s){ return strlen($s); } }
if (!function_exists('mb_substr')) { function mb_substr($s,$st,$len){ return substr($s,$st,$len); } }

// ===================================================================================
// [핵심 2] 안전한 컬럼 목록 가져오기 (SHOW COLUMNS 미사용)
//   1) SELECT * LIMIT 1 → 키 추출
//   2) DESCRIBE 보조 (허용 서버에서만)
//   3) fallback 목록
// ===================================================================================

$all_fields = array();

// 1) 한 줄에서 키 추출 (권한·제약 우회)
$row_for_fields = function_exists('sql_fetch')
    ? sql_fetch("SELECT * FROM `{$table_name}` LIMIT 1", false)  // false로 fatal 방지
    : null;

if (is_array($row_for_fields) && !empty($row_for_fields)) {
    $all_fields = array_keys($row_for_fields);
}

// 2) 보조: DESCRIBE (허용 서버에서만)
if (empty($all_fields)) {
    $desc_rs = sql_query("DESCRIBE `{$table_name}`", false);
    if ($desc_rs) {
        while ($d = sql_fetch_array($desc_rs)) {
            if (!empty($d['Field'])) $all_fields[] = $d['Field'];
        }
    }
}

// 3) fallback: 그누보드 write 기본 컬럼
if (empty($all_fields)) {
    $all_fields = array(
        'wr_id','ca_name','wr_subject','wr_content','wr_seo_title',
        'mb_id','wr_name','wr_email','wr_homepage','wr_datetime','wr_last','wr_ip',
        'wr_hit','wr_good','wr_nogood','wr_link1','wr_link2','wr_file','wr_option','wr_code',
        'wr_1','wr_2','wr_3','wr_4','wr_5','wr_6','wr_7','wr_8','wr_9','wr_10'
    );
}

// ===================================================================================
// [핵심 3] 표시 필드 최종 정렬
// ===================================================================================

$display_fields = array();
foreach ($desired_order as $field) {
    if (in_array($field, $all_fields, true)) $display_fields[] = $field;
}
$remaining_fields = array_values(array_diff($all_fields, $display_fields));
$display_fields = array_merge($display_fields, $remaining_fields);

// ===================================================================================
// [핵심 4] 데이터 조회: 결과를 먼저 전부 배열로 적재 후 렌더링
//   - sql_query(..., false)로 fatal 방지
//   - sql_num_rows 대신 count($rows) 사용
// ===================================================================================

$sql = "SELECT * FROM `{$table_name}` ORDER BY wr_id DESC";
$result = sql_query($sql, false);

$rows = array();
if ($result) {
    if (function_exists('sql_fetch_assoc')) {
        while ($r = sql_fetch_assoc($result)) { $rows[] = $r; }
    } else {
        while ($r = sql_fetch_array($result)) { $rows[] = $r; }
    }
}
$total_count = count($rows);

// 5. 페이지 제목
$html_title   = "게시판 선택 필드 조회";
$g5['title']  = $html_title.' (g5_write_3_1)';

// ===================================================================================
// [화면 출력 시작]
// ===================================================================================

include_once(G5_ADMIN_PATH.'/admin.head.php');
?>

<div class="tbl_head01 tbl_wrap">
    <h1><?php echo $g5['title']; ?></h1>
    <p style="margin-top:10px;">
        총 <strong><?php echo number_format($total_count); ?></strong>개의 데이터가 조회되었습니다.
    </p>
    <p style="margin-top:5px; color:#999; word-break:break-all;">
        ※ 표시 필드 순서:
        <?php echo htmlspecialchars(implode(', ', $display_fields), ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <div style="width:100%; overflow-x:auto; margin-top:15px; border:1px solid #ddd;">
        <table class="table-striped table-bordered" style="min-width:1200px; table-layout:auto; white-space:nowrap;">
            <caption><?php echo $g5['title']; ?></caption>
            <thead>
                <tr>
                    <?php
                    if (empty($display_fields)) {
                        echo '<th scope="col">데이터</th>';
                    } else {
                        foreach ($display_fields as $field_name) {
                            echo '<th scope="col">'.htmlspecialchars($field_name, ENT_QUOTES, 'UTF-8').'</th>';
                        }
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($total_count === 0) {
                    echo '<tr><td colspan="'.max(1, count($display_fields)).'" class="text-center" style="padding:50px 0;">테이블에 데이터가 없습니다.</td></tr>';
                } else {
                    foreach ($rows as $row) {
                        echo '<tr>';
                        if (empty($display_fields)) {
                            $json = json_encode($row, JSON_UNESCAPED_UNICODE);
                            echo '<td title="'.htmlspecialchars($json, ENT_QUOTES, 'UTF-8').'">'.$json.'</td>';
                        } else {
                            foreach ($display_fields as $field_name) {
                                $field_value   = isset($row[$field_name]) ? (string)$row[$field_name] : '';
                                $display_value = htmlspecialchars($field_value, ENT_QUOTES, 'UTF-8');
                                if (mb_strlen($display_value, 'UTF-8') > 50) {
                                    $display_value = mb_substr($display_value, 0, 50).'...';
                                }
                                echo '<td title="'.htmlspecialchars($field_value, ENT_QUOTES, 'UTF-8').'">'.$display_value.'</td>';
                            }
                        }
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// 관리자 페이지의 하단
include_once('./admin.tail.php');
