<template>
  <div>
  
      <div>
          <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
  
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
              Settlements  &nbsp;
              <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover target="sche"
                        :placement="'right'"
                        title="Payment Schedule"
                        triggers="hover focus"
                        :content="'Allows you to check all settlements made'">
              </b-popover>
            </div>
            <!-- <div class="btn-actions-pane-right">
              <button class="btn btn-md btn-focus float-right" type="button" @click="$bvModal.show('add-paynamet')">
                <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                  <span>Add Payment Name</span>
              </button>
            </div> -->
          </div>
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
          <div class="card-body">
            <div class="row mt-3">
              <div class="col-md-8 mb-4" >
                <SettlementRatio />
              </div>
              <div class="col-md-4 ">
                <div class="mb-4 p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>Today:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 600, 000
                  </div>
                </div>
                <div class="mb-4 p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Week:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 600, 000
                  </div>
                </div>
                <div class="mb-4 p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Month:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 600, 000
                  </div>
                </div>
                <div class="p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Year:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 600, 000
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-4 ">
              <div class="col-md-9">
                <div class="row settlement-input">
                  <div class="col-md-2 mb-3">
                    <input class="form-control " type="text" placeholder="Revenue Name">
                  </div>
                  <div class="col-md-2 mb-3">
                    <select class="form-control  custom-select" >
                        <option value=""><i>Settl. Bank</i></option>
                    </select>
                  </div>
                  <div class="col-md-2 mb-3">
                    <select class="form-control  custom-select" >
                        <option value=""><i>Status</i></option>
                    </select>
                  </div>
                  <div class=" col-md-2 d-flex flex-column mb-3" style="position:relative">
                    <div  style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                    <input type="date" class="form-control">
                  </div>
                  <div class=" col-md-2 d-flex flex-column mb-3" style="position:relative">
                    <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                    <input type="date" class="form-control">
                  </div>
                  <div class="col-md-2 col-sm-12 mb-2">
                    <button class="btn btn-primary px-4" style="border-radius:10px; font-size: 18px;
                    background-color: rgba(75, 79, 179, 0.8);">
                    <i>Search</i>
                    </button>
                  </div>
                </div>
              </div>
              <div class="col-md-1"></div>
              <div class="col-md-2 d-flex justify-content-end mb-3" >
                <button class="btn btn-primary px-2" style="border-radius:10px; font-size: 18px;"><i>Export</i></button>
              </div>
            </div>

            <div class="mt-5 settlement">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr class="text-center" style="color:#000000; font-weight: 600; font-size: 12px;">
                      <th class="px-4">Date</th>
                      <th class="px-4">Revenue</th>
                      <th class="px-4">No. of Transaction</th>
                      <th class="px-4">Amount Sett.</th>
                      <th class="px-4">Settlement Bank</th>
                      <th class="px-4">Time</th>
                      <th class="px-4">Total Settlement</th>
                    </tr>
                    
                  </thead>
                  <tbody>
                    <tr class="text-center">
                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                        20-04-2023
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>School Fee</div>
                        <div>School Fee</div>
                        <div>School Fee</div>
                        <div>School Fee</div>
                      </td>
                      <td style="line-height: 20px; font-weight: 600; font-size: 12px;">
                        <div> <a href="" style="color:#182a6d; font-weight:700">13 </a><span class="badge badge-pill badge-success">view</span></div>
                        <div> <a href="" style="color:#182a6d; font-weight:700">10 </a><span class="badge badge-pill badge-success">view</span></div>
                        <div> <a href="" style="color:#182a6d; font-weight:700">19 </a><span class="badge badge-pill badge-success">view</span></div>
                        <div> <a href="" style="color:#182a6d; font-weight:700">3 </a><span class="badge badge-pill badge-success">view</span></div>
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>40,000</div>
                        <div>40,000</div>
                        <div>40,000</div>
                        <div>40,000</div>
                      </td>

                      <td style="line-height: 20px; color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>UBA: 20102034</div>
                        <div>WEMA: 20102034</div>
                        <div>UBA: 20102034</div>
                        <div>WEMA: 20102034</div>
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>20:30:05</div>
                        <div>20:30:05</div>
                        <div>20:30:05</div>
                        <div>20:30:05</div>
                      </td>
                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle;">
                          145,000
                      </td>

                    </tr>
                    <tr class="text-center">
                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle;">
                        20-04-2023
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>Cheese Fee</div>
                        <div>School Fee</div>
                        
                      </td>
                      <td style="line-height: 20px; font-weight: 600; font-size: 12px;">
                        <div> <a href="" style="color:#182a6d; font-weight:700">4 </a><span class="badge badge-pill badge-success">view</span></div>
                        <div> <a href="" style="color:#182a6d; font-weight:700">2 </a><span class="badge badge-pill badge-success">view</span></div>
                      </td>
                      <td style="line-height: 20px color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>40,000</div>
                        <div>40,000</div>
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>UBA: 20102034</div>
                        <div>WEMA: 20102034</div>
                      </td>
                      <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                        <div>20:30:05</div>
                        <div>20:30:05</div>
                      </td>
                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle;">
                          145,000
                      </td>
                        
                    </tr>
                  </tbody>
              </table>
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
import SettlementRatio from "../../StateWild/SettlementRatio";

export default {
  name: "Settlements",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    // Pagination,
    SettlementRatio,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      heading: "Settlements",
      // subheading:"Manage Online Settlements",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      settlement_data: {},
    };
  },
  methods: {},

  mounted: function () {},
};
</script>

<style scoped>
  .form-control::placeholder {
  font-style: italic;
  font-family: Arial, sans-serif; /* Change to your desired font */
  font-size: 10px;
}
.settlement-input input{
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
  border-radius: 10px;
  height: 40px;
}
.settlement-input select{
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
  border-radius: 10px;
  height: 40px;
  font-style: italic;
  font-family: Arial, sans-serif; /* Change to your desired font */
  font-size: 10px;
}

@media (max-width: 850px) {
  .settlement table {
    overflow-x: auto !important;
    width: 100% !important;
  }
}

</style>
