<!-- INCLUDE FILE '../include/header.php' -->

     <!--  youtube -->
        <div id="uc-youtube-modal" data-uc-modal="overlay: true">
            <div class="uc-modal-dialog lg:max-w-900px bg-white text-dark">
                <button class="uc-modal-close-default p-0 icon-3 btn border-0 hover:text-primary hover:rotate-90 duration-150 transition-all" type="button" style="z-index: 10;">
                    <i class="unicon-close"></i>
                </button>
                <div class="panel vstack justify-center items-center gap-0">
                    <div class="ratio ratio-16x9 w-100">
                        <div id="youtube-player-container">
                        </div>
                    </div>
                </div>
            </div>
        </div>
 

      <!-- Section start -->
            <div class="section panel overflow-hidden-x">
                <div class="section-outer panel">
                    <div class="max-w-xl">
                        <div class="section-inner panel vstack gap-1">
                            <div class="block-header panel text-center">
                                 <div class="head_title">
					         <!--      <h3 class="h5 lg:h5 m-0 fw-bolder">MadangN <span style="color:#b81c1c;">홈</span></h3> -->
                                     <h3 class="h5 lg:h5 m-0 fw-bolder"> <span style="color:#b81c1c;"></span></h3>
					              <div><a href="javascript:false;" onclick="GO_SORT(this,'newest');" class="text-none fs-6 fw-semibold nactive">최신순</a> &nbsp; <a href="javascript:false;" onclick="GO_SORT(this,'view');" class="text-none fs-6 fw-semibold">인기순</a></div>
					             </div>
                            </div>
                            <input type="hidden" name="h_category_1" id="h_category_1" value="madangntv">
                            <input type="hidden" name="h_category_2" id="h_category_2" value="miburi">
                            <input type="hidden" name="h_sort" value="newest">
							<div class="youtube_cate text-gray-500 fw-medium gap-2 lg:gap-3">
                               <a href="javascript:false;" onclick="GO_SECTION('miburi');" id="miburi" class="text-none nactive">미부리</a>
							   <a href="javascript:false;" onclick="GO_SECTION('nowusa');" id="nowusa" class="text-none">지금 미국</a>
							   <a href="javascript:false;" onclick="GO_SECTION('cafe');" id="cafe" class="text-none">미국 지식 카페</a>
							   <a href="javascript:false;" onclick="GO_SECTION('people');" id="people" class="text-none">보통이 아닌 사람들</a>
							   <a href="javascript:false;" onclick="GO_SECTION('heart');" id="heart" class="text-none">마음아 왜이래</a>
							   <a href="javascript:false;" onclick="GO_SECTION('mshorts');" id="mshorts" class="text-none">마당엔 쇼츠</a>
                                <a href="javascript:false;" onclick="GO_SECTION('rogg');" id="rogg" class="text-none nactive">ROGG</a>
							</div>
                            <div class="block-content panel">
                                <div class="row child-cols-6 md:child-cols-4 xl:child-cols-4 g-2" id="result_movie">


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section end -->

<script>

    var g_section = '{{T_SECTION}}';
</script>
<script defer src="/js/libs/jquery.min.js"></script>
<script defer src="/js/youtube/youtube_common.js"></script>
<script defer src="/js/iibiz_common.js"></script>
<script>
    if (window.location.search.includes('section=')) {
        // 주소창의 ?section=nowusa 부분을 제거하고 /youtube/madangn.php 만 남김
        const cleanUrl = window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
    }
</script>
<!-- INCLUDE FILE '../include/footer.php' -->