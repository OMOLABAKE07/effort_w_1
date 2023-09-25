<template>
    <div class="main-card card">
    <VueElementLoading :active="editStudentLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateStudentDetails">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Student ID</span>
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
                    <span class="input-group-text">Phone Number</span>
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
                    <input type="date" class="form-control" :class="{ 'is-invalid': form.errors.has('birthDate') }" 
                        name="birthDate" v-model="form.dob"
                    />
                    <has-error :form="form" field="birthDate"></has-error>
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
                    <span class="input-group-text">Study Mode</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.study_mode_id" name="studyMode" @change="setStudyModeName(form.study_mode_id)" 
                    :class="{ 'is-invalid': form.errors.has('studyMode') }"  required>
                        <option value="">-Select Study Mode-</option>
                        <option v-for="st_mode in studyModes" :key="st_mode.id" :value="st_mode.id">{{st_mode.studymode_name}}</option>
                    </select>
                    <has-error :form="form" field="studyMode"></has-error>
                </div>
                <p></p>
            </div>
            
            <div class="col-sm-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.status" name="student.status"
                        :class="{ 'is-invalid': form.errors.has('student.status') }">
                        <option value="">-Choose-</option>
                        <option value="student">Student</option>
                        <option value="graduated">Graduated</option>
                        <option value="transferred">Transferred</option>
                    </select>
                    <has-error :form="form" field="student.status"></has-error>
                </div>
                <p></p>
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
        states:{},
        current_student: {}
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
        title: "EDUTAMS - Edit Student"
        };
    },
    data() {
        return {
           editStudentLoading: false,
           getLgaLoading: false,
           lgas:{},
           form: new Form(
               this.current_student
           ),
           studyModes: {}
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-student");
        },
        updateStudentDetails(){
            this.editStudentLoading = true;
            this.form.post('/users/student/update')
            .then(({ data }) => {
                this.editStudentLoading = false;
                toastr["success"](this.getMessage("editSuccess", ['Student']), "success"); 
                this.$emit('student-updated', data);
                this.closeMe();
            })
            .catch((err) => {
                this.editStudentLoading = false;
                this.$swal("Error", this.getMessage("editFailed", ['Student']), "error");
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
        getStudyMode(){
            this.regLoading = true;
            axios
                .get(this.$route("registration.studymode.get"))
                .then((res) =>{
                    this.studyModes = res.data;
                    this.regLoading = false;
                })
                .catch((err) =>{
                    swal("Error", "unable to get study mode", "error");
                });
                
        },
        setStudyModeName(id){
            this.studyModes.forEach(st_mode =>{
                if(id == ''){
                    this.form.stModeName = ''
                }
                if(st_mode.id == id){
                    this.form.stModeName = st_mode.studymode_name
                }
            });
        },
    },
    mounted(){
        this.getStudyMode();
        if(this.form.state_id != null){
            this.getLga(this.form.state_id)
        }
    }
}
</script>
<style scoped>

</style>