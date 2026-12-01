<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}
?>
    <?php if(!defined("_INDEX_")) { ?>
        </div>
    <?php } ?>
    </div>
    <!--<div id="aside">
        <?php //echo outlogin('theme/basic'); // 외부 로그인, 테마의 스킨을 사용하려면 스킨을 theme/basic 과 같이 지정 ?>
        <?php //echo poll('theme/basic'); // 설문조사, 테마의 스킨을 사용하려면 스킨을 theme/basic 과 같이 지정 ?>
    </div>-->
</div>
</div>
</div>
<!-- } 콘텐츠 끝 -->

<hr>

<!-- 하단 시작 { -->
<div class="bn_wrap">
	<div class="bn_box">
		<div class="btn_box">
			<div class="control">
				<a href="#mbanner" class="btn_stop" id="bnStop" title="중지" style="display: block;">Stop</a>
				<a href="#mbanner" class="btn_play" id="bnPlay" title="시작" style="display: none;">Play</a>
			</div>
		</div>
		<ul id="bnList">
			<li>
				<a href="https://www.nmc.or.kr/nmc/main/main.do" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_1.png" alt="국립중앙의료원">
				</a>
			</li>
			<li>
				<a href="https://www.e-gen.or.kr/nemc/main.do" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_2.png" alt="중앙응급의료센터">
				</a>
			</li>
			<li>
				<a href="https://is.cdc.go.kr/" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_3.png" alt="질병관리청 질병보건통합관리시스템(외부)">
				</a>
			</li>
			<li>
				<a href="https://www.nhis.or.kr/nhis/index.do" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_4.png"  alt="국민건강보험">
				</a>
			</li>
			<li>
				<a href="https://gclabs.co.kr/main" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_5.png"  alt="GCLabs">
				</a>
			</li>
			<li>
				<a href="https://www.kimsonline.co.kr/" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_6.png"  alt="KIMS">
				</a>
			</li>
			<li>
				<a href="https://www.druginfo.co.kr/" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_7.png"  alt="BIT Druginfo">
				</a>
			</li>
			<li>
				<a href="https://new.mnd.go.kr/mbshome/mbs/helpcall2/index.jsp" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_8.png"  alt="국방헬프콜 1303">
				</a>
			</li>
			<li>
				<a href="http://www.mohw.go.kr/react/index.jsp" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_9.png"  alt="보건복지부">
				</a>
			</li>
			<li>
				<a href="http://www.kdca.go.kr/index.es?sid=a2" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_10.png"  alt="질병관리본부">
				</a>
			</li>
			<li>
				<a href="https://nip.cdc.go.kr/irgd/index.html" title="바로가기(새창)" target="_blank">
					<img src="<?php echo G5_THEME_IMG_URL; ?>/banner_11.png"  alt="예방접종정보 검색사이트">
				</a>
			</li>
			
		</ul>
	</div>
</div>
<script type="text/javascript">

    $("#bnList").slick({ 
        slidesToShow: 6,
        slidesToScroll: 1,
        infinite: true,
        autoplay: true,
        slider:'li',
        dots:false,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 6 }},  
            { breakpoint: 1019, settings: { slidesToShow: 5 }}, 
            { breakpoint: 890, settings: { slidesToShow: 4 }}, 
            { breakpoint: 560, settings: { slidesToShow: 3 }},
            { breakpoint: 380, settings: { slidesToShow: 2 }
        }]
    });  
    $('.bn_wrap .control a').click(function(e){
        e.preventDefault();
        $this = $(this);
        slickControl($this, '#bnList','#bnStop','#bnPlay');
    });		


	function slickControl($this, slick, stop, play){
    $slick = $(slick); //slider wrap
    $stop = $(stop); //Stop Button
    $play = $(play);//Play Button

    if($this.is(stop)){
        $stop.css('display','none');
        $play.delay(100).css('display','block');
        $slick.slick('slickPause');
    }
    if($this.is(play)){
        $play.css('display','none');
        $stop.delay(100).css('display','block');
        $slick.slick('slickPlay');
    }
};

</script>


<div id="ft">
    <div id="ft_wr">
		<div class="ft_box">
			<ul id="ft_link">
				<!--<li class="ft_point"><a href="<?php echo get_pretty_url('content', 'company'); ?>">회사소개</a></li>-->
                <li class="ft_point"><a href="/bbs/content.php?co_id=1_1">의료원소개</a></li>
                <li class="ft_point2"><a href="<?php echo get_pretty_url('content', 'privacy'); ?>">개인정보처리방침</a></li>
				<!-- <li><a href="<?php echo get_pretty_url('content', 'provision'); ?>">서비스이용약관</a></li> -->
				<li><a href="/bbs/content.php?co_id=cctv">고정형 영상정보처리기기 운영관리방침</a></li>
				<li><a href="/bbs/content.php?co_id=jangjun">환자권리장전</a></li>
			</ul>
			<div id="ft_company">
				<address>목포시의료원 </address>
				<address>전남광주통합특별시 목포시 이로로 18(용해동) | 대표전화 061-260-6500 | 응급실 061-260-6400 | fax 061-279-3242</address>
				<p class="ft_copy">COPYRIGHT © mokpomc.or.kr. ALL RIGHT RESERVED.</p>
			</div>
            <a title="바로가기(새창)" href="http://www.wa.or.kr/board/list.asp?BoardID=0006"􀀁 target="_blank">
                <img class="wa" alt="(사)한국장애인단체총연합회􀀁 한국웹접근성인증평가원 웹 접근성
                우수사이트 인증마크(WA인증마크)" src="<?php echo G5_THEME_IMG_URL?>/mark.png"/>
            </a>
			<?php echo visit('theme/basic'); // 접속자집계, 테마의 스킨을 사용하려면 스킨을 theme/basic 과 같이 지정 ?>
		</div>   
		
	</div>      
        <!-- <div id="ft_catch"><img src="<?php echo G5_IMG_URL; ?>/ft_logo.png" alt="<?php echo G5_VERSION ?>"></div> -->
        
    
    
    <button type="button" id="top_btn">
    	<i class="fa fa-arrow-up" aria-hidden="true"></i><span class="sound_only">상단으로</span>
    </button>
    <script>
    $(function() {
        $("#top_btn").on("click", function() {
            $("html, body").animate({scrollTop:0}, '500');
            return false;
        });
    });
    </script>
</div>

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");
?>