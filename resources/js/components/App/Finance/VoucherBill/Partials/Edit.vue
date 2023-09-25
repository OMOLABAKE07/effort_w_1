<template>
    <div class="main-card card">
        <VueElementLoading :active="editBillLoading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="updateBill">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Bill / Purpose</span>
                            </div>
                            <textarea class="form-control" v-model="form.purpose" name="purpose"
                                :class="{ 'is-invalid': form.errors.has('purpose') }"
                            ></textarea>
                            <has-error :form="form" field="purpose"></has-error>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Amount</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.amount"
                                :class="{ 'is-invalid': form.errors.has('amount') }" 
                                name="amount" v-mask="'#####################'" required
                            />
                            <has-error :form="form" field="amount"></has-error>
                        </div>
                        <p></p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Status</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.status" name="status" :class="{ 'is-invalid': form.errors.has('status') }">
                                <option value="">-Choose-</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <has-error :form="form" field="status"></has-error>
                        </div>
                        <p></p>
                    </div>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save</button>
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
        currentbill: {}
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
            title: "EDUTAMS - Update Bill"
        };
    },
    data() {
        return {
            editBillLoading: false,
            vendors: {},
            charts: {},
            form: new Form({
                status: this.currentbill.status,
                purpose: this.currentbill.purpose,
                amount: this.currentbill.amount,
                id: this.currentbill.id
            })
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-bill");
        },
        updateBill(){
            this.editBillLoading = true;
            this.form.post(this.$route('finance.bills.edit'))
            .then(({ data }) => {
                this.editBillLoading = false;
                this.$emit('bill-updated', data);
                toastr["success"](this.getMessage("editSuccess", ['Bill']), "success"); 
                this.closeMe();
            })
            .catch((err) => {
                this.editBillLoading = false;
                this.$swal("Error", this.getMessage("editFailed", ['Bill']), "error");
            });
        },
    },
    mounted() {

    },
}
</script>
<style scoped>

</style>