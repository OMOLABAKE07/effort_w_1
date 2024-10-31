<template>
  <transition name="fade" mode="out-in">
    <div>
      <!-- v-if="userHasPermission('bursary.payhistory.view.new')" -->
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <!-- <tabs :tabs="tabs" class="mt-2" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'"
        :tab-class="'tab-item'" :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'"
        @onClick="handleClick" /> -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="$route('home')">Dashboard</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="$route('bursary')">Bursary</inertia-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Student Wallet
          </li>
        </ol>
      </nav>

      <div div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2"></i>
            Student wallet &nbsp;
            <b-badge href="#" variant="info" id="hist" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="hist" :placement="'right'" title="Student Wallet" triggers="hover focus"
              :content="'Here you can view the student wallet'">
            </b-popover>
          </div>
        </div>

        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

        <div>
          <div class="card-body">
            <div class="col-md-3 col-12 mb-3" v-if="result != ''">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Search</span>
                </div>
                <input type="text" class="form-control" placeholder="Name " @keyup="searchData" v-model="search" />
              </div>
            </div>
            <table v-if="result != ''"
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
              <thead>
                <th>#</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>No. of transactions</th>
                <th>Credit (NGN)</th>
                <th>Debit (NGN)</th>
                <th>Balance (NGN)</th>
                <th width="8%">Action</th>
              </thead>
              <tbody>
                <template> </template>
                <tr v-for="(paytran, index) in result.data" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>{{ paytran.user.fname }} {{ paytran.user.lname }}</td>
                  <td>{{ paytran.user.email }}</td>
                  <td>{{ paytran.total_transaction }}</td>
                  <td>{{ paytran.total_credit }}</td>
                  <td>{{ paytran.total_debit }}</td>
                  <td>{{ paytran.wallet.available_balance }}</td>

                  <td>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                      <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <button type="button" tabindex="0" class="dropdown-item" @click="loginAs(paytran)">
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Login As</span>
                        </button>
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <!-- <div v-if="result.Customers == ''" class="alert alert-info text-center">
              <b>No student wallet found</b>
            </div> -->
            <div class="card-footer table-responsive">
              <pagination :links="result.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/AppLayouts/Components/Pagination";

// import Tabs from 'vue-tabs-with-active-line';

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

// const TABS = [{
//   title: 'Student Wallet',
//   value: 'tab1',
// }, {
//   title: 'School',
//   value: 'tab2',
// }];

export default {
  // props: ["result"],
  // result: Array,
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Pagination,
    // Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Wallet",
      subheading: "Manage Wallet",
      icon: "lnr-history text-danger",
      studentID: "",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      search: "",
      loading: false,
      result: "",
      result_links: "",
      // tabs: TABS,
      currentTab: "tab1",
      filter: {}
    };
  },
  methods: {

    studentWallet(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("bursary.fetch_wallet");
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.result = res.data.results.data;
          console.log(this.result, 898989);

        })
        .catch((err) => { })
        .finally(() => {
          this.loading = false;
        });
    },

    getAPIdata(filters = null, url = false) {
      this.loading = true;

      let uri = url ? url : this.$route("bursary.fetch_wallet");
      axios.post(uri)
        .then((res) => {
          this.result = res.data.results.data;
          this.result.links.forEach(link => {
            if (link.url) {
              link.url = this.$route("bursary.fetch_wallet", { page: link.label })
            }
          });


        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getNextPage(k) {
      // console.log('page: ' + k)
      this.getAPIdata(this.filter, k);
    },


    handleClick(newTab) {
      this.currentTab = newTab;
    },

    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
    },

    searchData() {
      // Ensure resultss is assigned correctly and is always an array
      let resultss = Array.isArray(this.result) ? this.result : [];

      // Reset results if search input is empty
      if (!this.search) {
        this.results = resultss;
        return;
      }

      // Filter the students based on search input
      this.results = resultss.filter((student) =>
        student.last_name.toLowerCase().includes(this.search.toLowerCase()) ||
        student.first_name.toLowerCase().includes(this.search.toLowerCase())
      );
    },


    loginAs(data) {
      this.loading = true;
      axios
        .post(this.$route("bursary.wallet.login-as", data))
        .then((res) => {
          this.loading = false;
          location.assign(this.$route("bursary.payment.info"));
        })
        .catch((err) => {
          swal("Error", "unable to perform operation", "error");
          this.loading = false;
        });
    },

    ViewTransactions(id) {
      this.$swal({
        icon: "warning",
        title: "View Transactions",
        text: "Are you sure you want to proceed?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          // this.Loading = true;

          axios
            .post("/bursary/generate_invoice/generate", {
              selectedSessterm: selectedSesTerm,
              selectedClass: selectedClass,
              categoryData: this.categoryData,
            })

            .then((data) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getLesson();
            })
            .catch((error) => {
              // this.$swal("Error", this.getMessage("failedMessage"), "error");
              // this.Loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getNextPage(k) {
      this.getAPIdata(this.filters, k)
    },
  },
  computed: {
    // filteredCustomersWithBalance() {
    //   if (this.result && this.result.Customers) {
    //     return this.result.Customers.filter(customer => customer.wallet_balance > 0);
    //   } else {
    //     return [];
    //   }
    // },
    // filteredCustomersWithZeroBalance() {
    //   if (this.result && this.result.Customers) {
    //     return this.result.Customers.filter(customer => customer.wallet_balance === 0);
    //   } else {
    //     return [];
    //   }
    // },
  },

  mounted() {
    this.getAPIdata();

  },
};
</script>

<style scoped></style>
