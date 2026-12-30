<?php

namespace service;

use define_val;
use include\Pagination;
use Migliori\PowerLitePdo\Db;

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];

require_once "$DOCUMENT_ROOT/admin/include/pagination.php";

class business_list
{

    private Db $db;
    private int $page;

    private string $s_advertising_level = "";
    private string $s_business_type = "";
    private string $s_state_code = "";
    private string $s_city_name = "";
    private string $s_kind = "";
    private string $s_keyword = "";
    private int $page_set;
    private int $block_set;
    private string $s_is_active = "";
    private string $q_is_active = "";
    private string $s_is_modify_yn = "";
    private string $q_is_modify_yn = "";

    private define_val $define_val;

    public array $loop = array();
    public string $paging;
    public string $navigation_text = "";

    private string $q_advertising_level = "";
    private string $q_business_type = "";
    private string $q_state_code = "";
    private string $q_city_name = "";
    private string $q_keyword = "";
    private int $no;

    public function __construct(Db $db, define_val $define_val, array $fn_params)
    {
        $this->db = $db;
        $this->define_val = $define_val;
        $this->page = $fn_params['page'];
        $this->s_is_active = $fn_params['s_is_active'];
        $this->s_is_modify_yn = $fn_params['s_is_modify_yn'];
        $this->s_advertising_level = $fn_params['s_advertising_level'];
        $this->s_business_type = $fn_params['s_business_type'];
        $this->s_state_code = $fn_params['s_state_code'];
        $this->s_city_name = $fn_params['s_city_name'];
        $this->s_kind = $fn_params['s_kind'];
        $this->s_keyword = $fn_params['s_keyword'];
        $this->page_set = $fn_params['page_set'];
        $this->block_set = $fn_params['block_set'];

        if($this->s_is_active != "-1" && $this->s_is_active != "") {

            $this->q_is_active = "AND A.is_active = '{$this->s_is_active}'";
        }
        
        if($this->s_is_modify_yn != "-1" && $this->s_is_modify_yn != "") {

            $this->q_is_modify_yn = "AND A.is_modify_yn = '{$this->s_is_modify_yn}'";
        }        
        
        if ($this->s_advertising_level != "-1" && $this->s_advertising_level != "") {
            $this->q_advertising_level = "AND A.advertising_level = '{$this->s_advertising_level}'";
        }

        if ($this->s_business_type != "-1" && $this->s_business_type != "") {
            $this->q_business_type = "AND A.business_type = '{$this->s_business_type}'";
        }

        if ($this->s_state_code != "-1" && $this->s_state_code != "") {
            $this->q_state_code = "AND A.state_code = '{$this->s_state_code}'";
        }

        if ($this->s_city_name != "-1" && $this->s_city_name != "") {
            $this->q_city_name = "AND A.city_name = '{$this->s_city_name}'";
        }

        if ($this->s_keyword != "") {

            $column = "A.title";

            switch ($this->s_kind) {

                case "title":
                    $column = "A.title";
                    break;
                case "content":
                    $column = "A.content";
                    break;
                case "company_name":
                    $column = "A.company_name";
                    break;
            }

            $temp = addslashes("%".$this->s_keyword) . "%";
            $this->q_keyword = "AND $column like '$temp'";

            if($this->s_kind == "") {
                $this->q_keyword = "AND (A.title like '$temp' OR A.content like '$temp')";
            }
        }

        $this->init();
    }

    private function init()
    {
        $count_sql = "SELECT count(*) as cnt FROM community_business A WHERE 1=1 {$this->q_is_active} {$this->q_is_modify_yn} {$this->q_advertising_level} {$this->q_business_type} {$this->q_state_code} {$this->q_city_name} {$this->q_keyword}";

        $pagination = new Pagination(
            $this->db,
            $count_sql,
            '',
            $this->page,
            $this->page_set,
            $this->block_set
        );

        $this->paging = $pagination->Print_Paging();
        $this->no = $pagination->no;

        $row_sql = "SELECT  A.* ,
                            case when A.has_active_advertisement = 1 then 'Yes' else 'No' end as has_active_advertisement,
                            case when A.is_modify_yn = 1 then  'Yes' else 'No' end  as is_modify_yn
                    FROM community_business A 
                    LEFT JOIN ad_company on ad_company.ad_company_id = A.ad_company_id
                    WHERE  ( A.ad_company_id = 0 or ( ad_company.used_type = 'business' and  ad_company.is_active = 1 ) )
                        {$this->q_is_active} 
                        {$this->q_is_modify_yn}  
                        {$this->q_advertising_level} 
                        {$this->q_business_type} 
                        {$this->q_state_code} 
                        {$this->q_city_name} {$this->q_keyword}";
        $row_sql .= " order by A.created_at desc Limit " . $pagination->limit_regno . ", " . $pagination->page_set;

        $this->db->query($row_sql);

        $this->make_data();

        $this->navigation_text = "Total(" . number_format($pagination->getTotal(), 0) . ") [Page : " . number_format($this->page, 0) . "/" . number_format($pagination->getTotalPage(), 0) . "]";
    }

    private function make_data()
    {
        $i = 0;
        $no = $this->no;

        while ($row = $this->db->fetch()) {
            $link = "business_view.php?community_business_id=" . $row->community_business_id;

            $is_active_img = "no-active";
            if ($row->is_active == "1") {
                $is_active_img = "completed";
            }
            $is_approved_img = "no-active";
            if($row->is_approved == "1") $is_approved_img = "completed";

            $img = "/images/blank.png";
            if ($row->main_image_url != "") {
                $img = $this->define_val->IMG_PROTECT . "?c=community&cc=business&d=main&s=" . $row->community_business_id;
            }

            $business_type = $row->business_type;
            if (isset($this->define_val->DEFINE_business_type)) {
                $business_type = ARRAY_RETURN($this->define_val->DEFINE_business_type, $row->business_type);
            }

            $this->loop[$i] = array(
                'T_NO' => $row->community_business_id,
                'T_LINK' => $link,
                'T_IMG' => $img,
                'T_AD_COMPANY_ID'=> $row->ad_company_id,
                'T_COMPANY_NAME'=> $row->company_name,
                'T_ADVERTISING_LEVEL' => ARRAY_RETURN($this->define_val->DEFINE_recruit_advertising_level_TEXT, $row->advertising_level),
                'T_BUSINESS_TYPE' => $business_type,
                'T_LOCATION' => $row->city_name . "," . $row->state_code,
                'T_TITLE' => $row->title,
                'T_CONTACT_NAME' => $row->contact_name,
                'T_CREATE_AT' => DATETOSTRING_USA2($row->created_at,"/"),
                'T_APPROVED_IMG' => $is_approved_img,
                'T_IS_APPROVED' => ARRAY_RETURN($this->define_val->DEFINE_is_approved,$row->is_approved),
                'T_HAS_ACTIVE_ADVERTISEMENT' => $row->has_active_advertisement,
                'T_IS_MODIFY_YN' => $row->is_modify_yn,
                'T_ACTIVE_IMG' => $is_active_img,
                'T_IS_ACTIVE' => ARRAY_RETURN($this->define_val->DEFINE_is_active, $row->is_active)
            );

            $i++;
            $no--;
        }
    }
}
