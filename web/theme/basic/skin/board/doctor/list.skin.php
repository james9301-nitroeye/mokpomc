<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');

// 선택옵션으로 인해 셀합치기가 가변적으로 변함
$colspan = 5;

if ($is_checkbox) $colspan++;
if ($is_good) $colspan++;
if ($is_nogood) $colspan++;

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);

// 이번주/다음주 범위(월~일)
$monday0 = strtotime('monday this week');
$sunday0 = strtotime('sunday this week');
$monday1 = strtotime('+1 week', $monday0);
$sunday1 = strtotime('+1 week', $sunday0);

// 주/요일 → 컬럼명
$__colname = function($week, $windex) {
    if ($week === 0) { // 이번주
        $arr = array('wr_3','wr_4','wr_5','wr_6','wr_7','wr_8','wr_9');
        return isset($arr[$windex]) ? $arr[$windex] : null;
    } else if ($week === 1) { // 다음주
        $arr = array('wr_11','wr_12','wr_13','wr_14','wr_15','wr_16','wr_17');
        return isset($arr[$windex]) ? $arr[$windex] : null;
    }
    return null;
};

// 🌟 [수정] DB값 + CSV플래그 + 휴일여부를 모두 조합해서 최종 표시값을 결정하는 함수
$__apply_flag = function($dbVal, $flag, $is_holiday) {
    // 1. 기본 베이스 설정 (휴일이면 휴진/휴진, 아니면 DB 원본값)
    if ($is_holiday) {
        $am = '휴진'; $pm = '휴진';   // <--- 'X'를 '휴진'으로 변경!
    } else {
        if ($dbVal === null || $dbVal === '') $dbVal = 'O/O';
        $parts = explode('/', $dbVal);
        $am = isset($parts[0]) ? $parts[0] : 'O';
        $pm = isset($parts[1]) ? $parts[1] : 'O';
    }

    // 2. CSV 플래그가 있다면 휴일 여부와 상관없이 무조건 최우선으로 덮어씀 (1순위)
    if ($flag === 'ALL') {
        $am = '휴진'; $pm = '휴진';
    } elseif ($flag === 'AM') {
        $am = '휴진';
    } elseif ($flag === 'PM') {
        $pm = '휴진';
    } elseif ($flag === 'OPEN') { // CSV에 '근무'나 '진료'라고 적힌 경우
        $am = 'O'; $pm = 'O';
    } elseif ($flag === 'OPEN_AM') {
        $am = 'O'; 
    } elseif ($flag === 'OPEN_PM') {
        $pm = 'O';
    }

    return $am.'/'.$pm;
};

// 1) CSV → 직원코드별 휴진/근무 플래그 테이블 만들기
$csv_overrides = array();  

$today = date('Ymd');
$dir = realpath(__DIR__ . '/../../../../../data/doctor');

$files = $dir ? glob($dir . '/' . $today . '*.csv') : array();

if ($dir && empty($files)) {
    $all = glob($dir . '/*.csv');
    if ($all) {
        rsort($all); 
        $files = array($all[0]); 
    }
}

