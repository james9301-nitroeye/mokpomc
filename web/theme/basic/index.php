<?php
if (!defined('_INDEX_')) define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/index.php');
    return;
}

include_once(G5_THEME_PATH.'/head.php');
?>

<script>
    $(document).ready(function(){
            $('.gallery-top').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            fade: true,
            autoplay:true,
            asNavFor: '.gallery-thumbs'
            });
            $('.gallery-thumbs').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay:true,
            arrows: true,
            asNavFor: '.gallery-top',
            dots: false,
            centerMode: true,
            focusOnSelect: true
            });
    });
</script>
<div id="focus">
<div id="section1">
	<div class="main_cont">
	
	    
		<div class="main_visual">
			<?php if ($is_admin) {  ?>
			<a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=banner" class="bannerg0"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
			<?php } ?>
			<?php echo latest_banner('theme/banner','banner',12,23);?>
			<!-- div class="visual" id="m_visual">
				<div><img src="<?php echo G5_THEME_IMG_URL ?>/main_banner01.jpg"></div>
				<div><img src="<?php echo G5_THEME_IMG_URL ?>/main_banner2.jpg"></div>
			</div>
			<div class="control">
				<a href="#Stop" class="btn_stop" id="visualStop" title="중지">Stop</a>
				<a href="#Play" class="btn_play" id="visualPlay" title="시작">Play</a>
			</div -->
		</div>
        <div class="cs_info">
            <div class="left">
                <p class="er_tit"><span class="er_icon">
                    <img src="<?php echo G5_THEME_IMG_URL ?>/er_icon.png" alt=""></span>응급의학과
                </p>
                <a href="Tel:061-260-6400"><b>061-260-6400</b></a>
            </div>
            <div class="right">
                <p class="er_tit">진료시간안내</p>
                <p class="er_time">평&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp일 <span>08:30 - 17:30</span></p>
                <p class="er_time">점심시간<span>12:30 - 13:30</span></p>
                <p class="er_time">토, 일, 공휴일은 <br> 응급실에서 24시간 진료합니다.</p>
                <p class="er_tit">대표전화번호</p>
                <a href="Tel:061-260-6500"><b>061-260-6500</b></a>
            </div>
        </div>
		<!-- <div class="main_play">
			<div class="mokpomc_sns">
				<a href="https://blog.naver.com/mokpo_mc" title="바로가기(새창)" target="_blank"><img src="../theme/basic/img/blog.png" alt="블로그"></a>
				<a href="https://www.facebook.com/MokpoMedicalCenter" title="바로가기(새창)" target="_blank"><img src="../theme/basic/img/facebook.png" alt="페이스북"></a>
				<a href="https://www.instagram.com/mokpo_mc/" title="바로가기(새창)" target="_blank"><img src="../theme/basic/img/instargram.png" alt="인스타그램"></a>
				<a href="http://pf.kakao.com/_RJTUK" title="바로가기(새창)" target="_blank"><img src="../theme/basic/img/kakao.png" alt="카카오채널"></a>
			</div>
			<p><img src="<?php echo G5_THEME_IMG_URL ?>/logo.png" alt="<?php echo $config['cf_title']; ?>"></p>
            <div class="youtube">
                <a href="https://youtu.be/cxO_S9lBoH4?si=oP0pXw7aJuLd1mkv" target="_blank" title="바로가기(새창)"><img src="<?php echo G5_THEME_IMG_URL?>/you.jpg" alt="목포시의료원 유튜브 홍보영상 썸네일"></a> -->
                <!--<iframe width="560" height="315" src="https://www.youtube.com/embed/cxO_S9lBoH4" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>-->
            <!-- </div>

		</div> -->
	</div>
</div>

