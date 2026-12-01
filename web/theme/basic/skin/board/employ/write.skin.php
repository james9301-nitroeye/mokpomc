<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);

// 수정 시 기존 데이터 분리 (Y-m-d H:i:s -> 날짜, 시, 분)
$wr_1_date = $wr_1_h = $wr_1_m = '';
$wr_2_date = $wr_2_h = $wr_2_m = '';

if($w == 'u') {
    if($write['wr_1']) {
        $dt1 = explode(' ', $write['wr_1']);
        $wr_1_date = $dt1[0];
        $tm1 = explode(':', $dt1[1]);
        $wr_1_h = $tm1[0];
        $wr_1_m = $tm1[1];
    }
    if($write['wr_2']) {
        $dt2 = explode(' ', $write['wr_2']);
        $wr_2_date = $dt2[0];
        $tm2 = explode(':', $dt2[1]);
        $wr_2_h = $tm2[0];
        $wr_2_m = $tm2[1];
    }
}
?>

<link rel="stylesheet" href="/js/datepicker/jquery-ui.css">
<script src="/js/datepicker/jquery-ui.js"></script>

<section id="bo_w">
    <h2 class="sound_only"><?php echo $g5['title'] ?></h2>

    <form name="fwrite" id="fwrite" action="<?php echo $action_url ?>" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off" style="width:<?php echo $width; ?>">
    <input type="hidden" name="uid" value="<?php echo get_uniqid(); ?>">
    <input type="hidden" name="w" value="<?php echo $w ?>">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="wr_id" value="<?php echo $wr_id ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
    
    <input type="hidden" name="wr_1" value="<?php echo htmlspecialchars($write['wr_1'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="wr_2" value="<?php echo htmlspecialchars($write['wr_2'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <?php
    // 공지사항 및 옵션 로직 복원 시작
    $option = '';
    $option_hidden = '';
    if ($is_notice || $is_html || $is_secret || $is_mail) { 
        $option = '';
        if ($is_notice) {
            $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="notice" name="notice" value="1" '.$notice_checked.'>'.PHP_EOL.'<label for="notice">공지</label></li>';
        }
        if ($is_html) {
            if ($is_dhtml_editor) {
                $option_hidden .= '<input type="hidden" value="html1" name="html">';
            } else {
                $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="html" name="html" onclick="html_auto_br(this);" value="'.$html_value.'" '.$html_checked.'>'.PHP_EOL.'<label for="html">html</label></li>';
            }
        }
        if ($is_secret) {
            if ($is_admin || $is_secret==1) {
                $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="secret" name="secret" value="secret" '.$secret_checked.'>'.PHP_EOL.'<label for="secret">비밀글</label></li>';
            } else {
                $option_hidden .= '<input type="hidden" name="secret" value="secret">';
            }
        }
        if ($is_mail) {
            $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="mail" name="mail" value="mail" '.$recv_email_checked.'>'.PHP_EOL.'<label for="mail">답변메일받기</label></li>';
        }
    }
    echo $option_hidden;
    // 공지사항 및 옵션 로직 복원 끝
    ?>
    
    <div class="bo_w_info write_div">
        <?php if ($is_name) { ?><input type="text" name="wr_name" value="<?php echo $name ?>" id="wr_name" required class="frm_input half_input required" placeholder="이름"><?php } ?>
        <?php if ($is_password) { ?><input type="password" name="wr_password" id="wr_password" <?php echo $password_required ?> class="frm_input half_input <?php echo $password_required ?>" placeholder="비밀번호"><?php } ?>
    </div>

    <?php if ($option) { ?>
    <div class="write_div">
        <span class="sound_only">옵션</span>
        <ul class="bo_v_option">
            <?php echo $option ?>
        </ul>
    </div>
    <?php } ?>

    <div class="bo_w_tit write_div">
        <div id="autosave_wrapper" class="write_div">
            <input type="text" name="wr_subject" value="<?php echo $subject ?>" id="wr_subject" required class="frm_input full_input required" size="50" maxlength="255" placeholder="제목">
        </div>
        
        <div class="write_div" style="border:1px solid #ddd; padding:15px; margin-top:10px; background:#f9f9f9;">
            <div style="margin-bottom:10px;"><strong><i class="fa fa-clock-o"></i> 공개 기간 설정</strong></div>
            
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:5px;">
                    <input type="text" id="wr_1_date" value="<?php echo $wr_1_date; ?>" class="frm_input datepicker" size="12" placeholder="시작일" readonly required>
                    <select id="wr_1_h" class="frm_input"><?php for($i=0;$i<24;$i++){ $v=sprintf("%02d",$i); echo "<option value='$v'".($wr_1_h==$v?' selected':'').">{$v}시</option>"; } ?></select>
                    <select id="wr_1_m" class="frm_input"><?php for($i=0;$i<60;$i+=10){ $v=sprintf("%02d",$i); echo "<option value='$v'".($wr_1_m==$v?' selected':'').">{$v}분</option>"; } ?></select>
                </div>
                
                <span>~</span>

                <div style="display:flex; align-items:center; gap:5px;">
                    <input type="text" id="wr_2_date" value="<?php echo $wr_2_date; ?>" class="frm_input datepicker" size="12" placeholder="종료일" readonly required>
                    <select id="wr_2_h" class="frm_input"><?php for($i=0;$i<24;$i++){ $v=sprintf("%02d",$i); echo "<option value='$v'".($wr_2_h==$v?' selected':'').">{$v}시</option>"; } ?></select>
                    <select id="wr_2_m" class="frm_input"><?php for($i=0;$i<60;$i+=10){ $v=sprintf("%02d",$i); echo "<option value='$v'".($wr_2_m==$v?' selected':'').">{$v}분</option>"; } ?></select>
                </div>
            </div>
            <p class="frm_info" style="margin-top:8px; color:#666;">※ 기간이 지나면 리스트에서 클릭(상세보기)이 제한됩니다.</p>
        </div>
    </div>

    <div class="write_div">
        <?php echo $editor_html; ?>
    </div>

    <?php for ($i=1; $is_link && $i<=G5_LINK_COUNT; $i++) { ?>
    <div class="bo_w_link write_div">
        <label for="wr_link<?php echo $i ?>"><i class="fa fa-link" aria-hidden="true"></i><span class="sound_only"> 링크 #<?php echo $i ?></span></label>
        <input type="text" name="wr_link<?php echo $i ?>" value="<?php if($w=="u"){ echo $write['wr_link'.$i]; } ?>" id="wr_link<?php echo $i ?>" class="frm_input full_input" size="50">
    </div>
    <?php } ?>

    <?php for ($i=0; $is_file && $i<$file_count; $i++) { ?>
    <div class="bo_w_flie write_div">
        <div class="file_wr write_div">
            <label for="bf_file_<?php echo $i+1 ?>" class="lb_icon"><i class="fa fa-folder-open" aria-hidden="true"></i><span class="sound_only"> 파일 #<?php echo $i+1 ?></span></label>
            <input type="file" name="bf_file[]" id="bf_file_<?php echo $i+1 ?>" title="파일첨부 <?php echo $i+1 ?> : 용량 <?php echo $upload_max_filesize ?> 이하만 업로드 가능" class="frm_file ">
        </div>
        <?php if($w == 'u' && $file[$i]['file']) { ?>
        <span class="file_del">
            <input type="checkbox" id="bf_file_del<?php echo $i ?>" name="bf_file_del[<?php echo $i;  ?>]" value="1"> <label for="bf_file_del<?php echo $i ?>"><?php echo $file[$i]['source'].'('.$file[$i]['size'].')';  ?> 파일 삭제</label>
        </span>
        <?php } ?>
    </div>
    <?php } ?>

    <?php if ($is_use_captcha) { ?>
    <div class="write_div">
        <?php echo $captcha_html ?>
    </div>
    <?php } ?>

    <div class="btn_confirm write_div">
        <a href="<?php echo get_pretty_url($bo_table); ?>" class="btn_cancel btn">취소</a>
        <button type="submit" id="btn_submit" accesskey="s" class="btn_submit btn">작성완료</button>
    </div>
    </form>

    <script>
    $(document).ready(function() {
        $(".datepicker").datepicker({
            dateFormat: 'yy-mm-dd',
            showMonthAfterYear: true,
            monthNamesShort: ['1월','2월','3월','4월','5월','6월','7월','8월','9월','10월','11월','12월'],
            dayNamesMin: ['일','월','화','수','목','금','토'],
            changeYear: true,
            changeMonth: true
        });
    });     

    function fwrite_submit(f)
    {
        // 날짜/시간 합치기 (Y-m-d H:i:s 형식으로 변환하여 hidden 필드에 삽입)
        f.wr_1.value = $("#wr_1_date").val() + " " + $("#wr_1_h").val() + ":" + $("#wr_1_m").val() + ":00";
        f.wr_2.value = $("#wr_2_date").val() + " " + $("#wr_2_h").val() + ":" + $("#wr_2_m").val() + ":00";

        // 입력 체크
        if(!$("#wr_1_date").val() || !$("#wr_2_date").val()) {
            alert("공개 시작일과 종료일을 입력해주세요.");
            return false;
        }

        if (f.wr_1.value >= f.wr_2.value) {
            alert("종료 일시가 시작 일시보다 빠르거나 같을 수 없습니다.");
            return false;
        }

        <?php echo $editor_js; ?>
        
        document.getElementById("btn_submit").disabled = "disabled";
        return true;
    }
    </script>
</section>