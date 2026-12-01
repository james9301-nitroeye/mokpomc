<?php
if (!defined('_GNUBOARD_')) exit;
if ($co_id === '2_5') { include __DIR__.'/nonBenefit.skin.php'; return; }
if ($co_id === 'privacy') { include __DIR__.'/privacy.skin.php'; return; }
?>
<?php
if (!defined('_GNUBOARD_'))
    exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="' . $content_skin_url . '/style.css">', 0);
?>

<article id="ctt" class="ctt_<?php echo $co_id; ?>">
    <div id="ctt_con">

        <?php if ($co_id == '1_6') { ?>
            <div class="basic">
                <h4 class="b_tit" style="margin-bottom:20px">병원내층별 안내도</h4>

                <img src="/data/editor/2507/250707_info.jpg" alt="원내층별안내도"><br style="clear:both;">
                <div class="sound_only">
                    <table>
                        <caption>목포시의료원의 본관,신관(재활요양병동)을 층별로 안내합니다.</caption>
                        <thead>
                            <tr>
                                <th colspan="4" scope="col">본관</th>
                                <th colspan="2" scope="col">신관(재활요양병동)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>지하 2층</th>
                                <td colspan="3">-</td>
                                <td>약제과,약제과장실,기계실</td>
                            </tr>
                            <tr>
                                <th>지하 1층</th>
                                <td colspan="3">-</td>
                                <td>물리치료실,운동치료실,작업치료실,전산실</td>
                            </tr>
                            <tr>
                                <th>1층</th>
                                <td>건강관리과,공공보건의료사업실,응급실,6층 운행 엘레베이터</td>
                                <td>영상의학과,MRI실,CT실,일반촬영실,초음파실,골밀도촬영실,유방암촬영실,판독실,원무과(수납·접수),주사실,채혈실,심전도실,정형외과,비뇨의학센터,안과,5층 운행
                                    엘레베이터</td>
                                <td>본관-신관 1층 연결통로</td>
                                <td>
                                    1·2·3·5(신장)·6(순환기)내과,내시경실,인공신장실,정신건강의학과,재활의학과,외과
                                </td>
                            </tr>
                            <tr>
                                <th>2층</th>
                                <td>수술실,회복실,중앙공급실,마취통증의학과</td>
                                <td>2병동입원실(216~220호실),진단검사의학과,보험심사과,의료정보실,간호부장실,회의실</td>
                                <td>본관-신관 2층 연결통로</td>
                                <td>
                                    2병동 입원실(201~215호실)
                                </td>
                            </tr>
                            <tr>
                                <th>3층</th>
                                <td>9병동 입원실</td>
                                <td>3병동 입원실(315~325호실)</td>
                                <td>본관-신관 3층 연결통로</td>
                                <td>3병동 입원실(301~313호실)</td>
                            </tr>
                            <tr>
                                <th>5층</th>
                                <td>안심병동 입원실</td>
                                <td>안심병동 입원실(601~635호실)</td>
                                <td>본관-신관 5층 연결통로</td>
                                <td>5병동 입원실(571~585호실)</td>
                            </tr>
                            <tr>
                                <th>6층</th>
                                <td>원장실,관리부장실,총무과실,총무과</td>
                                <td>-</td>
                                <td>-</td>
                                <td>원내식당,영양사실,수전실,노동조합사무실</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="b_tit vo" style="margin-bottom:20px">&nbsp;약도,지도바로보기
                </h4>
                <!-- * 카카오맵 - 지도퍼가기 -->
                <!-- 1. 지도 노드 -->
                <div id="daumRoughmapContainer1611685257748" class="root_daum_roughmap root_daum_roughmap_landing"
                    style="width:100%;"></div>

                <!--
                2. 설치 스크립트
                * 지도 퍼가기 서비스를 2개 이상 넣을 경우, 설치 스크립트는 하나만 삽입합니다.
            -->
                <script charset="UTF-8" class="daum_roughmap_loader_script"
                    src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>

                <!-- 3. 실행 스크립트 -->
                <script charset="UTF-8">
                    new daum.roughmap.Lander({
                        "timestamp": "1611685257748",
                        "key": "245z8",
                        /*"mapWidth" : "640",*/
                        "mapHeight": "360"
                    }).render();
                </script>
            </div>
        <?php } ?>
        <?php echo $str; ?>

        <script type="text/javascript">
            $(function () {
                var $tabContent = $(".tab_content > div");

                $(".tab > div").on("click", function () {
                    var $this = $(this);
                    var idx = $this.index();

                    $this.siblings().filter(".on").removeClass("on");
                    $this.siblings().children("a").removeAttr("title");
                    $this.addClass("on");
                    $this.children("a").attr("title", "선택됨");

                    $tabContent.filter(".active").removeClass("active");
                    $tabContent.filter(".active").children("a").removeAttr("title");
                    $tabContent.eq(idx).addClass("active");
                    $tabContent.children("a").attr("title", "선택됨");
                });
            });

        </script>
    </div>

</article>