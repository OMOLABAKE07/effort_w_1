<template>
    <div class="main-card card">
        <VueElementLoading :active="editVoucherLoading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="updateVoucher">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Bill / Purpose</span>
                            </div>
                            <textarea class="form-control" name="purpose" v-model="form.purpose"
                                :class="{ 'is-invalid': form.errors.has('accountChart') }" required>
                            </textarea>
                            <has-error :form="form" field="purpose"></has-error>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Chart of Account</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.accountChart" name="accountChart" :class="{ 'is-invalid': form.errors.has('accountChart') }" required >
                                <option value="">-Choose-</option>
                                <option v-for="chart in charts" :key="chart.id" :value="chart.id">{{chart.title}}</option>
                            </select>
                            <has-error :form="form" field="accountChart"></has-error>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Vendor/Receiver</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.vendor" name="vendor" :class="{ 'is-invalid': form.errors.has('vendor') }" required >
                                <option value="">-Choose-</option>
                                <option v-for="vend in vendors" :key="vend.id" :value="vend.id">
                                    {{vend.org_name == null ? vend.lname + ' ' + vend.fname : vend.org_name}}
                                </option>
                            </select>
                            <has-error :form="form" field="vendor"></has-error>
                        </div>
                        <inertia-link href="/vendor"><p class="text-info ml-3">or click to create a new Vendor</p></inertia-link>
                        <p></p>
                    </div>
                    <!-- <div class="col-sm-12">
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
                    </div> -->
                    <div class="col-sm-12">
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
                        <p></p>
                    </div>
                    <!-- <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Amount in Words</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.amountWord"
                                :class="{ 'is-invalid': form.errors.has('amountWord') }" name="amountWord" required 
                            />
                            <has-error :form="form" field="amountWord"></has-error>
                        </div>
                        <p></p>
                    </div> -->
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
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
            title: "EDUTAMS - Edit Voucher"
        };
    },
    data() {
        return {
            editVoucherLoading: false,
            vendors: {},
            charts: {},
            form: new Form({
                accountChart: this.currentvoucher.chart_of_account_id,
                vendor: this.currentvoucher.vendor_id,
                purpose: this.currentvoucher.purpose,
                amount: this.currentvoucher.amount,
                id: this.currentvoucher.id
            })
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-voucher");
        },
        fetchChartofAccount(){
            this.editVoucherLoading = true;
            axios.post(this.$route('finance.transactions.chart-of-account'))
                .then((res) => {
                    this.charts = res.data;
                })
                .catch((err) => {
                    toastr["error"]("Unable to fetch Chart of Accounts", "Error");
                })
                .finally(() => {
                    this.editVoucherLoading = false;
                })
        },
        fetchVendors(){
            this.editVoucherLoading = true;
            axios.post(this.$route('finance.transactions.vendors'))
                .then((res) => {
                    this.vendors = res.data;
                })
                .catch((err) => {
                    toastr["error"]("Unable to fetch Vendors", "Error");
                })
                .finally(() => {
                    this.editVoucherLoading = false;
                })
        },
        updateVoucher(){
            this.editVoucherLoading = true;
            this.form.post(this.$route('finance.transactions.edit_voucher'))
            .then(({ data }) => {
                this.editVoucherLoading = false;
                this.$emit('voucher-updated', data);
                toastr["success"](this.getMessage("editSuccess", ['Voucher']), "success"); 
                this.closeMe();
            })
            .catch((err) => {
                this.editVoucherLoading = false;
                this.$swal("Error", this.getMessage("editFailed", ['Voucher']), "error");
            });
        },
    },
    mounted() {
        this.fetchVendors();
        this.fetchChartofAccount();
    },
}
</script>
<style scoped>

</style>