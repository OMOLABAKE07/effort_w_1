<template>
    <div class="main-card card">
    <VueElementLoading :active="createChartLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createChart">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Account Number</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 101)" v-model="form.accountNumber"
                        :class="{ 'is-invalid': form.errors.has('accountNumber') }" 
                        name="phone" v-mask="'###########'" required
                    />
                    <has-error :form="form" field="accountNumber"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Account Title</span>
                </div>
                <input type="text" class="form-control" v-model="form.accountTitle"
                    :class="{ 'is-invalid': form.errors.has('accountTitle') }" name="accountTitle" required
                />
                <has-error :form="form" field="accountTitle"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Description</span>
                    </div>
                    <textarea class="form-control" v-model="form.description" name="description"
                        :class="{ 'is-invalid': form.errors.has('description') }"
                    ></textarea>
                    <has-error :form="form" field="description"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Category</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.category" name="category" 
                        :class="{ 'is-invalid': form.errors.has('category') }" required>
                        <option value="">-Choose-</option>
                        <option value="income">Income</option>
                        <option value="expenditure">Expenditure</option>
                    </select>
                    <has-error :form="form" field="category"></has-error>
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
            title: "EDUTAMS - Create Chart of Account"
        };
    },
    data() {
        return {
            createChartLoading: false,
            form: new Form({
                accountNumber: '',
                accountTitle: '',
                description: '',
                category: '',
                status: ''
            })
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("create-chart");
        },
        createChart(){
            this.createChartLoading = true;
            this.form.post(this.$route('finance.chart-of-account.create'))
            .then(({ data }) => {
                this.createChartLoading = false;
                this.$emit('chart-created', data);
                toastr["success"](this.getMessage("createSuccess", ['Chart of Account']), "success"); 
                this.closeMe();
            })
            .catch((err) => {
                this.createChartLoading = false;
                this.$swal("Error", this.getMessage("createFailed", ['Chart of Account']), "error");
                console.log(err)
            });
        },
    }
}
</script>
<style scoped>

</style>