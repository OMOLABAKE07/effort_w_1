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

            <div class="col-md-6 ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Date Of First Appointment</span>
                    </div>
                    <input type="date" class="form-control" v-model="form.date_of_first_appointment" required />
            
                </div>
            </div>
            <div class="col-md-6 ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Employment Status</span>
                    </div>
                    <select name="" class="form-control custom-select" v-model="form.employment_status_id" required>
                        <option value="">--Select--</option>
                        <option v-for="emp in employement_status" :value="emp.id" :key="emp.id">{{ emp.name }}</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Grade</span>
                    </div>
            
                    <select name="" class="form-control custom-select" v-model="form.grade_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(gr, i) in teachers_grade" :key="i" :value="gr.id">{{gr.name}}</option>
            
                    </select>
            
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Specialization</span>
                    </div>
            
                    <select name="" class="form-control custom-select" v-model="form.specialization_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(sp, i) in specializations" :key="i" :value="sp.id">{{sp.name}}</option>
            
                    </select>
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Date posted to school</span>
                    </div>
                    <input type="date" class="form-control" v-model="form.date_posted_to_school" required />
            
                </div>
            </div>

            <div class="col-sm-6 mt-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Employment Date</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('emp_date') }" name="emp_date"
                        v-model="form.emp_date" required/>
                    <has-error :form="form" field="emp_date"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-sm-6 mt-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Confirmation Date</span>
                    </div>
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('confirm_date') }"
                        name="confirm_date" v-model="form.confirm_date" required/>
                    <has-error :form="form" field="confirm_date"></has-error>
                </div>
                <p></p>
            </div>
            <div class="col-md-6 mt-3 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Staff Status</span>
                    </div>
                    <select name="" class="form-control custom-select" v-model="form.staff_status" required>
                        <option value="">--Select--</option>
                        <option value="active">Active</option>
                        <option value="retired">Retired</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                        <option value="dead">Dead</option>
                        <option value="transferred">Transferred</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-12 col-12 mt-1 mb-2">
            
                <button type="button" @click="addSearchResult(searchInputs)" class="btn btn-primary btn-md float-right mr-2 ">
                    <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                    Add Qualifications
                </button>
            
            </div>
            <div class="row col-md-12">
                <div class="col-md-8"></div>
                <div class="col-md-2">
                    <span class="hide_heading">Select Highest <br> Qualification</span>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row col-md-12 col-12 mobile_resp" v-if="searchInputs.length > 0 ">
                <div class=" row col-md-12 col-12 mobile_resp" v-for="(inp, i) in searchInputs" :key="'inp' + i">
                    <div class="col-md-4 col-12 mb-3 mobile_padding">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Qualification</span>
                            </div>
                            <select name="" class="form-control custom-select" v-model="inp.qualification" :id="`search${i}`"
                                @change="runProcess(i)" required>
                                <option value="">--Select--</option>
                                <option v-for="(qns, i) in qualifications" :key="i" :value="qns.id">{{qns.name}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-12 mobile_padding">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Date</span>
                            </div>
                            <select name="" class="form-control custom-select" v-model="inp.qualification_date" required>
                                <option value="">--Select Year--</option>
                                <option v-for="(year, i) in years" :key="i" :value="year">{{year}}</option>
                            </select>
            
            
                        </div>
                    </div>
            
                    <div class="col-md-2 col-12 text-center display">
                        <span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Highest Qualification</span>
                    </div>
            
                    <div class="col-md-2 col-12 mt-2 ml-4 mobile_padding1 ">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input class="form-check-input centered mt-1 mobile_padding3" :id="'flexRadioDefault'+i" type="radio"
                            required name="flexRadioDefault" :value="inp.is_highest" v-model="inp.is_highest"
                            @click="runProcess(i)">
                    </div>
                    <div class="col-md-1 col-12 ml-4 mobile_padding2">
                        <button v-if="i > 0" type="button" @click="removeSearchResult(i, searchInputs)"
                            class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash">
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Major Subject</span>
                    </div>
            
                    <select name="" class="form-control custom-select" v-model="form.major_subject_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(sub, i) in teachers_subject" :key="i" :value="sub.id">{{sub.subject_name}}</option>
            
                    </select>
            
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Minor Subject</span>
                    </div>
            
                    <select name="" class="form-control custom-select" v-model="form.minor_subject_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(subj, i) in teachers_subject" :key="i" :value="subj.id">{{subj.subject_name}}</option>
            
                    </select>
                </div>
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
           ),
            employement_status: "",
            teachers_grade: "",
            specializations: "",
            qualifications: "",
            years: [],
            teachers_subject: "",
            searchInputs: [],

        }
    },
    
    methods: {
        closeMe() {
            this.my_modal.hide("edit-staff");
        },
        updateStaffDetails() {
            this.editStaffLoading = true;
            this.form.qualifications = JSON.stringify(this.searchInputs);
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
        },

        fetch_employement_status() {

            this.loading = true;
            axios.get("/get-employment-status")
                .then(res => {
                    this.employement_status = res.data;
                }).catch(err => {
                    toastr.error("Unable to fetch employement try again later");
                }).finally(() => this.loading = false);
        },

        get_teachers_grades() {

            this.loading = true;
            axios.get("/get-teacher-grade")
                .then(res => {
                    this.teachers_grade = res.data

                }).catch(err => {
                    toastr.error("Unable to fetch teachers grades, try again later");
                }).finally(() => this.loading = false);
        },

        fetch_specialization() {

            this.loading = true;
            axios.get("/get-specializations")
                .then(res => {
                    this.specializations = res.data
                }).catch(err => {
                    toastr.error("Unable to fetch specializations, try again later");
                }).finally(() => this.loading = false);
        },


        qualification() {

            this.loading = true;
            axios.get("/get-qualification")
                .then(res => {
                    this.qualifications = res.data
                }).catch(err => {
                    toastr.error("Unable to fetch qualification, try again later");
                }).finally(() => this.loading = false);
        },

        addSearchResult(searchInputs) {
            this.searchInputs.push({});
        },

        runProcess(ind) {
            this.searchInputs.forEach((item, i) => {
                this.searchInputs[i].is_highest = false;
            })

            this.searchInputs[ind].is_highest = true;
        },

        setYears() {
            let currentYear = new Date().getFullYear()
            let startYear = 1980
            while (startYear <= currentYear) {
                this.years.push(startYear++)
            };
        },

        removeSearchResult(i) {
            this.searchInputs.splice(i, 1);
        },

        get_teachers_subjects() {

            this.loading = true;
            axios.get("/get-teacher-subjects")
                .then(res => {
                    this.teachers_subject = res.data

                }).catch(err => {
                    toastr.error("Unable to fetch teachers subjects, try again later");
                }).finally(() => this.loading = false);
        },
    },
    mounted(){
        if(this.form.state_id != null){
            this.getLga(this.form.state_id)
        };
        this.fetch_employement_status();
        this.get_teachers_grades();
        this.fetch_specialization();
        this.qualification();
        this.setYears();
        this.get_teachers_subjects();
        this.searchInputs = [{ qualification: "", qualification_date: "" }]
        if (this.current_staff.teachers_qualification.length) {
            this.searchInputs = this.current_staff.teachers_qualification.map((el, i) => {
                return {
                    qualification: el.qualification_id,
                    qualification_date: el.year,
                    is_highest: el.is_highest == 'yes' ? true : false,
                }
            })
            let ind = this.searchInputs.map(el => el.is_highest).indexOf(true);



        } else {
            this.searchInputs = [{ qualification: "", qualification_date: "" }]
        };

    }
}
</script>
<style scoped>
.display {
    display: none;
}

@media only screen and (max-width: 850px) {

    .mobile_resp {
        padding-bottom: 35px;
        padding-left: 35px;
    }

    .display {

        display: block;

    }

    .mobile_padding {
        padding-bottom: 10px;
        padding-top: 20px;
    }

    .mobile_padding1 {
        padding-bottom: 40px;
        display: flex;
        justify-content: center;
    }

    .mobile_padding2 {
        display: flex;
        justify-content: center;
        padding-left: 15px;
    }

    .hide_heading {
        display: none;
    }
}
</style>