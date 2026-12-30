<?php


use BearTemplate\BearTemplate;

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];
$permission_menu = "business_manage";
include("$DOCUMENT_ROOT/admin/include/permission.php");

include("$DOCUMENT_ROOT/admin/include/session.php");
include("$DOCUMENT_ROOT/admin/include/auth.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");

$business_type_define = $define_val->DEFINE_blank;
if (isset($define_val->DEFINE_business_type)) {
    $business_type_define = $define_val->DEFINE_business_type;
}

$main = 4;
$sub = 5;
$mtitle = "커뮤니티";
$stitle = "비즈니스 관리";
$ytitle = "";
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
    $s_advertising_level = '';
    $s_business_type = '';
    $s_state_code = '';
    $s_city_name='';
    $s_kind       = '';
    $s_keyword    = '';
    $s_cnt        = 10;

    // 브라우저에 남아있는 기존 쿠키도 초기화 및 현재 페이지 기록
    $cookies = ['a_page', 'a_s_is_active', 'a_s_is_modify_yn', 'a_s_advertising_level','a_s_business_type', 'a_s_state_code','a_s_city_name', 'a_s_kind', 'a_s_keyword', 'a_s_cnt'];
    foreach ($cookies as $name) {
        setcookie($name, '', time() - 3600, '/admin/community');
    }
    setcookie('a_last_page', $_SERVER['PHP_SELF'], time() + 86400, '/admin/community');
} else {
    $g_page = $_COOKIE['a_page'] ?? 1;
    $s_is_active = $_COOKIE['a_s_is_active'] ?? '';
    $s_is_modify_yn = $_COOKIE['a_s_is_modify_yn'] ?? '';
    $s_advertising_level = $_COOKIE['a_s_advertising_level'] ?? '';
    $s_business_type = $_COOKIE['a_s_business_type'] ?? '';
    $s_state_code = $_COOKIE['a_s_state_code'] ?? '';
    $s_city_name = $_COOKIE['a_s_city_name'] ?? '';
    $s_kind = $_COOKIE['a_s_kind'] ?? '';
    $s_keyword = $_COOKIE['a_s_keyword'] ?? '';
    $s_cnt = $_COOKIE['a_s_cnt'] ?? 10;
}

$tpl = new BearTemplate("./tpl");
$tpl->setFile("main", "business_list.tpl");

$tpl->setVar("S_SELECT_S_IS_ACTIVE",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,$s_is_active,"Active 여부"));
$tpl->setVar("S_SELECT_S_IS_MODIFY_YN",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,$s_is_modify_yn,"수정가능 여부"));
$tpl->setVar("S_SELECT_ADVERTISING_LEVEL", ARRAY_ARRAY_RETURN($define_val->DEFINE_recruit_advertising_level, -1, $s_advertising_level,"광고종류"));
$tpl->setVar("S_SELECT_BUSINESS_TYPE", ARRAY_ARRAY_RETURN($business_type_define, -1, $s_business_type,"비지니스 타입"));
//$tpl->setVar("S_SELECT_STATE_CODE", DB_ARRAY_ARRAY_RETURN(-1, "", $db, "common_code", "code_sub_name", "code_sub", "code = 'state' order by sort asc","주선택"));
//$tpl->setVar("S_SELECT_CITY_NAME", ARRAY_ARRAY_RETURN($define_val->DEFINE_blank, -1, "","도시선택"));
$tpl->setVar("S_SELECT_STATE_CODE", DB_ARRAY_ARRAY_RETURN(-1, $s_state_code, $db, "common_code", "code_sub_name", "code_sub", "code = 'state' order by sort asc","주선택"));
if($s_state_code != "") $tpl->setVar("S_SELECT_CITY_NAME",DB_ARRAY_ARRAY_RETURN(-1,$s_city_name,$db,"common_code","code_sub_name","code_sub_name","code = '{$s_state_code}' order by code_sub_name asc","도시전체"));
else $tpl->setVar("S_SELECT_CITY_NAME", ARRAY_ARRAY_RETURN($define_val->DEFINE_blank, -1, "","도시선택"));
//$tpl->setVar("S_SELECT_BUSINESS_KIND", ARRAY_ARRAY_RETURN($define_val->DEFINE_business_s_kind, 0, $s_kind));
$tpl->setVar("S_SELECT_BUSINESS_KIND", ARRAY_ARRAY_RETURN($define_val->DEFINE_business_s_kind2, 0, $s_kind));
$tpl->setVar("S_KEYWORD",$s_keyword);
$tpl->setVar("S_SELECT_CNT",ARRAY_ARRAY_RETURN($define_val->DEFINE_list_count,0,$s_cnt));

$tpl->setVar("G_PAGE", $g_page);

include("$DOCUMENT_ROOT/admin/include/common.php");

$tpl->tprint("main");
