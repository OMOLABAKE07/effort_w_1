<template>
  <div>

      <div>
          <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
<!--  -->

        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
              Settlement  &nbsp;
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
              <div class="col-md-7" >
                <!-- chart barchart -->

                            <div class="col-12 col-md-7 mb-3 btn-actions-pane-right mr-0 pr-0">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Duration</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="selectedClass">

                                        <option value="">This Week</option>
                                        <option value="">This Month</option>

                                    </select>
                                </div>
                            </div>
                 <SettlementRatio />
              </div>

              <div class="col-md-5 text">
                <div class="text-body">
                    <h2><b>Bank Settlement</b></h2>
                </div>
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

<!--  -->
            <div class="row mt-4 ">
              <div class="col-md-12">
                <div class="row settlement-input">
                  <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                    <div  style="position:absolute; top:-18px; font-weight: 700;"><i>From:</i></div>
                    <input type="date" class="form-control">
                  </div>
                  <div class=" col-md-3 d-flex flex-column mb-3" style="position:relative">
                    <div style="position:absolute; top:-18px; font-weight: 700;"><i>To:</i></div>
                    <input type="date" class="form-control">
                  </div>

                  <div class="col-md-3 mb-3">
                    <input class="form-control " type="text"  placeholder="Revenue Name">
                  </div>



                  <div class="col-md-3 col-sm-12 mb-2">
                    <button class="btn btn-primary px-5" style="border-radius:10px; font-size: 18px;
                    background-color: rgba(75, 79, 179, 0.8);">
                    <i>Search</i>
                    </button>
                  </div>
                </div>
              </div>

            </div>

            <div class="mt-5 settlement">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr class="text-center" style="color:#000000; font-weight: 600; font-size: 12px;">
                      <th class="px-4"><b>Bank</b></th>
                      <th class="px-4"><b>NO: of Revenue</b></th>
                      <th class="px-4"><b>No. of Transaction</b></th>
                      <th class="px-4"><b>Amount</b></th>
                      <th class="px-4"><b>Action</b></th>

                    </tr>

                  </thead>
                  <tbody>
                    <tr class="text-center">
                       <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle; ">
                        UBA
                      </td>

                       <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px;">
                        <div>NO: of Revenue</div>
                      </td>

                       <td style="line-height: 20px; font-weight: 600;  color:#000000; font-size: 12px;">
                         <div>NO: of Transaction</div>
                      </td>

                       <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px;">
                        <div>40,000</div>
                      </td>

                      <td style="line-height: 20px; color: #000000; font-weight: 600; font-size: 12px;">
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                      <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <inertia-link type="button" tabindex="0" class="dropdown-item">
                          <!-- .split(', ')[1] -->
                          <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                          View Transactions
                        </inertia-link>
                      </b-dropdown>
                    </div>

                      </td>
                    </tr>

                    <tr class="text-center">
                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px; vertical-align: middle;">
                        FCMB
                      </td>

                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px;">
                        <div>NO: of Revenue</div>
                      </td>

                       <td style="line-height: 20px; font-weight: 600; color:#000000; font-size: 12px;">
                         <div>NO: of Transaction</div>
                      </td>

                       <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px;">
                        <div>40,000</div>
                      </td>

                      <td style="line-height: 20px; color:#000000; font-weight: 600; font-size: 12px;">

                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                      <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <inertia-link type="button" tabindex="0" class="dropdown-item">
                          <!-- .split(', ')[1] -->
                          <i class="pe-7s-right-arrow icon-gradient bg-focus mr-2"></i>
                          View Transactions
                        </inertia-link>

                      </b-dropdown>
                    </div>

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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";


export default {
  name: "Settlements",
  props: ["data"],
  components: {
    PageTitle,
    VueElementLoading,
    Spinner,
    // Pagination,
    SettlementRatio,
    "font-awesome-icon": FontAwesomeIcon,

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
  font-size: 15px;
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
