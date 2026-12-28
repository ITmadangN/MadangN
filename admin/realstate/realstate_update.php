<?php

use BearTemplate\BearTemplate;

//error_reporting(E_ALL);
//ini_set('display_errors', '1');

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];
$permission_menu = "realestate_listing_manage";
include("$DOCUMENT_ROOT/admin/include/permission.php");

include("$DOCUMENT_ROOT/admin/include/session.php");
include("$DOCUMENT_ROOT/admin/include/auth.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");

$realestate_listing_id = $_GET["realestate_listing_id"] ?? "";

$sql = "SELECT A.*
        FROM realestate_listing A
        WHERE A.realestate_listing_id = :realestate_listing_id
        ";

$placeholders = ['realestate_listing_id' => $realestate_listing_id];

$result = $db->query($sql, $placeholders);
if (!$result) {
    echo "데이터가 없습니다.";
    exit;
}

$row = $db->fetch();
if (!$row) {
    echo "데이터가 없습니다.";
    exit;
}

// is_show_website 값이 1인 매물만 수정 가능
if ($row->is_show_website != 1) {
    echo "수정할 수 없는 매물입니다.";
    exit;
}

// input, textarea 출력용 (따옴표 등으로 값이 잘리지 않도록 처리)
function fmt_val($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES);
}

// 날짜 출력용 (MM/DD/YYYY, 0000-00-00 은 빈값 처리)
function fmt_date($val) {
    $val = substr((string)$val, 0, 10);
    return (substr($val, 0, 4) == '0000') ? '' : CONVERT_DATE_FORMAT2($val);
}

// Y / N 선택
function fmt_yn_option($val) {
    return ARRAY_ARRAY_RETURN(array('1','Y','0','N'), 0, ($val == 1) ? '1' : '0');
}

// 현재 값이 옵션 목록에 없으면 현재 값을 추가 (저장시 첫번째 옵션으로 바뀌는 것 방지)
function fmt_option($html, $val) {
    if (strpos($html, "' selected>") !== false) return $html;
    $val = fmt_val($val);
    $name = ($val == "") ? "선택" : $val;
    return "<option value='$val' selected>$name</option>\n" . $html;
}

$p_realestate_listing_id                   = $row->realestate_listing_id;
$p_listing_key                             = $row->listing_key;
$p_listing_id                              = $row->listing_id;
$p_standard_status                         = $row->standard_status;
$p_mls_status                              = $row->mls_status;
$p_property_type                           = $row->property_type;
$p_property_sub_type                       = $row->property_sub_type;
$p_list_price                              = preg_replace('/\.0+$/', '', (string)$row->list_price);
$p_listing_contract_date                   = fmt_date($row->listing_contract_date);
$p_street_number                           = $row->street_number;
$p_street_name                             = $row->street_name;
$p_street_suffix                           = $row->street_suffix;
$p_unparsed_address                        = $row->unparsed_address;
$p_city                                    = $row->city;
$p_state_or_province                       = $row->state_or_province;
$p_postal_code                             = $row->postal_code;
$p_county_or_parish                        = $row->county_or_parish;
$p_bedrooms_total                          = $row->bedrooms_total;
$p_bathrooms_total                         = $row->bathrooms_total;
$p_bathrooms_full                          = $row->bathrooms_full;
$p_bathrooms_half                          = $row->bathrooms_half;
$p_living_area                             = $row->living_area;
$p_lot_size_sqft                           = $row->lot_size_sqft;
$p_lot_size_acres                          = $row->lot_size_acres;
$p_building_area_total                     = $row->building_area_total;
$p_year_built                              = $row->year_built;
$p_levels                                  = $row->levels;
$p_stories_total                           = $row->stories_total;
$p_garage_spaces                           = $row->garage_spaces;
$p_parking_total                           = $row->parking_total;
$p_realestate_listingcol                   = $row->realestate_listingcol;
$p_association_fee                         = $row->association_fee;
$p_association_fee_frequency               = $row->association_fee_frequency;
$p_special_listing_conditions              = $row->special_listing_conditions;
$p_lease_term                              = $row->lease_term;
$p_lease_amount_frequency                  = $row->lease_amount_frequency;
$p_rent_includes                           = $row->rent_includes;
$p_zoning                                  = $row->zoning;
$p_zoning_description                      = $row->zoning_description;
$p_units_total                             = $row->units_total;
$p_number_of_buildings                     = $row->number_of_buildings;
$p_business_type                           = $row->business_type;
$p_net_operating_income                    = $row->net_operating_income;
$p_public_remarks                          = $row->public_remarks;
$p_agent_comment                           = $row->agent_comment;
$p_is_active                               = $row->is_active;