<div id="medical_area">
	<div class="medical_list">
		<ul>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=정형외과">정형외과
					<div class="me_on">
						<strong>정형외과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=재활의학과">재활의학과
					<div class="me_on">
						<strong>재활의학과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=비뇨의학과">비뇨의학과
					<div class="me_on">
						<strong>비뇨의학과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=정신건강의학과">정신건강의학과
					<div class="me_on">
						<strong>정신건강의학과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=내과">내과
					<div class="me_on">
						<strong>내과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=순환기내과">순환기내과
					<div class="me_on">
						<strong>순환기내과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=신장내과">내분비 신장내과
					<div class="me_on">
						<strong>내분비 신장내과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1&sca=외과">외과
					<div class="me_on">
						<strong>외과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
            <li>
                <a href="/bbs/board.php?bo_table=3_1&sca=이비인후과">이비인후과
                    <div class="me_on">
                        <strong>이비인후과</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
			<li>
                <a href="/bbs/content.php?co_id=1_9">공공의료본부
                    <div class="me_on"> 
                        <strong>공공의료본부</strong>
						<span class="me_link">진료과소개</span>
					</div>
				</a>
			</li>
            <!--<li>
                <a href="https://www.youtube.com/watch?v=WlhhRNfU8XM" target='_blank'>장례식장
                    <div class="me_on">
                        <strong>장례식장</strong>
                        <span class="me_link">장례식장소개</span>
                    </div>
                </a>
            </li>-->
			<!-- div class="cs_info2" style="user-select: auto;">
				<div class="cs_f1">
					<a href="/bbs/board.php?bo_table=3_1" style="user-select: auto;">
						<p class="er_tit" style="user-select: auto;"><span class="er_icon" style="user-select: auto;"><img src="http://mokpomc.or.kr/theme/basic/img/er_icon.png" style="user-select: auto;"></span>응급의학과 <span class="me_link" style="user-select: auto;">진료과소개</span></p>
						
					</a>
					<a href="Tel:061-260-6400" style="user-select: auto;"><h3 style="user-select: auto;">061-260-6400</h3></a>
					<p class="er_tit" style="user-select: auto;">대표전화번호</p>
					<a href="Tel:061-260-6500" style="user-select: auto;"><h3 style="user-select: auto;">061-260-6500</h3></a>
				</div>	
				<div class="cs_f2">
					<p class="er_tit" style="user-select: auto; padding:0">진료시간안내</p>
					<p class="er_time" style="user-select: auto;">평&nbsp;&nbsp;&nbsp;&nbsp;일 <span style="user-select: auto;">08:30 - 17:30</span></p>
					<p class="er_time" style="user-select: auto;">토,일,공휴일은 <br style="user-select: auto;"> 응급실에서 24시간 진료합니다.</p>
				</div>
			</div -->
		</ul>
	</div>

    			
	<div class="pop_zone">
		<!-- <h3>알림판</h3> -->
		<?php if($is_admin) { ?>
		<a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=banner02" class="bannerg02"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
		<?php } ?>
		<?php echo latest_banner('theme/banner02', 'banner02', 5, 23); ?>
		<!-- <div class="popup_list" id="popList">
			<div><img src="<?php echo G5_THEME_IMG_URL ?>/pop_banner01.jpg"></div>
			<div><img src="<?php echo G5_THEME_IMG_URL ?>/pop_banner01.jpg"></div>
			<div><img src="<?php echo G5_THEME_IMG_URL ?>/pop_banner01.jpg"></div>
		</div>
		<div class="control">
			<a href="#Stop" class="btn_stop" id="popupStop" title="중지">Stop</a>
			<a href="#Play" class="btn_play" id="popupPlay" title="시작">Play</a>
		</div> -->
	</div>

</div>


