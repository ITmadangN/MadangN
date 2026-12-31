<?php

namespace service;

use define_val;
use include\Pagination;
use Migliori\PowerLitePdo\Db;

$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];

require_once "$DOCUMENT_ROOT/admin/include/pagination.php";

class vehicle_dealer_pay_list
{

    private Db $db;
    private int $page;

    private string $s_kind = "";

    private string $s_keyword = "";
    private int $page_set;
    private int $block_set;
    private string $s_is_active = "";
    private string $q_is_active = "";
    private string $s_is_approved = '';
    private string $q_is_approved = "";
    private string $s_has_active_advertisement = "";
    private string $q_has_active_advertisement = "";   
    private string $s_is_modify_yn = "";
    private string $q_is_modify_yn = ""; 

    private define_val $define_val;

    public array $loop = array();
    public string $paging;

    private string $q_keyword = "";

    private int $no;

    public string $navigation_text = "";
    private string $s_section_type = "";
    private string $s_is_paid = "";

    private string $q_section_type = "";
    private string $q_is_paid = "";



    public function __construct(Db $db, define_val $define_val, array $fn_params)
    {

        $this->db = $db;
        $this->define_val = $define_val;
        $this->page = $fn_params['page'];
        $this->s_is_active = $fn_params['s_is_active'];
        $this->s_is_modify_yn = $fn_params['s_is_modify_yn'];
        $this->s_is_approved = $fn_params['s_is_approved'];
        //$this->is_paid = $fn_params['is_paid'];
        $this->s_has_active_advertisement = $fn_params['s_has_active_advertisement'];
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

            $this->q_is_modify_yn = "AND B.is_modify_yn = '{$this->s_is_modify_yn}'";
        } 
        
        if($this->s_is_approved != "-1" && $this->s_is_approved != "") {

            $this->q_is_approved = "AND B.is_approved = '{$this->s_is_approved}'";
        }  
        
        if ($this->s_state_code != "-1" && $this->s_state_code != "") {
            $this->q_state_code = "AND B.state_code = '{$this->s_state_code}'";
        }

        if ($this->s_city_name != "-1" && $this->s_city_name != "") {
            $this->q_city_name = "AND B.city_name = '{$this->s_city_name}'";
        }

        /*
        if ($this->s_is_paid != "-1" && $this->s_is_paid != "") {

            $this->q_is_paid = "AND A.is_paid = '{$this->s_is_paid}'";
        } */
        if ($this->s_has_active_advertisement != "-1" && $this->s_has_active_advertisement != "") {

            $this->q_has_active_advertisement = "AND B.has_active_advertisement = '{$this->s_has_active_advertisement}'";
        }

        if ($this->s_keyword != "") {

            switch ($this->s_kind) {

                case "company_name":
                    $column = "B.company_name";                    
                    $temp = "%".addslashes($this->s_keyword) . "%";
                    break;
                case "user_id":
                    $column = "B.user_id";
                    $temp = "%".addslashes($this->s_keyword);
                    break;    
                case "contact_name":
                    $column = "B.contact_name";
                    $temp = "%".addslashes($this->s_keyword) . "%";
                    break;
//                case "desired_start_date":
//                    $column = "A.desired_start_date";
//                    $temp = addslashes($this->s_keyword);
//                    break;
//                case "start_date":
//                    $column = "A.start_date";
//                    $temp = addslashes($this->s_keyword);
//                    break;
            }
            
            $this->q_keyword = "AND $column like '$temp'";

            if($this->s_kind == "") {
            
                $temp = addslashes("%".$this->s_keyword) . "%";
//                $this->q_keyword = "AND (B.company_name like '$temp' OR B.contact_name like '$temp' or A.desired_start_date like '$temp' OR A.start_date like '$temp')";
                $this->q_keyword = "AND (B.company_name like '$temp' OR B.contact_name like '$temp' or B.user_id like '$temp' )";
            }
        }