// 추가 항목
$p_original_list_price                     = $row->original_list_price;
$p_close_price                             = $row->close_price;
$p_association_fee_includes                = $row->association_fee_includes;
$p_tax_annual_amount                       = $row->tax_annual_amount;
$p_lease_amount                            = $row->lease_amount;
$p_latitude                                = $row->latitude;
$p_longitude                               = $row->longitude;
$p_lot_features                            = $row->lot_features;
$p_subdivision_name                        = $row->subdivision_name;
$p_property_condition                      = $row->property_condition;
$p_covered_spaces                          = $row->covered_spaces;
$p_carport_yn                              = $row->carport_yn;
$p_carport_spaces                          = $row->carport_spaces;
$p_open_parking_spaces                     = $row->open_parking_spaces;
$p_uncovered_spaces                        = $row->uncovered_spaces;
$p_parking_features                        = $row->parking_features;
$p_appliances                              = $row->appliances;
$p_laundry_features                        = $row->laundry_features;
$p_pool_features                           = $row->pool_features;
$p_cooling                                 = $row->cooling;
$p_heating                                 = $row->heating;
$p_security_features                       = $row->security_features;
$p_interior_features                       = $row->interior_features;
$p_water_source                            = $row->water_source;
$p_sewer                                   = $row->sewer;
$p_utilities                               = $row->utilities;
$p_road_frontage_type                      = $row->road_frontage_type;
$p_road_surface_type                       = $row->road_surface_type;
$p_development_status                      = $row->development_status;
$p_gross_income                            = $row->gross_income;
$p_operating_expense                       = $row->operating_expense;
$p_private_remarks                         = $row->private_remarks;
$p_on_market_date                          = $row->on_market_date;
$p_close_date                              = $row->close_date;
$p_days_on_market                          = $row->days_on_market;
$p_high_school_district                    = $row->high_school_district;
$p_elementary_school                       = $row->elementary_school;
$p_middle_or_junior_school                 = $row->middle_or_junior_school;
$p_high_school                             = $row->high_school;
$p_list_agent_key                          = $row->list_agent_key;
$p_buyer_agent_key                         = $row->buyer_agent_key;
$p_list_office_key                         = $row->list_office_key;
$p_buyer_office_key                        = $row->buyer_office_key;
$p_internet_entire_listing_display_yn      = $row->internet_entire_listing_display_yn;
$p_internet_address_display_yn             = $row->internet_address_display_yn;

// ── 페이지 설정 ───────────────────────────────────────────────────────
$main   = 6;   // 부동산 메뉴 번호
$sub    = 1;
$mtitle = "부동산";
$stitle = "매물 수정";
$ytitle = "";
$page   = "";

$tpl = new BearTemplate("./tpl");
$tpl->setFile("main", "realstate_update.tpl");

$tpl->setVar("T_ID",                                $p_realestate_listing_id);

// 기본 정보 (listing_key, listing_id, mls_status 는 표시만 하고 수정하지 않음)
$tpl->setVar("T_LISTING_KEY",                       fmt_val($p_listing_key));
$tpl->setVar("T_LISTING_ID",                        fmt_val($p_listing_id));
$tpl->setVar("T_MLS_STATUS",                        fmt_val($p_mls_status));
//$tpl->setVar("S_SELECT_PROPERTY_TYPE",              fmt_option(DB_ARRAY_ARRAY_RETURN(1, $p_property_type, $db, "common_code", "code_sub_name", "code_sub_name", "code = 'realestate' order by code_sub_name asc"), $p_property_type));
//$tpl->setVar("S_SELECT_PROPERTY_SUB_TYPE",          fmt_option(DB_ARRAY_ARRAY_RETURN(1, $p_property_sub_type, $db, "common_code", "code_sub_name", "code_sub_name", "code = '{$p_property_type}' order by code_sub_name asc"), $p_property_sub_type));

