<?php
if (!defined('_GNUBOARD_')) exit;
$menu['menu100'][] = array('100930', '의료진 근무 일정관리', G5_ADMIN_URL.'/config_schedule.php', 'mokpomc_schedule', 1);
$menu['menu100'][] = array('100940', '휴일 관리', G5_ADMIN_URL.'/holiday_calendar.php', 'mokpomc_holiday', 1);

// SMS menu was disabled in the source site. Keep its data and latest implementation, but do not activate sending.
unset($menu['menu900']);
