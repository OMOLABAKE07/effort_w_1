<template>
    <div class="main-card card">
        <form>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Voucher ID</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.voucher_code" disabled 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Bill / Purpose</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.purpose" disabled 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Chart of Account</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.title" disabled 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Paid To</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.vendorFullname" disabled 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Payment Method</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.payment_method" disabled 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Bill Amount (&#8358;)</span>
                            </div>
                            <input type="text" class="form-control" :value="currenttransaction.bill_amount | toCurrency" disabled
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Amount Paid (&#8358;)</span>
                            </div>
                            <input type="text" class="form-control" :value="currenttransaction.amount | toCurrency" disabled
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Amount in Words</span>
                            </div>
                            <textarea class="form-control" v-model="currenttransaction.amount_words" disabled
                            ></textarea>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Created By</span>
                            </div>
                            <input type="text" class="form-control" disabled
                                :value="currenttransaction.created_lname + ' ' + currenttransaction.created_fname" 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Date Created</span>
                            </div>
                            <input type="text" class="form-control" disabled
                                :value="currenttransaction.created_at | moment('DD/MM/YYYY, hh:mm a')" 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6" v-if="currenttransaction.approved_by != null">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Approved By</span>
                            </div>
                            <input type="text" class="form-control" disabled
                                :value="currenttransaction.approved_lname + ' ' + currenttransaction.approved_fname" 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6" v-if="currenttransaction.approved_by != null">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Date Approved</span>
                            </div>
                            <input type="text" class="form-control" disabled
                                :value="currenttransaction.date_approved | moment('DD/MM/YYYY, hh:mm a')" 
                            />
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Status</span>
                            </div>
                            <input type="text" class="form-control" v-model="currenttransaction.status" disabled
                            />
                        </div>
                        <p></p>
                    </div>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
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
        currenttransaction: Object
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
            title: "EDUTAMS - View Transaction"
        };
    },
    data() {
        return {
            createVoucherLoading: false,
        }
    },
    filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("view-transaction");
        },
    }
}
</script>
<style scoped>

</style>