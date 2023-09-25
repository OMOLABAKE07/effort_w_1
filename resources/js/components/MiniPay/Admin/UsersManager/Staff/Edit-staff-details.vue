<template>
    <div class="main-card card">
    <VueElementLoading :active="editStaffLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateStaffDetails">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Staff ID</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.user_id" 
                        :class="{ 'is-invalid': form.errors.has('user_id') }" name="user_id" required 
                    />
                    <has-error :form="form" field="user_id"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Firstname</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.fname" 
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
                    <input type="text" class="form-control" v-model="form.lname"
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
                <input type="text" class="form-control" v-model="form.mname"
                    :class="{ 'is-invalid': form.errors.has('middleName') }" name="middleName" 
                />
                <has-error :form="form" field="middleName"></has-error>
              </div>
              <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Staff Email</span>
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
                    <span class="input-group-text">Staff Phone</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 08051111111)" v-model="form.phone"
                        :class="{ 'is-invalid': form.errors.has('phone') }" 
                        name="phone" v-mask="'###########'"
                    />
                    <has-error :form="form" field="phone"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Date of Birth</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('dob') }" 
                        name="birthDate" v-model="form.dob"
                    />
                    <has-error :form="form" field="dob"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Sex</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.sex" name="sex" :class="{ 'is-invalid': form.errors.has('sex') }"  required>
                        <option value="">-Choose-</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <has-error :form="form" field="sex"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Staff Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.staff_type" name="staff_type" :class="{ 'is-invalid': form.errors.has('staff_type') }"  required>
                        <option value>-Choose-</option>
                        <option value="teaching">Teaching</option>
                        <option value="non-teaching">Non-Teaching</option>
                    </select>
                    <has-error :form="form" field="staff_type"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">State</span>
                </div>
                <select v-if="form.state_id == null"
                  class="form-control custom-select"
                  v-model="form.state_id"
                  @change="getLga(form.state_id)" name=state
                >
                  <option value>-- Choose --</option>
                  <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                </select>
                <select v-if="form.state_id != null"
                  class="form-control custom-select"
                  v-model="form.state_id"
                  @change="getLga(form.state_id)" name=state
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
                        <option value="Islam">Islam</option>
                        <option value="Christianity">Christianity</option>
                        <option value="Traditional">Traditional</option>
                        <option value="Others">Others</option>
                    </select>
                    <has-error :form="form" field="religion"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Employment Date</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('emp_date') }" 
                        name="emp_date" v-model="form.emp_date"
                    />
                    <has-error :form="form" field="emp_date"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Confirmation Date</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('confirm_date') }" 
                        name="confirm_date" v-model="form.confirm_date"
                    />
                    <has-error :form="form" field="confirm_date"></has-error>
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
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Guarantor Name</span>
                    </div>
                    <input type="text" class="form-control" :class="{ 'is-invalid': form.errors.has('guarantor_name') }" 
                        name="guarantor_name" v-model="form.guarantor_name"
                    />
                    <has-error :form="form" field="guarantor_name"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Guarantor Phone</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 08051111111)" v-model="form.guarantor_phone"
                        :class="{ 'is-invalid': form.errors.has('guarantor_phone') }" 
                        name="guarantor_phone" v-mask="'###########'"
                    />
                    <has-error :form="form" field="guarantor_phone"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Guarantor Address</span>
                </div>
                <textarea class="form-control" v-model="form.guarantor_address" name="guarantor_address"
                        :class="{ 'is-invalid': form.errors.has('guarantor_address') }"
                    ></textarea>
                    <has-error :form="form" field="guarantor_address"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-12">
                <hr><h5 style="color: #777777"><b>Next of Kin details</b></h5><hr>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Name</span>
                    </div>
                    <input type="text" class="form-control" :class="{ 'is-invalid': form.errors.has('nxt_kin_name') }" 
                        name="nxt_kin_name" v-model="form.nxt_kin_name"
                    />
                    <has-error :form="form" field="nxt_kin_name"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Phone Number</span>
                    </div>
                    <input type="text" class="form-control" placeholder="(e.g. 08051111111)" v-model="form.nxt_kin_phone"
                        :class="{ 'is-invalid': form.errors.has('nxt_kin_phone') }" 
                        name="nxt_kin_phone" v-mask="'###########'"
                    />
                    <has-error :form="form" field="nxt_kin_phone"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Relationship</span>
                    </div>
                    <input type="text" class="form-control" :class="{ 'is-invalid': form.errors.has('nxt_kin_relationship') }" 
                        name="nxt_kin_relationship" v-model="form.nxt_kin_relationship"
                    />
                    <has-error :form="form" field="nxt_kin_relationship"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Address</span>
                </div>
                <textarea class="form-control" v-model="form.nxt_kin_address" name="nxt_kin_address"
                        :class="{ 'is-invalid': form.errors.has('nxt_kin_address') }"
                    ></textarea>
                    <has-error :form="form" field="nxt_kin_address"></has-error>
                </div>
                <p></p>
            </div>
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
        current_staff: {},
        states:{}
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
        title: "EDUTAMS - Edit Staff"
        };
    },
    data() {
        return {
           editStaffLoading: false,
           staff_phone:'',
           getLgaLoading: false,
           lgas:{},
           staff : {},
           form: new Form(
               this.current_staff
           )
        }
    },
    
    methods: {
        closeMe() {
            this.my_modal.hide("edit-staff");
        },
        updateStaffDetails() {
            this.editStaffLoading = true;
            this.form.post('/users/staff/update')
            .then(({ data }) => {
                this.editStaffLoading = false;
                toastr["success"](this.getMessage("editSuccess", ['Staff']), "success"); 
                this.$emit('staff-updated', data);
                this.closeMe();
            })
            .catch((err) => {
                this.editStaffLoading = false;
                this.$swal("Error", this.getMessage("editFailed", ['Staff']), "error");
                console.log(err)
            });
        },
        getLga(data) {
            this.getLgaLoading = true;
            axios
                .get(this.$route("app.lgas", data))
                .then((res) => {
                    this.lgas = res.data;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getLgaLoading= false;
                });
        }
    },
    mounted(){
        if(this.form.state_id != null){
            this.getLga(this.form.state_id)
        }
    }
}
</script>
<style scoped>

</style>