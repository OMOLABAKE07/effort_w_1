<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          <span v-if="filter.from == '' && filter.to == ''">Statement of Account</span>
          <span v-else>Statement of Account ({{filter.from | moment("DD-MMM-YYYY")}} to {{filter.to | moment("DD-MMM-YYYY")}})</span>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">From</span>
              </div>
              <input type="date" v-model="filter.from" class="form-control">
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">To</span>
              </div>
              <input type="date" v-model="filter.to" class="form-control">
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <button class="btn btn-info" @click="searchData"><i class="fa fa-search mr-1"></i>Search</button>
          </div>
          <div class="col-md-3 mb-3">
            <button type="button" class="btn btn-alternate float-right" @click="printStatement"><i class="fa fa-print mr-2"></i> Print Account Statement</button>
          </div>
        </div>
        <div class="scroll-area-xl">
          <VueElementLoading
            :active="accountStatementLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="40%">Account Head</th>
                <th>Income (&#8358;)</th>
                <th>Expenditure (&#8358;)</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(stmt, index) in statements" :key="index">
                <td>{{index+1}}</td>
                <td>{{stmt.accountHead}}</td>
                <td>{{stmt.category == 'income' ? stmt.amount  : '' | toCurrency}}</td>
                <td>{{stmt.category == 'expenditure' ? stmt.amount  : '' | toCurrency}}</td>
              </tr>
              <tr>
                <td colspan="2" class="pl-md-5"><b style="font-size: 18px">TOTAL</b></td>
                <td><b style="font-size: 16px">{{statements | incomeTotal() | toCurrency}}</b></td>
                <td><b style="font-size: 16px">{{statements | expenditureTotal() | toCurrency}}</b></td>
              </tr>
              <tr v-if="statements == ''" class="text-center">
                <td colspan="4" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <vue-easy-print tableShow ref="easyPrint" style="display:none">
          <div class="row mb-3">
            <div class="col-md-12 mb-3">
              <printHeaderInfo />
              <h5 class="text-center ">Statement of Account</h5>
              <p class="text-center" v-if="filter.from != '' && filter.to != ''">
                {{filter.from | moment("DD-MMM-YYYY")}} to {{filter.to | moment("DD-MMM-YYYY")}}
              </p>
            </div>
          </div>
          <div class="col-12">
            <table
              class="table table-sm table-striped table-bordered table-hover"
            >
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="40%">Account Head</th>
                  <th width="25%">Income (&#8358;)</th>
                  <th width="25%">Expenditure (&#8358;)</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(stmt, index) in statements" :key="index">
                  <td>{{index+1}}</td>
                  <td>{{stmt.accountHead}}</td>
                  <td>{{stmt.category == 'income' ? stmt.amount  : '' | toCurrency}}</td>
                  <td>{{stmt.category == 'expenditure' ? stmt.amount  : '' | toCurrency}}</td>
                </tr>
                <tr>
                  <td colspan="2" class="pl-md-5"><b style="font-size: 18px">TOTAL</b></td>
                  <td><b style="font-size: 16px">{{statements | incomeTotal() | toCurrency}}</b></td>
                  <td><b style="font-size: 16px">{{statements | expenditureTotal() | toCurrency}}</b></td>
                </tr>
              </tbody>
            </table>
          </div>
        </vue-easy-print>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create New Vendor Modal  -->
    <!-- <b-modal size="md" id="create-chart" hide-footer title="Add New Chart of Account">
      <Create
        :my_modal="this.$bvModal"
        @chart-created="addCreated"
      />
    </b-modal> -->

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
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";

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
    'vue-easy-print' : vueEasyPrint,
    PrintHeaderInfo
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Statement of Account",
    };
  },
  created() {
    this.getAccountStatement();
  },
  data() {
    return {
      accountStatementLoading: false,
      charts: {},
      statements: {},
      filter: {
        from: '',
        to: '',
      },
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
      getAccountStatement(filters = null, url = false){
        this.accountStatementLoading = true;
        let uri = url ? url : this.$route("finance.account_statement.fetch");
        axios
          .post(uri, { filters: filters })
          .then((res) => {
            this.statements = res.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("fetchError", ['Account Statement']), "error");
          })
          .finally(() => {
            this.accountStatementLoading = false;
          });
      },
      searchData(){
        this.getAccountStatement(this.filter);
      },
      printStatement(){
        this.$refs.easyPrint.print();
      }
  },
  filters: {
      toCurrency(value) {
          if(value == ''){
            return '';
          }else{
             return Number(value).toLocaleString() ;
          }
      },
      incomeTotal(data){
        let totalAmount = 0;
        data.forEach(element => {
          if(element.category == 'income'){
            totalAmount += element.amount
          }
        });

        return totalAmount;
      },
      expenditureTotal(data){
        let totalAmount = 0;
        data.forEach(element => {
          if(element.category == 'expenditure'){
            totalAmount += element.amount
          }
        });

        return totalAmount;
      }
  },
};
</script>

<style scoped>

</style>