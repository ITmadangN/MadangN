<?php

//error_reporting(E_ALL & ~E_WARNING);

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
use BearTemplate\BearTemplate;
use service\realstate_list;

session_start();

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];
$permission_menu = "realestate_listing_manage";
$ajax_in = "Y";
include("$DOCUMENT_ROOT/admin/include/permission.php");

include("$DOCUMENT_ROOT/include/session.php");
include("$DOCUMENT_ROOT/include/define.php");
include("$DOCUMENT_ROOT/include/func.php");
include("$DOCUMENT_ROOT/admin/include/db.php");
include("$DOCUMENT_ROOT/include/class.BearTemplate.php");
include("$DOCUMENT_ROOT/admin/realstate/service/service_realstate.php");

$ac = $_REQUEST['ac'] ?? "";

if ($ac == "realstate_list") {

    $fn_params = array(
        "page" => $_GET['page'] ?? 1,
        "s_is_active" => $_GET['s_is_active'] ?? "",
        "s_property_type" => $_GET['s_property_type'] ?? "",
        "s_state_code" => $_GET['s_state_code'] ?? "",
        "s_city_name" => $_GET['s_city_name'] ?? "",
        "s_kind" => $_GET['s_kind'] ?? "title",
        "s_keyword" => $_GET['s_keyword'] ?? "",
        "page_set" => $_GET['s_cnt'] ? (int)$_GET['s_cnt'] : 10,
        "block_set" => 10
    );

    $realstate_list = new realstate_list($db, $define_val, $fn_params);

    $tpl = new BearTemplate('./tpl', false);
    $tpl->setFile("main", "realstate_list_body.tpl");

    $tpl->setLoop("T_LOOP", $realstate_list->loop);

    $tpl->tprint("main");

    $content = $tpl->content;

    $result_data = [
        "status" => "success",
        "msg" => "sucess",
        "items" => array("item" => $content),
        "pagging" => $realstate_list->paging,
        "navigation_text" => $realstate_list->navigation_text
    ];

    echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
}

if ($ac == "select_city_name") {

    $s_state_code = $_GET['s_state_code'] ?? "";

    $html = DB_ARRAY_ARRAY_RETURN(0, "", $db, "common_code", "code_sub_name", "code_sub", "code = '$s_state_code' order by code_sub_name asc");

    $result_data = [
        "status" => "success",
        "msg" => "sucess",
        "items" => array("item" => $html),
    ];

    echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
}

