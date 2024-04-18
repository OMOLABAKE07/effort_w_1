<template>
  <div>
  
      <div>
          <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
  
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
              Online Transactions  &nbsp;
              <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover target="sche"
                        :placement="'right'"
                        title="Payment Schedule"
                        triggers="hover focus"
                        :content="'Allows you to check all Revenue made'">
              </b-popover>
            </div>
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
                    N 120, 000
                  </div>
                </div>
                <div class="mb-4 p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Week:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 570, 000
                  </div>
                </div>
                <div class="mb-4 p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Month:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 3,902, 000
                  </div>
                </div>
                <div class=" p-2" 
                  style="border: 2px solid #d9d9d9; 
                  border-radius:7px; 
                  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                  <div style="font-weight: 700; font-size: 12px;"><i>This Year:</i></div>
                  <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                    N 120, 080,000
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-md-9">
                <div class="row settlement-input">
                  <div class="col-md-6 mb-3">
                    <input class="form-control " type="text" placeholder="Payment Name `Payee">
                  </div>
                  
                  <div class=" col-md-2 d-flex flex-column mb-3" style="position:relative">
                    <div class=""  style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                    <input type="date" class="form-control">
                  </div>
                  <div class=" col-md-2 d-flex flex-column mb-3" style="position:relative">
                    <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                    <input type="date" class="form-control">
                  </div>
                  <div class="col-md-2 mb-3">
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

            <div class="mt-5">
              <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <tr class="text-center" style=" color:#000000; font-weight: 600; font-size: 12px;">
                  <th class="px-4">Paid By</th>
                  <th class="px-4">Payment Name</th>
                  <th class="px-4">Total Amount Paid</th>
                  <th class="px-4">Phone Number</th>
                  <th class="px-4">Date</th>
                </tr>
                
              </thead>
              <tbody>
                <tr class="text-center">
                  <td class="" style=" color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                    Opeyemi bayisan
                  </td>
                  <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                    <div>School Fee  <span class="badge badge-success ml-3" >N35,000</span></div>
                    <div>School Fee <span class="badge badge-success ml-3">N35,000</span></div>
                    <div>School Fee  <span class="badge badge-success ml-3">N35,000</span></div>
                  </td>
                  <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    <div>40,000</div>
                  </td>

                  <td style=" color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    
                    <div>070020102034</div>
                  </td>
                  <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    <div>2023-05-05</div>
                    
                  </td>
                </tr>

                <tr class="text-center">
                  <td class="" style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                    Adelami Samuel
                  </td>
                  <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                    <div>P.T.A Fee  <span class="badge badge-success ml-3">N35,000</span></div>
                    <div>ICT Fee <span class="badge badge-success ml-3">N35,000</span></div>
                  </td>
                  <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    <div>40,000</div>
                  </td>

                  <td style=" color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    <div>070020102034</div>
                  </td>
                  <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                    <div>2023-05-05</div>
                    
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
      heading: "Online Transactions",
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
</style>
