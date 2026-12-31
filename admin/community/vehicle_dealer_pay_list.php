<?php

use BearTemplate\BearTemplate;

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];
$permission_menu = "autodealer_ad_payment";
include("$DOCUMENT_ROOT/admin/include/permission.php");

include("$DOCUMENT_ROOT/admin/include/session.php");
include("$DOCUMENT_ROOT/admin/include/auth.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");

$main="4";
$sub="7";
$mtitle="커뮤니티";
$stitle="자동차 딜러 광고 신청 & 결제 조회";
$ytitle="결제조회";
$page = "";

// 1. 마지막으로 머물렀던 페이지 확인 (현재 페이지와 다르면 다른 메뉴에서 처음 들어온 것)
$is_first_visit = (($_COOKIE['a_last_page'] ?? '') !== $_SERVER['PHP_SELF']);
//saveLog("a_last_page : ",($_COOKIE['a_last_page'] ?? ''));
//saveLog("PHP_SELF : ",$_SERVER['PHP_SELF']);
if ($is_first_visit) {
    // 다른 화면에서 처음 진입했을 때 기본값으로 초기화
    $g_page       = 1;
    $s_is_active  = '';
    $s_is_modify_yn = '';
    $s_is_approved = '';
    $s_state_code = '';
    $s_city_name='';
    $s_has_active_advertisement = '';
    $s_kind       = '';
    $s_keyword    = '';
    $s_cnt        = 10;

    // 브라우저에 남아있는 기존 쿠키도 초기화 및 현재 페이지 기록
    $cookies = ['a_page', 'a_s_is_active', 'a_s_is_modify_yn', 'a_s_is_approved', 'a_s_state_code','a_s_city_name', 'a_s_has_active_advertisement','a_s_kind', 'a_s_keyword', 'a_s_cnt'];
    foreach ($cookies as $name) {
        setcookie($name, '', time() - 3600, '/admin/community');
    }
    setcookie('a_last_page', $_SERVER['PHP_SELF'], time() + 86400, '/admin/community');
} else {
    $g_page = $_COOKIE['a_page'] ?? 1;
    $s_is_active = $_COOKIE['a_s_is_active'] ?? '';
    $s_is_modify_yn = $_COOKIE['a_s_is_modify_yn'] ?? '';
    $s_is_approved = $_COOKIE['a_s_is_approved'] ?? '';
    $s_state_code = $_COOKIE['a_s_state_code'] ?? '';
    $s_city_name = $_COOKIE['a_s_city_name'] ?? '';
    $s_has_active_advertisement = $_COOKIE['a_s_has_active_advertisement'] ?? '';
    $s_kind = $_COOKIE['a_s_kind'] ?? '';
    $s_keyword = $_COOKIE['a_s_keyword'] ?? '';
    $s_cnt = $_COOKIE['a_s_cnt'] ?? 10;
}

$tpl = new BearTemplate("./tpl");
$tpl->setFile("main", "vehicle_dealer_pay_list.tpl");

//$tpl->setVar("S_SELECT_S_IS_ACTIVE",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,"","Active 여부"));
//$tpl->setVar("S_SELECT_S_IS_MODIFY_YN",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,"","수정가능 여부"));
//$tpl->setVar("S_SELECT_STATE_CODE", DB_ARRAY_ARRAY_RETURN(-1, "", $db, "common_code", "code_sub_name", "code_sub", "code = 'state' order by sort asc","주선택"));
//$tpl->setVar("S_SELECT_CITY_NAME", ARRAY_ARRAY_RETURN($define_val->DEFINE_blank, -1, "","도시선택"));
////$tpl->setVar("S_SELECT_IS_PAID", ARRAY_ARRAY_RETURN($define_val->DEFINE_is_paid, 0, ""));
//$tpl->setVar("S_SELECT_PAY_KIND", ARRAY_ARRAY_RETURN($define_val->DEFINE_dealer_pay_kind, 0, ""));
//$tpl->setVar("S_SELECT_HAS_ACTIVE_ADVERTISEMENT", ARRAY_ARRAY_RETURN($define_val->DEFINE_user_is_letter_receive, -1, "","광고활성상태"));
//$tpl->setVar("S_SELECT_CNT", ARRAY_ARRAY_RETURN($define_val->DEFINE_list_count, 0, ""));
//$tpl->setVar("S_SELECT_IS_APPROVED", ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active, -1, "", "승인 여부"));
$tpl->setVar("S_SELECT_S_IS_ACTIVE",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,$s_is_active,"Active 여부"));
$tpl->setVar("S_SELECT_S_IS_MODIFY_YN",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,$s_is_modify_yn,"수정가능 여부"));
$tpl->setVar("S_SELECT_IS_APPROVED", ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active, -1, $s_is_approved, "승인 여부"));
$tpl->setVar("S_SELECT_STATE_CODE", DB_ARRAY_ARRAY_RETURN(-1, $s_state_code, $db, "common_code", "code_sub_name", "code_sub", "code = 'state' order by sort asc","주선택"));
if($s_state_code != "") $tpl->setVar("S_SELECT_CITY_NAME",DB_ARRAY_ARRAY_RETURN(-1,$s_city_name,$db,"common_code","code_sub_name","code_sub_name","code = '{$s_state_code}' order by code_sub_name asc","도시전체"));
else $tpl->setVar("S_SELECT_CITY_NAME", ARRAY_ARRAY_RETURN($define_val->DEFINE_blank, -1, "","도시선택"));
$tpl->setVar("S_SELECT_HAS_ACTIVE_ADVERTISEMENT", ARRAY_ARRAY_RETURN($define_val->DEFINE_user_is_letter_receive, -1, $s_has_active_advertisement,"광고활성상태"));
$tpl->setVar("S_SELECT_PAY_KIND", ARRAY_ARRAY_RETURN($define_val->DEFINE_pay_kind2, 0, $s_kind));
$tpl->setVar("S_KEYWORD",$s_keyword);
$tpl->setVar("S_SELECT_CNT", ARRAY_ARRAY_RETURN($define_val->DEFINE_list_count, 0, $s_cnt));

$tpl->setVar("G_PAGE", $g_page);

include("$DOCUMENT_ROOT/admin/include/common.php");

$tpl->tprint("main");
