<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
use BearTemplate\BearTemplate;

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];
$permission_menu = "youtube_madangn_manage";
include("$DOCUMENT_ROOT/admin/include/permission.php");

include("$DOCUMENT_ROOT/admin/include/session.php");
include("$DOCUMENT_ROOT/admin/include/auth.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");

$main=3;
$sub=1;
$mtitle="유튜브";
$stitle="MadangN 동영상 관리";
$ytitle = "";
$page = "";

// 1. 마지막으로 머물렀던 페이지 확인 (현재 페이지와 다르면 다른 메뉴에서 처음 들어온 것)
$is_first_visit = (($_COOKIE['a_last_page'] ?? '') !== $_SERVER['PHP_SELF']);
if ($is_first_visit) {
    // 다른 화면에서 처음 진입했을 때 기본값으로 초기화
    $g_page       = 1;
    $s_is_active  = '';
    $s_channel_id = '';
    $s_category_1 = '';
    $s_category_2 = '';
    $s_kind       = '';
    $s_keyword    = '';
    $s_cnt        = 10;

    // 브라우저에 남아있는 기존 쿠키도 초기화 및 현재 페이지 기록
    $cookies = ['a_page', 'a_s_is_active', 'a_s_channel_id', 'a_s_category_1', 'a_s_category_2', 'a_s_kind', 'a_s_keyword', 'a_s_cnt'];
    foreach ($cookies as $name) {
        setcookie($name, '', time() - 3600, '/admin/youtube');
    }
    setcookie('a_last_page', $_SERVER['PHP_SELF'], time() + 86400, '/admin/youtube');
} else {
    // 같은 화면 내 새로고침 또는 수정 페이지에서 복귀한 경우 기존 쿠키 유지
    $g_page = $_COOKIE['a_page'] ?? 1;
    $s_is_active = $_COOKIE['a_s_is_active'] ?? '';
    $s_channel_id = $_COOKIE['a_s_channel_id'] ?? '';
    $s_category_1 = $_COOKIE['a_s_category_1'] ?? '';
    $s_category_2 = $_COOKIE['a_s_category_2'] ?? '';
    $s_kind = $_COOKIE['a_s_kind'] ?? '';
    $s_keyword = $_COOKIE['a_s_keyword'] ?? '';
    $s_cnt = $_COOKIE['a_s_cnt'] ?? 10;
//    saveLog("page1 : ",$g_page);
}
//echo $g_page;
/*
$sql = "SELECT A.*, B.default_image, B.channel_id, B.history_title FROM youtube_featured_videos A
        left join youtube_channel_featured_videos B
        on A.youtube_channel_featured_videos_id =  B.youtube_channel_featured_videos_id
        limit 0,10";

$db->query($sql);

$i = 0;

while ($row = $db->fetch()) {

    $link = "madangn_youtube_update.php?youtube_featured_videos_id=".$row->youtube_featured_videos_id;
    $is_active_img = "no-active";
    if($row->is_active == "1") $is_active_img = "completed";
    $loop[$i] = array(
        'T_LINK' => $link, 'T_IMG' => $row->default_image,  'T_CHANNEL_NAME' => ARRAY_RETURN($define_val->DEFINE_youtube_channel,$row->channel_id) ,  'T_CATEGORY1_NAME' => ARRAY_RETURN($define_val->DEFINE_youtube_category1,$row->category_1),
        'T_CATEGORY2_NAME' => ARRAY_RETURN($define_val->DEFINE_youtube_category2[$row->category_1],$row->category_2),'T_HISTORY_TITLE' => $row->history_title, 'T_HOME_PICK' => $row->home_pick,'T_EDITORS_PICK'=>$row->editors_pick,'T_INSURE_PICK'=>$row->insurance_finance_pick,'T_ROGG_PICK'=>$row->rogg_pick,
        'T_ACTIVE_IMG' => $is_active_img, 'T_IS_ACTIVE' => ARRAY_RETURN($define_val->DEFINE_is_active,$row->is_active)
    );

    $i++;
}
*/

$tpl = new BearTemplate("./tpl");
$tpl->setFile("main", "madangn_youtube_list.tpl");

$tpl->setVar("S_SELECT_S_IS_ACTIVE",ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active,-1,$s_is_active,"Active 여부"));
$tpl->setVar("S_SELECT_CHANNEL_ID",ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_channel,-1,$s_channel_id,"채널"));
$tpl->setVar("S_SELECT_CATEGORY_1",ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_category1,-1,$s_category_1,"대분류"));
// $tpl->setVar("S_SELECT_CATEGORY_2",ARRAY_ARRAY_RETURN($define_val->DEFINE_blank,-1,$s_category_2,'중분류'));
//$tpl->setVar("S_SELECT_CATEGORY_2",ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_category2[$s_category_1],0,$s_category_2));
//$tpl->setVar("S_SELECT_CATEGORY_2", ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_category2[$s_category_1] ?? [], 0, $s_category_2));
if($s_category_1 != "") $tpl->setVar("S_SELECT_CATEGORY_2", ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_category2[$s_category_1] ?? [], 0, $s_category_2));
else $tpl->setVar("S_SELECT_CATEGORY_2",ARRAY_ARRAY_RETURN($define_val->DEFINE_blank,-1,$s_category_2,'중분류'));

//saveLog("s_category_1 : ",$s_category_1);

$tpl->setVar("S_SELECT_YOUTUBE_KIND",ARRAY_ARRAY_RETURN($define_val->DEFINE_youtube_kind,0,$s_kind));
$tpl->setVar("S_KEYWORD",$s_keyword);
$tpl->setVar("S_SELECT_CNT",ARRAY_ARRAY_RETURN($define_val->DEFINE_list_count,0,$s_cnt));
//saveLog("page : ",$g_page);
$tpl->setVar("G_PAGE", $g_page);

include("$DOCUMENT_ROOT/admin/include/common.php");

$tpl->tprint("main");
