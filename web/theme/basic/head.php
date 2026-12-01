<?php
if ($_SERVER['REQUEST_METHOD'] === 'TRACE') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}

if (!defined('_GNUBOARD_')) exit;
$co_id = $co_id ?? ''; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return; 
}
 
$possible_ip = array("116.124.13.32","221.144.12.3", "121.149.80.124", "114.30.180.174", "210.95.19.78", "210.95.19.166", "121.148.122.18", "180.64.139.123", "123.200.105.115","61.80.109.3");

include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');

?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-6VCKD471L7"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-6VCKD471L7');
</script>

<!-- 상단 시작 { -->
<div id="hd">
    <!--h1 id="hd_h1"><?php echo $g5['title'] ?></h1-->

    <div id="skip_to_container"><a href="#focus">본문 바로가기</a></div>

    <?php
    if(defined('_INDEX_')) { // index에서만 실행
        include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
    }
    ?>
    <div id="tnb">
        <div class="inner">
			<ul class="left_tnb">
				<li><a href="<?php echo G5_URL ?>">HOME</a></li>
				<li><a href="https://rhs.mohw.go.kr/Disclosure/View01.do?hospitalNumber=10000025&pageNum=02&subNum=01" target="_blank">경영공시</a></li>
			</ul>
			<ul class="hd_login">
				<?php if ($is_member) {  ?>
				<li><a href="<?php echo G5_BBS_URL ?>/member_confirm.php?url=<?php echo G5_BBS_URL ?>/register_form.php" class="icon_regi_form">정보수정</a></li>
				<li><a href="<?php echo G5_BBS_URL ?>/logout.php" class="icon_logout">로그아웃</a></li>
				<?php if ($is_admin) {  ?>
				<li class="tnb_admin"><a href="<?php echo correct_goto_url(G5_ADMIN_URL); ?>" class="icon_admin">관리자</a></li>
                <li class="tnb_admin"><a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=0_1" class="icon_admin">게시판</a></li>
				<?php }  ?>
				<?php } else {  ?>
				<!--
				<li><a href="<?php echo G5_BBS_URL ?>/register.php" class="icon_register">회원가입</a></li>
                -->
                <?php if (in_array($_SERVER['REMOTE_ADDR'], $possible_ip)) { ?>
				    <li><a href="<?php echo G5_BBS_URL ?>/login.php" class="icon_login">직원 로그인</a></li>
                <?php }  ?>

				<?php }  ?>
			</ul>
		</div>
    </div>
    <div id="hd_wrapper" class="hd_wrapper">
		<nav id="gnb">

			<div id="header_gnb" class="header-gnb">

					<div class="gnb-underline"><span id="moveBar" class="move-bar"></span></div>
					<div class="center-wrap clear-after">
						<div class="logo pull-left"><a href="<?php echo G5_URL ?>"><img src="<?php echo G5_THEME_IMG_URL ?>/logo.png" alt="<?php echo $config['cf_title']; ?>"></a></div>
						<div class="pull-down-title">
							<p>MOKPOCITY MEDICAL CENTER</p>
							<!--h2 id="pull_down_title"></h2-->

						</div>
						<ul id="gnb_list" class="gnb-list clear-after pull-left">
							<?php
								$sql = " select *
											from {$g5['menu_table']}
											where me_use = '1'
											  and length(me_code) = '2'
											order by me_order, me_id ";
								$result = sql_query($sql, false);
								$gnb_zindex = 999; // gnb_1dli z-index 값 설정용
								$menu_datas = array();

									// 현재 접속 URL과 메뉴 링크가 일치하는지 검사 (경로 + 링크에 지정된 쿼리 파라미터 모두 일치)
									if (!function_exists('gnb_is_current')) {
										function gnb_is_current($me_link) {
											if (!$me_link || $me_link == '#') return false;

											$link = parse_url($me_link);
											$cur  = parse_url($_SERVER['REQUEST_URI']);

											$link_path = isset($link['path']) ? rtrim($link['path'], '/') : '';
											$cur_path  = isset($cur['path']) ? rtrim($cur['path'], '/') : '';
											if ($link_path === '' || $link_path !== $cur_path) return false;

											$link_q = array();
											$cur_q  = array();
											if (isset($link['query'])) parse_str($link['query'], $link_q);
											if (isset($cur['query']))  parse_str($cur['query'], $cur_q);

											// 링크에 지정된 파라미터(co_id, bo_table, ca_id 등)가 모두 같아야 함
											foreach ($link_q as $k => $v) {
												if (!isset($cur_q[$k]) || (string)$cur_q[$k] !== (string)$v) return false;
											}
											return true;
										}
									}

								for ($i=0; $row=sql_fetch_array($result); $i++) {
									$menu_datas[$i] = $row;

									$sql2 = " select *
												from {$g5['menu_table']}
												where me_use = '1'
												  and length(me_code) = '4'
												  and substring(me_code, 1, 2) = '{$row['me_code']}'
												order by me_order, me_id ";
									$result2 = sql_query($sql2);
									for ($k=0; $row2=sql_fetch_array($result2); $k++) {
										$menu_datas[$i]['sub'][$k] = $row2;
									}

								}

								$i = 0;
								foreach( $menu_datas as $row ){
									if( empty($row) ) continue;

									// 1차 메뉴 또는 하위 2차 메뉴가 현재 페이지와 일치하면 on
									$is_on = gnb_is_current($row['me_link']);
									foreach( (array) $row['sub'] as $row2 ){
										if( !empty($row2) && gnb_is_current($row2['me_link']) ){ $is_on = true; break; }
									}
								?>
								<li class="gnb_1dli<?php echo $is_on ? ' on' : ''; ?>">
									<span data-nav-icon="<?php echo G5_IMG_URL ?>/icon<?php echo $i+1 ?>.png"><a href="<?php echo $row['me_link']; ?>" target="_<?php echo $row['me_target']; ?>" class="gnb_1da"><?php echo $row['me_name'] ?></a></span>
									<?php
									$k = 0;
									foreach( (array) $row['sub'] as $row2 ){

										if( empty($row2) ) continue;

										if($k == 0)
											echo '<ul class="gnb_2dul">'.PHP_EOL;
									?>
										<li class="gnb_2dli<?php echo gnb_is_current($row2['me_link']) ? ' on' : ''; ?>"><a href="<?php echo $row2['me_link']; ?>" target="_<?php echo $row2['me_target']; ?>" class="gnb_2da"><span><?php echo $row2['me_name'] ?></span></a></li>
									<?php
									$k++;
									}   //end foreach $row2

									if($k > 0)
										echo '</ul>'.PHP_EOL;
									?>
								</li>
								<?php
								$i++;
								}   //end foreach $row

								if ($i == 0) {  ?>
									<li class="gnb_empty">메뉴 준비 중입니다.<?php if ($is_admin) { ?> <a href="<?php echo G5_ADMIN_URL; ?>/menu_list.php">관리자모드 &gt; 환경설정 &gt; 메뉴설정</a>에서 설정하실 수 있습니다.<?php } ?></li>
								<?php } ?>
						</ul>

						<!--div class="sch-open-hide pull-right"><img onclick="changeBox(this)" src="<?php echo G5_THEME_IMG_URL ?>/search_btn.png" alt="검색폼노출"></div-->
						<a class="mob_btn"><img src="<?php echo G5_THEME_IMG_URL ?>/mob_btn.jpg" alt=""></a>
					</div>
			</div>
		</nav>
		<div id="header_blind" class="header-blind" style="max-height: 0px; transition: max-height 0.3s ease-out 0s;">
            <div class="blind-bg"></div>
        </div>
	</div>
</div>
<nav id="gnb1" class="m_head tab_view">
			<strong class="m_menutit">전체메뉴</strong>
            <button class="close_m_head"><img src="/theme/basic/img/mobile/btn_close.png" alt=""></button>
            <div class="gnb_wrap">
                <ul id="gnb_1dul2">
                    <!--<li class="gnb_1dli gnb_mnal"><button type="button" class="gnb_menu_btn" title="전체메뉴"><i class="fa fa-bars" aria-hidden="true"></i><span class="sound_only">전체메뉴열기</span></button></li>-->
                    <?php
                    $menu_datas = get_menu_db(0, true);
                    $gnb_zindex = 999; // gnb_1dli z-index 값 설정용
                    $i = 0;
                    foreach( $menu_datas as $row ){
                        if( empty($row) ) continue;
                        $add_class = (isset($row['sub']) && $row['sub']) ? 'gnb_al_li_plus' : '';

                        // 1차 메뉴 또는 하위 2차 메뉴가 현재 페이지와 일치하면 on
                        $is_on = gnb_is_current($row['me_link']);
                        foreach( (array) $row['sub'] as $row2 ){
                            if( !empty($row2) && gnb_is_current($row2['me_link']) ){ $is_on = true; break; }
                        }
                        if ($is_on) $add_class .= ' on';
                    ?>
                    <li class="gnb_1dli <?php echo $add_class; ?>" style="z-index:<?php echo $gnb_zindex--; ?>">
                        <a class="gnb_1da"><?php echo $row['me_name'] ?></a>
                        <?php
                        $k = 0;
                        foreach( (array) $row['sub'] as $row2 ){

                            if( empty($row2) ) continue;

                            if($k == 0)
                                echo '<div class="gnb_2dul"><ul class="gnb_2dul_box">'.PHP_EOL;
                        ?>
                            <li class="gnb_2dli<?php echo gnb_is_current($row2['me_link']) ? ' on' : ''; ?>"><a href="<?php echo $row2['me_link']; ?>" target="_<?php echo $row2['me_target']; ?>" class="gnb_2da"><?php echo $row2['me_name'] ?></a></li>
                        <?php
                        $k++;
                        }   //end foreach $row2

                        if($k > 0)
                            echo '</ul></div>'.PHP_EOL;
                        ?>
                    </li>
                    <?php
                    $i++;
                    }   //end foreach $row

                    if ($i == 0) {  ?>
                        <li class="gnb_empty">메뉴 준비 중입니다.<?php if ($is_admin) { ?> <a href="<?php echo G5_ADMIN_URL; ?>/menu_list.php">관리자모드 &gt; 환경설정 &gt; 메뉴설정</a>에서 설정하실 수 있습니다.<?php } ?></li>
                    <?php } ?>
                </ul>


                <div id="gnb_all_bg"></div>
            </div>
</nav>

    <script>
    $(function(){

		/*
        $("#gnb1.m_head .gnb_1da").on("click",function(){
			$(".gnb_1dli").removeClass("gnb_1dli_over gnb_1dli_over2 gnb_1dli_on");
            $(this).parent(".gnb_1dli").toggleClass('active').find(".gnb_2dul").slideToggle();
            $("#gnb1.m_head .gnb_1da").not($(this)).parent(".gnb_1dli").removeClass('active').find(".gnb_2dul").slideUp();
        });
		*/
		$("#gnb1.m_head li.gnb_1dli").on("click",function(){
            $(".gnb_1dli").removeClass("gnb_1dli_over gnb_1dli_over2 gnb_1dli_on");
            $(this).toggleClass('active').find(".gnb_2dul").slideToggle();
            $("#gnb1.m_head li.gnb_1dli").not($(this)).removeClass('active').find(".gnb_2dul").slideUp();
        });

        $(".mob_btn").on("click",function(){
            $("#gnb1.m_head").fadeIn();
            $("#gnb1.m_head li.gnb_1dli").removeClass('active');
            $(".gnb_2dul").hide();
            // 현재 페이지에 해당하는 메뉴(on)는 미리 펼쳐둠
            $("#gnb1.m_head li.gnb_1dli.on").addClass('active').find(".gnb_2dul").show();
        });
        $(".close_m_head").on("click",function(){
            $("#gnb1.m_head").fadeOut();
            $(".gnb_2dul").hide();
        });


    });

    </script>
<!-- } 상단 끝 -->


