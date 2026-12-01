<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');



// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$latest_skin_url.'/style.css">', 0);
add_javascript('<script src="'.G5_THEME_JS_URL.'/slick.min.js"></script>', 10);

$thumb_width = 960;
$thumb_height = 351;
?>

<!--
<script>
$(function(){
	/*
	$('#owl_1').slick({
	  slidesToShow: 1,
	  slidesToScroll: 1,
	  autoplay: true,
	  autoplaySpeed: 3000,
      dots: false,
      dotsClass: 'bannerdot'
	});
	*/
/*
	$('.main_visual .control a').click(function(e){
			e.preventDefault();
			$this = $(this);
			slickControl( $this, '#m_visual', '#visualStop', '#visualPlay');
		});	
*/
});
</script>
-->
		<div id="m_visual" class="visual">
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
            <div class="list_<?php echo $i ?>" style="width:73.84%; height:350px !important;">
				<?php if ($list[$i]['wr_link1']) { ?>
					<a href="<?php echo $list[$i]['wr_link1']; ?>" class="rinkgo02" target="_blank" title="바로가기(새창)">
                        <img src="<?php echo $img; ?>" alt="<?php echo $list[$i]['wr_content']; ?>">
                    </a>
                <?php } ?>
				<?php if(!$list[$i]['wr_link1']) { ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo $list[$i]['wr_content']; ?>" tabindex="1">
                <?php } ?>
            </div>
        <?php }  ?>
        <?php if (count($list) == 0) { //게시물이 없을 때  ?>
        <div class="empty_li">게시물이 없습니다.</div>
        <?php }  ?>
        </div>

		<div class="control">
			<a href="#Stop" class="btn_stop" id="visualStop" title="중지">Stop</a>
			<a href="#Play" class="btn_play" id="visualPlay" title="시작">Play</a>
		</div>

<!-- <div class="pic_lt">
	<div class="slider">
		<?php
			for ($i=0; $i<count($list); $i++) {
			$thumb = get_list_thumbnail($bo_table, $list[$i]['wr_id'], $thumb_width, $thumb_height, false, true);

			if($thumb['src']) {
				$img = $thumb['src'];
			} else {
				$img = G5_IMG_URL.'/no_img.png';
				$thumb['alt'] = '이미지가 없습니다.';
			}
			$img_content = '<img src="'.$img.'" alt="'.$thumb['alt'].'" >';
		?>
           <div>
                 <a href="<?php echo $list[$i]['href'] ?>"> 
					<p class="lt_img"><?php echo $img_content; ?></p>
				 	<div class="gall_content">
					<?php
					//if ($list[$i]['icon_secret']) echo "<i class=\"fa fa-lock\" aria-hidden=\"true\"></i><span class=\"sound_only\">비밀글</span> ";

					//if ($list[$i]['icon_new']) echo "<span class=\"new_icon\">N<span class=\"sound_only\">새글</span></span>";

					//if ($list[$i]['icon_hot']) echo "<span class=\"hot_icon\">H<span class=\"sound_only\">인기글</span></span>";		 
					
					if ($list[$i]['is_notice'])
						echo "<strong>".$list[$i]['subject']."</strong>";
					else
						echo "<p class='gall_tit'>".$list[$i]['subject']. "</p>";


					// if ($list[$i]['link']['count']) { echo "[{$list[$i]['link']['count']}]"; }
					// if ($list[$i]['file']['count']) { echo "<{$list[$i]['file']['count']}>"; }

					 //echo $list[$i]['icon_reply']." ";
				   // if ($list[$i]['icon_file']) echo " <i class=\"fa fa-download\" aria-hidden=\"true\"></i>" ;
					//if ($list[$i]['icon_link']) echo " <i class=\"fa fa-link\" aria-hidden=\"true\"></i>" ;

					?>
					<span class="lt_date"><?php echo $list[$i]['datetime'] ?></span>
					</div>
				</a>
					
           </div>

		   <?php }  ?>
			<?php if (count($list) == 0) { //게시물이 없을 때  ?>
				<div class="empty_li">게시물이 없습니다.</div>
		<?php }  ?>		


	</div>
	
                                                                
</div> -->

<!-- <script type="text/javascript">
    $(document).on('ready', function() {
     $(".gallery .slider").slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        responsive: [
            { breakpoint: 1500, settings: { slidesToShow: 5 }}, 
            { breakpoint: 1200, settings: { slidesToShow: 4 }},  
            { breakpoint: 860, settings: { slidesToShow: 3 }}, 
            { breakpoint: 690, settings: { slidesToShow: 2 }}, 
            { breakpoint: 480, settings: { slidesToShow: 1 }}
        ]
    });   
    $(".gallery h3").click(function(){
        setTimeout(function(){
        $(this).next('.list_box').find('.slider').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            responsive: [ 
                { breakpoint: 1500, settings: { slidesToShow: 5 }}, 
                { breakpoint: 1200, settings: { slidesToShow: 4 }},  
                { breakpoint: 860, settings: { slidesToShow: 3 }}, 
                { breakpoint: 690, settings: { slidesToShow: 2 }}, 
                { breakpoint: 480, settings: { slidesToShow: 1 }}
            ]
            
        });   
        gallery_imgAlign($gallery, '.slider > div');
        },10);
        $(".gallery .slider").slick('setPosition');
    });

    });
</script> -->

<script type="text/javascript">
$(document).ready(function(){
	// 비주얼 슬라이드
	$("#m_visual").on('init', function(event, slick) {
		$(this).append('<div class="slick-counter"><span class="current"></span> / <span class="total"></span></div>');
		$('.slick-counter .current').text(slick.currentSlide + 1);
		$('.slick-counter .total').text(slick.slideCount);
	  }).slick({
		autoplay: true,
		slidesToShow: 1,
		slidesToScroll: 1
	}).on('beforeChange', function(event, slick, currentSlide, nextSlide) {
		$('.slick-counter .current').text(nextSlide + 1);
	});    	        

	$('.main_visual .control a').click(function(e){
		e.preventDefault();
		$this = $(this);
		slickControl( $this, '#m_visual', '#visualStop', '#visualPlay');
	});	

	// slick control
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
});
</script>