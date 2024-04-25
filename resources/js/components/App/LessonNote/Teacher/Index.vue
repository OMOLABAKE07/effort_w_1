<template>
  <div>
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">
              Teacher LessonNote
            </li>
          </ol>
        </nav>
        <div class="card mb-3">
          <div class="card-body py-1">
            <div class="row py-1">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Term</span>
                  </div>
                  <select class="form-control custom-select"
                   >
                    <option value="">-- Select Term --</option>
                    <option >
                     
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Prog.</span>
                  </div>
                  <select class="form-control custom-select"
                    >
                    <option value="">--Select Programme--</option>
                    <option >
                   
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-2 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" >
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <!-- <span class="input-group-text" v-else>Class</span> -->
                  </div>
                  <select class="form-control custom-select"
                   >
                    <option value="">-- Select Class --</option>
                    <option >
                    
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" >
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <!-- <span class="input-group-text" v-else>Subject</span> -->
                  </div>
                  <select class="form-control custom-select" >
                    <option value="">-- Select Subject --</option>
                    <option >
                    
                    </option>
                  </select>
                </div>
              </div>
              <div class="btn-actions-pane-right mr-1">
                <button class="btn btn-sm btn-alternate">
                  FETCH
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
         
          <div class="col-md-9">
            <!-- <div class="alert alert-warning text-center" v-if="!filter.sessTermId ||
              !filter.progId ||
              !filter.subjectId ||
              !filter.classDescId
              ">
              <i class="fas fa-info-circle"></i>
              <b>Select all filters to fetch the weekly topic and assessment.</b>
            </div> -->

            <div class=" button-container mt-2 mr-2" >
              <button class="mobile-toggle-button btn-success btn-sm">Weekly Topic</button>
            </div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card mx-auto mb-3" style="width: 70% !important;">
              <div class="p-2 m-4 mobile-dropdown-content">
                <div class="">
                  <div style="background-color: #0B6914;" class="p-3 text-center">
                    <h1 style="font-size:15px; color: white;">Weekly Topic</h1>
                  </div>
                  <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                    <p style="font-size:12px;"><span style="color: black; font-weight: 700;">Note:</span>
                      Click on each button to view weekly topic and assessment.
                    </p>
                  </div>

                  <div class="p-2">
                    <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between";>
                      <span class="btn" style="font-weight: 700; font-size: 15px;">
                        
                      </span>
                      <span class="text-right pt-1 pr-2">
                        <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                      </span>
                      
                    </div>
                  </div>

                </div>
              </div>
            </div>
            <div class="row card ml-0 mb-4" style="border-bottom: 1px solid #dddddd !important">
              <div class="">
                  <div class="px-3 py-lg-1 py-md-1 py-2" style="background-color: #038700">
                    <div class="row">
                      <div class="col-8">
                        <span class="text-sm" style="font-size:20px; font-weight: 700; color: #fff;">
                            : <strong>Topic</strong>
                        </span>
                      </div>
                      <div class="col-4 text-right">
                        <!-- <span style=" font-size: 13px; color: black; background-color: #FDFEF4;" class="btn"
                          @click="goBack">
                          <i class="fa fa-arrow-left mr-2"></i> Back
                        </span> -->
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row mt-lg-2 mt-2 mt-sm-1">
                      <div class="col-md-7">
                        <div class="" style="background-color: transparent !important">
                          <div class="p-3 mt-2">
                            <div  class="mb-3">

                              <div variant="primary"
                                class="p-2 mb-4 d-flex justify-content-between" style="
                                      font-size: 15px;
                                      font-weight: 800;
                                      background-color: #b4cd93 !important;
                                      border-bottom: none !important; 
                                      border-radius: 5px;
                                    ">
                                <div class="d-flex ">
                                  <div class="d-flex my-auto">
                                    <div class="mr-2"><img src="/images/Vector_icon.png" class="image-fluid"
                                        style="width: 23px; height: auto;" alt="" /></div>
                                    <div class="text-capitalize" style="color: #000000 !important">Topic:</div>
                                  </div>
                                  <div style="color: #000000 !important; font-size: 13px;" class="pl-md-3 text-sm w-80">
                                    
                                  </div>
                                </div>
                                <div class="float-left mr-2 my-auto">
                                  <span 
                                    class="fa fa-angle-up ml-auto float-right mr-2" style="
                                          font-weight: 800 !important;
                                          font-size: 23px; ">
                                  </span>
                                  <span class="fa fa-angle-down ml-auto float-right mr-2"
                                    style="
                                          font-weight: 800 !important;
                                          font-size: 23px;
                                        ">
                                  </span>
                                </div>
                              </div>
                              <template >
                                <b-collapse  class="mt-2"
                                  >
                                  <b-card>
                                    <p class="card-text lesson p-2" style="color: #000000 !important">
                                      <template >
                                        <inertia-link
                                          
                                          style="text-decoration: none;">
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                            :
                                          </strong>&nbsp;
                                          <span style="font-weight: 400 !important"></span>
                                        </inertia-link>
                                      </template>
                                      <!-- <template v-else>
                                        <strong style="color: #000000 !important">Sub-Topic &nbsp; 
                                          :</strong>&nbsp;
                                        <span style="font-weight: 400 !important"></span>
                                      </template> -->
                                    </p>
                                  </b-card>
                                </b-collapse>
                              </template>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <div  class="card mt-4 mt-lg-5 mt-md-5 shadow-md"
                          style="
                                border-radius: 13px !important;
                                background-color: #fafffc !important;
                              ">
                          <div class="card-body card_hover">
                            <div >
                              <inertia-link
                                
                                style="text-decoration: none;">
                                <div class="row">
                                  <div class="ml-2 mb-3" style="background-color: #0a6914 !important;
                                        border-radius: 10px;
                                        color: white;
                                        font-weight: 500;">
                                    <div class="px-3 py-2">
                                      <span>
                                        
                                      </span>
                                    </div>
                                  </div>
                                  <div class="col-md-12 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                    <div class="" style="margin-left:33px">
                                      <img style="
                                              font-weight: 700 !important; width: 23px; height: auto;
                                            " src="/images/Assessment.png" alt="" class="image-fluid mr-2" />
                                      <span style="
                                              font-weight: 700;
                                              font-size: 600;
                                              color: #000000;
                                            ">
                                        Week Assessment:
                                      </span>
                                    </div>
                                  </div>
                                </div>
                              </inertia-link>
                            </div>
                          <!-- <div v-else>
                              <div class="row">
                                <div class="ml-2 mb-3" style="background-color: #0a6914 !important;
                                        border-radius: 10px;
                                        color: white;
                                        font-weight: 500;">
                                  <div class="px-3 py-2">
                                    <span>
                                  
                                    </span>
                                  </div>
                                </div>
                                <div class="col-md-12 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                  <div class="" style="margin-left:33px">
                                    <img style="
                                              font-weight: 700 !important; width: 23px; height: auto;
                                            " src="/images/Assessment.png" alt="" class="image-fluid mr-2" />
                                    <span style="
                                              font-weight: 700;
                                              font-size: 600;
                                              color: #000000;
                                            ">
                                      Week Assessment:
                                    </span>
                                  </div>
                                </div>
                              </div> -->
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>

          <div class="col-md-3 large-dropdown-content">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div style="background-color: #0B6914;" class="p-2 text-center">
              <h1 style="font-size:15px; font-weight: 700; color: white;">Weekly Topic</h1>
            </div>
            <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
              <p style="font-size:12px;">
                <span style="color: black; font-weight: 700;">Note:</span> Click on each button to view weekly topic and assessment.
              </p>
            </div>

            <div class="card p-2 scroll-area-lg">

              <div class="">

                <div style=" background-color: #D6DBD4;" class="mb-1 mx-2 d-flex justify-content-between"
                  >
                  <span class="btn" style="font-weight: 700; font-size: 13px;">
                  
                  </span>
                  <span  class="text-right pr-2 pt-1">
                    <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                  </span>

                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
 
</template>
    
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
// import Pagination from "@/AppLayouts/Components/Pagination";

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

export default {
   
    props: ["data"],
    components: {
        PageTitle,
        VueElementLoading,
        Spinner,
        // Pagination,
       
        "font-awesome-icon": FontAwesomeIcon,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: false,
            heading: "Revenue",
            subheading: "Manage Online Revenue",
            icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            Revenue_data: {},
        };
    },
    methods: {},

    mounted: function () { },
};
</script>
  <style scoped lang="scss">
  
    .card-hover {
  
      &:hover {
        background-color: #e6ffe6;
        // background-color: #e6f7ff;
      }
    }
  
  </style>