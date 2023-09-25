<template>
    <div class="main-card card">
        <VueElementLoading :active="createVoucherLoading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="makePayment">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <h4>Amount Payable = &#8358;{{currentvoucher.balance | toCurrency}} </h4>
                    </div>
                    <div class="col-12 mb-3 table-info">
                        <span class="mr-3 ml-2">How do you want to pay?<span class="text-danger" style="font-size: 16px">*</span>
                        </span>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                            <input type="radio" class="custom-control-input" id="fullPayment" name="example" 
                                value="full" v-model="payType" required>
                            <label class="custom-control-label" for="fullPayment">Full Payment</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline mt-2">
                            <input type="radio" class="custom-control-input" id="partPayment" name="example" 
                                value="part" v-model="payType" required>
                            <label class="custom-control-label" for="partPayment">Part Payment</label>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Payment Method</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.payMethod" name="payMethod" :class="{ 'is-invalid': form.errors.has('payMethod') }" required >
                                <option value="">-Choose-</option>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="card">Card</option>
                                <option value="cheque">Cheque</option>
                            </select>
                            <has-error :form="form" field="payMethod"></has-error>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12" v-if="payType == 'part'">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Amount (&#8358;)</span>
                            </div>
                            <input type="text" class="form-control" placeholder="00.00" v-model="form.amount"
                                :class="{ 'is-invalid': form.errors.has('amount') }" 
                                name="amount" v-mask="'#####################'" required
                            />
                            <has-error :form="form" field="amount"></has-error>
                        </div>
                        <p class="text-danger ml-3" v-if="msg != ''">{{msg}}</p>
                    </div>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Post</button>
            </div>
        </form>
    </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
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
  faQrcode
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
        my_modal: Object,
        currentvoucher: Object
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Pay Voucher"
        };
    },
    data() {
        return {
            createVoucherLoading: false,
            payType: '',
            form: new Form({
                amount: '',
                payMethod: '',
                id: this.currentvoucher.id
            }),
            msg: ''
        }
    },
    filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      }
    },
    methods: {
        makePayment(){
            this.createVoucherLoading = true;

            if(this.payType == 'full'){
                this.form.amount = this.currentvoucher.amount
            }

            if(this.currentvoucher.balance >= this.form.amount){
                this.form.post(this.$route('finance.transactions.pay'))
                    .then(({ data }) => {
                        this.createVoucherLoading = false;
                        this.$emit('payment-success', data);
                        toastr["success"](this.getMessage("createSuccess", ['Payment']), "success"); 
                        this.closeMe();
                    })
                    .catch((err) => {
                        this.createVoucherLoading = false;
                        this.$swal("Error", this.getMessage("createFailed", ['Payment']), "error");
                    });
            } else {
                this.msg = 'You cannot pay more than the current balance';
                this.createVoucherLoading = false;
                return;
            }
        },
        closeMe() {
            this.my_modal.hide("pay-voucher");
        },
    }
}
</script>
<style scoped>

</style>