// 수정, 삭제는 is_show_website 값이 1인 매물만 가능
if($ac == "realstate_delete" || $ac == "realstate_update") {

    $id = (int)($_REQUEST['id'] ?? 0);

    $sql = "SELECT * FROM realestate_listing WHERE realestate_listing_id = :id";
    $placeholders = ['id' => $id];
    $db->query($sql, $placeholders);
    $listing_row = $db->fetch();

    if(empty($listing_row) || $listing_row->is_show_website != 1) {

        $result_data = [
            "status" => "fail",
            "msg" => "수정 또는 삭제할 수 없는 매물입니다.",
        ];

        echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

if($ac == "realstate_delete") {

    $db->delete('realestate_listing', 'realestate_listing_id = ' . $id);

    $db->delete('realestate_listing_media', 'realestate_listing_id = ' . $id);
    FILE_DELETE_MULTI_REALESTATE("admin","realestate_files", "realestate", $id, "img");

    $result_data = [
        "status" => "success",
        "msg" => "sucess",
    ];

    echo json_encode($result_data, JSON_UNESCAPED_UNICODE);

}

if($ac == "realstate_update") {

    // 업로드 이미지 체크 (DB 수정 전에 먼저 확인)
    foreach ($_FILES as $key => $file) {

        if ($file['error'] === UPLOAD_ERR_NO_FILE) continue;

        $msg = "";
        if ($file['error'] !== UPLOAD_ERR_OK) $msg = "이미지 업로드에 실패했습니다. : " . $file['name'];
        else if (!in_array(mime_content_type($file['tmp_name']), ['image/jpeg', 'image/png', 'image/gif'])) $msg = "이미지는 jpg, png, gif만 가능합니다. : " . $file['name'];
        else if ($file['size'] > 2 * 1024 * 1024) $msg = "이미지는 2 MB 이하만 가능합니다. : " . $file['name'];

        if ($msg != "") {

            $result_data = [
                "status" => "fail",
                "msg" => $msg,
            ];

            echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // 날짜 항목 형식 체크
    $date_cols = array('listing_contract_date', 'on_market_date', 'close_date');

    foreach ($date_cols as $col) {

        $value = $_POST[$col] ?? "";

        if ($value !== "" && CONVERT_DATE_FORMAT($value) == "") {

            $result_data = [
                "status" => "fail",
                "msg" => $col . " : MM/DD/YYYY 형식으로 입력해 주세요.",
            ];

            echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    $property_type = $_POST['property_type'] ?? "";
    $property_sub_type = $_POST['property_sub_type'] ?? "";
    $special_listing_conditions = $_POST['special_listing_conditions'] ?? "";
    $listing_contract_date = CONVERT_DATE_FORMAT($_POST['listing_contract_date'] ?? "");
    $list_price = $_POST['list_price'] ?? "";
    $standard_status = $_POST['standard_status'] ?? "";
    $is_active = $_POST['is_active'] ?? "0";

    $street_number = $_POST['street_number'] ?? "";
    $street_name = $_POST['street_name'] ?? "";
    $street_suffix = $_POST['street_suffix'] ?? "";
    $unparsed_address = $_POST['unparsed_address'] ?? "";
    if ($unparsed_address == "") $unparsed_address = trim($street_number . " " . $street_name . " " . $street_suffix);
    $city = $_POST['city'] ?? "";
    $state_or_province = $_POST['state_or_province'] ?? "";
    $postal_code = $_POST['postal_code'] ?? "";
    $county_or_parish = $_POST['county_or_parish'] ?? "";

    $bedrooms_total = $_POST['bedrooms_total'] ?? "";
    $bathrooms_total = $_POST['bathrooms_total'] ?? "";
    $bathrooms_full = $_POST['bathrooms_full'] ?? "";
    $bathrooms_half = $_POST['bathrooms_half'] ?? "";

    $living_area = $_POST['living_area'] ?? "";
    $lot_size_sqft = $_POST['lot_size_sqft'] ?? "";
    $lot_size_acres = $_POST['lot_size_acres'] ?? "";

    $year_built = $_POST['year_built'] ?? "";
    $stories_total = $_POST['stories_total'] ?? "";
    $levels = $_POST['levels'] ?? "";

    $building_area_total = $_POST['building_area_total'] ?? "";
    $units_total = $_POST['units_total'] ?? "";
    $number_of_buildings = $_POST['number_of_buildings'] ?? "";

    $parking_total = $_POST['parking_total'] ?? "";
    $garage_spaces = $_POST['garage_spaces'] ?? "";

    $association_fee = $_POST['association_fee'] ?? "";
    $association_fee_frequency = $_POST['association_fee_frequency'] ?? "";

    $lease_term = $_POST['lease_term'] ?? "";
    $lease_amount_frequency = $_POST['lease_amount_frequency'] ?? "";

    $zoning = $_POST['zoning'] ?? "";
    $zoning_description = $_POST['zoning_description'] ?? "";

    $net_operating_income = $_POST['net_operating_income'] ?? "";

    $business_type = $_POST['business_type'] ?? "";

    $public_remarks = $_POST['public_remarks'] ?? "";
    $agent_comment = $_POST['agent_comment'] ?? "";

    // 임시로 느슨하게 DB 만듬 (숫자 컬럼에 빈값 허용)
    $db->query("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'", []);

    // listing_key, listing_id, mls_status 는 수정하지 않음
    $update_values = array(
        'standard_status' => $standard_status,
        'property_type' => $property_type,
        'property_sub_type' => $property_sub_type,
        'list_price' => $list_price,
        'listing_contract_date' => $listing_contract_date,
        'street_number' => $street_number,
        'street_name' => $street_name,
        'street_suffix' => $street_suffix,
        'unparsed_address' => $unparsed_address,
        'city' => $city,
        'state_or_province' => $state_or_province,
        'postal_code' => $postal_code,
        'county_or_parish' => $county_or_parish,
        'bedrooms_total' => $bedrooms_total,
        'bathrooms_total' => $bathrooms_total,
        'bathrooms_full' => $bathrooms_full,
        'bathrooms_half' => $bathrooms_half,
        'living_area' => $living_area,
        'lot_size_sqft' => $lot_size_sqft,
        'lot_size_acres' => $lot_size_acres,
        'building_area_total' => $building_area_total,
        'year_built' => $year_built,
        'levels' => $levels,
        'garage_spaces' => $garage_spaces,
        'association_fee' => $association_fee,
        'special_listing_conditions' => $special_listing_conditions,
        'lease_term' => $lease_term,
        'stories_total' => $stories_total,
        'parking_total' => $parking_total,
        'association_fee_frequency' => $association_fee_frequency,
        'lease_amount_frequency' => $lease_amount_frequency,
        'zoning' => $zoning,
        'zoning_description' => $zoning_description,
        'units_total' => $units_total,
        'business_type' => $business_type,
        'public_remarks' => $public_remarks,
        'net_operating_income' => $net_operating_income,
        'number_of_buildings' => $number_of_buildings,
        'agent_comment' => $agent_comment,
        'original_list_price' => $_POST['original_list_price'] ?? "",
        'close_price' => $_POST['close_price'] ?? "",
        'association_fee_includes' => $_POST['association_fee_includes'] ?? "",
        'tax_annual_amount' => $_POST['tax_annual_amount'] ?? "",
        'lease_amount' => $_POST['lease_amount'] ?? "",
        'rent_includes' => $_POST['rent_includes'] ?? "",
        'latitude' => $_POST['latitude'] ?? "",
        'longitude' => $_POST['longitude'] ?? "",
        'lot_features' => $_POST['lot_features'] ?? "",
        'subdivision_name' => $_POST['subdivision_name'] ?? "",
        'property_condition' => $_POST['property_condition'] ?? "",
        'covered_spaces' => $_POST['covered_spaces'] ?? "",
        'carport_yn' => $_POST['carport_yn'] ?? "0",
        'carport_spaces' => $_POST['carport_spaces'] ?? "",
        'open_parking_spaces' => $_POST['open_parking_spaces'] ?? "",
        'uncovered_spaces' => $_POST['uncovered_spaces'] ?? "",
        'parking_features' => $_POST['parking_features'] ?? "",
        'realestate_listingcol' => $_POST['realestate_listingcol'] ?? "",
        'appliances' => $_POST['appliances'] ?? "",
        'laundry_features' => $_POST['laundry_features'] ?? "",
        'pool_features' => $_POST['pool_features'] ?? "",
        'cooling' => $_POST['cooling'] ?? "",
        'heating' => $_POST['heating'] ?? "",
        'security_features' => $_POST['security_features'] ?? "",
        'interior_features' => $_POST['interior_features'] ?? "",
        'water_source' => $_POST['water_source'] ?? "",
        'sewer' => $_POST['sewer'] ?? "",
        'utilities' => $_POST['utilities'] ?? "",
        'road_frontage_type' => $_POST['road_frontage_type'] ?? "",
        'road_surface_type' => $_POST['road_surface_type'] ?? "",
        'development_status' => $_POST['development_status'] ?? "",
        'gross_income' => $_POST['gross_income'] ?? "",
        'operating_expense' => $_POST['operating_expense'] ?? "",
        'private_remarks' => $_POST['private_remarks'] ?? "",
        'on_market_date' => CONVERT_DATE_FORMAT($_POST['on_market_date'] ?? ""),
        'close_date' => CONVERT_DATE_FORMAT($_POST['close_date'] ?? ""),
        'days_on_market' => $_POST['days_on_market'] ?? "",
        'high_school_district' => $_POST['high_school_district'] ?? "",
        'elementary_school' => $_POST['elementary_school'] ?? "",
        'middle_or_junior_school' => $_POST['middle_or_junior_school'] ?? "",
        'high_school' => $_POST['high_school'] ?? "",
        'list_agent_key' => $_POST['list_agent_key'] ?? "",
        'buyer_agent_key' => $_POST['buyer_agent_key'] ?? "",
        'list_office_key' => $_POST['list_office_key'] ?? "",
        'buyer_office_key' => $_POST['buyer_office_key'] ?? "",
        'internet_entire_listing_display_yn' => $_POST['internet_entire_listing_display_yn'] ?? "0",
        'internet_address_display_yn' => $_POST['internet_address_display_yn'] ?? "0",
        'is_active' => $is_active
    );

    // 바뀐 항목만 업데이트, 비운 항목은 NULL 처리 (빈값이 0 이나 0000-00-00 으로 저장되는 것 방지)
    $yn_cols = array('carport_yn', 'internet_entire_listing_display_yn', 'internet_address_display_yn');

    foreach ($update_values as $col => $value) {

        $old_value = (string)($listing_row->$col ?? "");

        if (in_array($col, $date_cols)) {
            $old_value = str_replace("-", "", substr($old_value, 0, 10));
            if ($old_value == "00000000") $old_value = "";
        }
        if (in_array($col, $yn_cols)) $old_value = ($old_value == "1") ? "1" : "0";

        // textarea 줄바꿈 차이는 변경으로 보지 않음
        if (str_replace("\r\n", "\n", $old_value) === str_replace("\r\n", "\n", $value)) unset($update_values[$col]);
        else if ($value === "") $update_values[$col] = null;
    }

    // 실제 DB 컬럼 타입에 맞는 값인지 체크
    $sql = "SELECT COLUMN_NAME as col_name, DATA_TYPE as data_type, CHARACTER_MAXIMUM_LENGTH as max_length, NUMERIC_PRECISION as num_precision, NUMERIC_SCALE as num_scale
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'realestate_listing'";
    $db->query($sql, []);

    $array_type = array();
    while ($row = $db->fetch()) {
        $array_type[$row->col_name] = $row;
    }

    foreach ($update_values as $col => $value) {

        $msg = "";
        $type = $array_type[$col] ?? null;

        if ($type === null) $msg = "DB에 없는 컬럼이라 저장할 수 없습니다.";
        else if ($value === null) continue;
        // 문자 타입이지만 상세 화면에서 number_format 으로 출력하는 항목
        else if (in_array($col, ['gross_income', 'net_operating_income', 'operating_expense']) && !is_numeric($value)) $msg = "숫자만 입력해 주세요.";
        else if (in_array($type->data_type, ['tinyint', 'smallint', 'mediumint', 'int', 'bigint', 'year'])) {
            if (!preg_match('/^-?\d+$/', $value)) $msg = "정수만 입력해 주세요.";
        }
        else if (in_array($type->data_type, ['decimal', 'float', 'double'])) {
            if (!preg_match('/^-?\d+(\.\d+)?$/', $value)) $msg = "숫자만 입력해 주세요.";
            else if ($type->data_type == 'decimal' && strlen(ltrim(explode('.', $value)[0], '-0')) > $type->num_precision - $type->num_scale) $msg = "입력할 수 있는 숫자 범위를 넘었습니다.";
        }
        else if (in_array($type->data_type, ['char', 'varchar'])) {
            if (mb_strlen($value, 'UTF-8') > $type->max_length) $msg = $type->max_length . "자 이하로 입력해 주세요.";
        }

        if ($msg != "") {

            $result_data = [
                "status" => "fail",
                "msg" => $col . " : " . $msg,
            ];

            echo json_encode($result_data, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    if (count($update_values) > 0) $db->update('realestate_listing', $update_values, 'realestate_listing_id = ' . $id);
    unset($update_values);

    // 현재 매물에 등록된 이미지 id 목록
    $array_media_id = array();
    $db->query("SELECT realestate_listing_media_id FROM realestate_listing_media WHERE realestate_listing_id = :id", ['id' => $id]);
    while ($row = $db->fetch()) {
        $array_media_id[] = (int)$row->realestate_listing_media_id;
    }

    // 삭제 체크한 이미지만 삭제 (새 파일을 같이 올린 경우는 아래에서 교체 처리)
    foreach ($array_media_id as $del_id) {

        $del_check = $_POST['del_image_url_' . $del_id] ?? "";
        $upload_error = $_FILES['image_url_' . $del_id]['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($del_check === 'Y' && $upload_error !== UPLOAD_ERR_OK) {

            $db->delete('realestate_listing_media', 'realestate_listing_media_id = ' . $del_id);
            FILE_DELETE("admin","realestate_files", "realestate", $id, "img".$del_id);
        }
    }

    $db->query("SELECT max(media_order) as image_order FROM realestate_listing_media A where A.realestate_listing_id = :id", ['id' => $id]);
    $row = $db->fetch();
    $image_order = (int)$row->image_order;

    foreach ($_FILES as $key => $file) {

        if ($file['error'] !== UPLOAD_ERR_OK) continue;

        $media_type = GET_MIME_TYPE(mime_content_type($file['tmp_name']));

        // 기존 이미지 교체
        if (preg_match('/^image_url_(\d+)$/', $key, $matches)) {

            $upload_id = (int)$matches[1];
            if (!in_array($upload_id, $array_media_id, true)) continue;

            FILE_UPLOAD("admin","realestate_files", "realestate", $id, $key, "img".$upload_id);

            $update_image_values = array(
                'media_url' => $file['name'],
                'media_type' => $media_type,
                'modified_timestamp' => date('Y-m-d H:i:s')
            );

            $db->update('realestate_listing_media', $update_image_values, 'realestate_listing_media_id = ' . $upload_id);
            unset($update_image_values);
        }

        // 새롭게 업로드한것 처리
        if (preg_match('/^image_url_n_(\d+)$/', $key)) {

            $image_order++;

            $insert_image_values = array(
                'realestate_listing_media_id' => null,
                'realestate_listing_id' => $id,
                'media_key' => uniqid(),
                'listing_key' => $listing_row->listing_key,
                'media_url' => $file['name'],
                'media_order' => $image_order,
                'media_type' => $media_type,
                'is_primary' => 0,
                'modified_timestamp' => date('Y-m-d H:i:s'),
                'is_show_website' => 1
            );

            $db->insert('realestate_listing_media', $insert_image_values);
            $lastInsertIdImage = $db->getLastInsertId();
            unset($insert_image_values);

            FILE_UPLOAD("admin","realestate_files", "realestate", $id, $key, "img".$lastInsertIdImage);
        }
    }

    // 대표 이미지가 없으면 첫번째 이미지를 대표 이미지로 지정
    $db->query("SELECT count(*) as primary_cnt FROM realestate_listing_media A where A.realestate_listing_id = :id and A.is_primary = 1", ['id' => $id]);
    $row = $db->fetch();

    if($row->primary_cnt < 1) {
        $db->update('realestate_listing_media', ['is_primary' => 1], "realestate_listing_media_id = (SELECT realestate_listing_media_id FROM (SELECT realestate_listing_media_id FROM realestate_listing_media WHERE realestate_listing_id = " . $id . " ORDER BY media_order ASC LIMIT 1) AS temp)");
    }

    $result_data = [
        "status" => "success",
        "msg" => "sucess",
    ];

    echo json_encode($result_data, JSON_UNESCAPED_UNICODE);

}
