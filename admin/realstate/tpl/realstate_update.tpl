<!-- INCLUDE FILE '../include/header.php' -->

<link rel="stylesheet" href="../css/iibiz_form.css"/>
<style>
.field-name {
    font-size: 0.9em;
    color: #555e6e;
    font-weight: 600;
    letter-spacing: 0;
}
#listing_contract_date {
    background: #ffffff;
    color: #1e2330;
    cursor: pointer;
}
</style>

<form name="formp" id="formp" action="ajax/ajax_realstate_process.php" method="post" enctype="multipart/form-data">

    <input type="hidden" name="ac" value="realstate_update">
    <input type="hidden" name="id" value="{{T_ID}}">

    <div class="row mt-2">
        <div class="col">

            <!-- 매물 배너 -->
            <div class="detail-card">
                <div class="detail-company-banner">
                    <div class="detail-company-avatar"></div>
                    <div>
                        <div class="detail-company-name">{{T_UNPARSED_ADDRESS}}</div>
                        <div class="detail-company-meta">부동산 매물 수정 정보</div>
                    </div>
                </div>
            </div>

            <!-- 매물 기본 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">매물 기본 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">매물 고유 KEY <span class="field-name">(listing_key)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="listing_key"
                                   id="listing_key"
                                   value="{{T_LISTING_KEY}}"
                                   readonly>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">MLS 번호 <span class="field-name">(listing_id)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="listing_id"
                                   id="listing_id"
                                   value="{{T_LISTING_ID}}"
                                   readonly>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">표준 상태 <span class="field-name">(standard_status)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="standard_status"
                                    id="standard_status">
                                {{SELECT_STANDARD_STATUS}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">MLS 내부 상태 <span class="field-name">(mls_status)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="mls_status"
                                   id="mls_status"
                                   value="{{T_MLS_STATUS}}"
                                   readonly>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">부동산 타입(*) <span class="field-name">(property_type)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="property_type"
                                    id="property_type"
                                    onchange="GET_PROPERTY_TYPE_SUB_NEW();" required>
                                {{S_SELECT_PROPERTY_TYPE}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">세부 타입 <span class="field-name">(property_sub_type)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="property_sub_type"
                                    id="property_sub_type">
                                {{S_SELECT_PROPERTY_SUB_TYPE}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">특수 판매 조건 <span class="field-name">(special_listing_conditions)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="special_listing_conditions"
                                   id="special_listing_conditions"
                                   value="{{T_SPECIAL_LISTING_CONDITIONS}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">임대 기간 조건 <span class="field-name">(lease_term)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="lease_term"
                                   id="lease_term"
                                   value="{{T_LEASE_TERM}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 가격 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">가격 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">현재 등록 가격(*) <span class="field-name">(list_price)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="list_price"
                                   id="list_price"
                                   value="{{T_LIST_PRICE}}"
                                   required>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">최초 등록 가격 <span class="field-name">(original_list_price)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="original_list_price"
                                   id="original_list_price"
                                   value="{{T_ORIGINAL_LIST_PRICE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">실거래 완료 가격 <span class="field-name">(close_price)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="close_price"
                                   id="close_price"
                                   value="{{T_CLOSE_PRICE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">HOA 월 관리비 <span class="field-name">(association_fee)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="association_fee"
                                   id="association_fee"
                                   value="{{T_ASSOCIATION_FEE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">HOA 납부 주기 <span class="field-name">(association_fee_frequency)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="association_fee_frequency"
                                    id="association_fee_frequency">
                                {{SELECT_ASSOCIATION_FEE_FREQUENCY}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">HOA 포함 항목 <span class="field-name">(association_fee_includes)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="association_fee_includes"
                                   id="association_fee_includes"
                                   value="{{T_ASSOCIATION_FEE_INCLUDES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">연간 재산세 <span class="field-name">(tax_annual_amount)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="tax_annual_amount"
                                   id="tax_annual_amount"
                                   value="{{T_TAX_ANNUAL_AMOUNT}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 임대 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">임대 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">임대 금액 <span class="field-name">(lease_amount)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="lease_amount"
                                   id="lease_amount"
                                   value="{{T_LEASE_AMOUNT}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">임대 금액 주기 <span class="field-name">(lease_amount_frequency)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="lease_amount_frequency"
                                    id="lease_amount_frequency">
                                {{SELECT_LEASE_AMOUNT_FREQUENCY}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">임대료 포함 항목 <span class="field-name">(rent_includes)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="rent_includes"
                                   id="rent_includes"
                                   value="{{T_RENT_INCLUDES}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 주소 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">주소 정보</div>
                <div class="detail-grid">
                    <div class="detail-field full">
                        <div class="detail-field-label">전체 주소 <span class="field-name">(unparsed_address)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="unparsed_address"
                                   id="unparsed_address"
                                   value="{{T_UNPARSED_ADDRESS}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도로명 번호 <span class="field-name">(street_number)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="street_number"
                                   id="street_number"
                                   value="{{T_STREET_NUMBER}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도로명 이름 <span class="field-name">(street_name)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="street_name"
                                   id="street_name"
                                   value="{{T_STREET_NAME}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도로명 접미사 <span class="field-name">(street_suffix)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="street_suffix"
                                   id="street_suffix"
                                   value="{{T_STREET_SUFFIX}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도시 <span class="field-name">(city)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="city"
                                    id="city">
                                {{S_SELECT_CITY}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">주 <span class="field-name">(state_or_province)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="state_or_province"
                                    id="state_or_province"
                                    onchange="GET_CITY_NAME();">
                                {{S_SELECT_STATE_CODE}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">우편번호 <span class="field-name">(postal_code)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="postal_code"
                                   id="postal_code"
                                   value="{{T_POSTAL_CODE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">카운티(*) <span class="field-name">(county_or_parish)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="county_or_parish"
                                    id="county_or_parish"
                                    required>
                                {{S_SELECT_COUNTY_OR_PARISH}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">위도 <span class="field-name">(latitude)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="latitude"
                                   id="latitude"
                                   value="{{T_LATITUDE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">경도 <span class="field-name">(longitude)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="longitude"
                                   id="longitude"
                                   value="{{T_LONGITUDE}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 매물 상세 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">매물 상세 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">침실 수 <span class="field-name">(bedrooms_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="bedrooms_total"
                                   id="bedrooms_total"
                                   value="{{T_BEDROOMS_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">욕실 수 (전체) <span class="field-name">(bathrooms_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="bathrooms_total"
                                   id="bathrooms_total"
                                   value="{{T_BATHROOMS_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">풀 욕실 <span class="field-name">(bathrooms_full)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="bathrooms_full"
                                   id="bathrooms_full"
                                   value="{{T_BATHROOMS_FULL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">반 욕실 <span class="field-name">(bathrooms_half)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="bathrooms_half"
                                   id="bathrooms_half"
                                   value="{{T_BATHROOMS_HALF}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">실내 거주면적(*) <span class="field-name">(living_area)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="living_area"
                                   id="living_area"
                                   value="{{T_LIVING_AREA}}"
                                   required>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">건물 전체면적 <span class="field-name">(building_area_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="building_area_total"
                                   id="building_area_total"
                                   value="{{T_BUILDING_AREA_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">대지면적 (sqft) <span class="field-name">(lot_size_sqft)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="lot_size_sqft"
                                   id="lot_size_sqft"
                                   value="{{T_LOT_SIZE_SQFT}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">대지면적 (acres) <span class="field-name">(lot_size_acres)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="lot_size_acres"
                                   id="lot_size_acres"
                                   value="{{T_LOT_SIZE_ACRES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">대지 특징 <span class="field-name">(lot_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="lot_features"
                                   id="lot_features"
                                   value="{{T_LOT_FEATURES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">건축 연도 <span class="field-name">(year_built)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="year_built"
                                   id="year_built"
                                   value="{{T_YEAR_BUILT}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">층수 구분 <span class="field-name">(levels)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="levels"
                                   id="levels"
                                   value="{{T_LEVELS}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">총 층수 <span class="field-name">(stories_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="stories_total"
                                   id="stories_total"
                                   value="{{T_STORIES_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">단지명 <span class="field-name">(subdivision_name)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="subdivision_name"
                                   id="subdivision_name"
                                   value="{{T_SUBDIVISION_NAME}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">부동산 상태 <span class="field-name">(property_condition)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="property_condition"
                                   id="property_condition"
                                   value="{{T_PROPERTY_CONDITION}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">용도 지역 <span class="field-name">(zoning)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="zoning"
                                   id="zoning"
                                   value="{{T_ZONING}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">용도 지역 설명 <span class="field-name">(zoning_description)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="zoning_description"
                                   id="zoning_description"
                                   value="{{T_ZONING_DESCRIPTION}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 주차 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">주차 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">지붕 있는 주차 공간 수 <span class="field-name">(covered_spaces)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="covered_spaces"
                                   id="covered_spaces"
                                   value="{{T_COVERED_SPACES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">차고 공간 수 <span class="field-name">(garage_spaces)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="garage_spaces"
                                   id="garage_spaces"
                                   value="{{T_GARAGE_SPACES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">카포트 여부 <span class="field-name">(carport_yn)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="carport_yn"
                                    id="carport_yn">
                                {{SELECT_CARPORT_YN}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">카포트 공간 수 <span class="field-name">(carport_spaces)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="carport_spaces"
                                   id="carport_spaces"
                                   value="{{T_CARPORT_SPACES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">오픈 주차 공간 수 <span class="field-name">(open_parking_spaces)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="open_parking_spaces"
                                   id="open_parking_spaces"
                                   value="{{T_OPEN_PARKING_SPACES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">지붕 없는 주차 공간 <span class="field-name">(uncovered_spaces)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="uncovered_spaces"
                                   id="uncovered_spaces"
                                   value="{{T_UNCOVERED_SPACES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">총 주차 공간 수 <span class="field-name">(parking_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="parking_total"
                                   id="parking_total"
                                   value="{{T_PARKING_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">기타 <span class="field-name">(realestate_listingcol)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="realestate_listingcol"
                                   id="realestate_listingcol"
                                   value="{{T_REALESTATE_LISTINGCOL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">주차 특징 <span class="field-name">(parking_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="parking_features"
                                   id="parking_features"
                                   value="{{T_PARKING_FEATURES}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 내부 시설 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">내부 시설 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">가전/주방기기 <span class="field-name">(appliances)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="appliances"
                                   id="appliances"
                                   value="{{T_APPLIANCES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">세탁 시설 <span class="field-name">(laundry_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="laundry_features"
                                   id="laundry_features"
                                   value="{{T_LAUNDRY_FEATURES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">수영장 <span class="field-name">(pool_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="pool_features"
                                   id="pool_features"
                                   value="{{T_POOL_FEATURES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">냉방 <span class="field-name">(cooling)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="cooling"
                                   id="cooling"
                                   value="{{T_COOLING}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">난방 <span class="field-name">(heating)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="heating"
                                   id="heating"
                                   value="{{T_HEATING}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">보안 시설 <span class="field-name">(security_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="security_features"
                                   id="security_features"
                                   value="{{T_SECURITY_FEATURES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">내부 특징 <span class="field-name">(interior_features)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="interior_features"
                                   id="interior_features"
                                   value="{{T_INTERIOR_FEATURES}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 유틸리티 / 도로 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">유틸리티 / 도로 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">수원 <span class="field-name">(water_source)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="water_source"
                                   id="water_source"
                                   value="{{T_WATER_SOURCE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">하수 시설 <span class="field-name">(sewer)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="sewer"
                                   id="sewer"
                                   value="{{T_SEWER}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">유틸리티 <span class="field-name">(utilities)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="utilities"
                                   id="utilities"
                                   value="{{T_UTILITIES}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도로 접면 유형 <span class="field-name">(road_frontage_type)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="road_frontage_type"
                                   id="road_frontage_type"
                                   value="{{T_ROAD_FRONTAGE_TYPE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">도로 포장 유형 <span class="field-name">(road_surface_type)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="road_surface_type"
                                   id="road_surface_type"
                                   value="{{T_ROAD_SURFACE_TYPE}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 상업용 / 수익용 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">상업용 / 수익용 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">사업 유형 <span class="field-name">(business_type)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="business_type"
                                   id="business_type"
                                   value="{{T_BUSINESS_TYPE}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">총 유닛 수 <span class="field-name">(units_total)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="units_total"
                                   id="units_total"
                                   value="{{T_UNITS_TOTAL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">건물 수 <span class="field-name">(number_of_buildings)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="number_of_buildings"
                                   id="number_of_buildings"
                                   value="{{T_NUMBER_OF_BUILDINGS}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">개발 현황 <span class="field-name">(development_status)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="development_status"
                                   id="development_status"
                                   value="{{T_DEVELOPMENT_STATUS}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">총수입 <span class="field-name">(gross_income)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="gross_income"
                                   id="gross_income"
                                   value="{{T_GROSS_INCOME}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">순영업이익 <span class="field-name">(net_operating_income)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="net_operating_income"
                                   id="net_operating_income"
                                   value="{{T_NET_OPERATING_INCOME}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">운영 비용 <span class="field-name">(operating_expense)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="operating_expense"
                                   id="operating_expense"
                                   value="{{T_OPERATING_EXPENSE}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 매물 설명 -->
            <div class="detail-card">
                <div class="detail-section-label">매물 설명</div>
                <div class="detail-grid">
                    <div class="detail-field full">
                        <div class="detail-field-label">공개 설명 <span class="field-name">(public_remarks)</span></div>
                        <div class="detail-field-value">
                            <textarea class="detail-form-control"
                                      rows="5"
                                      name="public_remarks"
                                      id="public_remarks">{{T_PUBLIC_REMARKS}}</textarea>
                        </div>
                    </div>
                    <div class="detail-field full">
                        <div class="detail-field-label">내부 메모 <span class="field-name">(private_remarks)</span></div>
                        <div class="detail-field-value">
                            <textarea class="detail-form-control"
                                      rows="5"
                                      name="private_remarks"
                                      id="private_remarks">{{T_PRIVATE_REMARKS}}</textarea>
                        </div>
                    </div>
                    <div class="detail-field full">
                        <div class="detail-field-label">매물 소개 정보(*) <span class="field-name">(agent_comment)</span></div>
                        <div class="detail-field-value">
                            <textarea class="detail-form-control"
                                      rows="8"
                                      name="agent_comment"
                                      id="agent_comment" required>{{T_AGENT_COMMENT}}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 날짜 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">날짜 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">리스팅 계약 시작일(*) <span class="field-name">(listing_contract_date)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="listing_contract_date"
                                   id="listing_contract_date"
                                   value="{{T_LISTING_CONTRACT_DATE}}"
                                   readonly>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">시장 최초 공개일 <span class="field-name">(on_market_date)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="on_market_date"
                                   id="on_market_date"
                                   value="{{T_ON_MARKET_DATE}}"
                                   placeholder="MM/DD/YYYY"
                                   autocomplete="off">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">거래 완료일 <span class="field-name">(close_date)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="close_date"
                                   id="close_date"
                                   value="{{T_CLOSE_DATE}}"
                                   placeholder="MM/DD/YYYY"
                                   autocomplete="off">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">시장 노출 일수 <span class="field-name">(days_on_market)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="days_on_market"
                                   id="days_on_market"
                                   value="{{T_DAYS_ON_MARKET}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 학군 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">학군 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">고등학교 학군 <span class="field-name">(high_school_district)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="high_school_district"
                                   id="high_school_district"
                                   value="{{T_HIGH_SCHOOL_DISTRICT}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">초등학교 <span class="field-name">(elementary_school)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="elementary_school"
                                   id="elementary_school"
                                   value="{{T_ELEMENTARY_SCHOOL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">중학교 <span class="field-name">(middle_or_junior_school)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="middle_or_junior_school"
                                   id="middle_or_junior_school"
                                   value="{{T_MIDDLE_OR_JUNIOR_SCHOOL}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">고등학교 <span class="field-name">(high_school)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="high_school"
                                   id="high_school"
                                   value="{{T_HIGH_SCHOOL}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 에이전트 / 오피스 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">에이전트 / 오피스 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">리스팅 에이전트 KEY <span class="field-name">(list_agent_key)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="list_agent_key"
                                   id="list_agent_key"
                                   value="{{T_LIST_AGENT_KEY}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">바이어 에이전트 KEY <span class="field-name">(buyer_agent_key)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="buyer_agent_key"
                                   id="buyer_agent_key"
                                   value="{{T_BUYER_AGENT_KEY}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">리스팅 오피스 KEY <span class="field-name">(list_office_key)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="list_office_key"
                                   id="list_office_key"
                                   value="{{T_LIST_OFFICE_KEY}}">
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">바이어 오피스 KEY <span class="field-name">(buyer_office_key)</span></div>
                        <div class="detail-field-value">
                            <input type="text"
                                   class="detail-form-control"
                                   name="buyer_office_key"
                                   id="buyer_office_key"
                                   value="{{T_BUYER_OFFICE_KEY}}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 관리 정보 -->
            <div class="detail-card">
                <div class="detail-section-label">관리 정보</div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <div class="detail-field-label">인터넷 전체 매물 공개 <span class="field-name">(internet_entire_listing_display_yn)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="internet_entire_listing_display_yn"
                                    id="internet_entire_listing_display_yn">
                                {{SELECT_INTERNET_ENTIRE_LISTING_DISPLAY_YN}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">인터넷 주소 공개 <span class="field-name">(internet_address_display_yn)</span></div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="internet_address_display_yn"
                                    id="internet_address_display_yn">
                                {{SELECT_INTERNET_ADDRESS_DISPLAY_YN}}
                            </select>
                        </div>
                    </div>
                    <div class="detail-field">
                        <div class="detail-field-label">is_active</div>
                        <div class="detail-field-value">
                            <select class="detail-form-control"
                                    name="is_active"
                                    id="is_active">
                                {{SELECT_IS_ACTIVE}}
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 이미지 -->
            <div class="detail-card">
                <div class="detail-section-label">매물 이미지</div>

                <div class="detail-grid">

                    <!-- LOOP START 'IMAGE_LIST' -->
                    <div class="detail-field">

                        <div class="detail-field-label">
                            이미지 (순서: {{IMAGE_LIST.T_IMAGE_ORDER}} / 20){{IMAGE_LIST.T_IMAGE_PRIMARY}}
                        </div>

                        <div class="detail-field-value bimg">
                            {{IMAGE_LIST.T_IMAGE_URL}}
                            {{IMAGE_LIST.T_DEL_IMAGE_URL}}
                        </div>

                        <div class="fileupload fileupload-new mt-1"
                             data-provides="fileupload">

                            <div class="input-append">

                                <div class="uneditable-input">
                                    <i class="fas fa-file fileupload-exists"></i>
                                    <span class="fileupload-preview"></span>
                                </div>

                                <span class="btn btn-default btn-file">
                                    <span class="fileupload-exists">Change</span>
                                    <span class="fileupload-new">Upload</span>

                                    <input type="file"
                                           name="image_url_{{IMAGE_LIST.T_IMAGE_ID}}"
                                           accept=".jpg, .jpeg, .png, .gif">
                                </span>

                                928x618, jpg, png, gif 가능 / 2 MB 이하

                                <a href="#"
                                   class="btn btn-default fileupload-exists"
                                   data-dismiss="fileupload">
                                    Remove
                                </a>

                            </div>

                        </div>

                    </div>
                    <!-- LOOP END 'IMAGE_LIST' -->

                </div>
            </div>

        </div>
    </div>


    <!-- 버튼 -->
    <div class="d-flex gap-2 justify-content-between mt-2">

        <div>
            <a href="realstate_list.php"
               class="cancel-button btn btn-light btn-px-4 py-3 border font-weight-semibold text-color-dark text-3">
                목록
            </a>
        </div>

        <div class="d-flex gap-2">

            <button type="submit"
                    class="delete-button btn btn-primary btn-px-4 py-3 d-flex align-items-center font-weight-semibold line-height-1">

                <i class="bx bx-save text-4 me-2"></i>
                수정완료

            </button>

        </div>

    </div>

</form>


<script src="../vendor/jquery/jquery.js"></script>
<script src="../js/realstate/realstate_update.js"></script>
<script src="../js/youtube/iibiz_common.js"></script>
<script src="/js/js.cookie.min.js"></script>
<script src="/js/multi_select.js"></script>
<script src="/js/libs/jquery.mask.js"></script>

<!-- INCLUDE FILE '../include/footer.php' -->
