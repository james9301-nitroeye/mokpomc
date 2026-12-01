<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

global $is_admin;

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$visit_skin_url.'/style.css">', 0);
?>

<!-- 접속자집계 시작 { -->
<section id="visit" class="ft_cnt">
        <p>오늘 :<span><?php echo number_format($visit[1]) ?></span> </p>
		<p>어제 :<span><?php echo number_format($visit[2]) ?></span> </p>
		<p>최대 :<span><?php echo number_format($visit[3]) ?></span> </p>
		<p>전체 :<span><?php echo number_format($visit[4]) ?></span> </p>
        
    <?php if ($is_admin == "super") {  ?><a href="<?php echo G5_ADMIN_URL ?>/visit_list.php" class="btn_admin btn"><i class="fa fa-cog fa-spin fa-fw"></i><span class="sound_only">관리자</span></a><?php } ?>
</section>
<!-- } 접속자집계 끝 -->