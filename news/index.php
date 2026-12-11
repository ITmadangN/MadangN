<?php

use BearTemplate\BearTemplate;
use user_service\service_news_list;

//error_reporting(E_ALL);
//ini_set('display_errors', '1');

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];

include("$DOCUMENT_ROOT/include/session.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");
include("$DOCUMENT_ROOT/news/service/service_news_list.php");


$fn_params = array(
    "page" => 1,
    "section" => 'society',
    "s_kind" => '',
    "s_keyword" => '',        
    "page_set" => 30,
    "block_set" => 10,
    "random" => 'Y',
    "report_date" => '',
    "image" => 'Y'
    
);

$society_list = new service_news_list($db, $define_val, $fn_params);

//$fn_params['section'] = 'pe';
//$pe_list = new service_news_list($db, $define_val, $fn_params);

$fn_params['section'] = 'politics';
$politics_list = new service_news_list($db, $define_val, $fn_params);

$fn_params['section'] = 'economy';
$economy_list = new service_news_list($db, $define_val, $fn_params);

$fn_params['section'] = 'entertainment';
$fn_params['page_set'] = 13;
$entertainment_list = new service_news_list($db, $define_val, $fn_params);

$fn_params['section'] = 'sports';
$fn_params['page_set'] = 9;
$sports_list = new service_news_list($db, $define_val, $fn_params);

$fn_params['section'] = 'international';
$fn_params['page_set'] = 20;
$international_list = new service_news_list($db, $define_val, $fn_params);

$page="index";
$main="1";
$sub="1";

$tpl = new BearTemplate("./tpl");
$tpl->setFile("main", "index.tpl");

$tpl->setVar("T_DATE","05/14/2026");

// 상단
$tpl->setVar("TOP_1_IMG",$economy_list->loop[1]['T_IMG']);
$tpl->setVar("TOP_1_TITLE",$economy_list->loop[1]['T_TITLE']);
$tpl->setVar("TOP_1_CONTENT",TRUNCATE_TITLE($economy_list->loop[1]['T_CONTENT'],250));
$tpl->setVar("TOP_1_LINK",$economy_list->loop[1]['T_LINK']);

$tpl->setVar("TOP_2_IMG",$economy_list->loop[2]['T_IMG']);
$tpl->setVar("TOP_2_TITLE",$economy_list->loop[2]['T_TITLE']);
$tpl->setVar("TOP_2_LINK",$economy_list->loop[2]['T_LINK']);

$tpl->setVar("TOP_3_IMG",$politics_list->loop[1]['T_IMG']);
$tpl->setVar("TOP_3_TITLE",$politics_list->loop[1]['T_TITLE']);
$tpl->setVar("TOP_3_LINK",$politics_list->loop[1]['T_LINK']);

$tpl->setVar("TOP_4_IMG",$sports_list->loop[1]['T_IMG']);
$tpl->setVar("TOP_4_TITLE",$sports_list->loop[1]['T_TITLE']);
$tpl->setVar("TOP_4_LINK",$sports_list->loop[1]['T_LINK']);

$tpl->setVar("TOP_5_IMG",$society_list->loop[1]['T_IMG']);
$tpl->setVar("TOP_5_TITLE",$society_list->loop[1]['T_TITLE']);
$tpl->setVar("TOP_5_LINK",$society_list->loop[1]['T_LINK']);

$tpl->setVar("TOP_6_IMG",$international_list->loop[7]['T_IMG']);
$tpl->setVar("TOP_6_TITLE",$international_list->loop[7]['T_TITLE']);
$tpl->setVar("TOP_6_LINK",$international_list->loop[7]['T_LINK']);