if ($files) {
    foreach ($files as $csvPath) {
        if (($fp = fopen($csvPath, 'r')) === false) continue;

        $header = fgetcsv($fp, 0, ',', '"', "\\");
        if ($header === false) { fclose($fp); continue; }

        $codeIdx = null;
        for ($i=0; $i<count($header); $i++) {
            $h = trim($header[$i]);
            if ($h === '직원코드') { $codeIdx = $i; break; }
        }
        if ($codeIdx === null) { fclose($fp); continue; }

        while (($cells = fgetcsv($fp, 0, ',', '"', "\\")) !== false) {
            if (!isset($cells[$codeIdx])) continue;
            $code = trim($cells[$codeIdx]);
            if ($code === '') continue;

            for ($i = 6; $i < count($cells); $i++) {
                if (!isset($cells[$i]) || $cells[$i] === '') continue;

                $tokens = preg_split('/\s*,\s*/u', trim($cells[$i]));
                foreach ($tokens as $token) {
                    if ($token === '') continue;

                    // 🌟 [수정] '휴진' 뿐만 아니라 '근무', '진료' 라는 글자도 인식하도록 정규식 변경
                    if (preg_match('/^(\d{4})[.\-](\d{2})[.\-](\d{2})\s*(휴진|근무|진료)(?:\s*\((오전|오후)\))?$/u', trim($token), $m)) {
                        $ymd    = $m[1].$m[2].$m[3];
                        $status = $m[4]; // 휴진, 근무, 진료 중 하나
                        $half   = isset($m[5]) ? $m[5] : null;
                        
                        $ts = strtotime($ymd);
                        if ($ts === false) continue;

                        $week = null;
                        if     ($ts >= $monday0 && $ts <= $sunday0) $week = 0;
                        elseif ($ts >= $monday1 && $ts <= $sunday1) $week = 1;
                        if ($week === null) continue;

                        $windex = (int)date('N', $ts) - 1;
                        $col = $__colname($week, $windex);
                        if ($col === null) continue;

                        // 상태에 따라 플래그 결정 (휴진 vs 근무)
                        if ($status === '휴진') {
                            $flag = ($half === null) ? 'ALL' : (($half === '오전') ? 'AM' : 'PM');
                        } else {
                            $flag = ($half === null) ? 'OPEN' : (($half === '오전') ? 'OPEN_AM' : 'OPEN_PM');
                        }

                        $code = preg_replace('/\s+/', '', $code); 
                        if (!isset($csv_overrides[$code])) $csv_overrides[$code] = array();

                        $csv_overrides[$code][$col] = $flag;
                    }
                }
            }
        }
        fclose($fp);
    }
}

// ===================================================================================
// [추가] 🌟 토, 일, 공휴일 날짜(컬럼) 미리 찾아두기
// ===================================================================================
$holiday_cols = array();

for ($d = 0; $d < 7; $d++) {
    // 이번 주 (0) 검사
    $ts_0 = strtotime("+{$d} day", $monday0);
    $ymd_0 = date('Ymd', $ts_0);
    $col_0 = $__colname(0, $d);
    
    if (date('w', $ts_0) == 0 || date('w', $ts_0) == 6 || sql_fetch(" SELECT locdate FROM g5_holiday WHERE locdate = '{$ymd_0}' ")) {
        $holiday_cols[] = $col_0;
    }

    // 다음 주 (1) 검사
    $ts_1 = strtotime("+{$d} day", $monday1);
    $ymd_1 = date('Ymd', $ts_1);
    $col_1 = $__colname(1, $d);

    if (date('w', $ts_1) == 0 || date('w', $ts_1) == 6 || sql_fetch(" SELECT locdate FROM g5_holiday WHERE locdate = '{$ymd_1}' ")) {
        $holiday_cols[] = $col_1;
    }
}
// ===================================================================================

// 2) $list에 직접 반영 (1순위: CSV, 2순위: 휴일, 3순위: DB)
for ($i=0; $i<count($list); $i++) {
    $code = isset($list[$i]['wr_code']) ? trim($list[$i]['wr_code']) : '';
    if ($code === '') continue;

    $all_columns = array('wr_3','wr_4','wr_5','wr_6','wr_7','wr_8','wr_9', 'wr_11','wr_12','wr_13','wr_14','wr_15','wr_16','wr_17');

    foreach ($all_columns as $col) {
        // 이 날짜가 휴일 목록에 있는지 확인 (2순위 조건)
        $is_holiday = in_array($col, $holiday_cols);
        
        // CSV에 지정된 특별 지시사항(근무, 휴진)이 있는지 확인 (1순위 조건)
        $csv_flag = isset($csv_overrides[$code][$col]) ? $csv_overrides[$code][$col] : '';

        // 🌟 마법의 함수 실행: CSV가 있으면 최우선, 없으면 휴일 검사, 둘 다 아니면 DB 원본 출력!
        $list[$i][$col] = $__apply_flag(isset($list[$i][$col]) ? $list[$i][$col] : '', $csv_flag, $is_holiday);
    }
}

$_sched_weekdays = array('월','화','수','목','금','토','일');

