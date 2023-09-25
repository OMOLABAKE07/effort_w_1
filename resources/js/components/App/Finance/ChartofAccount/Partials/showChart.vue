<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          All Chart of Accounts
        </div>

        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('finance.accountchart.create')">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-chart')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Chart of Accounts</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Category Filter</span>
              </div>
              <select v-model="filter.category" class="form-control custom-select" @change="searchData">
                <option value="">All</option>
                <option value="income">Income</option>
                <option value="expenditure">Expenditure</option>
              </select>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="filter.search" class="form-control" placeholder="Account Number or Account Title"/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading
            :active="createChartLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="10%">Account Number</th>
                <th width="20%">Account Title</th>
                <th>Description/Explanation of Account</th>
                <th>Account Category</th>
                <th width="10%">Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(chart, index) in charts.data" :key="chart.id">
                <td>{{index+1}}</td>
                <td>
                  {{chart.account_no}}
                </td>
                <td>{{chart.title}}</td>
                <td>{{chart.description}}</td>
                <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill badge-info"
                        :class="{'badge-info': chart.category == 'income',
                                'badge-dark': chart.category == 'expenditure' }"
                        >{{chart.category}}
                    </div>
                </td>
                <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        :class="{'badge-success': chart.status == 'active',
                                'badge-danger': chart.status == 'inactive' }"
                        >{{chart.status}}
                    </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="userHasPermission('finance.accountchart.edit')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-chart'); setCurrentChart(chart)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit</span>
                        </button>
                      </div>
                      <div v-if="userHasPermission('finance.accountchart.delete')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteChart(chart)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="charts.data == ''" class="text-center">
                <td colspan="7" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="charts.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create New Vendor Modal  -->
    <b-modal size="md" id="create-chart" hide-footer title="Add New Chart of Account">
      <Create
        :my_modal="this.$bvModal"
        @chart-created="addCreated"
      />
    </b-modal>

    <!-- Edit Vendor Details  -->
    <b-modal
      size="md"
      id="edit-chart"
      hide-footer
      :title="'Edit ' + this.currentChart.title + ' Details'"
    >
      <Edit
        :my_modal="this.$bvModal"
        @chart-updated="addCreated"
        :currentchart="currentChart"
      />
    </b-modal>
  </div>
</template>
<script>
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import Create from '@/components/App/Finance/ChartofAccount/Partials/Create';
import Edit from '@/components/App/Finance/ChartofAccount/Partials/Edit';
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    Create,
    Edit
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Chart of Account Management",
    };
  },
  created() {
    this.getAllChartofAccounts();
  },
  data() {
    return {
      createChartLoading: false,
      charts: {},
      filter: {
        category: '',
        search: "",
      },
      currentChart: {},
      stats: [
        { heading: "Total", user_type: "Parents", value: 0 },
        { heading: "Male", user_type: "Parents", value: 0 },
        { heading: "Female", user_type: "Parents", value: 0 },
      ],
      componentKey: 0,
      currentPg: false
    };
  },
  methods: {
    getAllChartofAccounts(filters = null, url = false){
      this.createChartLoading = true;
      let uri = url ? url : this.$route("finance.chart-of-account.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.charts = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['vendor']), "error");
        })
        .finally(() => {
          this.createChartLoading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllChartofAccounts(this.filter, k);
      this.currentPg = k
    },
    searchData() {
      this.getAllChartofAccounts(this.filter);
    },
    addCreated(data) {
      this.getAllChartofAccounts(this.filter, this.currentPg);
    },
    setCurrentChart(chart) {
      this.currentChart = chart;
    },
    getParentsStats() {
      axios
        .get(this.$route("users.statistics"))
        .then((res) => {
          this.stats[0].value = res.data.data.parents;
          this.stats[1].value = res.data.data.male_parents;
          this.stats[2].value = res.data.data.female_parents;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Users Statistics ", "error");
        })
        .finally(() => {});
    },
    deleteChart(rec) {
      this.createChartLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Chart of Account",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios.post(this.$route('finance.chart-of-account.delete'), rec)
            .then(({ data }) => {
                this.createChartLoading = false;
                // if(data[0]){
                //     this.$swal("Error", data[0], "error");
                // }else{
                  toastr["success"]("operation Successful", "success"); 
                //}
                this.addCreated(rec)
                this.closeMe();
            })
            .catch((err) => {
                this.createChartLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.createChartLoading = false;
          }
      });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
};
</script>

<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>