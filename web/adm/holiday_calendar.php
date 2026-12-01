<?php
$sub_menu = '100940'; // 900번대(확장기능)의 100번째 하위 메뉴라는 뜻
include_once('./_common.php'); 

// 관리자 권한 검사 (이 줄이 있어야 안전합니다)
auth_check_menu($auth, $sub_menu, 'r'); 



$g5['title'] = '휴일 관리';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_menu($auth, $sub_menu, 'w');
    check_admin_token();
    $action = $_POST['action'] ?? '';
    if (!in_array($action, array('fetch_api', 'manage_manual'), true)) alert('잘못된 요청입니다.');
    if ($action === 'fetch_api' && (!is_string($_POST['target_year'] ?? null) || !preg_match('/^(19|20|21)[0-9]{2}$/', $_POST['target_year']))) alert('연도를 확인하세요.');
    if ($action === 'manage_manual') {
        $d = $_POST['m_date'] ?? '';
        if (!is_string($d) || !preg_match('/^[0-9]{8}$/', $d) || !checkdate((int)substr($d,4,2),(int)substr($d,6,2),(int)substr($d,0,4))) alert('날짜를 확인하세요.');
        if (!is_string($_POST['m_name'] ?? '') || mb_strlen($_POST['m_name'] ?? '') > 50) alert('휴일 이름은 50자 이내로 입력하세요.');
        if (!in_array($_POST['m_mode'] ?? '', array('save','delete'), true)) alert('잘못된 요청입니다.');
        if ($_POST['m_mode'] === 'delete') auth_check_menu($auth, $sub_menu, 'd');
    }
}
// ... (이하 기존 달력 코드 동일) ...

// ===================================================================================
// 1. 공휴일 전용 DB 테이블 자동 생성 (최초 1회만 작동)
// ===================================================================================
// ===================================================================================
// 2. 공공API 연동 및 1년 치 데이터 DB 저장 로직 (버튼 클릭 시 실행)
// ===================================================================================
if (isset($_POST['action']) && $_POST['action'] == 'fetch_api') {
    $target_year = preg_replace('/[^0-9]/', '', $_POST['target_year']);
    
    // 송희 님의 실제 Encoding 인증키
    $serviceKey = require '/home/mokpomc/private/holiday-api.php';
    
    $insert_count = 0;
    
    // 1월부터 12월까지 12번 API 호출
    for ($m = 1; $m <= 12; $m++) {
        $solMonth = str_pad($m, 2, "0", STR_PAD_LEFT);
        $url = "https://apis.data.go.kr/B090041/openapi/service/SpcdeInfoService/getRestDeInfo?serviceKey={$serviceKey}&solYear={$target_year}&solMonth={$solMonth}&_type=json&numOfRows=50";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);
        if ($response === false || curl_getinfo($ch, CURLINFO_HTTP_CODE) !== 200) alert('공휴일 API 연결 실패: 일부 월만 저장되었을 수 있습니다. 다시 시도해 주세요.');
        unset($ch);
        
        $data = json_decode($response, true);
        if (!isset($data['response']['header']['resultCode']) || (string)$data['response']['header']['resultCode'] !== '00') alert('공휴일 API 응답을 확인할 수 없습니다. 인증키 또는 서비스 상태를 확인하세요.');
        
        if (isset($data['response']['body']['items']['item'])) {
            $items = $data['response']['body']['items']['item'];
            if (isset($items['locdate'])) { $items = array($items); }
            
            foreach ($items as $item) {
                if ($item['isHoliday'] == 'Y') {
                    $locdate = sql_real_escape_string($item['locdate']);
                    $dateName = sql_real_escape_string($item['dateName']);
                    
                    $sql = " INSERT INTO g5_holiday (locdate, dateName) 
                             VALUES ('{$locdate}', '{$dateName}') 
                             ON DUPLICATE KEY UPDATE dateName = '{$dateName}' ";
                    sql_query($sql);
                    $insert_count++;
                }
            }
        }
    }
    alert("{$target_year}년도 공휴일 총 {$insert_count}건이 DB에 성공적으로 저장되었습니다!", $_SERVER['PHP_SELF']."?year={$target_year}");
}

