<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$content_skin_url.'/style.css">', 0);
?>

<article id="ctt" class="ctt_<?php echo $co_id; ?>">

    <div id="ctt_con">

		<div id="rotate">
			<section class="tab-wrap">
				<ul id="tab-box">
				   <li class="on"><a href="#;" class="ad_su3_title" title="선택됨">Ⅰ. 행위료</a></li>
				   <li><a href="#;" class="ad_su3_title">Ⅱ. 치료재료대</a></li>
				   <li><a href="#;" class="ad_su3_title">Ⅲ. 제증명수수료</a></li>
				   <li><a href="#;" class="ad_su3_title">Ⅳ. 약제대</a></li>
				   

				   <?php if ($is_admin == 'super' || !empty($is_auth)) {  ?>
					<li><a class="ad_su3_title">Ⅴ. 전체리스트</span></li>
					<?php  } ?>
				</ul>
			</section>
			
			<section class="tab-content">
				
				<div id="fragment-1" class="active">
					<table>
                        <caption class="sound_only">행위료-분류, 항목의 명칭,코드, 가격정보의 구분,비용,최저비용,최대비용,치료재료대,약제비, 특이사항, 최종변경일</caption>
						<thead>
							 <tr height="20">
								<th width="20%" rowspan="2">
									<p class="ad_su3_title"><strong>분류</strong></p>
								</th>
								<th colspan="2">
									<p class="ad_su3_title"><strong>항목</strong></p>
								</th>
								<th  colspan="6">
									<p class="ad_su3_title"><strong>가격정보</strong></p>
								</th>
								<th width="13%" rowspan="2">
									<p class="ad_su3_title"><strong>특이사항</strong></p>
								</th>
                                <th width="13%" rowspan="2">
									<p class="ad_su3_title"><strong>최종변경일</strong></p>
								</th>
							 </tr>
							 <tr>
							   <th width="30%"><p class="ad_su3_title"><strong>명칭</strong></p></th>
							   <th width="4%"><p class="ad_su3_title"><strong>코드</strong></p></th>
							   <th width="1%"><p class="ad_su3_title"><strong>구분</strong></p></th>
							   <th width="10%"><p class="ad_su3_title"><strong>비용 </strong></p></th>
							   <th width="1%"><p class="ad_su3_title"><strong>최저비용</strong></p></th>
							   <th width="1%"><p class="ad_su3_title"><strong>최대비용</strong></p></th>
							   <th width="9%"><p class="ad_su3_title"><strong>치료재료대</strong></p></th>
							   <th width="9%"><p class="ad_su3_title"><strong>약제비</strong></p></th>
							 </tr>
						</thead>
						<tbody>
							<?php
								$sql = "SELECT * FROM `bigup` WHERE  `num` < 2000 order by num LIMIT 0, 10000";
								//$sql = 'SELECT * FROM `bigup` LIMIT 0, 30 '; 
								$result = sql_query($sql);

								for($i=0; $row = sql_fetch_array($result); $i++) {
						   ?>
							  <tr>
								<td><span class="ad_su3"><?php echo $row['bun1'];?></span></td>
								<td><span class="ad_su3"><?php echo $row['name'];?></span></td>
								<td><span class="ad_su3"><?php echo $row['code'];?></span></td>
								<td><span class="ad_su3"><?php echo $row['bg'];?></span></td>
                                <td align="right"><span class="ad_su3"><?php echo $row['price'];?></span></td>
								
								<td align="right"><span class="ad_su3"><?php //echo $row['price2'];?></span></td>
								<td align="right"><span class="ad_su3"><?php echo $row['price3'];?></span></td>
								<td><?php echo $row['poham'] ?></td>
								<td><?php echo  $row['poham2'] ?></td>
								<td><?php echo $row['if'] ?></td>
                                <td><?php echo $row['date2'] ?></td>
							 <?php  } ?>
							 </tr>
						</tbody>
					</table>
				</div> 
				
				
				
				<div id="fragment-2">
					<table>
                        <caption class="sound_only">치료재료대-분류, 항목의 명칭,코드, 가격정보의 구분,비용,최저비용,최대비용, 특이사항, 최종변경일</caption>
						<thead>
							<tr height="30">
								<td width="22%" rowspan="2" align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>분류</strong></span></td>
								<td colspan="2" align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>항목</strong></span></td>
								<td colspan="4" align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>가격정보</strong></span></td>
								<td align="center" rowspan="2" bgcolor="#f8f8f8"><span class="ad_su3"><strong>특이사항</strong></span></td>
                                <td align="center" rowspan="2" bgcolor="#f8f8f8"><span class="ad_su3"><strong>최종변경일</strong></span></td>
							</tr>
							<tr height="30">
								<td align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>명칭</strong></span></td>
								<td align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>코드</strong></span></td>
								<td width="40" align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>구분</strong></span></td>
								<td align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>비용 </strong></span></td>
								<td align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>최저비용</strong></span></td>
								<td align="center" bgcolor="#f8f8f8"><span class="ad_su3"><strong>최대비용</strong></span></td>
							</tr>
						</thead>
						<tbody>
							<?php
								$sql = "SELECT * FROM `bigup` WHERE  `num` >= 2000 and `num` < 3000 order by num LIMIT 0, 10000";
								//$sql = 'SELECT * FROM `bigup` LIMIT 0, 30 '; 
								$result = sql_query($sql);
								
								for($i=0; $row = sql_fetch_array($result); $i++) {
							?>
							<tr>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['bun1'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['name'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['code'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['bg'];?></span></td>
                                <td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price'];?></span></td>
								
								<td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price2'];?></span></td>
								<td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price3'];?></span></td>
								<td bgcolor="#FFFFFF"><?php echo $row['if'];?></td>
                                <td bgcolor="#FFFFFF"><?php echo $row['date2'];?></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
				
				
				
				<div id="fragment-3">
					<table>
                        <caption class="sound_only">제증명수수료-항목의 명칭,코드, 비용(단위:원), 특이사항,최종변경일</caption>

						<thead>
							<tr height="30">
								<td colspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">항목</span></strong></td>
								<td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">비용(단위:원) </span></strong></td>
								<td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">특이사항</span></strong></td>
                                <td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">최종변경일</span></strong></td>
							</tr>
							<tr align="center" height="30">
								<td bgcolor="#f8f8f8"><strong><span class="ad_su3">명칭</span></strong></td>
								<td bgcolor="#f8f8f8"><strong><span class="ad_su3">코드</span></strong></td>
							</tr>
						</thead>
						<tbody>
							<?php
								$sql = "SELECT * FROM `bigup` WHERE  `num` >= 3000 and `num` < 4000 order by num LIMIT 0, 10000";
								$result = sql_query($sql);
								for($i=0; $row = sql_fetch_array($result); $i++) {

								//print_r($result);
							?>
							<tr>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['name'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['code'];?></span></td>
                                <td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price'];?></span></td>
								
								<td bgcolor="#FFFFFF"><?php echo $row['if'];?></td>
                                <td bgcolor="#FFFFFF"><?php echo $row['date2'];?></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
				

				
				<div id="fragment-4">
					<table>
                        <caption class="sound_only">약제대-분류, 항목의 명칭,코드, 가격정보의 구분,비용, 특이사항, 최종변경일</caption>
						<thead>
							<tr height="30">
								<td align="center" colspan="2"bgcolor="#f8f8f8"><strong><span class="ad_su3">항목</span></strong></td>
								<td colspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">가격정보</span></strong></td>
								<td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">특이사항</span></strong></td>
                                <td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">최종변경일</span></strong></td>
							</tr>
							<tr height="30">
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">명칭</span></strong></td>
                                <td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">코드</span></strong></td>
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">구분</span></strong></td>
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">비용 </span></strong></td>
								
							</tr>
						</thead>
						<tbody>
							<?php
								$sql = "SELECT * FROM `bigup` WHERE  `num` >= 4000 and `num` < 5000 order by num LIMIT 0, 10000";
								//$sql = 'SELECT * FROM `bigup` LIMIT 0, 30 '; 
								$result = sql_query($sql);

								for($i=0; $row = sql_fetch_array($result); $i++) {
							?>
							<tr height="30">
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['name'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['code'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['bg'];?></span></td>
                                <td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price'];?></span></td>
								
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['if'];?></span></td>
                                <td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['date2'];?></span></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
				

				<div id="fragment-5">
					<table>
						<thead>
							<tr height="30">
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">항목</span></strong></td>
								<td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">코드</span></strong></td>
								<td colspan="4" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">가격정보</span></strong></td>
								<td rowspan="2" align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">특이사항</span></strong></td>
							</tr>
							<tr height="30">
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">명칭</span></strong></td>
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">구분</span></strong></td>
								<td align="center" bgcolor="#f8f8f8"><strong><span class="ad_su3">비용 </span></strong></td>
								
							</tr>
						</thead>
						<tbody>
						<?php 
							$sql = "SELECT * FROM `bigup` WHERE  `num` >= 5000 and `num` < 6000 order by num LIMIT 0, 10000";
							$result = sql_query($sql);

							for($i=0; $row = sql_fetch_array($result); $i++) {
						?>
							<tr>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['name'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['code'];?></span></td>
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['bg'];?></span></td>
                                <td align="right" bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['price'];?></span></td>
								
								<td bgcolor="#FFFFFF"><span class="ad_su3"><?php echo $row['if'];?></span></td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>

				<div id="fragment-6"><?php  // include_once(G5_PATH."/all_list.php") ?></div>

			</section>
		</div>
	</div>
</article>



<script type="text/javascript">
	$(function() {
		var $tabContentDiv = $(".tab-content > div");

		$("#tab-box > li").on("click", function() {
			var $this = $(this);
			var idx = $this.index();

			$this.siblings().filter('.on').removeClass('on');
			$this.addClass('on');

			$tabContentDiv.filter('.active').removeClass('active');
			$tabContentDiv.eq(idx).addClass('active');
		});

		//$('#rotate > ul').tabs({ fx: { opacity: 'toggle' } }).tabs('rotate', 300000);
	});

    $(function() {
		var $tabContentDiv = $(".tab-content > div");

		$("#tab-box > li").on("click", function() {
			var $this = $(this);
			var idx = $this.index();

			$this.siblings().filter('.on').removeClass('on');
            $this.siblings().children("a").removeAttr("title");
			$this.addClass('on');
            $this.children("a").attr("title","선택됨");

			$tabContentDiv.filter('.active').removeClass('active');
            $tabContentDiv.filter(".active").children("a").removeAttr("title");
			$tabContentDiv.eq(idx).addClass('active');
            $tabContentDiv.children("a").attr("title","선택됨");
		});

		//$('#rotate > ul').tabs({ fx: { opacity: 'toggle' } }).tabs('rotate', 300000);
	});
</script>  