$tpl->setVar("S_SELECT_PROPERTY_TYPE",DB_ARRAY_REALESTATE_PROPERTY_TYPE_RETURN(1,$p_property_type,$db,"crmls_category_map","property_type",'property_type'," is_active = 1 group by property_type order by property_type asc",$p_property_type));
$tpl->setVar("S_SELECT_PROPERTY_SUB_TYPE",DB_ARRAY_REALESTATE_PROPERTY_SUBTYPE_RETURN_NEW($db,$p_property_type, $p_property_sub_type,$p_property_sub_type));

$tpl->setVar("T_SPECIAL_LISTING_CONDITIONS",        fmt_val($p_special_listing_conditions));
$tpl->setVar("T_LISTING_CONTRACT_DATE",             $p_listing_contract_date);
$tpl->setVar("T_LIST_PRICE",                        $p_list_price);
$tpl->setVar("SELECT_STANDARD_STATUS",              fmt_option(ARRAY_ARRAY_RETURN($define_val->DEFINE_realestate_standard_status, 1, $p_standard_status), $p_standard_status));
$tpl->setVar("SELECT_IS_ACTIVE",                    ARRAY_ARRAY_RETURN($define_val->DEFINE_is_active, 1, $p_is_active));

// 주소 정보
$tpl->setVar("T_UNPARSED_ADDRESS",                  fmt_val($p_unparsed_address));
$tpl->setVar("T_STREET_NUMBER",                     fmt_val($p_street_number));
$tpl->setVar("T_STREET_NAME",                       fmt_val($p_street_name));
$tpl->setVar("T_STREET_SUFFIX",                     fmt_val($p_street_suffix));
$tpl->setVar("S_SELECT_STATE_CODE",                 fmt_option(DB_ARRAY_ARRAY_RETURN(1, $p_state_or_province, $db, "common_code", "code_sub_name", "code_sub", "code = 'state' order by sort asc"), $p_state_or_province));
$tpl->setVar("S_SELECT_CITY",                       fmt_option(DB_ARRAY_ARRAY_RETURN(1, $p_city, $db, "common_code", "code_sub_name", "code_sub", "code = '{$p_state_or_province}' order by code_sub_name asc"), $p_city));
$tpl->setVar("T_POSTAL_CODE",                       fmt_val($p_postal_code));
$tpl->setVar("S_SELECT_COUNTY_OR_PARISH",           fmt_option(DB_ARRAY_ARRAY_RETURN(1, $p_county_or_parish, $db, "common_code", "code_sub_name", "code_sub_name", "code = 'CA_county' order by code_sub_name asc"), $p_county_or_parish));

// 방 / 욕실
$tpl->setVar("T_BEDROOMS_TOTAL",                    fmt_val($p_bedrooms_total));
$tpl->setVar("T_BATHROOMS_TOTAL",                   fmt_val($p_bathrooms_total));
$tpl->setVar("T_BATHROOMS_FULL",                    fmt_val($p_bathrooms_full));
$tpl->setVar("T_BATHROOMS_HALF",                    fmt_val($p_bathrooms_half));

// 면적 / 건물 정보
$tpl->setVar("T_LIVING_AREA",                       fmt_val($p_living_area));
$tpl->setVar("T_LOT_SIZE_SQFT",                     fmt_val($p_lot_size_sqft));
$tpl->setVar("T_LOT_SIZE_ACRES",                    fmt_val($p_lot_size_acres));
$tpl->setVar("T_YEAR_BUILT",                        fmt_val($p_year_built));
$tpl->setVar("T_STORIES_TOTAL",                     fmt_val($p_stories_total));
$tpl->setVar("T_LEVELS",                            fmt_val($p_levels));
$tpl->setVar("T_BUILDING_AREA_TOTAL",               fmt_val($p_building_area_total));
$tpl->setVar("T_UNITS_TOTAL",                       fmt_val($p_units_total));
$tpl->setVar("T_NUMBER_OF_BUILDINGS",               fmt_val($p_number_of_buildings));

