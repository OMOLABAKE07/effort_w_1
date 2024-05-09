<template>
  <div>
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <!--  -->

      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"></i>
            Settlement &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche" :placement="'right'" title="Payment Schedule" triggers="hover focus"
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
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-body">
          <div class="row mt-3">
            <div class="col-md-9">
              <!-- chart barchart -->

              <div class="col-12 col-md-5 mb-3 btn-actions-pane-right mr-0 pr-0">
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

              <b-card class="main-card shadow-md mb-4">
                <SettlementRatio />
              </b-card>
            </div>

            <div class="col-md-3">
              <div class="row text-center pl-5 pr-5">
                <div class="col-md-12 mb-3" style="font-weight: 800">
                  <h4><b>Bank Settlements</b></h4>
                </div>

                <div class="col-md-12 mb-4 shadow-md p-3" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>Today:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 mb-4 shadow-md p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Week:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 mb-4 shadow-md p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Month:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
                <div class="col-md-12 shadow-md p-4" style="border: 2px solid #d9d9d9; border-radius: 7px">
                  <div style="font-weight: 700; font-size: 12px">
                    <i>This Year:</i>
                  </div>
                  <div style="font-weight: 700; font-size: 21px" class="text-success">
                    # 600, 000
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-5">
            <div class="col-md-3 d-flex flex-column mb-3">
              <div style="position: absolute; top: -18px; font-weight: 700">
                <i>From:</i>
              </div>
              <input type="date" class="form-control" />
            </div>
            <div class="col-md-3 d-flex flex-column mb-3">
              <div style="position: absolute; top: -18px; font-weight: 700">
                <i>To:</i>
              </div>
              <input type="date" class="form-control" />
            </div>
            <div class="col-md-4 d-flex flex-column mb-3">
              <input type="text" class="form-control" placeholder="Revenue Code" />
            </div>

            <div class="col-md-2 col-sm-12 btn-large mb-3 d-flex justify-content-center">
              <button class="btn btn-large btn-success" style="font-size: 18px">
                Search
              </button>
            </div>
          </div>

          <div class="mt-5 settlement">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <tr class="text-center" style="color: #000000; font-weight: 600; font-size: 12px">
                  <th class="px-4"><b>#</b></th>
                  <th class="px-4"><b>Bank</b></th>
                  <th class="px-4"><b>No. of Revenue</b></th>
                  <th class="px-4"><b>No. of Transaction</b></th>
                  <th class="px-4"><b>Amount</b></th>
                  <th class="px-4"><b>Action</b></th>
                </tr>
              </thead>
              <tbody>
                <tr class="text-center">
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    1
                  </td>

                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    UBA
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>5</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>12</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>700,000</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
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
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    2
                  </td>

                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    FCMB
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>8</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>15</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>900,000</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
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
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    2
                  </td>

                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    ACCESS
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>12</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>19</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>400,000</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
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
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    2
                  </td>

                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    FIRST BANK
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>17</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>26</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>1,500,000</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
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
                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    2
                  </td>

                  <td style="
                      line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    ZENITH
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>20</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>32</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
                    <div>2,000,000</div>
                  </td>

                  <td style="
                       line-height: 20px;
                      color: rgba(0, 0, 0, 0.53);
                      font-weight: 600;
                      font-size: 12px;
                    ">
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
import SettlementRatio from "./SettlementRatio";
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

  mounted: function () { },
};
</script>

<style scoped>
.form-control::placeholder {
  font-style: italic;
  font-family: Arial, sans-serif;
  /* Change to your desired font */
  font-size: 15px;
}

.settlement-input input {
  /*  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25); */
  border-radius: 10px;
  height: 40px;
}

.settlement-input select {
  /*  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25); */
  border-radius: 10px;
  height: 40px;
  font-style: italic;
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