// 중앙
$tpl->setVar("MIDDLE_1_IMG",$economy_list->loop[4]['T_IMG']);
$tpl->setVar("MIDDLE_1_TITLE",$economy_list->loop[4]['T_TITLE']);
$tpl->setVar("MIDDLE_1_CONTENT",TRUNCATE_TITLE($economy_list->loop[4]['T_CONTENT'],250));
$tpl->setVar("MIDDLE_1_LINK",$economy_list->loop[4]['T_LINK']);
$tpl->setVar("MIDDLE_1_DATE",$economy_list->loop[4]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_2_IMG",$politics_list->loop[2]['T_IMG']);
$tpl->setVar("MIDDLE_2_TITLE",$politics_list->loop[2]['T_TITLE']);
$tpl->setVar("MIDDLE_2_LINK",$politics_list->loop[2]['T_LINK']);
$tpl->setVar("MIDDLE_2_DATE",$politics_list->loop[2]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_3_IMG",$entertainment_list->loop[5]['T_IMG']);
$tpl->setVar("MIDDLE_3_TITLE",$entertainment_list->loop[5]['T_TITLE']);
$tpl->setVar("MIDDLE_3_LINK",$entertainment_list->loop[5]['T_LINK']);
$tpl->setVar("MIDDLE_3_DATE",$entertainment_list->loop[5]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_4_IMG",$international_list->loop[8]['T_IMG']);
$tpl->setVar("MIDDLE_4_TITLE",$international_list->loop[8]['T_TITLE']);
$tpl->setVar("MIDDLE_4_LINK",$international_list->loop[8]['T_LINK']);
$tpl->setVar("MIDDLE_4_DATE",$international_list->loop[8]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_5_IMG",$society_list->loop[2]['T_IMG']);
$tpl->setVar("MIDDLE_5_TITLE",$society_list->loop[2]['T_TITLE']);
$tpl->setVar("MIDDLE_5_LINK",$society_list->loop[2]['T_LINK']);
$tpl->setVar("MIDDLE_5_DATE",$society_list->loop[2]['T_REPORT_DATE']);

// 중앙 - 정치 경제
$tpl->setVar("MIDDLE_2_1_IMG",$economy_list->loop[10]['T_IMG']);
$tpl->setVar("MIDDLE_2_1_REPORTER_NAME",$economy_list->loop[10]['T_REPORTER_NAME']);
$tpl->setVar("MIDDLE_2_1_TITLE",$economy_list->loop[10]['T_TITLE']);
$tpl->setVar("MIDDLE_2_1_LINK",$economy_list->loop[10]['T_LINK']);
$tpl->setVar("MIDDLE_2_1_LINK",$economy_list->loop[10]['T_LINK']);
$tpl->setVar("MIDDLE_2_1_DATE",$economy_list->loop[10]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_2_2_IMG",$economy_list->loop[11]['T_IMG']);
$tpl->setVar("MIDDLE_2_2_REPORTER_NAME",$economy_list->loop[11]['T_REPORTER_NAME']);
$tpl->setVar("MIDDLE_2_2_TITLE",$economy_list->loop[11]['T_TITLE']);
$tpl->setVar("MIDDLE_2_2_LINK",$economy_list->loop[11]['T_LINK']);
$tpl->setVar("MIDDLE_2_2_DATE",$economy_list->loop[11]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_2_3_TITLE",$economy_list->loop[12]['T_TITLE']);
$tpl->setVar("MIDDLE_2_3_LINK",$economy_list->loop[12]['T_LINK']);

$tpl->setVar("MIDDLE_2_4_TITLE",$economy_list->loop[13]['T_TITLE']);
$tpl->setVar("MIDDLE_2_4_LINK",$economy_list->loop[13]['T_LINK']);

$tpl->setVar("MIDDLE_2_5_TITLE",$economy_list->loop[14]['T_TITLE']);
$tpl->setVar("MIDDLE_2_5_LINK",$economy_list->loop[14]['T_LINK']);

$tpl->setVar("MIDDLE_2_6_TITLE",$economy_list->loop[15]['T_TITLE']);
$tpl->setVar("MIDDLE_2_6_LINK",$economy_list->loop[15]['T_LINK']);


// 세계뉴스
$tpl->setVar("MIDDLE_3_1_IMG",$international_list->loop[9]['T_IMG']);
$tpl->setVar("MIDDLE_3_1_REPORTER_NAME",$international_list->loop[1]['T_REPORTER_NAME']);
$tpl->setVar("MIDDLE_3_1_TITLE",$international_list->loop[9]['T_TITLE']);
$tpl->setVar("MIDDLE_3_1_LINK",$international_list->loop[9]['T_LINK']);
$tpl->setVar("MIDDLE_3_1_LINK",$international_list->loop[9]['T_LINK']);
$tpl->setVar("MIDDLE_3_1_DATE",$international_list->loop[9]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_3_2_IMG",$international_list->loop[10]['T_IMG']);
$tpl->setVar("MIDDLE_3_2_REPORTER_NAME",$international_list->loop[10]['T_REPORTER_NAME']);
$tpl->setVar("MIDDLE_3_2_TITLE",$international_list->loop[10]['T_TITLE']);
$tpl->setVar("MIDDLE_3_2_LINK",$international_list->loop[10]['T_LINK']);
$tpl->setVar("MIDDLE_3_2_DATE",$international_list->loop[10]['T_REPORT_DATE']);

$tpl->setVar("MIDDLE_3_3_TITLE",$international_list->loop[11]['T_TITLE']);
$tpl->setVar("MIDDLE_3_3_LINK",$international_list->loop[11]['T_LINK']);

$tpl->setVar("MIDDLE_3_4_TITLE",$international_list->loop[12]['T_TITLE']);
$tpl->setVar("MIDDLE_3_4_LINK",$international_list->loop[12]['T_LINK']);

$tpl->setVar("MIDDLE_3_5_TITLE",$international_list->loop[13]['T_TITLE']);
$tpl->setVar("MIDDLE_3_5_LINK",$international_list->loop[13]['T_LINK']);

$tpl->setVar("MIDDLE_3_6_TITLE",$international_list->loop[14]['T_TITLE']);
$tpl->setVar("MIDDLE_3_6_LINK",$international_list->loop[14]['T_LINK']);

// 연예

// 사용한것 배열 삭제
$temp_en = $entertainment_list->loop;
unset($temp_en[0]);
$sort_en = array_values($temp_en);

$tpl->setLoop("T_EN", $sort_en);

// 스포츠
$temp_st = $sports_list->loop;
unset($temp_st[0]);
$st_cnt = 7;
if(count($temp_st) < 7) $st_cnt = count($temp_st);

for($i=1;$i<$st_cnt;$i++) {
    $temp_content = $temp_st[$i]['T_CONTENT'];
    if($temp_content == "") $temp_st[$i]['T_CONTENT'] = "";
    else $temp_st[$i]['T_CONTENT'] = TRUNCATE_TITLE($temp_content,270);
}

for($i=6;$i<100;$i++) {
    unset($temp_st[$i]);    
}

$sort_st = array_values($temp_st);

$tpl->setLoop("T_ST", $sort_st);


include("$DOCUMENT_ROOT/include/common.php");

$banner_dic = $news_html['BANNER'];

foreach ($banner_dic as $location => $info) {
    
    $imgUrl = $info['img'];
    $linkUrl = $info['link'];

    $tpl->setVar($location."_img",$imgUrl);
    $tpl->setVar($location."_link",$linkUrl);
        
}

$tpl->tprint("main");
