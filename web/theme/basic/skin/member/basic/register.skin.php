<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$member_skin_url.'/style.css">', 0);
?>

<!-- 회원가입약관 동의 시작 { -->
<div class="register">

    <form  name="fregister" id="fregister" action="<?php echo $register_action_url ?>" onsubmit="return fregister_submit(this);" method="POST" autocomplete="off">

    <p><i class="fa fa-check-circle" aria-hidden="true"></i> 회원가입약관 및 개인정보처리방침안내의 내용에 동의하셔야 회원가입 하실 수 있습니다.</p>
    
    <?php
    // 소셜로그인 사용시 소셜로그인 버튼
    @include_once(get_social_skin_path().'/social_register.skin.php');
    ?>
    <section id="fregister_term">
        <h2>회원가입약관</h2>
        <textarea readonly><?php echo get_text($config['cf_stipulation']) ?></textarea>
        <fieldset class="fregister_agree">
            <input type="checkbox" name="agree" value="1" id="agree11" class="selec_chk">
            <label for="agree11"><span></span><b class="sound_only">회원가입약관의 내용에 동의합니다.</b></label>
        </fieldset>
    </section>

    <section id="fregister_private">
        <h2>개인정보수집·이용에 대한 동의(필수)</h2>
        <div>
            <table>
                <caption>개인정보처리방침안내</caption>
                <thead>
                <tr>
                    <th>1. 개인정보의 수집·이용 목적</th>
                    <th>2. 수집하는 개인정보의 항목</th>
                    <th>3. 개인정보의 보유·이용 기간</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>이용자 식별 및 본인여부 확인</td>
                    <td>(필수)아이디, 이름, 비밀번호</td>
                    <td style="color:red; font-weight:600;font-size:1.4em;text-decoration:underline;">회원 탈퇴 시까지</td>
                </tr>
                </tbody>
            </table>
            <br>
                <span>4. 귀하는 위와 같은 개인정보 수집·이용에 동의하지 않을 수 있습니다. 필수항목에 
                동의하지 않을 시에는 서비스는 제한될 수 있으며, 선택항목 동의 거부 시에는 등록 
                서비스는 가능하나 일부 서비스는 제한될 수 있습니다.</span>
        </div>
        <fieldset class="fregister_agree">
            <input type="checkbox" name="agree2" value="1" id="agree21" class="selec_chk">
            <label for="agree21"><span></span><b class="sound_only">개인정보처리방침안내의 내용에 동의합니다.</b></label>
       </fieldset>
    </section>

    <section id="fregister_private">
        <h2>개인정보수집·이용에 대한 동의(선택)</h2>
        <div>
            <table>
                <caption>개인정보처리방침안내</caption>
                <thead>
                <tr>
                    <th>1. 개인정보의 수집·이용 목적</th>
                    <th>2. 수집하는 개인정보의 항목</th>
                    <th>3. 개인정보의 보유·이용 기간</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>고객서비스 이용에 관한 통지,<br>CS대응을 위한 이용자 식별</td>
                    <td>(선택)E-mail, 휴대전화번호</td>
                    <td style="color:red; font-weight:600;font-size:1.4em;text-decoration:underline;">회원 탈퇴 시까지</td>
                </tr>
                </tbody>
            </table>
            <br>
                <span>4. 귀하는 위와 같은 개인정보 수집·이용에 동의하지 않을 수 있습니다. 필수항목에 
                동의하지 않을 시에는 서비스는 제한될 수 있으며, 선택항목 동의 거부 시에는 등록 
                서비스는 가능하나 일부 서비스는 제한될 수 있습니다.</span>
        </div>
        <fieldset class="fregister_agree">
            <input type="checkbox" name="agree3" value="1" id="agree31" class="selec_chk">
            <label for="agree31"><span></span><b class="sound_only">개인정보처리방침안내의 내용에 동의합니다.</b></label>
       </fieldset>
    </section>
	
	<div id="fregister_chkall" class="chk_all fregister_agree">
        <input type="checkbox" name="chk_all" id="chk_all" class="selec_chk">
        <label for="chk_all"><span></span>회원가입 약관에 모두 동의합니다</label>
    </div>
	    
    <div class="btn_confirm">
    	<a href="<?php echo G5_URL ?>" class="btn_close">취소</a>
        <button type="submit" class="btn_submit">회원가입</button>
    </div>

    </form>

    <script>
    function fregister_submit(f)
    {
        if (!f.agree.checked) {
            alert("회원가입약관의 내용에 동의하셔야 회원가입 하실 수 있습니다.");
            f.agree.focus();
            return false;
        }

        if (!f.agree2.checked) {
            alert("개인정보처리방침안내의 내용에 동의하셔야 회원가입 하실 수 있습니다.");
            f.agree2.focus();
            return false;
        }

        return true;
    }
    
    jQuery(function($){
        // 모두선택
        $("input[name=chk_all]").click(function() {
            if ($(this).prop('checked')) {
                $("input[name^=agree]").prop('checked', true);
            } else {
                $("input[name^=agree]").prop("checked", false);
            }
        });
    });

    </script>
</div>
<!-- } 회원가입 약관 동의 끝 -->