<div id="section2">
	<!--<div class="volunteer">
		<h3>목포시의료원</h3>
		<div class="vol_link">
			<a href="/bbs/content.php?co_id=1_5">윤리강령</a>
		</div>
		<div class="vol_link">
			<a href="/bbs/content.php?co_id=1_9">공공의료사업</a>
		</div>
		<div class="vol_link">
			<a href="/bbs/board.php?bo_table=1_10">업무관련사이트</a>
		</div>
	</div>-->
	<div class="board tabBox">
		<h3 class="tit_1 current"><a href="#none">공지사항</a></h3>
		<div class="list_box on">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		echo latest('theme/list_box', '5_1', 4, 26);	
		?>
		</div>
		<h3 class="tit_2"><a href="#none">입찰공지</a></h3>
		<div class="list_box">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		echo latest('theme/list_box', '5_2', 4, 26);	
		?>
		</div>
		<h3 class="tit_2"><a href="#none">채용정보</a></h3>
		<div class="list_box">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		echo latest('theme/list_box', '5_4', 4, 26);	
		?>
		</div>
		<h3 class="tit_2"><a href="#none">의료상담</a></h3>
		<div class="list_box">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		echo latest('theme/list_box', '5_9', 4, 26);	
		?>
		</div>
		<h3 class="tit_2"><a href="#none">정보공개</a></h3>
		<div class="list_box">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		echo latest('theme/list_box', '1_4', 4, 26);	
		?>
		</div>
	</div>
	<script>
		$(function () {
			 TabBox('tabBox','h3');
		});
		function TabBox(div, tit){
			$tab = $('.'+div);
			
			$tab.find(tit).each(function(){
			  $(this).find('a').on("focus click", function(e){
				e.preventDefault(); //상단이동방지  
				$(this).parent(tit).siblings('.list_box').stop().removeClass('on');
				$(this).parent(tit).siblings(tit).removeClass('current');
				$(this).parent(tit).next('.list_box').stop().addClass('on');
				$(this).parent(tit).addClass('current');
			  });
			});
		  }
	</script>

	<!-- <div class="pop-up">
		<?php if($_SERVER["REMOTE_ADDR"] == "221.144.12.3") {  ?>
			<a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=banner02" class="bannerg02"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
			<?php //echo latest_banner('theme/banner02', 'banner02', 5, 23); ?>
		<?php } ?>		
	</div> -->

	
	<div class="quick_link">
		<ul>
			<li>
				<a href="/bbs/content.php?co_id=2_1">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link01.png" alt="">
					</div>
					<p>진료예약안내</p>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=3_1">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link02.png" alt="">
					</div>
					<p>진료과목안내</p>
				</a>
			</li>
			<li>
				<a href="/bbs/content.php?co_id=4_1">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link03.png" alt="">
					</div>
					<p>건강검진센터</p>
				</a>
			</li>
			<li>
				<a href="/bbs/content.php?co_id=3_3">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link04.png" alt="">
					</div>
					<p>외래진료안내</p>
				</a>
			</li>
			<li>
				<a href="/bbs/content.php?co_id=3_5">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link05.png" alt="">
					</div>
					<p>응급진료안내</p>
				</a>
			</li>
			<li>
				<a href="/bbs/content.php?co_id=5_12">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link06.png" alt="">
					</div>
					<p>고충 및 제안</p>
				</a>
			</li>
			<li>
				<a href="http://www.hira.or.kr/re/diag/getNpayNotiCsuiSvcFom.do?yadmSbstKey=D7PkqnPPtO1wpJ50" target="_blank">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link07.png" alt="">
					</div>
					<p>비급여진료비</p>
				</a>
			</li>
			<li>
				<a href="/bbs/board.php?bo_table=2_7">
					<div class="link_icon">
						<img src="<?php echo G5_THEME_IMG_URL; ?>/quick_link08.png" alt="">
					</div>
					<p>협력병원</p>
				</a>
			</li>
		</ul>
	</div>
</div>

<div id="section3">
	<!--<div class="gallery tabBox">
		<h3 class="tit_1 current"><a href="#none">갤러리</a></h3>
		<div class="list_box on">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		//echo latest('theme/pic_block', '5_8', 20, 18);	
		?>
		</div>
		<h3 class="tit_2"><a href="#none">업무관련사이트</a></h3>
		<div class="list_box">
		<?php
		// 이 함수가 바로 최신글을 추출하는 역할을 합니다.
		// 사용방법 : latest(스킨, 게시판아이디, 출력라인, 글자수);
		// 테마의 스킨을 사용하려면 theme/basic 과 같이 지정
		//echo latest('theme/pic_block', '1_10', 20, 15);	
		?>
		</div>
		
	</div>
	<script>
		$(function () {
			 TabBox('tabBox','h3');
		});
		function TabBox(div, tit){
			$tab = $('.'+div);
			
			$tab.find(tit).each(function(){
			  $(this).find('a').on("focus click", function(e){
				e.preventDefault(); //상단이동방지  
				$(this).parent(tit).siblings('.list_box').stop().removeClass('on');
				$(this).parent(tit).siblings(tit).removeClass('current');
				$(this).parent(tit).next('.list_box').stop().addClass('on');
				$(this).parent(tit).addClass('current');
			  });
			});
		  }
	</script>-->
	<div class="bn_link">
		<div class="top_bn">
			<h3>우리 사회의 가장 불우한 이웃을 돕는 <span>"목포시의료원"</span></h3>
		</div>
		<div class="bottom_link">
			<div class="bolink boli01">
				<a href="/bbs/content.php?co_id=2_2">
					<p>전화번호안내</p>
					<span class="go_more">more</span>
				</a>
			</div>
			<div class="bolink boli02">
				<a href="/bbs/content.php?co_id=1_6">
					<p>오시는길</p>
					<span class="go_more">more</span>
				</a>
			</div>
			<div class="bolink boli03">
				<a href="/bbs/content.php?co_id=1_2">
					<p>연혁</p>
					<span class="go_more">more</span>
				</a>
			</div>
		</div>
	</div>
</div>
</div>
<?php
include_once(G5_THEME_PATH.'/tail.php');
?>