// 이번주 월요일 구하기
$today_w = date('w'); // 0=일, 1=월, ..., 6=토
if ($today_w == 0) {
    $monday_this = strtotime('-6 day');
} else {
    $monday_this = strtotime('-'.($today_w-1).' day');
}
$monday_next = strtotime('+7 day', $monday_this);

// 날짜 배열 생성
function _sched_week_dates($monday_ts) {
    $dates = array();
    for ($i=0; $i<7; $i++) {
        $dates[] = date('m.d', strtotime('+'.$i.' day', $monday_ts));
    }
    return $dates;
}

$_sched_this_dates = _sched_week_dates($monday_this);
$_sched_next_dates = _sched_week_dates($monday_next);
?>

<div id="bo_list" style="width:100%;">

    <?php if ($is_category) { ?>
    <nav id="bo_cate">
        <h2><?php echo $board['bo_subject'] ?> 카테고리</h2>
        <ul id="bo_cate_ul">
            <?php echo $category_option ?>
        </ul>
    </nav>
    <?php } ?>
    <div class="bo_fx">
        <div id="bo_list_total">
            <span>Total <?php echo number_format($total_count) ?>건</span>
            <?php echo $page ?> 페이지
        </div>

        <?php if ($rss_href || $write_href) { ?>
        <ul class="btn_bo_user">
            <?php if ($rss_href) { ?><li><a href="<?php echo $rss_href ?>" class="btn_b01">RSS</a></li><?php } ?>
            <?php if ($admin_href) { ?><li><a href="<?php echo $admin_href ?>" class="btn_admin">관리자</a></li><?php } ?>
            <?php if ($is_admin) { ?><li><a href="<?php echo $write_href ?>" class="btn_b02">글쓰기</a></li><?php } ?>
        </ul>
        <?php } ?>
    </div>
    <div class="doc_size">

<?php 

if($sca=="내과"){
echo "체내 소화관은 음식의 섭취, 소화, 흡수 및 배설을 담당하는 중요한 기관입니다. 이는 크게 식도, 위, 소장, 간장, 담도계, 췌장, 대장 및 직장으로 구성되며 이런 소화기 질환은 종양성 질환, 염증성 질환, 기능이상 질환, 기타 사고 성 질환 등으로 크게 분유할 수 있습니다. 우리 의료원 내과에서는 내과 전문의가 내시경, 위장관 분야, 담도 및 췌장질환, 간장질환 등을 진료하고 있습니다.";
}

if($sca=="신장내과"){
echo "신장은 노폐물을 배설하고 전해질, 수분, 산·염기의 균형, 혈압을 조절하고, 적혈구를 생산하거나 비타민을 합성하는 등의 내분비 기능까지 하는 인체의 중요한 장기 중 하나입니다. 이런 신장에 발생하는 질환은 단순한 요로 염증부터 서서히 악화하여 결국에는 신장이 모두 망가져서 자기 기능을 하지 못하는 말기신부전으로 진행하는 진행성 신장질환까지 매우 다양합니다. 우리 의료원 신장내과에서는 당뇨병, 갑상선 질환, 만성신부전, 신장질환의 환자를 진단 및 치료하고 있습니다. 또한, 만성신부전 환자를 위한 인공신장실을 운영하여 혈액투석, 복막투석을 시행하고 있습니다.";
}

if($sca=="순환기내과"){
echo "순환기내과는 심장과 혈관질환을 치료하는 진료과로서 대표적인 질환으로는 고혈압, 심부전, 심장판막질환, 관상동맥질환, 부정맥 등이 있습니다. 우리 의료원 순환기내과에서는 순환기내과 전문의가 동맥경화증, 협심증, 심근경색증, 부정맥, 동맥폐쇄 질환, 확장성 심근병증, 심근염, 고지혈증, 순환기, 호흡기, 당뇨병, 갑상선 질환등을 치료하고 있습니다.";
}

if($sca=="외과"){
echo "외과는 수술로 치료될 수 있는 질환을 다루는 분야입니다. 충수염(맹장염), 탈장, 항문질환(치질, 치열), 복강 내 장기(간, 담낭, 위, 대장 등)에 대한 수술을 다루는 곳입니다. 우리 의료원 외과에서는 충수염(맹장) 수술, 담낭수술, 복강경 수술, 항문질환(치질) 수술, 갑상선 질환, 유방질환, 화상치료, 복부 외상 등 일반외과 분야의 진료를 시행하고 있습니다.";
}

