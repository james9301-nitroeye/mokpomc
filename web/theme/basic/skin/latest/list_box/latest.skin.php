<?php
global $is_admin;
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$latest_skin_url.'/style.css">', 0);
$list_count = (is_array($list) && $list) ? count($list) : 0;
?>

<div class="lat">
    <ul>
    <?php for ($i=0; $i<$list_count; $i++) {  ?>
        <li class="basic_li">
            <?php
            // 현재 시간 및 링크 제어 로직
            $now_time = date("Y-m-d H:i:s");
            $lt_href = $list[$i]['href']; // 기본값은 상세페이지(view) 링크

            // 5_4 게시판 전용 링크 제어 로직
            if ($bo_table == '5_4' && $list[$i]['wr_2']) {
                // 1. 관리자가 아니고(!is_admin) 2. 마감시간이 지났을 경우에만 목록으로 주소 변경
                if (!$is_admin && $now_time > $list[$i]['wr_2']) {
                    $lt_href = get_pretty_url($bo_table);
                }
                // 그 외(관리자이거나 기간 내인 경우)는 $list[$i]['href']를 유지하여 글 보기로 이동
            }

            if ($list[$i]['icon_secret']) echo "<i class=\"fa fa-lock\" aria-hidden=\"true\"></i><span class=\"sound_only\">비밀글</span> ";

            echo "<a href=\"".$lt_href."\"> "; // 결정된 링크 적용
            if ($list[$i]['is_notice'])
                echo "<strong>".$list[$i]['subject']."</strong>";
            else
                echo $list[$i]['subject'];

            // --- 기간 표시 대신 상태(지원 접수/진행마감) 표시 시작 ---
            if ($bo_table == '5_4' && $list[$i]['wr_1'] && $list[$i]['wr_2']) {
                if ($now_time > $list[$i]['wr_2']) {
                    // 기간 종료 후
                    echo " <span style='font-size:0.95em; color:#dc3545; font-weight:bold;'>[진행마감]</span>";
                } else {
                    // 기간 이내
                    echo " <span style='font-size:0.95em; color:#28a745; font-weight:bold;'>[지원 접수]</span>";
                }
            }
            // --- 상태 표시 끝 ---

            echo $list[$i]['icon_reply']." ";
            if ($list[$i]['icon_file']) echo " <i class=\"file\" aria-hidden=\"true\"></i>" ;

            if ($list[$i]['comment_cnt'])  echo "
            <span class=\"lt_cmt\"><span class=\"sound_only\">댓글</span>".$list[$i]['comment_cnt']."</span>";

            ?>
            <div class="lt_info">
                <span class="lt_date"><?php echo $list[$i]['datetime'] ?></span>                     
            </div>
            <?php  echo "</a>"; ?>
            <span class="lineborder line-top"></span>
            <span class="lineborder line-right"></span>
            <span class="lineborder line-btm"></span>
            <span class="lineborder line-left"></span>
        </li>
    <?php }  ?>
    <?php if ($list_count == 0) { //게시물이 없을 때  ?>
    <li class="empty_li">게시물이 없습니다.</li>
    <?php }  ?>
    </ul>
    <a href="<?php echo get_pretty_url($bo_table); ?>" class="lt_more"><span class="sound_only"><?php echo $bo_subject ?></span>더보기</a>

</div>