// ===================================================================================
// [추가] 임시 휴일 수동 관리 (등록 / 수정 / 삭제)
// ===================================================================================
if (isset($_POST['action']) && $_POST['action'] == 'manage_manual') {
    $m_date = preg_replace('/[^0-9]/', '', $_POST['m_date']);
    $m_name = sql_real_escape_string(stripslashes(trim($_POST['m_name'])));
    $m_mode = $_POST['m_mode']; // 'save' 또는 'delete'

    if ($m_date && strlen($m_date) == 8) {
        if ($m_mode == 'delete') {
            // 삭제 처리
            sql_query(" DELETE FROM g5_holiday WHERE locdate = '{$m_date}' ");
        } else if ($m_mode == 'save' && $m_name) {
            // 등록 및 수정 처리 (기존에 있으면 이름 덮어쓰기)
            $sql = " INSERT INTO g5_holiday (locdate, dateName) 
                     VALUES ('{$m_date}', '{$m_name}') 
                     ON DUPLICATE KEY UPDATE dateName = '{$m_name}' ";
            sql_query($sql);
        }
        // 처리 후 페이지 새로고침 (경고창 방지)
        $target_year = substr($m_date, 0, 4);
        $target_month = substr($m_date, 4, 2);
        goto_url($_SERVER['PHP_SELF']."?year={$target_year}&month={$target_month}");
    }
}

// ===================================================================================
// 3. 달력 화면 구성을 위한 기본 변수 세팅
// ===================================================================================
$year  = isset($_GET['year']) ? preg_replace('/[^0-9]/', '', $_GET['year']) : date('Y');
$month = isset($_GET['month']) ? preg_replace('/[^0-9]/', '', $_GET['month']) : date('m');

if (!preg_match('/^(19|20|21)[0-9]{2}$/', $year) || !ctype_digit((string)$month) || (int)$month<1 || (int)$month>12) alert('날짜를 확인하세요.');
$month = sprintf('%02d', (int)$month);
$prev_month_ts = strtotime("{$year}-{$month}-01 -1 month");
$next_month_ts = strtotime("{$year}-{$month}-01 +1 month");
$prev_year  = date('Y', $prev_month_ts);
$prev_month = date('m', $prev_month_ts);
$next_year  = date('Y', $next_month_ts);
$next_month = date('m', $next_month_ts);

// DB에서 이번 달 공휴일 가져오기
$like_date = $year . $month . '%';
$sql = " SELECT locdate, dateName FROM g5_holiday WHERE locdate LIKE '{$like_date}' ";
$result = sql_query($sql);
$holidays = array();
while ($row = sql_fetch_array($result)) {
    $holidays[$row['locdate']] = $row['dateName'];
}

$first_day = strtotime("{$year}-{$month}-01");
$total_days = date('t', $first_day);
$start_week = date('w', $first_day);
$custom_token = get_admin_token();
include_once(G5_ADMIN_PATH.'/admin.head.php');
?>