if($sca=="정신건강의학과"){
echo "정신건강의학과는 마음의 상처와 병으로 고통 받는 환자들의 고충을 나누고 치료하는 과입니다. 마음의 병 때문에 우울, 불안, 불면 등 여러 증상들이 생길 수 있으며 그로 인해 삶의 질이 저해되어 가족 및 타인과의 관계에 지장을 받게 됩니다. 정신건강의학과는 마음의 병으로 고통받는 환자들을 진단하여, 약물치료와 상담치료로 고통을 주는 증상을 경감시키고 행복한 일상의 삶으로 돌아가는데 목표를 두고 있습니다. 또한, 본 목포시의료원은 고령자분들이 흔히 겪는 치매 치료에도 특화되어 있습니다. 치매 전문화 과정을 수료하고 다수의 임상경험을 축적하였음은 물론,  MRI 등 첨단 장비를 통하여 치매의 진단의 정확성을 높여 적절한 치매 약물치료를 시행하고 있습니다.";
}

if($sca=="재활의학과"){
echo "재활의학과는 일상에서 접할 수 있는 근육 계통, 관절 부위, 말초신경 질환을 주로 진단하고 치료하며, 중풍이나 중추 신경계 손상으로 인한 마비 환자의 재활을 돕는 분야입니다. 우리 의료원은 뇌졸중 및 뇌 손상 재활, 척수손상 재활, 근골격계 질환의 재활 및 도수치료, 노인성 질환 재활 등의 다양한 세부 분야에 전문적인 진료가 활발히 진행되고 있습니다.";
}

if($sca=="응급의학과"){
echo "응급의학은 갑작스러운 질환이나 손상으로 인하여 신체의 이상에 대한 응급 진료를 전담하는 임상의학의 한 분야입니다. 기존의 질환별, 장기별로 세분된 다른 전문 과목과는 달리 어느 특정분야에 속한다기보다는 응급환자를 포괄적이고 효과적으로 치료하며 관리하는 의학입니다. 응급실로 내원한 환자의 급성기 증상을 완화하고, 중증도에 따라 환자를 분류하여 해당 분야에 의뢰하여 조속하고 전문적인 진료가 이루어질 수 있도록 합니다. 우리 의료원에서는 24시간 응급실을 운영하며, 심정지 환자를 소생하고, 중증외상환자를 처치하고, 중독된 환자를 진료하며 응급환자를 진료하고 있습니다.";
}

if($sca=="안과"){
echo "안과는 눈에 관련된 질환을 연구하고 치료하는 분야입니다. 내과적, 외과적 방법을 이용해 눈꺼풀과 눈물기관, 안 와, 결막, 각막, 공막, 수정체, 포도막, 유리체, 망막의 질병들과 녹내장, 사시, 굴절이상, 시신경 및 시각 경로의 질병들, 전신 질환과 관련하여 눈에 발생하는 이상들과 눈 외상에 이르기까지 눈에 생길 수 있는 광범위한 질환들을 연구하고 치료하는 분야입니다. 우리 의료원의 안과에서는 안구 전후반부(각막, 백내장, 녹내장, 초자체, 망막, 포도막)에 생기는 질환들을 치료하고 있으며, 사시나 약시의 교정, 굴절이상(근시, 원시, 난시), 노인성 안과 질환 등을 치료하고 있습니다.";
}

if($sca=="비뇨의학과"){
echo "우리 몸에서 배뇨 작용에 관여하는 기관은 소변을 만들어내는 콩팥(신장), 소변을 저장하는 방광, 콩팥과 방광을 연결하는 요관이 있습니다. 특이적으로 남성의 경우 방광 아래 전립선이 위치하며 전립선비대증 및 전립선암 등을 유발합니다. 여성의 경우 전립선이 없지만, 출산으로 인한 요실금, 과민성방광 등의 질환이 동반됩니다. 우리 의료원 비뇨의학과에서는 전립선비대증에 대하여 플라즈마기화술 및 유로리프트 수술을 연평균 300례 시행 중이며, 호남권 유일 전립선 MRI 유도하 조직검사 도입으로 전립선암 진단 정확도를 획기적으로 증가시켰습니다. 또한 방광보톡스주입술 및 방광 내 이아루릴 주입술 등 과민성방광과 간질성방광염에 효과적인 치료법을 도입하여 좋은 치료 효과를 거두고 있습니다.";
}