// 주차 / 관리비 / 임대 정보
$tpl->setVar("T_PARKING_TOTAL",                     fmt_val($p_parking_total));
$tpl->setVar("T_REALESTATE_LISTINGCOL",             fmt_val($p_realestate_listingcol));
$tpl->setVar("T_GARAGE_SPACES",                     fmt_val($p_garage_spaces));
$tpl->setVar("T_ASSOCIATION_FEE",                   fmt_val($p_association_fee));
$tpl->setVar("SELECT_ASSOCIATION_FEE_FREQUENCY",    fmt_option(ARRAY_ARRAY_RETURN($define_val->DEFINE_realestate_lassociation_fee_frequency, -1, $p_association_fee_frequency, "선택"), $p_association_fee_frequency));
$tpl->setVar("T_LEASE_TERM",                        fmt_val($p_lease_term));
$tpl->setVar("SELECT_LEASE_AMOUNT_FREQUENCY",       fmt_option(ARRAY_ARRAY_RETURN($define_val->DEFINE_realestate_lease_amount_frequency, -1, $p_lease_amount_frequency, "선택"), $p_lease_amount_frequency));
$tpl->setVar("T_RENT_INCLUDES",                     fmt_val($p_rent_includes));

// 용도 / 수익성 / 비즈니스 정보
$tpl->setVar("T_ZONING",                            fmt_val($p_zoning));
$tpl->setVar("T_ZONING_DESCRIPTION",                fmt_val($p_zoning_description));
$tpl->setVar("T_NET_OPERATING_INCOME",              fmt_val($p_net_operating_income));
$tpl->setVar("T_BUSINESS_TYPE",                     fmt_val($p_business_type));

// 매물 설명
$tpl->setVar("T_PUBLIC_REMARKS",                    fmt_val($p_public_remarks));
$tpl->setVar("T_AGENT_COMMENT",                     fmt_val($p_agent_comment));

// 추가 항목 (수정을 위해 단위, 콤마 없이 원래 값으로 표시)
$tpl->setVar("T_ORIGINAL_LIST_PRICE",               fmt_val($p_original_list_price));
$tpl->setVar("T_CLOSE_PRICE",                       fmt_val($p_close_price));
$tpl->setVar("T_ASSOCIATION_FEE_INCLUDES",          fmt_val($p_association_fee_includes));
$tpl->setVar("T_TAX_ANNUAL_AMOUNT",                 fmt_val($p_tax_annual_amount));
$tpl->setVar("T_LEASE_AMOUNT",                      fmt_val($p_lease_amount));
$tpl->setVar("T_LATITUDE",                          fmt_val($p_latitude));
$tpl->setVar("T_LONGITUDE",                         fmt_val($p_longitude));
$tpl->setVar("T_LOT_FEATURES",                      fmt_val($p_lot_features));
$tpl->setVar("T_SUBDIVISION_NAME",                  fmt_val($p_subdivision_name));
$tpl->setVar("T_PROPERTY_CONDITION",                fmt_val($p_property_condition));
$tpl->setVar("T_COVERED_SPACES",                    fmt_val($p_covered_spaces));
$tpl->setVar("SELECT_CARPORT_YN",                   fmt_yn_option($p_carport_yn));
$tpl->setVar("T_CARPORT_SPACES",                    fmt_val($p_carport_spaces));
$tpl->setVar("T_OPEN_PARKING_SPACES",               fmt_val($p_open_parking_spaces));
$tpl->setVar("T_UNCOVERED_SPACES",                  fmt_val($p_uncovered_spaces));
$tpl->setVar("T_PARKING_FEATURES",                  fmt_val($p_parking_features));
$tpl->setVar("T_APPLIANCES",                        fmt_val($p_appliances));
$tpl->setVar("T_LAUNDRY_FEATURES",                  fmt_val($p_laundry_features));
$tpl->setVar("T_POOL_FEATURES",                     fmt_val($p_pool_features));
$tpl->setVar("T_COOLING",                           fmt_val($p_cooling));
$tpl->setVar("T_HEATING",                           fmt_val($p_heating));
$tpl->setVar("T_SECURITY_FEATURES",                 fmt_val($p_security_features));
$tpl->setVar("T_INTERIOR_FEATURES",                 fmt_val($p_interior_features));
$tpl->setVar("T_WATER_SOURCE",                      fmt_val($p_water_source));
$tpl->setVar("T_SEWER",                             fmt_val($p_sewer));
$tpl->setVar("T_UTILITIES",                         fmt_val($p_utilities));
$tpl->setVar("T_ROAD_FRONTAGE_TYPE",                fmt_val($p_road_frontage_type));
$tpl->setVar("T_ROAD_SURFACE_TYPE",                 fmt_val($p_road_surface_type));
$tpl->setVar("T_DEVELOPMENT_STATUS",                fmt_val($p_development_status));
$tpl->setVar("T_GROSS_INCOME",                      fmt_val($p_gross_income));
$tpl->setVar("T_OPERATING_EXPENSE",                 fmt_val($p_operating_expense));
$tpl->setVar("T_PRIVATE_REMARKS",                   fmt_val($p_private_remarks));
$tpl->setVar("T_ON_MARKET_DATE",                    fmt_date($p_on_market_date));
$tpl->setVar("T_CLOSE_DATE",                        fmt_date($p_close_date));
$tpl->setVar("T_DAYS_ON_MARKET",                    fmt_val($p_days_on_market));
$tpl->setVar("T_HIGH_SCHOOL_DISTRICT",              fmt_val($p_high_school_district));
$tpl->setVar("T_ELEMENTARY_SCHOOL",                 fmt_val($p_elementary_school));
$tpl->setVar("T_MIDDLE_OR_JUNIOR_SCHOOL",           fmt_val($p_middle_or_junior_school));
$tpl->setVar("T_HIGH_SCHOOL",                       fmt_val($p_high_school));
$tpl->setVar("T_LIST_AGENT_KEY",                    fmt_val($p_list_agent_key));
$tpl->setVar("T_BUYER_AGENT_KEY",                   fmt_val($p_buyer_agent_key));
$tpl->setVar("T_LIST_OFFICE_KEY",                   fmt_val($p_list_office_key));
$tpl->setVar("T_BUYER_OFFICE_KEY",                  fmt_val($p_buyer_office_key));
$tpl->setVar("SELECT_INTERNET_ENTIRE_LISTING_DISPLAY_YN",fmt_yn_option($p_internet_entire_listing_display_yn));
$tpl->setVar("SELECT_INTERNET_ADDRESS_DISPLAY_YN",  fmt_yn_option($p_internet_address_display_yn));

