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
  
            </div>
  
            <div class="mt-5 settlement">
  
  
              <table class="table table-lg table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                  <tr class="sticky-top bg-white">
                    <th width="1%">#</th>
                    <th w class="text-center align-middle">
                      Transaction ID
                    </th>
                    <th w class="text-center align-middle">
                      Name
                    </th>
                    <th w class="text-center align-middle">
                      Payment Description
                    </th>
                    <th w class="text-center align-middle">
                      Amount
                    </th>
                    <th w class="text-center align-middle">
                      Contact Info
                    </th>
                    <th w class="text-center align-middle">
                      Transaction Date
                    </th>
                    <th w class="text-center align-middle">
                      Status
                    </th>
                    <th w class="text-center align-middle">
                      Action
                    </th>
  
  
                  </tr>
  
  
  
                  <tr>
                    <td>1</td>
                    <td>6YHU872BBN </td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">
                      <div class="mb-2 mr-2 badge badge-pill badge-success">
                        Active
                      </div>
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Print Receipt
                          </inertia-link>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </inertia-link>
  
  
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>IJNB279JHS</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">
                      <div class="mb-2 mr-2 badge badge-pill badge-success">
                        Active
                      </div>
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Print Receipt
                          </inertia-link>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </inertia-link>
  
  
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>GHAL4678JAG</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">
                      50000
                    </td>
                    <td class="text-center">
                      <div class="mb-2 mr-2 badge badge-pill badge-danger">
                        Inactive
                      </div>
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Print Receipt
                          </inertia-link>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </inertia-link>
  
  
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>T33EHW66B8</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">50000</td>
                    <td class="text-center">
  
                      <div class="mb-2 mr-2 badge badge-pill badge-success">
                        Active
                      </div>
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Print Receipt
                          </inertia-link>
                          <inertia-link type="button" tabindex="0" class="dropdown-item">
                            <!-- .split(', ')[1] -->
                            <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                            Check Status
                          </inertia-link>
  
  
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </thead>
                <tbody>
                  <!-- Add your table rows here -->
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
  import ColumnExample from './ColumnExample'
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
  
  
  
  export default {
    name: "Online Transactions",
    props: ["data"],
    components: {
      PageTitle,
      VueElementLoading,
      Spinner,
      // Pagination,
      ColumnExample,
      "font-awesome-icon": FontAwesomeIcon,
  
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
        subheading: "",
      };
    },
    metaInfo() {
      return {
        title: "Online Transactions - EDUTAMS"
      };
    },
    methods: {},
  
    mounted: function () { },
  };
  </script>
  
  <style scoped>
  .form-control::placeholder {
    /* font-style: italic; */
    font-family: Arial, sans-serif;
    /* Change to your desired font */
    font-size: 13px;
  }
  
  .settlement-input input {
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    height: 40px;
  }
  
  .settlement-input select {
    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
    height: 40px;
    /* font-style: italic; */
    font-family: Arial, sans-serif;
    /* Change to your desired font */
    font-size: 10px;
  }
  
  @media (max-width: 850px) {
    .settlement table {
      overflow-x: auto !important;
      width: 100% !important;
    }
  
  }
  </style>
  