if($sca=="산부인과"){
echo "찾아가는 산부인과";
} 

if($sca=="마취통증의학과"){
echo "고위험 수술 및 마취, 허리디스크 및 척추협착증, 대상포진, CRPS(복합부위틍증증후군), 수술후 통증관리";
}

if($sca=="진단검사의학과"){
echo "혈액학, 수혈의학, 임상화학, 임상미생물학, 면역혈청학, 진단세포병리학등";
}

if($sca=="영상의학과"){
echo "전신MRI, 전신CT, 심혈관 조영검사, 초음파진단실, 유방촬영실, 골다공증검사, 위장, 간, 대장, 전신부위의 특수촬영, 각종영상진단";
}
?>
</div>

    <form name="fboardlist" id="fboardlist" action="./board_list_update.php" onsubmit="return fboardlist_submit(this);" method="post">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
    <input type="hidden" name="sw" value="">

    <div class="tbl_head01 tbl_wrap">
        <table>
        <caption><?php echo $board['bo_subject'] ?> 목록</caption>
        <thead>
        <tr>
            <th scope="col">번호</th>
            <?php if ($is_checkbox) { ?>
            <th scope="col">
                <label for="chkall" class="sound_only">현재 페이지 게시물 전체</label>
                <input type="checkbox" id="chkall" onclick="if (this.checked) all_checked(true); else all_checked(false);">
            </th>
            <?php } ?>
            <th scope="col">제목</th>
            <th scope="col">글쓴이</th>
            <th scope="col"><?php echo subject_sort_link('wr_datetime', $qstr2, 1) ?>날짜</a></th>
            <th scope="col"><?php echo subject_sort_link('wr_hit', $qstr2, 1) ?>조회</a></th>
            <?php if ($is_good) { ?><th scope="col"><?php echo subject_sort_link('wr_good', $qstr2, 1) ?>추천</a></th><?php } ?>
            <?php if ($is_nogood) { ?><th scope="col"><?php echo subject_sort_link('wr_nogood', $qstr2, 1) ?>비추천</a></th><?php } ?>
        </tr>
        </thead>
        <tbody>
        <?php
        for ($i=0; $i<count($list); $i++) {
        ?>
        <tr class="tr_list1 <?php if ($list[$i]['is_notice']) echo "bo_notice"; ?>">
            <td class="td_num">
            <?php
            if ($list[$i]['is_notice']) // 공지사항
                echo '<strong>공지</strong>';
            else if ($wr_id == $list[$i]['wr_id'])
                echo "<span class=\"bo_current\">열람중</span>";
            else
                echo $list[$i]['num'];
            ?>
            </td>
            <?php if ($is_checkbox) { ?>
            <td class="td_chk">
                <label for="chk_wr_id_<?php echo $i ?>" class="sound_only"><?php echo $list[$i]['subject'] ?></label>
                <input type="checkbox" name="chk_wr_id[]" value="<?php echo $list[$i]['wr_id'] ?>" id="chk_wr_id_<?php echo $i ?>">
            </td>
            <?php } ?>
            <td class="td_subject">
                <?php
                echo $list[$i]['icon_reply'];
                if ($is_category && $list[$i]['ca_name']) {
                ?>
                <a href="<?php echo $list[$i]['ca_name_href'] ?>" class="bo_cate_link"><?php echo $list[$i]['ca_name'] ?></a>
                <?php } ?>

                <a href="<?php echo $list[$i]['href'] ?>">
                    <?php echo $list[$i]['subject'] ?>
                    <?php if ($list[$i]['comment_cnt']) { ?><span class="sound_only">댓글</span><?php echo $list[$i]['comment_cnt']; ?><span class="sound_only">개</span><?php } ?>
                </a>

                <?php
                if (isset($list[$i]['icon_new'])) echo $list[$i]['icon_new'];
                if (isset($list[$i]['icon_hot'])) echo $list[$i]['icon_hot'];
                if (isset($list[$i]['icon_file'])) echo $list[$i]['icon_file'];
                if (isset($list[$i]['icon_link'])) echo $list[$i]['icon_link'];
                if (isset($list[$i]['icon_secret'])) echo $list[$i]['icon_secret'];
                ?>
            </td>
            <td class="td_name sv_use"><?php echo $list[$i]['name'] ?></td>
            <td class="td_date"><?php echo $list[$i]['datetime2'] ?></td>
            <td class="td_num"><?php echo $list[$i]['wr_hit'] ?></td>
            <?php if ($is_good) { ?><td class="td_num"><?php echo $list[$i]['wr_good'] ?></td><?php } ?>
            <?php if ($is_nogood) { ?><td class="td_num"><?php echo $list[$i]['wr_nogood'] ?></td><?php } ?>
        </tr>
        <tr>
            <td colspan="<?php echo $colspan; ?>" class="">

            <h1 class="list_title">
                <?php
                if (isset($category_name) && $category_name) echo $list[$i]['ca_name'].' | '; 
                ?>
            </h1>

            <h1 style="padding: 15px; color: rgb(93, 93, 93); font-size: 18px;"><img src="/theme/basic/img/accd905de40461f3c194073ea077e811_1428973225_36.jpg" alt=""> 
            <?php echo $list[$i]['wr_10'] ?></h1>

<div style="height:auto; overflow:hidden; width:100%; border:solid #ddd; border-width:1px 1px 1px 1px;">
   
<div class="doc_pic">
                    <?php 
                        $thumb = get_list_thumbnail($board['bo_table'], $list[$i]['wr_id'], $board['bo_gallery_width'], $board['bo_gallery_height'], false, true);

                        if($thumb['src']) {
                            $img_content = '<img src="'.$thumb['src'].'" alt="'.$list[$i]['subject'].' 사진" >';
                        } else {
                            $img_content = '<span class="no_image" style="'.$line_height_style.'">no image</span>';
                        }

                        echo run_replace('thumb_image_tag', $img_content, $thumb);
                    ?>
                    </div>

                    <div class="doctor">
    <dl>
        <dt>성명</dt>
        <dd>
            <?=$list[$i]['subject']; // 글제목 출력?>
                <?php if ($is_admin) { ?><a href="<?php echo $list[$i]['href'] ?>"><b style="color:#f00;">보기</b></a><?php } ?>
                     <?php if ($is_admin) { ?>
                    <a href="/bbs/write.php?w=u&bo_table=<?=$bo_table;?>&wr_id=<?=$list[$i]['wr_id'];?>"><b style="color:#f00;">수정</b></a>
                    <?php } ?>
        </dd>
    </dl>
    <dl>
        <dt>직위</dt>
        <dd><?php echo strip_tags($list[$i]['wr_content']); ?></dd>
    </dl>
    <dl>
        <dt>학력사항</dt>
        <dd>
            <?php $exwr_1 =  explode("=", $list[$i]['wr_1']);
            for($ii=0; $ii<count($exwr_1); $ii++) {
            echo $exwr_1[$ii]."<Br>";
            } ?>
        </dd>
    </dl>
    <dl>
        <dt>경력사항</dt>
        <dd>
            <?php $exwr_2 =  explode("=", $list[$i]['wr_2']);
            for($ii=0; $ii<count($exwr_2); $ii++) {
            echo $exwr_2[$ii]."<Br>";
            } ?>
        </dd>
    </dl>
    <dl>
        <dt>진료일정</dt>
        <dd>
            <table>
                <caption class="sound_only">월요일~토요일, 오전, 오후 진료일정</caption>
                <tr>
                    <th style="width: 16%; text-align:center; padding:5px 0; border-bottom:1px solid #ddd;border-right:1px solid #ddd; background:#f8f8f8; ">요일</th>
                    <?php for($w=0; $w<7; $w++): ?>
                        <th style="width:12%; text-align:center;">
                            <?php echo $_sched_this_dates[$w]; ?>(<?php echo $_sched_weekdays[$w]; ?>)
                        </th>
                    <?php endfor; ?>
                </tr>
                <tr>
                    <td style="text-align:center;padding:5px 0; border-bottom:1px solid #ddd;border-right:1px solid #ddd;">오전<Br>오후</td>
                    
                    <?php 
                    $num = 3;
                    for($d=0; $d<7; $d++) { 
                        $wri = "wr_".$num; $num++;
                        $exwr_weare = explode("/", $list[$i][$wri]);
                        $exwr_we = $exwr_weare[0];
                        $exwr_are2 = isset($exwr_weare[1]) ? $exwr_weare[1] : '';
                    ?>
						
                    <td style="text-align:center; padding:5px 0;border-bottom:1px solid #ddd;<?php echo ($d<6)?'border-right:1px solid #ddd;':''; ?>">
                        <?php 
                        $exwr_we2 = explode("=",$exwr_we);
                        for($ii=0; $ii<count($exwr_we2); $ii++) {
                            echo $exwr_we2[$ii]."<Br>";
                        } 
                        $exwr_are2_arr = explode("=",$exwr_are2);
                        for($ii=0; $ii<count($exwr_are2_arr); $ii++) {
                            echo $exwr_are2_arr[$ii]."<Br>";
                        } 
                        ?>
                    </td>
                    <?php } ?>

                </tr>
                <tr>
                    <th style="width: 16%; text-align:center; padding:5px 0; border-bottom:1px solid #ddd;border-right:1px solid #ddd; background:#f8f8f8; ">요일</th>
                    <?php for($w=0; $w<7; $w++): ?>
                        <th style="width:12%; text-align:center;">
                            <?php echo $_sched_next_dates[$w]; ?>(<?php echo $_sched_weekdays[$w]; ?>)
                        </th>
                    <?php endfor; ?>
                </tr>
                <tr>
                    <td style="text-align:center;padding:5px 0; border-bottom:1px solid #ddd;border-right:1px solid #ddd;">오전<Br>오후</td>
                    
                    <?php 
                    $num = 11;
                    for($d=0; $d<7; $d++) { 
                        $wri = "wr_".$num; $num++;
                        $exwr_weare = explode("/", $list[$i][$wri]);
                        $exwr_we = $exwr_weare[0];
                        $exwr_are2 = isset($exwr_weare[1]) ? $exwr_weare[1] : '';
                    ?>
                    <td style="text-align:center; padding:5px 0;border-bottom:1px solid #ddd;<?php echo ($d<6)?'border-right:1px solid #ddd;':''; ?>">
                        <?php 
                        $exwr_we2 = explode("=",$exwr_we);
                        for($ii=0; $ii<count($exwr_we2); $ii++) {
                            echo $exwr_we2[$ii]."<Br>";
                        } 
                        $exwr_are2_arr = explode("=",$exwr_are2);
                        for($ii=0; $ii<count($exwr_are2_arr); $ii++) {
                            echo $exwr_are2_arr[$ii]."<Br>";
                        } 
                        ?>
                    </td>
                    <?php } ?>

                </tr>

            </table>
            <p>
              <?php $exwr_2 =  explode("=", $list[$i]["wr_link1"]);
                for($ii=0; $ii<count($exwr_2); $ii++) {
                echo $exwr_2[$ii]."<Br>";
                } ?>
            </p>
            <p>
              <?php $exwr_2 =  explode("=", $list[$i]["wr_link2"]);
                for($ii=0; $ii<count($exwr_2); $ii++) {
                echo $exwr_2[$ii]."<Br>";
                } ?>
            </p>
        </dd>
    </dl>
</div>

        <?php } ?>
        <?php if (count($list) == 0) { echo '<tr><td colspan="'.$colspan.'" class="empty_table">게시물이 없습니다.</td></tr>'; } ?>
        </tbody>
        </table>
    </div>

    <?php if ($list_href || $is_checkbox || $write_href) { ?>
    <div class="bo_fx">
        <?php if ($is_checkbox) { ?>
        <ul class="btn_bo_adm">
            <li><input type="submit" name="btn_submit" value="선택삭제" onclick="document.pressed=this.value"></li>
            <li><input type="submit" name="btn_submit" value="선택복사" onclick="document.pressed=this.value"></li>
            <li><input type="submit" name="btn_submit" value="선택이동" onclick="document.pressed=this.value"></li>
        </ul>
        <?php } ?>

        <?php if ($list_href || $write_href) { ?>
        <ul class="btn_bo_user">
            <?php if ($list_href) { ?><li><a href="<?php echo $list_href ?>" class="btn_b01">목록</a></li><?php } ?>
            <?php if ($is_admin) { ?><li><a href="<?php echo $write_href ?>" class="btn_b02">글쓰기</a></li><?php } ?>
        </ul>
        <?php } ?>
    </div>
    <?php } ?>
    </form>