<style>
    /* 전체 레이아웃 (좌측: 달력, 우측: 메모장) */
    .layout-flex { display: flex; gap: 20px; max-width: 1200px; margin: 0 auto; align-items: flex-start; }
    
    /* 좌측 달력 영역 */
    .holiday-wrap { flex: 2; background:#fff; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    .top-action { text-align: right; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
    .cal-header { text-align: center; margin-bottom: 20px; }
    .cal-header a { font-size: 24px; text-decoration: none; color: #333; padding: 0 15px; }
    .cal-header strong { font-size: 30px; vertical-align: middle; }
    .cal-table { width: 100%; border-collapse: collapse; }
    .cal-table th, .cal-table td { border: 1px solid #ddd; width: 14%; height: 90px; vertical-align: top; padding: 10px; }
    .cal-table th { height: auto; text-align: center; background: #f8f8f8; padding: 10px; font-weight: bold; }
    .cal-table td .day-num { font-size: 16px; font-weight: bold; display: block; margin-bottom: 5px; }
    .sun { color: #e74c3c; } 
    .sat { color: #3498db; } 
    .h-name { display: inline-block; background: #e74c3c; color: #fff; padding: 3px 6px; border-radius: 4px; font-size: 12px; margin-top: 5px; word-break: keep-all; }

    /* 우측 메모 영역 */
    .memo-wrap { flex: 1; background:#f4f6f8; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); border-top: 5px solid #2c3e50; }
    .memo-wrap h3 { margin-top:0; font-size:18px; color:#2c3e50; border-bottom:2px solid #ddd; padding-bottom:10px; margin-bottom:15px; }
    .memo-wrap h4 { font-size:15px; color:#333; margin-top:20px; margin-bottom:8px; }
    .memo-wrap p, .memo-wrap li { font-size:14px; color:#555; line-height:1.6; }
    .code-box { background:#272822; color:#a6e22e; padding:12px; border-radius:5px; font-family:Consolas, monospace; font-size:13px; overflow-x:auto; margin-bottom:15px; line-height:1.4; }
    .code-comment { color:#75715e; }
    .code-keyword { color:#f92672; }
	/* [추가] 달력 날짜에 마우스 올렸을 때 효과 */
    .cal-table td:hover { background-color: #f1f2f6; cursor: pointer; }
</style>

<div class="layout-flex">
    
    <div class="holiday-wrap">
        <div class="top-action">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <input type="hidden" name="token" value="<?php echo $custom_token; ?>">
<input type="hidden" name="action" value="fetch_api">
                <select name="target_year" style="padding:5px; font-size:16px;">
                    <?php for($y = date('Y') - 1; $y <= date('Y') + 2; $y++): ?>
                        <option value="<?php echo $y; ?>" <?php echo ($y == $year) ? 'selected' : ''; ?>><?php echo $y; ?>년</option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn_submit" style="padding:6px 15px; background:#2c3e50; color:#fff; border:none; cursor:pointer;" onclick="return confirm('공공API에서 1년 치 공휴일을 다운로드하여 DB에 저장하시겠습니까?\n(약 2~3초 소요됩니다.)');">
                    ☁️ 선택 연도 공휴일 DB에 가져오기
                </button>
            </form>
        </div>

        <div class="cal-header">
            <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>">◀</a>
            <strong><?php echo $year; ?>년 <?php echo $month; ?>월</strong>
            <a href="?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>">▶</a>
        </div>

        <table class="cal-table">
            <thead>
                <tr>
                    <th class="sun">일</th><th>월</th><th>화</th><th>수</th><th>목</th><th>금</th><th class="sat">토</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                <?php
                for ($i = 0; $i < $start_week; $i++) echo "<td></td>";

                $day_count = 1;
                for ($i = $start_week; $i < 42; $i++) { 
                    if ($i % 7 == 0 && $i != 0) echo "</tr><tr>";

                    if ($day_count <= $total_days) {
                        $current_date = $year . $month . str_pad($day_count, 2, "0", STR_PAD_LEFT);
                        
                        $day_class = "";
                        if ($i % 7 == 0) $day_class = "sun"; 
                        if ($i % 7 == 6) $day_class = "sat"; 
                        
                        $is_holiday = isset($holidays[$current_date]);
                        if ($is_holiday) $day_class = "sun"; 

                        // [수정] 클릭 이벤트 추가
                        $h_name_json = htmlspecialchars(json_encode($is_holiday ? $holidays[$current_date] : '', JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                        
                        echo "<td onclick=\"manage_holiday('{$current_date}', {$h_name_json})\" title='클릭하여 휴일 등록/수정/삭제'>";
                        echo "<span class='day-num {$day_class}'>{$day_count}</span>";
                        if ($is_holiday) {
                            echo "<span class='h-name'>" . htmlspecialchars($holidays[$current_date], ENT_QUOTES, 'UTF-8') . "</span>";
                        }
                        echo "</td>";
                        $day_count++;
                    } else {
                        echo "<td></td>"; 
                    }
                }
                ?>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="memo-wrap">
        <h3>💡 DB 활용 및 연동 가이드</h3>
        <p>이 화면에서 내려받은 공휴일 데이터는 아래의 DB 테이블에 영구 저장됩니다.</p>
        
        <h4>1. 테이블 정보</h4>
        <ul>
            <li><strong>테이블명:</strong> <code>g5_holiday</code></li>
            <li><strong>locdate:</strong> 날짜 (형식: YYYYMMDD, Primary Key)</li>
            <li><strong>dateName:</strong> 공휴일 명칭 (예: 삼일절, 추석)</li>
        </ul>

        <h4>2. 진료일정 화면 연동 방법</h4>
        <p><code>list.skin.php</code> (또는 스케줄 표출 스킨) 파일 상단에 아래 코드를 추가하여, 오늘이나 특정 날짜가 휴일인지 검사하세요.</p>
        
        <div class="code-box">
<span class="code-comment">// 1. 확인할 날짜 지정 (예: 20260302)</span>
$chk_date = date('Ymd'); 

<span class="code-comment">// 2. DB에서 휴일인지 조회</span>
$sql = <span class="code-keyword">"SELECT dateName FROM g5_holiday WHERE locdate = '{$chk_date}'"</span>;
$holiday = sql_fetch($sql);

<span class="code-comment">// 3. 휴일일 경우 처리</span>
<span class="code-keyword">if</span> ($holiday) {
    <span class="code-keyword">echo</span> <span class="code-keyword">"오늘은 "</span> . $holiday['dateName'] . <span class="code-keyword">" (휴진) 입니다."</span>;
    <span class="code-comment">// 여기에 DB 스케줄(wr_3 등)을 'X/X'로 
    // 임시 변경하는 로직을 넣으면 됩니다.</span>
}
        </div>

        <p style="margin-top:20px; font-size:13px; color:#e74c3c;">
            ※ <strong>주의:</strong> CSV 업로드 방식과 함께 사용할 경우, CSV 데이터가 먼저 적용될지, 공휴일 휴진이 먼저 적용될지 소스코드 내 순서를 잘 맞춰주세요!
        </p>
    </div>

</div>

<form name="fmanual" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <input type="hidden" name="token" value="<?php echo $custom_token; ?>">
<input type="hidden" name="action" value="manage_manual">
    <input type="hidden" name="m_date" value="">
    <input type="hidden" name="m_name" value="">
    <input type="hidden" name="m_mode" value="">
</form>

<script>
function manage_holiday(date_str, current_name) {
    var f = document.fmanual;
    f.m_date.value = date_str;

    if (current_name === '') {
        // 1. 신규 등록
        var new_name = prompt(date_str + " 날짜의 임시 휴일 명칭을 입력하세요.\n(예: 원장님 세미나, 대체휴무)", "");
        if (new_name) {
            f.m_name.value = new_name;
            f.m_mode.value = 'save';
            f.submit();
        }
    } else {
        // 2. 수정 및 삭제
        var edit_name = prompt("휴일 명칭을 수정하시려면 새 이름을 입력하시고,\n삭제하시려면 내용을 모두 지우고 확인을 눌러주세요.", current_name);

        if (edit_name === null) {
            return; // 취소 버튼 클릭 시 무시
        } else if (edit_name.trim() === "") {
            // 내용을 지웠으므로 삭제 진행
            if (confirm("정말 이 휴일(" + current_name + ")을 삭제하시겠습니까?")) {
                f.m_mode.value = 'delete';
                f.submit();
            }
        } else if (edit_name !== current_name) {
            // 내용이 변경되었으므로 수정 진행
            f.m_name.value = edit_name;
            f.m_mode.value = 'save';
            f.submit();
        }
    }
}
</script>

<?php
include_once(G5_ADMIN_PATH.'/admin.tail.php');
?>