<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <div class="pt-2 row">
                <div class="col-sm-6">
                    <form @submit.prevent="searchStudent()">
                        <div class="input-group mb-3 input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search Ward</span>
                            </div>
                            <input type="text" class="form-control" v-model="studentID" placeholder="Enter ward's Student ID" required/>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-success">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-sm-6">
                    <button @click="$bvModal.show('admin-login')" class="btn btn-alternate bt-lg float-right" >Admin Login</button>
                </div>
            </div>

        <div v-if="studentID != ''">
            <div class="col-12 col-md-12 pt-3">
                <div class="row">
                    <div class="col-12 col-md-5">
                        <div class="card-shadow-primary card-border mb-3 profile-responsive card">
                            <div class="dropdown-menu-header">
                                <div class="dropdown-menu-header-inner">
                                    <div class="menu-header-image"></div>
                                    <div class="menu-header-content btn-pane-right">
                                        <div class="avatar-icon-wrapper mr-3 avatar-icon-xl btn-hover-shine">
                                            <div class="avatar-icon rounded"><img :src="stats.student.image" :alt="stats.student.lname"></div>
                                        </div>
                                        <div><h5 class="menu-header-title text-focus">{{stats.student.lname}} {{stats.student.fname}} {{stats.student.mname}}  </h5>
                                        <!-- {{stats.student.mname ? student.mname : ''}} -->
                                            <h6 class="menu-header-subtitle text-focus">({{stats.student.user_id}})</h6>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-1"></div>
                    <div class="col-md-5 card p-3 ">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th width="40%">Payment Type <br>(Compulsory/Optional)</th>
                            <th> Amount Due (NGN)</th>
                            <th>Amount Paid (NGN)</th>
                            <th>Balance (NGN)</th>
                        </thead>
                        <tbody>
                        <tr>
                            <td><strong> </strong><button class="btn btn-alternate btn-sm ml-2" @click="breakdown('comp', 'Compulsory Fees Breakdown'); $bvModal.show('pay-breakdown')">Compulsory Fees<i class="pe-7s-graph1 ml-2"/></button> </td>
                            <td><strong>{{stats.Compschedule}}</strong></td>
                            <td><strong>{{stats.Comptransaction}}</strong></td>
                            <td><strong>{{stats.Compbalance}}</strong></td>
                        </tr> 
                        <tr>
                            <td><strong> </strong><button class="btn btn-focus btn-sm ml-2" @click="breakdown('opt', 'Optional Fees Breakdown'); $bvModal.show('pay-breakdown')">Optional Fees<i class="pe-7s-graph1 ml-2"/></button> </td>
                            <td><strong>{{stats.Optionschedule}}</strong></td>
                            <td><strong>{{stats.Optransaction}}</strong></td>
                            <td><strong>{{stats.Optbalance}}</strong></td>
                        </tr>  
                                        
                        </tbody>
                    </table>
                </div><br>
                </div>
            </div>

            <div class="pt-3">
                <div v-if="FeeSetting == 'single'">
                    <payinfosingle :studentID="stud_id" :payChannel="'card'"/>
                </div>
                <div v-if="FeeSetting == 'gross'">
                    <payinfocombined :studentID="stud_id" :payChannel="'card'"/>
                </div> 
                <!-- <PayFees /> -->
            </div>
        </div>
        <div class="pt-5" v-else>
            <div class="alert alert-info text-center">
                <h4>Search for your ward with the Student ID to see appropriate payments</h4>
            </div>
        </div>

        <!-- AdminLogin Modal -->
        <b-modal size="md" id="admin-login" hide-footer hide-title>
            <AdminLogin :my_modal="this.$bvModal"/>
        </b-modal>

        <!--  pay breakdown modal  -->
        <b-modal id="pay-breakdown" size="xl" hide-footer :title="payname">
            <paybreakdown :my_modal="this.$bvModal" :paytype="paytype" :studentID="stud_id" :sesTermID="sesTermID" :classDescID="classDescID" />
        </b-modal>

        

    </div>
</template>

<script>
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import PageTitle from "@/AModularLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import PayFees from '@/components/MiniPay/Client/Dashboard/PayFees';
import AdminLogin from '@/components/MiniPay/Auth/AdminLogin';
import paybreakdown from "@/components/MiniPay/Admin/Bursary/PayBreakdown";
import payinfosingle from "@/components/MiniPay/Admin/Bursary/PayInfo/PayInfoSingle";
import payinfocombined from "@/components/MiniPay/Admin/Bursary/PayInfo/PayInfoCombined";

library.add(faTh);
export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    PayFees,
    AdminLogin,
    paybreakdown,
    payinfocombined,
    payinfosingle,
  },
  layout: (h, page) => h(Main, [page]),
  data (){
    return {
        stats:{},
        loading: false,
        heading: "Payment",
        subheading: "Pay ward fees",
        icon: "pe-7s-cash icon-gradient bg-tempting-azure",
        studentID: "",
        paytype:'',
        payname:'',
        stud_id:'',
        sesTermID:'',
        classDescID:'',
        FeeSetting:'',
    }
  },

  methods: {
    searchStudent() {
        this.loading = true;
        axios
          .get("/minipay/bursary/search-student?stud_id="+ this.studentID)
          .then((res) => {
            this.stats = res.data;
            this.stud_id = res.data.student.id
            this.classDescID = res.data.classDescID
            this.sesTermID = parseInt(res.data.sesTermID);
            this.getBursaryFeeCollectSetting();
            this.loading = false;
            eventBus.$emit("searched");
          })
          .catch((err) => {
            // swal("Error", 'student not found', "error");
          })
          .finally(() => {
            this.loading = false;
          });
    },

    //get compulsory payments
    breakdown(paytype, payname){
        this.paytype = paytype;
        this.payname = payname;
    },

    //get feecollectionsettings
    getBursaryFeeCollectSetting(){
          this.Loading = true;
          axios
          .get(this.$route("bursary.get.feecollect-setting"))
          .then(res => {            
              this.FeeSetting = res.data;
          })
          .catch(err => {
              swal("Error", err.response.data.message, "error");
          })
          .finally(er => {
              this.Loading = false;
          });
      },

  },
  created() {
  },
  watch:{

  },
  mounted(){

  }
};
</script>
<style scoped>
</style>