</div>

<?php if($is_checkbox) { ?>
<noscript>
<p>자바스크립트를 사용하지 않는 경우<br>별도의 확인 절차 없이 바로 선택삭제 처리하므로 주의하시기 바랍니다.</p>
</noscript>
<?php } ?>

<?php echo $write_pages;  ?>

<fieldset id="bo_sch">
    <legend>게시물 검색</legend>

    <form name="fsearch" method="get">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sop" value="and">
    <label for="sfl" class="sound_only">검색대상</label>
    <select name="sfl" id="sfl">
        <option value="wr_subject"<?php echo get_selected($sfl, 'wr_subject', true); ?>>제목</option>
        <option value="wr_content"<?php echo get_selected($sfl, 'wr_content'); ?>>내용</option>
        <option value="wr_subject||wr_content"<?php echo get_selected($sfl, 'wr_subject||wr_content'); ?>>제목+내용</option>
        <option value="mb_id,1"<?php echo get_selected($sfl, 'mb_id,1'); ?>>회원아이디</option>
        <option value="mb_id,0"<?php echo get_selected($sfl, 'mb_id,0'); ?>>회원아이디(코)</option>
        <option value="wr_name,1"<?php echo get_selected($sfl, 'wr_name,1'); ?>>글쓴이</option>
        <option value="wr_name,0"<?php echo get_selected($sfl, 'wr_name,0'); ?>>글쓴이(코)</option>
    </select>
    <label for="stx" class="sound_only">검색어<strong class="sound_only"> 필수</strong></label>
    <input type="text" name="stx" value="<?php echo stripslashes($stx) ?>" required id="stx" class="frm_input required" size="15" maxlength="20">
    <input type="submit" value="검색" class="btn_submit">
    </form>