        $this->init();
    }

    private function init()
    {

        $count_sql = "SELECT count(*) as cnt FROM ad_payments A
                      join community_car_dealers B ON A.listing_id = B.community_car_dealers_id                        
                      left join users D ON A.user_id = D.user_id
                      where A.section_type = 4
                        {$this->q_is_active}  {$this->q_is_modify_yn} {$this->q_is_approved}
                       {$this->q_state_code}  {$this->q_city_name} {$this->q_has_active_advertisement} {$this->q_keyword}";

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

        $row_sql = "    SELECT A.*, B.community_car_dealers_id, 
                               B.logo_url, B.main_image_url,B.company_name, B.state_code, B.city_name, B.contact_name, B.is_approved ,
                               case when B.has_active_advertisement = 1 then 'Yes' else 'No' end as has_active_advertisement,
                               case when B.is_modify_yn = 1 then  'Yes' else 'No' end  as is_modify_yn 
                        FROM ad_payments A
                        join community_car_dealers B ON A.listing_id = B.community_car_dealers_id  
                        left join users D ON A.user_id = D.user_id
                        where A.section_type = 4
                        {$this->q_is_active}  {$this->q_is_modify_yn} {$this->q_is_approved}
                        {$this->q_state_code}  {$this->q_city_name} {$this->q_has_active_advertisement} {$this->q_keyword}
                        order by A.created_at desc";

        $row_sql .= " Limit " . $pagination->limit_regno . ", " . $pagination->page_set;

        $this->db->query($row_sql);
//        saveLog("sql" , $row_sql);
        $this->make_data();

        $this->navigation_text = "Total(" . number_format($pagination->getTotal(), 0) . ") [Page : " . number_format($this->page, 0) . "/" . number_format($pagination->getTotalPage(), 0) . "]";
    }

    private function make_data()
    {

        $i = 0;

        $no = $this->no;

        while ($row = $this->db->fetch()) {
            $link = "vehicle_dealer_pay_view.php?ad_payments_id=" . $row->ad_payments_id;
//            $is_active_img = "no-active";
//            if ($row->is_approved == "1") {
//                $is_active_img = "completed";
//            }
            $is_active_img = "no-active";
            if($row->is_active == "1") $is_active_img = "completed";

            $is_approved_img = "no-active";
            if($row->is_approved == "1") $is_approved_img = "completed";

            $logo_img = "/images/blank.png";
            if ($row->logo_url != "") {
                $logo_img = $this->define_val->IMG_PROTECT . "?c=community&cc=vehicle_dealer&d=logo&s=" . $row->community_car_dealers_id;
            }

            $dealer_img = "/images/blank.png";
            if ($row->main_image_url != "") {
                $dealer_img = $this->define_val->IMG_PROTECT . "?c=community&cc=vehicle_dealer&d=main&s=" . $row->community_car_dealers_id;
            }


            $this->loop[$i] = array(
                'T_NO' => $row->ad_payments_id,
                'T_LINK' => $link,
                'T_LOGO_IMG' => $logo_img,
                'T_DEALER_IMG' => $dealer_img,
                'T_LISTING_ID' => $row->listing_id,
                'T_COMPANY_NAME' => $row->company_name,
                'T_LOCATION' => $row->city_name . "," . $row->state_code,
                'T_CONTACT_NAME' => $row->contact_name,
                'T_IS_PAID' => $row->is_paid,
                'T_PAYMENT_AMOUNT' => number_format($row->payment_amount, 2),
                'T_START_DATE' => DATETOSTRING_USA($row->start_date, "/"),
                'T_END_DATE' =>  DATETOSTRING_USA($row->end_date, "/"),
                'T_APPROVED_IMG' => $is_approved_img,
                'T_IS_APPROVED' => ARRAY_RETURN($this->define_val->DEFINE_is_approved, $row->is_approved),
                'T_HAS_ACTIVE_ADVERTISEMENT' => $row->has_active_advertisement,
                'T_IS_MODIFY_YN' => $row->is_modify_yn,
                'T_ACTIVE_IMG' => $is_active_img,
                'T_IS_ACTIVE' => ARRAY_RETURN($this->define_val->DEFINE_is_active, $row->is_active),
                'T_DESIRED_START_DATE' => DATETOSTRING_USA($row->desired_start_date, "/"),
                'T_CREATE_AT' => DATETOSTRING_USA2($row->created_at,"/")
            );

            $i++;
            $no--;
        }
    }
}
