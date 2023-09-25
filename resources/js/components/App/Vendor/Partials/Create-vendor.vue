<template>
    <div class="main-card card">
    <VueElementLoading :active="createVendorLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createVendor">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12">
                <ImageUpload :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Firstname</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.firstName" 
                        :class="{ 'is-invalid': form.errors.has('firstName') }" name="firstName" required 
                    />
                    <has-error :form="form" field="firstName"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Lastname</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.lastName"
                        :class="{ 'is-invalid': form.errors.has('lastName') }" name="lastName" required 
                    />
                    <has-error :form="form" field="lastName"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Other Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.middleName"
                    :class="{ 'is-invalid': form.errors.has('middleName') }" name="middleName" 
                />
                <has-error :form="form" field="middleName"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Phone Number</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 08051111111)" v-model="form.phone"
                        :class="{ 'is-invalid': form.errors.has('phone') }" 
                        name="phone" v-mask="'###########'" required
                    />
                    <has-error :form="form" field="phone"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Bank Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.bankName"
                    :class="{ 'is-invalid': form.errors.has('bankName') }" name="bankName" required
                />
                <has-error :form="form" field="bankName"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Account Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.accountType" name="accountType" :class="{ 'is-invalid': form.errors.has('accountType') }" required >
                        <option value="">-Choose-</option>
                        <option value="savings">Savings</option>
                        <option value="current">Current</option>
                    </select>
                    <has-error :form="form" field="accountType"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Account Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.accountName"
                    :class="{ 'is-invalid': form.errors.has('accountName') }" name="accountName" required
                />
                <has-error :form="form" field="accountName"></has-error>
              </div>
              <p></p>
            </div>
             <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Account Number</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 012345678901)" v-model="form.accountNumber"
                        :class="{ 'is-invalid': form.errors.has('accountNumber') }" 
                        name="accountNumber" v-mask="'##########'" required
                    />
                    <has-error :form="form" field="accountNumber"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Company Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.companyName" required
                    :class="{ 'is-invalid': form.errors.has('companyName') }" name="companyName" 
                />
                <has-error :form="form" field="companyName"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Contact Address</span>
                    </div>
                    <textarea class="form-control" v-model="form.address" name="address"
                        :class="{ 'is-invalid': form.errors.has('address') }"
                    ></textarea>
                    <has-error :form="form" field="address"></has-error>
                </div>
                <p></p>
            </div>
            <!-- <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Sex</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.sex" name="sex" :class="{ 'is-invalid': form.errors.has('sex') }" required >
                        <option value="">-Choose-</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <has-error :form="form" field="sex"></has-error>
                </div>
                <p></p>
            </div> -->
        </div>
        <!-- <div class="row" v-if="showmore == true">
            <div class="col-12">
                <h5 style="color: #777777"><b>OTHER INFORMATION </b><small>(Note: The following fields are optional)</small></h5><hr>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                </div>
                <input type="email" class="form-control" v-model="form.email"
                    :class="{ 'is-invalid': form.errors.has('email') }" name="email"
                />
                <has-error :form="form" field="email"></has-error>
                </div>
                <p></p>                
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Date of Birth</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('birthDate') }" 
                        name="birthDate" v-model="form.birthDate"
                    />
                    <has-error :form="form" field="birthDate"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">State</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.state"
                  @change="getLga()" name=state
                >
                  <option value>-- Choose --</option>
                  <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                </select>
              </div>
            </div>

            <div class="col-sm-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="getLgaLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                    <span class="input-group-text" v-else>Lga</span>
                </div>
                <select class="form-control custom-select" v-model="form.lga_id" name="lga_id">
                  <option>-- Choose --</option>
                  <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                </select>
              </div>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Religion</span>
                    </div>
                    <select class="form-control custom-select"  v-model="form.religion" name="religion" :class="{ 'is-invalid': form.errors.has('religion') }">
                        <option value="">-Choose-</option>
                        <option value="islam">Islam</option>
                        <option value="christianity">Christianity</option>
                        <option value="traditional">Traditional</option>
                        <option value="others">Others</option>
                    </select>
                    <has-error :form="form" field="religion"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Occupation</span>
                </div>
                <input type="text" class="form-control" v-model="form.occupation"
                    :class="{ 'is-invalid': form.errors.has('occupation') }" name="occupation" 
                />
                <has-error :form="form" field="occupation"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Marital Status</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.maritalStatus" name="maritalStatus" 
                        :class="{ 'is-invalid': form.errors.has('maritalStatus') }">
                        <option value="">-Choose-</option>
                        <option value="married">Married</option>
                        <option value="single">Single</option>
                        <option value="divorced">Divorced</option>
                        <option value="widow">Widow</option>
                    </select>
                    <has-error :form="form" field="maritalStatus"></has-error>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Contact Address</span>
                    </div>
                    <textarea class="form-control" v-model="form.address" name="address"
                        :class="{ 'is-invalid': form.errors.has('address') }"
                    ></textarea>
                    <has-error :form="form" field="address"></has-error>
                </div>
                <p></p>
            </div>
        </div> -->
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
import ImageUpload from '@/components/App/Academic/Schools/ImageUpload';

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
        VueElementLoading,
        ImageUpload
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Create Vendor"
        };
    },
    data() {
        return {
            showmore: false,
            text: "Show More",
            lgas:{},
            createVendorLoading: false,
            getLgaLoading: false,
            formTitle: "Upload Passport",
            imgType: "image/x-png,image/gif,image/jpeg",
            image: "",
            form: new Form({
                img: '',
                firstName: '',
                lastName: '',
                middleName: '',
                phone: '',
                companyName: '',
                bankName: '',
                accountName: '',
                accountNumber: '',
                accountType: '',
                address: '',
                // lga_id: '',
                //birthDate: '',
                //email: '',
                //sex: '',
                // state:'',
                // religion:'',
                // maritalStatus: '',
                // state:'',
                // occupation:''
            })
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("create-vendor");
        },
        showForm(){
            if(this.text == "Show More"){
                this.text = "Show Less"
            }
            else if(this.text == "Show Less"){
                this.text = "Show More"
            } 
            this.showmore = !this.showmore
        },
        createVendor(){
            this.createVendorLoading = true;
            this.form.post('/vendor/create')
            .then(({ data }) => {
                this.createVendorLoading = false;
                this.$emit('vendor-created', data);
                toastr["success"](this.getMessage("createSuccess", ['Vendor']), "success"); 
                this.closeMe();
            })
            .catch((err) => {
                this.createVendorLoading = false;
                this.$swal("Error", this.getMessage("createFailed", ['Vendor']), "error");
                console.log(err)
            });
        },
        getImgData(data) {
            this.form.img = data;
        }
    }
}
</script>
<style scoped>

</style>