</fieldset>
<?php if ($is_checkbox) { ?>
<script>
function all_checked(sw) {
    var f = document.fboardlist;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_wr_id[]")
            f.elements[i].checked = sw;
    }
}

function fboardlist_submit(f) {
    var chk_count = 0;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_wr_id[]" && f.elements[i].checked)
            chk_count++;
    }

    if (!chk_count) {
        alert(document.pressed + "할 게시물을 하나 이상 선택하세요.");
        return false;
    }

    if(document.pressed == "선택복사") {
        select_copy("copy");
        return;
    }

    if(document.pressed == "선택이동") {
        select_copy("move");
        return;
    }

    if(document.pressed == "선택삭제") {
        if (!confirm("선택한 게시물을 정말 삭제하시겠습니까?\n\n한번 삭제한 자료는 복구할 수 없습니다\n\n답변글이 있는 게시글을 선택하신 경우\n답변글도 선택하셔야 게시글이 삭제됩니다."))
            return false;

        f.removeAttribute("target");
        f.action = "./board_list_update.php";
    }

    return true;
}

// 선택한 게시물 복사 및 이동
function select_copy(sw) {
    var f = document.fboardlist;

    if (sw == "copy")
        str = "복사";
    else
        str = "이동";

    var sub_win = window.open("", "move", "left=50, top=50, width=500, height=550, scrollbars=1");

    f.sw.value = sw;
    f.target = "move";
    f.action = "./move.php";
    f.submit();
}
</script>
<?php } ?>