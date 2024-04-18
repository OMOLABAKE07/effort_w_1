<template>
    <div>
    
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
                Settlement Reconciliation  &nbsp;
                <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover target="sche"
                          :placement="'right'"
                          title="Settlement Reconciliation"
                          triggers="hover focus"
                          :content="'Allows you to reconcile all settlements made'">
                </b-popover>
              </div>
            </div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
            <div class="card-body">
              <div class="row mt-3">
                <div class="col-md-8 mb-4">
                    <ReeconciliationGraph />
                </div>
                <div class="col-md-4 ">
                    <h3 class="mb-2 text-bolder">Settlement Reconciliation</h3>
                  <div class="mb-4 p-2" 
                    style="border: 2px solid #d9d9d9; 
                    border-radius:7px; 
                    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                    <div style="font-weight: 700; font-size: 12px;"><i>Expected Revenue Amount</i></div>
                    <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                      N 5,214, 000
                    </div>
                  </div>
                  <div class="mb-4 p-2" 
                    style="border: 2px solid #d9d9d9; 
                    border-radius:7px; 
                    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                    <div style="font-weight: 700; font-size: 12px;"><i>Actual Amount Settled</i></div>
                    <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                      N 5,014, 000
                    </div>
                  </div>
                  <div class="mb-4 p-2" 
                    style="border: 2px solid #d9d9d9; 
                    border-radius:7px; 
                    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                    <div style="font-weight: 700; font-size: 12px;"><i>Outstanding Balance</i></div>
                    <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                      N 200, 000
                    </div>
                  </div>
                  <!-- <div class=" p-2" 
                    style="border: 2px solid #d9d9d9; 
                    border-radius:7px; 
                    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">
                    <div style="font-weight: 700; font-size: 12px;"><i>This Year:</i></div>
                    <div  style="color: rgba(75, 79, 179, 0.8); font-weight: 700; font-size: 21px;">
                      N 600, 000
                    </div>
                  </div> -->
                </div>
              </div>
  
              <div class="row mt-4">
                <div class="col-md-12">
                  <div class="row settlement-input">             
                    <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                      <div class=""  style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                      <input type="date" class="form-control">
                    </div>
                    <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                      <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                      <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                      <input class="form-control " placeholder="Revenue Code">
                    </div>
                    <div class="col-md-3 mb-3">
                      <button class="btn btn-primary px-4" style="border-radius:10px; font-size: 18px;
                      background-color: rgba(75, 79, 179, 0.8);">
                      <i>Search</i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
  
              <div class="mt-5">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                  <tr class="text-center" style=" color:#000000; font-weight: 600; font-size: 12px;">
                    <th class="px-4">Revenue Code</th>
                    <th class="px-4">Revenue Name</th>
                    <th class="px-4">No of Transactions</th>
                    <th class="px-4">Expected Amount</th>
                    <th class="px-4">Settled Amount</th>
                    <th class="px-4">Outstanding Balance</th>
                    <th class="px-4">Outstanding Transactions</th>
                  </tr>
                  
                </thead>
                <tbody>
                  <tr class="text-center">
                    <td class="" style=" color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                        56796
                    </td>
                    <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                      <div>School Fee</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>5</div>
                    </td>
  
                    <td style=" color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      
                      <div>500,000</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>350,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>150,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>3</div>
                      
                    </td>
                  </tr>
  
                  <tr class="text-center">
                    <td class="" style=" color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                        99566
                    </td>
                    <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                      <div>PTA Fee</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>3</div>
                    </td>
  
                    <td style=" color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      
                      <div>400,000</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>370,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>30,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>1</div>
                      
                    </td>
                  </tr>
                  <tr class="text-center">
                    <td class="" style=" color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                        334567
                    </td>
                    <td style="line-height: 20px; color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px;">
                      <div>Admission Fee</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>2</div>
                    </td>
  
                    <td style=" color: RGBA(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      
                      <div>20,000</div>
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>18,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>2,000</div>
                      
                    </td>
                    <td style=" color: rgba(0,0,0,0.53); font-weight: 600; font-size: 12px; vertical-align: middle;">
                      <div>1</div>
                      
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
  import ReeconciliationGraph from './ReeconciliationGraph'

  // import Pagination from "@/AppLayouts/Components/Pagination";
//   import SettlementRatio from "../../StateWild/SettlementRatio";
  
  export default {
    name: "Settlements",
    props: ["data"],
    components: {
      PageTitle,
      VueElementLoading,
      Spinner,
      // Pagination,
      ReeconciliationGraph,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
      return {
        loading: false,
        heading: "Settlement Reconciliation",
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
  