<hr>

<!-- 콘텐츠 시작 { -->
<div id="wrapper">
    <div id="container_wr">
    <?php if(!defined("_INDEX_")) { ?>

    <div id="container">
        <aside id="aside">
            <?php include_once(G5_THEME_PATH.'/left_menu.php'); ?>
        </aside>
        <div id="focus">
        <div class="container_wrap">
			<div class="sub_title">
				<h3><?php echo get_head_title($g5['title']); ?></h3>
                <!--h2 title="<?php echo get_text($g5['title']); ?>"><?php echo get_head_title($g5['title']); ?></h2-->
				<div id="location">
					<a href="" class="home">홈</a>
					<?php
					$getId = $bo_table ? $bo_table : $co_id;
					$titie_menu = get_menu_db(0, true);
					$padg_id = substr($getId, 0, 1)."0";
					foreach($titie_menu as $row) {

						$me_code = substr($row['me_code'], 0, 2);

						if($padg_id == $me_code) {
							echo "<span>".$row['me_name']."</span>";

							foreach((array) $row['sub'] as $row2) {
								$me_link2 = explode("=", $row2['me_link']);
								$me_id2 = preg_replace("/\&[a-z]*/", "", $me_link2[1]);

								if($me_id2 == $getId)
									echo "<span class='map_tit'><strong>".$row2['me_name']."</strong></span>";
							}
						}
					}
					?>
				</div>
			</div>
	<?php } ?>
