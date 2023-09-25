<template>
  <div>
    <div class="main-card mb-4 mt-4 card" v-if="userHasPermission('bursary.paymentname.view')">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-ribbon icon-gradient bg-plum-plate"></i>Result View Settings  &nbsp; <b-badge href="#" variant="info" id="resultView" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'resultView'"
              :placement="'right'"
              title="Student Result View Settings"
              triggers="hover focus"
              :content="'Condition Students result view to be dependent on selected types of payments'">
          </b-popover>

        </div>
        <div class="card-body">  
            <div class="row">              
                <div class="col-sm-12 mb-4 font-size-lg table-info">
                    <span class="mr-3 ml-3">Students' Result view dependent on payment?</span>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="form.payCondition" id="customRadio1" name="example1" value="yes">
                        <label class="custom-control-label" for="customRadio1">Yes</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="form.payCondition" id="customRadio2" name="example1" value="no">
                        <label class="custom-control-label" for="customRadio2">No</label>
                    </div>
                    <has-error :form="form" field="payCondition"></has-error>
                    <p></p>
                </div> 
                <div class="col-sm-12 mb-4" v-show="form.payCondition=='yes'"> 
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Payment Type</span>
                        </div>
                        <select class="form-control custom-select"  v-model="form.payType" name="payType" @change="resetPayMethods">
                            <option value="">-Select-</option>
                            <option value="compulsory">Compulsory</option>
                            <option value="optional">Optional</option>
                            <option value="both">Both</option>
                        </select>
                        <has-error :form="form" field="payType"></has-error>
                    </div>
                    <p></p>
                </div> 
                <div class="col-sm-12 mb-3 font-size-lg table-info" v-if="form.payType=='compulsory' || form.payType=='optional'">
                    <span class="mr-3 ml-3">Payment Method</span>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="form.payMethod" id="customRadio3" name="example2" value="full">
                        <label class="custom-control-label" for="customRadio3">Full Payment</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="form.payMethod" id="customRadio4" name="example2" value="part">
                        <label class="custom-control-label" for="customRadio4">Part Payment</label>
                    </div>
                    <has-error :form="form" field="payMethod"></has-error>
                    <p></p>
                </div>
                <div class="col-sm-12 mb-3 font-size-lg" v-if="form.payType=='both'">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 text-center" style="border-right: 1px solid #777777">
                                    <center class="mr-3 ml-3"><h6 class="text-underline font-weight-bold">Compulsory Payment Method</h6></center>
                                    <div class="custom-control custom-radio custom-control-inline mt-2">
                                        <input type="radio" class="custom-control-input" v-model="form.compPayMethod" id="customRadio5" name="example3" value="full">
                                        <label class="custom-control-label" for="customRadio5">Full Payment</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline mt-2">
                                        <input type="radio" class="custom-control-input" v-model="form.compPayMethod" id="customRadio6" name="example3" value="part">
                                        <label class="custom-control-label" for="customRadio6">Part Payment</label>
                                    </div>
                                    <has-error :form="form" field="payCondition"></has-error>
                                    <p></p>
                                </div>
                                <div class="col-sm-6 text-center">
                                    <center class="mr-3 ml-3"><h6 class="text-underline font-weight-bold">Optional Payment Method</h6></center>
                                    <div class="custom-control custom-radio custom-control-inline mt-2">
                                        <input type="radio" class="custom-control-input" v-model="form.optPayMethod" id="customRadio7" name="example4" value="full">
                                        <label class="custom-control-label" for="customRadio7">Full Payment</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline mt-2">
                                        <input type="radio" class="custom-control-input" v-model="form.optPayMethod" id="customRadio8" name="example4" value="part">
                                        <label class="custom-control-label" for="customRadio8">Part Payment</label>
                                    </div>
                                    <has-error :form="form" field="payCondition"></has-error>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button class="btn btn-primary" @click="saveResultSettings"
                :disabled="((form.payType=='compulsory' || form.payType=='compulsory'=='optional')&&form.payMethod=='') || 
                            (form.payType=='both' && (form.compPayMethod=='' || form.optPayMethod=='')) || form.payCondition==''||
                            form.payType==''">
                SAVE
            </button>
        </div>
      </div>     
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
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
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon,  
    },
    data(){
        return {
            loading: false,
             form: new Form({
                 payCondition: '',
                 payType: '',
                 payMethod: '',
                 compPayMethod: '',
                 optPayMethod: ''
             })
        }
    },
    methods: {
        resetPayMethods(){
            this.form.payMethod = '';
            this.form.compPayMethod= '';
            this.form.optPayMethod= '';
        },
        getResultSettings(){
            axios.get(this.$route('bursary.settings.payment_result.fetch'))
                .then((res) => {
                    this.form.payCondition = res.data.pay_condition;
                    this.form.payType = res.data.pay_type;
                    this.form.payMethod = res.data.pay_method;
                    this.form.compPayMethod = res.data.compulsory_pay_method;
                    this.form.optPayMethod = res.data.optional_pay_method;
                })
                .catch((error) => {

                })
        },
        saveResultSettings(){
            this.loading = true;
            this.form.post(this.$route('bursary.settings.payment_result'))
                .then((res) => {
                    toastr["success"](this.getMessage("SuccessMessage"),"Success");
                    this.getResultSettings();
                })
                .catch((err) => {
                    toastr["Error"](this.getMessage("failedMessage"),"Error");
                })
                .finally(() => {
                    this.loading = false;
                })
        }
    },
    mounted(){
        this.getResultSettings();
    },
}
</script>

<style scoped>

</style>