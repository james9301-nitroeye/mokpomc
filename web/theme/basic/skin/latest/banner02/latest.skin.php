<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');



// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$latest_skin_url.'/style.css">', 0);
add_javascript('<script src="'.G5_THEME_JS_URL.'/slick.min.js"></script>', 10);

$thumb_width = 300;
$thumb_height = 375;
?>


<!-- <div class="pop_zone"> -->
	<h3>알림판</h3>
	<div id="popList" class="popup_list">
		<?php
                for ($i=0; $i<count($list); $i++) {
                $thumb = get_list_thumbnail($bo_table, $list[$i]['wr_id'], $thumb_width, $thumb_height, false, true);

                if($thumb['ori']) {
                    $img = $thumb['ori'];
                } else {
                    $img = G5_IMG_URL.'/no_img.png';
                    $thumb['alt'] = '이미지가 없습니다.';
                }
            ?>
            <div class="list_<?php echo $i ?>" style="width:300px; height:375px !important;"">
            <?php if ($list[$i]['wr_link1']) { ?>
					<a href="<?php echo $list[$i]['wr_link1']; ?>" class="rinkgo02" target="_blank" title="바로가기(새창)">
                        <img src="<?php echo $img; ?>" alt="<?php echo $list[$i]['wr_content']; ?>">
                    </a>
                <?php } ?>
				<?php if(!$list[$i]['wr_link1']) { ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo $list[$i]['wr_content']; ?>">
                <?php } ?>
            </div>
        <?php }  ?>
        <?php if (count($list) == 0) { //게시물이 없을 때  ?>
        <div class="empty_li">게시물이 없습니다.</div>
        <?php }  ?>
	</div>
	<div class="control">
		<a href="#Stop" class="btn_stop" id="popupStop" title="중지">Stop</a>
		<a href="#Play" class="btn_play" id="popupPlay" title="시작">Play</a>
	</div>
<!-- </div> -->

<script>
	$(function(){
		$("#popList").slick({
				slidesToShow: 1,
				slidesToScroll: 1,
				autoplay: true
			});      
			$('.pop_zone .control a').click(function(e){
				e.preventDefault();
				$this = $(this);
				slickControl( $this, '#popList', '#popupStop', '#popupPlay');
			});	
		});
</script>