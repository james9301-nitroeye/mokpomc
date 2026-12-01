<script type="text/javascript">
    function display_submenu(num) { 
         document.getElementById("mysub"+num).style.display="block";
    }
</script>

<?php
$sty = $sty ?? '';
$menu_arr = array(
'5_12'		=> array('5_12', '5_5'),
);
?>

<?php
$url = $_SERVER['REQUEST_URI'];

$sql = " select *
            from {$g5['menu_table']}
            where me_use = '1'
                and length(me_code) = '2'
            order by me_order, me_id ";
$result = sql_query($sql, false);
$gnb_zindex = 999; // gnb_1dli z-index 값 설정용
$idx = 1;

for ($i=0; $row=sql_fetch_array($result); $i++) {
   //print_r2($row);
?>
<div id="mysub<?php echo $i ?>" style="display:none;">

        <h2><?php echo $row['me_name'] ?></h2>
   
        <?php
        $sql2 = " select *
                    from {$g5['menu_table']}
                    where me_use = '1'
                        and length(me_code) = '4'
                        and substring(me_code, 1, 2) = '{$row['me_code']}'
                    order by me_order, me_id ";
        $result2 = sql_query($sql2);
        //좌측 서브메뉴 전체 리스트에서 현재 페이지에 해당하는 대메뉴 리스트만 보여줌
        
        $l_num = $bo_table ? substr($bo_table, -3, 1) : substr($co_id, -3, 1);

		/*
		if(!$l_num) {
			if($idx == 5 && $fm_id == 1) {
				$l_num = 5;
			}
		}
		*/
        //$l_num = substr($row['me_code'], 0,1);
        //echo "dddddd:".$l_num;
        
        for ($k=0; $row2=sql_fetch_array($result2); $k++) {
            if($k == 0)
                echo '<ul class="m_sub">'.PHP_EOL;

				$format_link2 = preg_replace('/(http(s)?:\/\/)?([a-zA-Z\/\.\?_]*=)/', '', $row2['me_link']);

				$in_array_chk = false;
				foreach ($menu_arr as $k => $v) {
					if($k == $format_link2) {
						$in_array_chk = true;
						break;
					}
				}
				
				$in_array_chk2 = false;
				if($in_array_chk) $in_array_chk2 = (in_array($bo_table, $menu_arr[$format_link2]) || in_array($co_id, $menu_arr[$format_link2]));

        ?>
            <li class="leftmenu_s" >
                    <a href="<?php echo $row2['me_link']; ?>" <?php echo $sty ?> target="_<?php echo $row2['me_target']; ?>" class="left_a"
                        <?php 
                            if(strpos($url, $row2['me_link']) !== false || $in_array_chk2) {
                                echo ' style=" color: #fff ;border: 1px solid #005aab;font-weight: 600;background: #005aab;" ' ;
                            } ?>
                    ><?php echo $row2['me_name'] ?>
                    </a>
                    <?php 
                        if($row2['me_code'] == "1080" || $row2['me_code'] == "1040"){ $array = ['1_9','1_10_1', '1_11_1', '1_10_2', '1_11_2', '1_10_3', '1_11_3', '1_10_4', '1_11_4', '1_10_5', '1_11_5', '1_10_6', '1_11_6', '1_10_7', '1_10_8','1_10_9','1_10_10']// 공공의료본부
                    ?>
                    <button 
                        <?php   
                        if(strpos($url, $row2['me_link']) !== false || $in_array_chk2) {
                            echo ' class="more more_view" style=" color: #fff ;border: 1px solid #005aab;font-weight: 600;background: url(/theme/basic/img/lnb_on.png) no-repeat center 50% #005aab;" title="확장됨" ' ;
                        }else {
                            echo 'class="more"';
                        } ?>
                    ></button>
                    <?php } ?>
					<?php 
						if($row2['me_code'] == "1040"){ // 정보공개 
					?>
						<ul class="m_sub2" <?php if($bo_table == '1_4') { echo ' style=" display:block" ' ;} ?>>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=연도별+운영목표와+예산서+및+사업계획서" class="<?php echo $sca == '연도별 운영목표와 예산서 및 사업계획서' ? 'on':'' ?>">연도별 운영목표와 예산서 및 사업계획서</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=세입·세출+결산서" class="<?php echo $sca == '세입·세출 결산서' ? 'on':'' ?>">세입·세출 결산서</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=임원+및+운영인력+현황" class="<?php echo $sca == '임원 및 운영인력 현황' ? 'on':'' ?>">임원 및 운영인력 현황</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=인건비+예산과+집행+현황" class="<?php echo $sca == '인건비 예산과 집행 현황' ? 'on':'' ?>">인건비 예산과 집행 현황</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=단체협약" class="<?php echo $sca == '단체협약' ? 'on':'' ?>">단체협약</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=운영평가+결과" class="<?php echo $sca == '운영평가 결과' ? 'on':'' ?>">운영평가 결과</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=운영진단+결과" class="<?php echo $sca == '운영진단 결과' ? 'on':'' ?>">운영진단 결과</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=업무%2C+회계%2C+재산+검사결과" class="<?php echo $sca == '업무, 회계, 재산 검사결과' ? 'on':'' ?>">업무, 회계, 재산 검사결과</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=정관%2C+규정+및+이사회+회의록" class="<?php echo $sca == '정관, 규정 및 이사회 회의록' ? 'on':'' ?>">정관, 규정 및 이사회 회의록</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=감사결과+및+자체감사+결과보고서" class="<?php echo $sca == '감사결과 및 자체감사 결과보고서' ? 'on':'' ?>">감사결과 및 자체감사 결과보고서</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=시정조치사항" class="<?php echo $sca == '시정조치사항' ? 'on':'' ?>">시정조치사항</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=입찰+및+수의계약+현황" class="<?php echo $sca == '입찰 및 수의계약 현황' ? 'on':'' ?>">입찰 및 수의계약 현황</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=공시요청사항" class="<?php echo $sca == '공시요청사항' ? 'on':'' ?>">공시요청사항</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=업무추진비+집행현황" class="<?php echo $sca == '업무추진비 집행현황' ? 'on':'' ?>">업무추진비 집행현황</a></li>
							<li><a href="/bbs/board.php?bo_table=1_4&sca=기타" class="<?php echo $sca == '기타' ? 'on':'' ?>">기타</a></li>
						</ul>
					<?php } ?>
                    
                    <?php 
                        if($row2['me_code'] == "1080"){ $array = ['1_9','1_10_1', '1_11_1', '1_10_2', '1_11_2', '1_10_3', '1_11_3', '1_10_4', '1_11_4', '1_10_5', '1_11_5', '1_10_6', '1_11_6', '1_10_7', '1_10_8','1_10_9','1_10_10']// 공공의료본부
                    ?> 
                        <ul class="m_sub2" <?php if(in_array($co_id,$array)) { echo ' style=" display:block" ' ;} ?>> 
                            <li class="m_sub_space">공공보건의료사업</li>
                            <li><a href="/bbs/content.php?co_id=1_10_1&sca=무릎인공관절수술+지원사업" class="<?php echo $sca == '무릎인공관절수술 지원사업' ? 'on':'' ?>">무릎인공관절수술 지원사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_2&sca=찾아가는+산부인과+사업" class="<?php echo $sca == '찾아가는 산부인과 사업' ? 'on':'' ?>">찾아가는 산부인과 사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_3&sca=취약계층+의료+지원+사업" class="<?php echo $sca == '취약계층 의료 지원 사업' ? 'on':'' ?>">취약계층 의료 지원 사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_4&sca=외국인근로자+등+지원사업" class="<?php echo $sca == '외국인근로자 등 지원사업' ? 'on':'' ?>">외국인근로자 등 지원사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_5&sca=가정폭력피해여성+지원사업" class="<?php echo $sca == '가정폭력피해여성 지원사업' ? 'on':'' ?>">가정폭력피해여성 지원사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_9&sca=아동복지시설+건강관리사업" class="<?php echo $sca == '아동복지시설 건강관리사업' ? 'on':'' ?>">아동복지시설 건강관리사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_6&sca=치매조기검진+감별검사사업" class="<?php echo $sca == '치매조기검진 감별검사사업' ? 'on':'' ?>">치매조기검진·감별검사사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_7&sca=고혈압+당뇨합병증검사사업" class="<?php echo $sca == '고혈압 당뇨합병증검사사업' ? 'on':'' ?>">고혈압·당뇨합병증검사사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_8&sca=긴급의료비+지원사업" class="<?php echo $sca == '긴급의료비 지원사업' ? 'on':'' ?>">긴급의료비 지원사업</a></li>
                            <li><a href="/bbs/content.php?co_id=1_10_10&sca=장기요양+재택의료센터+시범사업" class="<?php echo $sca == '장기요양 재택의료센터 시범사업' ? 'on':'' ?>">장기요양 재택의료센터 시범사업</a></li>
                            <li class="m_sub_space">공공보건의료 협력체계 구축사업</li>
                            <li><a href="/bbs/content.php?co_id=1_11_1&sca=공공보건의료+협력체계+구축" class="<?php echo $sca == '공공보건의료 협력체계 구축' ? 'on':'' ?>">공공보건의료 협력체계 구축</a></li>
                            <li><a href="/bbs/content.php?co_id=1_11_2&sca=필수보건의료+협의체+운영" class="<?php echo $sca == '필수보건의료 협의체 운영' ? 'on':'' ?>">필수보건의료 협의체 운영</a></li>
                            <li><a href="/bbs/content.php?co_id=1_11_3&sca=퇴원환자+지역사회+연계" class="<?php echo $sca == '퇴원환자 지역사회 연계' ? 'on':'' ?>">퇴원환자 지역사회 연계</a></li>
                            <li><a href="/bbs/content.php?co_id=1_11_4&sca=중증응급+이송+전원+및+진료협력" class="<?php echo $sca == '중증응급 이송 전원 및 진료협력' ? 'on':'' ?>">중증응급 이송·전원 및 진료협력</a></li>
                            <li><a href="/bbs/content.php?co_id=1_11_5&sca=취약계층+연계" class="<?php echo $sca == '취약계층 연계' ? 'on':'' ?>">취약계층 연계</a></li>
                            <li><a href="/bbs/content.php?co_id=1_11_6&sca=인력양성·교류" class="<?php echo $sca == '인력양성·교류' ? 'on':'' ?>">인력양성·교류</a></li>
                        </ul>
                    <?php } ?> 
            </li>
             
        <?php  

            //좌측 서브메뉴 전체 리스트에서 현재 페이지에 해당하는 대메뉴 리스트만 보여줌

			if(strpos($url, $row2['me_link']) !== false || $in_array_chk2) {
				echo ("<script language='javascript'> display_submenu(".$i."); </script> ");
			}


			

            
			/*
            if($idx == $l_num) {

                //echo "me_name : ".$row2['me_name']."<br>";
                //echo "bo_subject : ".$board['bo_subject']."<br>";
                //echo "title : ".$g5['title']."<br>";
                
                if ( ($row2['me_name']==$board['bo_subject']) || ($row2['me_name']==$g5['title']) ) {
                        echo ("<script language='javascript'> display_submenu(".$i."); </script> ");
                }
            }
			*/
        }

        if($k > 0)
            echo '</ul>'.PHP_EOL;
        ?>
       

       <script>
            $(document).ready(function(){
                $('.more').attr('title','축소됨');
                $('.more').click(function(){
                    $(this).parent('.leftmenu_s').find('.m_sub2').stop().slideToggle();
                    $(this).toggleClass('more_view');
                    if($(this).hasClass('more_view')){
                        $(this).attr('title','확장됨');
                    }else {
                        $(this).attr('title','축소됨');
                    }
                });

            });
        </script>

</div>

<?php 
    $idx++;
    } 
?>