// ===== 이미지 목록 (1:N) =====
$sql_media = "SELECT realestate_listing_media_id, media_url, is_primary
              FROM realestate_listing_media
              WHERE realestate_listing_id = :realestate_listing_id
              ORDER BY media_order ASC, realestate_listing_media_id ASC";

$db->query($sql_media, ['realestate_listing_id' => $p_realestate_listing_id]);

$loop = array();
$i = 0;
while ($mrow = $db->fetch()) {

    $media_id = $mrow->realestate_listing_media_id;
    $v_image_url = $define_val->IMG_PROTECT . "?c=realestate&cc=realestate&d=img" . $media_id . "&s=" . $p_realestate_listing_id . "&t=" . time();

    $loop[$i] = array(
        "T_IMAGE_ID"      => $media_id,
        "T_IMAGE_ORDER"   => $i+1,
        "T_IMAGE_PRIMARY" => ($mrow->is_primary == 1) ? " - 대표 이미지" : "",
        "T_IMAGE_URL"     => "<img src=\"$v_image_url\" alt=\"\" />",
        "T_DEL_IMAGE_URL" => GET_DEL_UPLOAD_IMAGE('image_url_' . $media_id),
    );
    $i++;
}

// 나머지는 새로 등록할 수 있는 빈칸으로 채움 (최대 20개)
for ($k=$i; $k<20; $k++) {
    $loop[$k] = array(
        "T_IMAGE_ID"      => 'n_' . $k,
        "T_IMAGE_ORDER"   => $k+1,
        "T_IMAGE_PRIMARY" => '',
        "T_IMAGE_URL"     => '',
        "T_DEL_IMAGE_URL" => '',
    );
}

$tpl->setLoop("IMAGE_LIST", $loop);

include("$DOCUMENT_ROOT/admin/include/common.php");

$tpl->tprint("main");
