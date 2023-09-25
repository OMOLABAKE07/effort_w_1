<template>
  <div class="main-card card shadow-none">
        <VueElementLoading
        :active="verifyLoading"
        spinner="line-scale"
        color="var(--primary)"
        />
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12">
                    <!-- <div class="alert alert-info">
                        An account will be created for you automatically once you fill the details below
                    </div> -->
                    <div class="row">
                        <div class="col-sm-12">
                          <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm justify-content-center" v-if="pay.length != 0 && $page.appform.stage3 == false">
                              <thead>
                                <tr>
                                  <th>#</th>
                                  <th>Payment Name</th>
                                  <th>Amount (&#8358;)</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td>1</td>
                                  <td>{{pay.name}}</td>
                                  <td>{{pay.amount}}</td>
                                  <td><button class="btn btn-info" :disabled = "$page.appform.stage2 == false" @click="payNow(pay)"><span class="fa fa-credit-card"></span> Pay Now</button></td>
                                </tr>
                              </tbody>
                          </table>
                          <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm justify-content-center" v-if="$page.appform.stage3 == true">
                              <thead>
                                <tr>
                                  <th>#</th>
                                  <th>Payment Name</th>
                                  <th>Amount (&#8358;)</th>
                                  <th>Status</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td>1</td>
                                  <td>{{pay.name}}</td>
                                  <td>{{pay.amount}}</td>
                                  <td><span class="badge badge-pill badge-success">Paid</span></td>
                                                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                             <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                        <font-awesome-icon icon="th" />
                                    </span>
                                  <div>
                                        <inertia-link style="width: 100% !important"
                                            :href="'/admission/print-receipt?batchid='+batch.batchid+'&user_id='+prospective.pr_userid"
                                            tabindex="0"
                                          class="dropdown-item"
                                          >
                                          <i class="pe-7s-print icon-gradient bg-happy-itmeo mr-2"></i>
                                          <span>View Receipt</span>
                                        </inertia-link>
                                  </div>
                            </b-dropdown>
                       </div>
                                </tr>
                              </tbody>
                          </table>
                        </div>
                    </div>
               </div>
            </div>
      </div>
  </div>
</template>
<script>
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
  props: {
    batch: '',
    subschid: '',
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
    };
  },
  data() {
    return {
      verifyLoading: false,
      pay:{},
      paymentname:{
        name: ''
      },
      prospective:{},
      prospectiveId: ''
    };
  },
  methods: {
      getPayment() {
        axios
        .get(this.$route("app.admission.application.payment_details", this.batch.batchid))
        .then((res) => {
          this.pay = res.data;
          this.paymentname.name = this.pay.name;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          // this.getLgaLoading = false;
        });
      },
    payNow(pay){
        var d = new Date();
        Object.assign(pay, {user_id: this.prospective.pr_userid})
        Object.assign(pay, {orderid: this.prospective.pr_userid + d.getTime() +  Math.floor((Math.random() * 100) + 1)})
        Object.assign(pay, {bulk_orderid: this.prospective.pr_userid + d.getTime() +  Math.floor((Math.random() * 100) + 1)})
        Object.assign(pay, {fname: this.prospective.fname})
        Object.assign(pay, {lname: this.prospective.lname})
        Object.assign(pay, {tenant_id: this.$page.tenant.id})
        Object.assign(pay, {pub_key: this.$page.gateway.gateway_public_key})
        Object.assign(pay, {admin_email: this.prospective.pr_userid.replace(/\\/g, '') + '@edutams.net'})
        Object.assign(pay, {admin_phone: this.$page.tenant.admin_phone})
        Object.assign(pay, {instValue: this.pay.amount})
        Object.assign(pay, {paymentname: this.paymentname})
        Object.assign(pay, {payment_type: 'card'})
        Object.assign(pay, {fee_bearer: this.pay.fee_bearer})
        var arr = [];
        arr.push(pay)
        let formData = new Form(arr);
        formData.post("/bursary/pending/payment")
              .then(({ data }) => {
                  eventBus.$emit('pendingApplicationPayment', {'data' : arr, 'hash': data.xpress})
              })
              .catch((err) => {
                this.Loading = false;
                this.$swal("Error", err.response.data.message, "error");
              });
      },
      getProspective(){
      axios
        .get(this.$route("app.admission.application.prospective_details" , this.batch.batchid))
        .then(res => {
              this.prospective = res.data;
        })
        .catch((err) => {

        })
        .finally(() => {
          // this.AdmLoading = false;
        });
    },
    updateApplicationPaymentStatus(prospectiveId){
      if(prospectiveId != null){
        this.verifyLoading = true;
        axios
        //.get('/admission/application/payment/check_status/b6a43050-0fba-4aea-8540-b845276381b6/' + this.batch.batchid)
          .get('/admission/application/payment/check_status/' + prospectiveId + '/' + this.batch.batchid)
          .then((res) => {
            if(res.status == 220){
              res.data.forEach(element => {
                if(element.status == 'APPROVED'){
                  eventBus.$emit('PaymentSuccess')
                }else{
                  this.$page.appform.stage3 = false;
                }
              });
            }
          })
          .catch((err) => {
              swal("Error", err.response.data.message, "error");
          })
          .finally(() => {
              this.verifyLoading = false;
          });
        }
    },
    reloadData(){
      this.getPayment();
      this.getProspective();
    }
  },
  created () {
     this.reloadData();
    eventBus.$on('createProspective', ()=>{
      this.$page.appform.stage2 = true;
      this.reloadData();
    });
  },
  mounted: function () {
    eventBus.$on('pendingApplicationPayment', (data)=>{
        this.makePayment(this.$page.gateway.gateway.code, data.data, data.hash)
    });
    eventBus.$on('PaymentSuccess', ()=>{
          this.$page.appform.stage3 = true;
          this.reloadData();
    });
    eventBus.$on('prospectiveIdSet', (data) => {
      this.updateApplicationPaymentStatus(data);
    })
  },
  beforeCreate() {
    this.prospectiveId = localStorage.getItem('prospectiveId');
  },
};
</script>
<style scoped>
</style>
