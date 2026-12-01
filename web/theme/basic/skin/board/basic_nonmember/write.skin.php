<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);
?>

<section id="bo_w">
    <h2 class="sound_only"><?php echo $g5['title'] ?></h2>

    <!-- 게시물 작성/수정 시작 { -->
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
    <?php
    $option = '';
    $option_hidden = '';
    if ($is_notice || $is_html || $is_secret || $is_mail) {
        $option = '';
        if ($is_notice) {
            $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="notice" name="notice"  class="" value="1" '.$notice_checked.'>'.PHP_EOL.'<label for="notice">공지</label></li>';
        }
        if ($is_html) {
            if ($is_dhtml_editor) {
                $option_hidden .= '<input type="hidden" value="html1" name="html">';
            } else {
                $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="html" name="html" onclick="html_auto_br(this);" class="" value="'.$html_value.'" '.$html_checked.'>'.PHP_EOL.'<label for="html">html</label></li>';
            }
        }
        if ($is_secret) {
            if ($is_admin || $is_secret==1) {
                $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="secret" name="secret"  class="selec_chk" value="secret" '.$secret_checked.'>'.PHP_EOL.'<label for="secret"><span></span>비밀글</label></li>';
            } else {
                $option_hidden .= '<input type="hidden" name="secret" value="secret">';
            }
        }
        if ($is_mail) {
            $option .= PHP_EOL.'<li class="chk_box"><input type="checkbox" id="mail" name="mail"  class="selec_chk" value="mail" '.$recv_email_checked.'>'.PHP_EOL.'<label for="mail"><span></span>답변메일받기</label></li>';
        }
    }
    echo $option_hidden;
    ?>
    <p style="text-align:right;">
        <span style="color:red">*</span>표시는 필수 입력 사항입니다. "비밀번호 조건"이 일치되어야 글쓰기 버튼이 표시됩니다.
        <span id="password_rule_message" style="display:none; margin-left:10px; color:#d9534f; font-size:12px;"></span>
    </p>

    <?php if ($is_category) { ?>
    <div class="bo_w_select write_div">
        <label for="ca_name" class="sound_only">분류<strong>필수</strong></label>
        <select name="ca_name" id="ca_name" required>
            <option value="">분류를 선택하세요</option>
            <?php echo $category_option ?>
        </select>
    </div>
    <?php } ?>

    <div class="bo_w_info write_div">
	    <?php if ($is_name) { ?>
	        <label for="wr_name" class="sound_only">닉네임<strong>필수</strong></label>
	        <input type="text" name="wr_name" value="<?php echo $name ?>" id="wr_name" required class="frm_input half_input required" placeholder="닉네임">
	    <?php } ?>

	    <?php if ($is_password) { ?>
	        <label for="wr_password" class="sound_only">확인번호<strong>필수</strong></label>
	        <input type="password" name="wr_password" id="wr_password" <?php echo $password_required ?> class="frm_input half_input <?php echo $password_required ?>" placeholder="15자 이상,영문 대/소문자, 숫자, 특수문자를 혼합 작성." minlength="15" pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9]).{15,}" title="길이: 최소 15자 이상, 영문 대/소문자, 숫자, 특수문자를 혼합 조건으로 입력 바랍니다." autocomplete="new-password" aria-describedby="password_rule_message" oninput="check_password_strength();" onblur="check_password_strength();">
	    <?php } ?>

	    <?php if ($is_email) { ?>
			<!--<label for="wr_email" class="sound_only">이메일</label>
			<input type="text" name="wr_email" value="<?php echo $email ?>" id="wr_email" class="frm_input half_input email " placeholder="이메일">-->
	    <?php } ?>


	    <?php if ($is_homepage) { ?>
	        <!--<label for="wr_homepage" class="sound_only">홈페이지</label>
	        <input type="text" name="wr_homepage" value="<?php echo $homepage ?>" id="wr_homepage" class="frm_input half_input" size="50" placeholder="홈페이지">-->
	    <?php } ?>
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
        <label for="wr_subject" class="sound_only">제목<strong>필수</strong></label>

        <div id="autosave_wrapper" class="write_div">
            <input type="text" name="wr_subject" value="<?php echo $subject ?>" id="wr_subject" required class="frm_input full_input required" size="50" maxlength="255" placeholder="제목">
            <?php if ($is_member) { // 임시 저장된 글 기능 ?>
            <script src="<?php echo G5_JS_URL; ?>/autosave.js"></script>
            <?php if($editor_content_js) echo $editor_content_js; ?>
            <button type="button" id="btn_autosave" class="btn_frmline">임시 저장된 글 (<span id="autosave_count"><?php echo $autosave_count; ?></span>)</button>
            <div id="autosave_pop">
                <strong>임시 저장된 글 목록</strong>
                <ul></ul>
                <div><button type="button" class="autosave_close">닫기</button></div>
            </div>
            <?php } ?>
        </div>

    </div>

    <div class="write_div">
        <label for="wr_content" class="sound_only">내용<strong>필수</strong></label>
        <div class="wr_content <?php echo $is_dhtml_editor ? $config['cf_editor'] : ''; ?>">
            <?php if($write_min || $write_max) { ?>
            <!-- 최소/최대 글자 수 사용 시 -->
            <p id="char_count_desc">이 게시판은 최소 <strong><?php echo $write_min; ?></strong>글자 이상, 최대 <strong><?php echo $write_max; ?></strong>글자 이하까지 글을 쓰실 수 있습니다.</p>
            <?php } ?>
            <?php echo $editor_html; // 에디터 사용시는 에디터로, 아니면 textarea 로 노출 ?>
            <?php if($write_min || $write_max) { ?>
            <!-- 최소/최대 글자 수 사용 시 -->
            <div id="char_count_wrap"><span id="char_count"></span>글자</div>
            <?php } ?>
        </div>

    </div>


    <?php for ($i=0; $is_file && $i<$file_count; $i++) { ?>
    <div class="bo_w_flie write_div">
        <div class="file_wr write_div">
            <label for="bf_file_<?php echo $i+1 ?>" class="lb_icon"><i class="fa fa-folder-open" aria-hidden="true"></i><span class="sound_only"> 파일 #<?php echo $i+1 ?></span></label>
            <input type="file" name="bf_file[]" id="bf_file_<?php echo $i+1 ?>" title="파일첨부 <?php echo $i+1 ?> : 용량 <?php echo $upload_max_filesize ?> 이하만 업로드 가능" class="frm_file ">
        </div>
        <?php if ($is_file_content) { ?>
        <input type="text" name="bf_content[]" value="<?php echo ($w == 'u') ? $file[$i]['bf_content'] : ''; ?>" title="파일 설명을 입력해주세요." class="full_input frm_input" size="50" placeholder="파일 설명을 입력해주세요.">
        <?php } ?>

        <?php if($w == 'u' && $file[$i]['file']) { ?>
        <span class="file_del">
            <input type="checkbox" id="bf_file_del<?php echo $i ?>" name="bf_file_del[<?php echo $i;  ?>]" value="1"> <label for="bf_file_del<?php echo $i ?>"><?php echo $file[$i]['source'].'('.$file[$i]['size'].')';  ?> 파일 삭제</label>
        </span>
        <?php } ?>

    </div>
    <?php } ?>

    <div>
        <div class="bo_w_agree" style="background-color: #dee8ef;">
            <p><strong>· 운영에 부적합하다고 판단되는 글은 임의로 삭제 처리되며, 게시글 내용에 따라 이동처리 될 수 있음을 알려 드립니다.</strong></p><br>
            <p><strong>· 내용을 입력 시 주민등록번호, 연락처 등 개인정보가 노출되지 않도록 주의하시길 바랍니다.</strong></p>
        </div>    
        <!-- <input type="checkbox" id="agree" name="agree" required class="frm_input"><label for="agree" class="agree_label">개인정보 수집 및 이용 동의</label>
        <div class="bo_w_agree">
            <p>* 수집항목 : [필수]회원정보(이름)</p>
            <p>* 개인정보의 수집 및 이용목적 : 문의 확인 및 처리</p>
            <p>* 개인정보의 보유 및 이용기간 : 3년</p>
            <p>* 귀하는 동의를 거절할 수 있는 권리를 보유하며, 동의를 거절하는 경우 문의에 대한 처리에 제한이 있습니다.</p>
            <p>* 기타 게시글 내용에 개인정보가 입력되었을 경우 비밀글 처리되고 추가 조치가 될 수도 있습니다.</p>
        </div> -->
    </div>
    <?php if ($is_use_captcha) { //자동등록방지  ?>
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
    <?php if($write_min || $write_max) { ?>
    // 글자수 제한
    var char_min = parseInt(<?php echo $write_min; ?>); // 최소
    var char_max = parseInt(<?php echo $write_max; ?>); // 최대
    check_byte("wr_content", "char_count");

    $(function() {
        $("#wr_content").on("keyup", function() {
            check_byte("wr_content", "char_count");
        });
    });

    <?php } ?>
    function html_auto_br(obj)
    {
        if (obj.checked) {
            result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
            if (result)
                obj.value = "html2";
            else
                obj.value = "html1";
        }
        else
            obj.value = "";
    }

    function is_password_valid(password)
    {
        if (!password) {
            return { valid: false, message: "" };
        }

        var passwordRegex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9]).{15,}$/;
        var repeatRegex = /(.)\1{3,}/;
        var sequentialRegex = /(1234|2345|3456|4567|5678|6789|7890|9876|8765|7654|6543|5432|4321|abcd)/i;

        if (!passwordRegex.test(password)) {
            return { valid: false, message: "길이: 최소 15자 이상, 영문 대/소문자, 숫자, 특수문자를 혼합 조건으로 입력 바랍니다." };
        }

        if (repeatRegex.test(password)) {
            return { valid: false, message: "비밀번호에 동일한 문자가 4번 이상 반복될 수 없습니다." };
        }

        if (sequentialRegex.test(password)) {
            return { valid: false, message: "비밀번호에 연속된 문자나 숫자를 4개 이상 사용할 수 없습니다." };
        }

        return { valid: true, message: "훌륭한 비밀번호 입니다!" };
    }

    function check_password_strength()
    {
        var password_input = document.getElementById("wr_password");
        var message_box = document.getElementById("password_rule_message");
        var submit_button = document.getElementById("btn_submit");

        if (!password_input || !message_box || !submit_button) {
            return;
        }

        if (!password_input.value) {
            message_box.style.display = "none";
            submit_button.style.display = "none";
            password_input.setCustomValidity("");
            return;
        }

        var result = is_password_valid(password_input.value);

        if (result.valid) {
            message_box.style.display = "inline";
            message_box.style.color = "#1e7e34";
            message_box.textContent = result.message;
            submit_button.style.display = "inline-block";
            password_input.setCustomValidity("");
        } else {
            message_box.style.display = "inline";
            message_box.style.color = "#d9534f";
            message_box.textContent = result.message;
            submit_button.style.display = "none";
            password_input.setCustomValidity(result.message);
        }
    }

    $(function() {
        var password_input = document.getElementById("wr_password");
        if (password_input) {
            password_input.addEventListener("input", check_password_strength);
            password_input.addEventListener("keyup", check_password_strength);
            password_input.addEventListener("blur", check_password_strength);
            check_password_strength();
        }
    });

    function fwrite_submit(f)
    {
        <?php echo $editor_js; // 에디터 사용시 자바스크립트에서 내용을 폼필드로 넣어주며 내용이 입력되었는지 검사함   ?>

        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url+"/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function(data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('"+subject+"')가 포함되어있습니다");
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
            if (typeof(ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        if (document.getElementById("char_count")) {
            if (char_min > 0 || char_max > 0) {
                var cnt = parseInt(check_byte("wr_content", "char_count"));
                if (char_min > 0 && char_min > cnt) {
                    alert("내용은 "+char_min+"글자 이상 쓰셔야 합니다.");
                    return false;
                }
                else if (char_max > 0 && char_max < cnt) {
                    alert("내용은 "+char_max+"글자 이하로 쓰셔야 합니다.");
                    return false;
                }
            }
        }

        var password_input = document.getElementById("wr_password");
        if (password_input && password_input.value) {
            var password_result = is_password_valid(password_input.value);
            if (!password_result.valid) {
                check_password_strength();
                password_input.focus();
                password_input.reportValidity();
                return false;
            }
        }

        <?php echo $captcha_js; // 캡챠 사용시 자바스크립트에서 입력된 캡챠를 검사함  ?>
		
		let is_invalid_file = false;
        let file_ext = [".doc", ".docx", ".pdf", ".jpg", ".hwp", ".png", ".xls", ".xlsx"];

        let files = document.querySelectorAll("input[name='bf_file[]']");

        for (let i = 0; i < files.length; i++) {
            if (files[i].value === '') continue;

            let file = files[i].files[0]; // 파일 객체 가져오기
            if (!file) continue;

            // 확장자 검사
            let last_dot = file.name.lastIndexOf(".");
            let ext = file.name.substring(last_dot).toLowerCase();

            if (file_ext.indexOf(ext) === -1) {
                is_invalid_file = true;
                break;
            }
        }

        if (is_invalid_file) {
            alert("파일 확장자를 확인 해주세요.");
            return false;
        }

        document.getElementById("btn_submit").disabled = "disabled";
        return true;

    }
    </script>
</section>
<!-- } 게시물 작성/수정 끝 -->
