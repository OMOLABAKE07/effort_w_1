<template>
  <transition name="fade" mode="out-in">
  <div >
     <!-- v-if="userHasPermission('bursary.payhistory.view')" -->
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Payment History</li>
        </ol>
      </nav>
      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Student wallet   &nbsp;
            <b-badge href="#" variant="info" id="hist" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="hist"
                      :placement="'right'"
                      title="Payment History"
                      triggers="hover focus"
                      :content="'Here you can view the payment history per session/term and class.'">
            </b-popover>
          </div>
        </div>
        <div >
          <div class="card-body">
            <div class="col-md-3 col-12 mb-3" v-if="result.Customers != ''">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Search</span>
                </div>
                <input
                  type="text"
                  class="form-control" placeholder="Name "
                  @keyup="searchData"
                  v-model="search"
                />
              </div>
            </div>
            <table v-if="result.Customers != ''" class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <thead>
                  <th>#</th>
                  <th>Fullname</th>
                  <th>Email</th>
                  <th>No. of transactions</th>
                  <th>Credit (NGN)</th>
                  <th>Debit (NGN)</th>
                  <th>Balance (NGN)</th>
                  <th width="8%">Action </th>
                </thead>
                <tbody>
                   <tr v-for="(paytran,index) in results" :key="index">
                        <td>{{index + 1}}</td>
                        <td>{{paytran.first_name}} {{paytran.last_name}}</td>
                        <td>{{paytran.email}} </td>
                        <td>{{paytran.trans_count}} </td>
                        <td>{{paytran.credit}}</td> 
                        <td>{{paytran.debit}}</td>
                        <td>{{paytran.wallet_balance}}</td>
                        <td>
                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                  <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                  </span>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="loginAs(paytran);"
                                  >
                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                    <span>Login As</span>
                                  </button>
                              </b-dropdown>
                          </div>
                        </td>
                  </tr>                     
                </tbody>
            </table>
            <div v-if="result.Customers == ''" class="alert alert-info text-center">
                <b>No student wallet found</b>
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

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
  props:{
        result:Object,
    },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Payment History",
    subheading:"Manage Payment History",
    icon: "lnr-history text-danger",
    studentID:'',
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    search:'',
    loading:false,
    results:this.result.Customers,

  }},
  methods:{
    searchData() {
      this.results = this.result;
      this.resultss = this.result;
      this.results=[];
      this.resultss.Customers.filter((student) => {
        if(student.last_name.toLowerCase().match(this.search.toLowerCase()) || student.first_name.toLowerCase().match(this.search.toLowerCase()) ){
          this.results.push(student);
        }
      });
    },
    loginAs(data){
      this.loading = true;
      axios
      .post(this.$route("bursary.wallet.login-as", data))
      .then((res)=>{
          this.loading = false;
          location.assign(this.$route("bursary.payment.info"));
      })
      .catch((err)=>{
          swal("Error", 'unable to perform operation', "error");
          this.loading = false; 
      }) 
    },
  },
  computed: {
    
  },
  mounted(){
    // console.log(this.result.Customers);
  }

}
</script>

<style scoped>

</style>