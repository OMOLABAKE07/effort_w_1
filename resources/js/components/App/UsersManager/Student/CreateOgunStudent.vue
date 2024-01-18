<template>
    <div>
        <VueElementLoading :active="createStudentLoading" spinner="line-scale" color="var(--primary)" />
        <div class="card mb-3">
            <div class="card-body">
                <div class="font-size-lg table-info">
                    <span class="mr-3 ml-3">Is Learner from Ogun state?</span>
                    <div class="custom-control custom-radio custom-control-inline my-2">
                        <input type="radio" class="custom-control-input" v-model="form.stateFrom" id="customRadio1" name="example1" value="yes">
                        <label class="custom-control-label" for="customRadio1">Yes</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline my-2">
                        <input type="radio" class="custom-control-input" v-model="form.stateFrom" id="customRadio2" name="example1" value="no">
                        <label class="custom-control-label" for="customRadio2">No</label>
                    </div>
                </div> 
                <div v-if="form.stateFrom == 'yes'" class="table-warning my-3 p-3">
                    <div class="row">
                        <div class="col-md-12 ">
                            <div class="input-group">
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        Learner's ID
                                    </div>
                                </div>
                                <input v-model="form.learnerId" type="text" class="form-control" placeholder="Enter Learner ID (LIN)...">
                                <div class="input-group-prepend">
                                    <button type="button" @click="fetchLearnersData(form.learnerId)" class="btn btn btn-success">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive-sm my-3" v-if="verifiedLearner">
                        <table class="table table-bordered table-sm table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="2%">#</th>
                                    <th width="45%">User record</th>
                                </tr>
                            </thead>
                            <tbody >
                                <tr>
                                    <td style="vertical-align: middle;">1</td>
                                    <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                <img
                                                    width="42"
                                                    height="50"
                                                    :src="verifiedLearner.image"
                                                    alt=""
                                                    class="rounded"
                                                />
                                                </div>
                                                <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                        {{ verifiedLearner.lname + " " + verifiedLearner.fname + " " + verifiedLearner.mname }}
                                                    </div>
                                                    <div class="widget-heading text-capitalize">
                                                        {{ verifiedLearner.sex }}
                                                    </div>
                                                    <div class="widget-heading">
                                                        {{ verifiedLearner.dob }}
                                                    </div>
                                                    <div class="widget-heading mb-1" >
                                                        <p class="mb-0" v-if="verifiedLearner.lga !=null"><b>Lga: </b>{{ verifiedLearner.lga.state.stname + ' - ' +verifiedLearner.lga.lganame }} </p>
                                                        <p class="mb-0"  v-else><b>Lga: </b>Not set </p>
                                                    </div>
                                                </div>
                                                <div class="widget-content-right" v-if="verifiedLearner.userid">
                                                    <div class="badge badge-danger">{{ verifiedLearner.userid }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="alert alert-info" v-if="!create_status">
                            <h5>Is this the student you are looking for ?
                                <span class="float-right"> 
                                    <button type="button" @click="fillData" class="btn-sm px-3 btn btn-success mr-2">Yes</button>
                                    <button type="button" @click="clearData" class="btn-sm px-3 btn btn-danger">No</button>
                                </span> 
                            </h5>
                        </div>
                    </div>
                    <div class="alert alert-info shadow-sm my-3" v-else>
                        <h5>No records found</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-card card" v-if="form.stateFrom == 'no' || create_status">
            <form @submit.prevent="createStudent">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-4 mb-2 py-3">
                                <ImageUpload :formTitle="'Passport'" :imgType="imgType" v-on:imgData="getImgData($event)"></ImageUpload>
                            </div>
                            <div class="col-8">
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right">
                                <b-badge href="#" variant="info" id="studentCreate" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                                <b-popover :target="'studentCreate'"
                                        :placement="'right'"
                                        title="Add a single Student"
                                        triggers="hover focus"
                                        :content="'Kindly fill in the information of your student then click on the save button.'">
                                </b-popover>
                            </div>
                                <div class="col-sm-12">
                                    <h5 style="color:#777777"><b>BASIC INFORMATION </b><small>(Note: The following fields are required)</small></h5><hr>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Student ID</span>
                                                </div>
                                                <input type="text" class="form-control" v-model="form.userId"
                                                    :class="{ 'is-invalid': form.errors.has('userId') }" name="userId"
                                                />
                                                <has-error :form="form" field="userId"></has-error>
                                            </div>
                                            <p></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Firstname</span>
                                                </div>
                                                <input type="text" class="form-control" v-model="form.firstName"
                                                    :class="{ 'is-invalid': form.errors.has('firstName') }" name="firstName"
                                                    :disabled="create_status"
                                                />
                                                <has-error :form="form" field="firstName"></has-error>
                                            </div>
                                            <p></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Surname</span>
                                                </div>
                                                <input type="text" class="form-control" v-model="form.lastName"
                                                    :class="{ 'is-invalid': form.errors.has('lastName') }" name="lastName"
                                                    :disabled="create_status"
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
                                                :disabled="create_status"
                                            />
                                            <has-error :form="form" field="middleName"></has-error>
                                        </div>
                                        <p></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Sex</span>
                                                </div>
                                                <select class="form-control custom-select" v-model="form.sex" name="sex" :class="{ 'is-invalid': form.errors.has('sex') }" :disabled="create_status">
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
                                                <span class="input-group-text">Study Mode</span>
                                                </div>
                                                <select class="form-control custom-select" v-model="form.studyMode" name="studyMode" @change="setStudyModeName(form.studyMode)"
                                                :class="{ 'is-invalid': form.errors.has('studyMode') }">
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
                                                <span class="input-group-text">Date of Birth</span>
                                                </div>
                                                <input type="date" required class="form-control" :class="{ 'is-invalid': form.errors.has('birthDate') }"
                                                    name="birthDate" v-model="form.birthDate"
                                                />
                                                <has-error :form="form" field="birthDate"></has-error>
                                            </div>
                                            <p></p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">State of Origin</span>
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
                                                <span class="input-group-text" v-else>Lga of Origin</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="form.lga_id" name="lga_id" required>
                                            <option>-- Choose --</option>
                                            <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                                            </select>
                                        </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">State of birth</span>
                                            </div>
                                            <select name="" class="form-control custom-select"  v-model="form.birth_state_id" @change="getLga2(form.birth_state_id)">
                                                <option value="">--Select state--</option>
                                                <option v-for="(state, i) in states" :key="i" :value="state.id">{{state.stname}}</option>
                                            </select>
                                            </div>
                                        </div>
                    
                                        <div class="col-md-6 mb-3">
                                            <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" v-if="getBirthLgaLoading"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                                <span v-else class="input-group-text"> Local Govt. of Birth</span>
                                            </div>
                                            <select required name="" class="form-control custom-select"  v-model="form.lga_of_birth_id">
                                                <option value="">--Select lgas--</option>
                                                <option v-for="(lga1, i) in birthLgas" :key="i" :value="lga1.id">{{lga1.lganame}}</option>
                                            </select>
                                            </div>
                                        </div>
                    
                                        <div class="col-md-6 mb-3">
                                            <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Birth Certificate No.</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="form.birth_cert_no" />
                                            </div>
                                        </div>
                    
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text">Programme</span>
                                                </div>
                                                <select class="form-control custom-select" v-model="form.prog_id" name="prog" required
                                                :class="{ 'is-invalid': form.errors.has('prog') }" @change="getClassDesc(); setProgName(form.prog_id)">
                                                    <option value="">-- Select Programme -- </option>
                                                    <option v-for="program in programmes" :key="program.id" :value="program.id">
                                                        {{program.prog_name}}
                                                    </option>
                                                </select>
                                                <has-error :form="form" field="prog"></has-error>
                                            </div>
                                            <p></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                                    <span class="input-group-text" v-else>Classes</span>
                                                </div>
                                                <select class="form-control custom-select" v-model="form.classDesc" @change="setClassName(form.classDesc, class_descriptions)" name="classDesc"
                                                :class="{ 'is-invalid': form.errors.has('classDesc') }" required>
                                                    <option value="">-- Select Class --</option>
                                                    <option v-for="classname in class_descriptions" :key="classname.id" :value="classname.id">
                                                        {{classname.className}}
                                                    </option>
                                                </select>
                                                <has-error :form="form" field="classDesc"></has-error>
                                            </div>
                                            <p></p>
                                        </div>
                    
                                        <div class="col-md-6">
                                            <span class="font-weight-bold mr-3">Physically Challenged:</span>
                                            <div class="custom-control custom-radio custom-control-inline mt-3 pl-3">
                                                <input v-model="form.physically_challenged" type="radio" class="custom-control-input" id="phy_challenge_yes" name="example" value="yes">
                                                <label class="custom-control-label" for="phy_challenge_yes">Yes</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input v-model="form.physically_challenged" type="radio" class="custom-control-input" id="phy_challenge_no" name="example" value="no">
                                                <label class="custom-control-label" for="phy_challenge_no">No</label>
                                            </div>
                                            <div v-if="form.physically_challenged == 'yes'" class="mt-3">
                                                <div class="mt-3 p-3">
                                                    <b-form-group v-slot="{ ariaDescribedby }">
                                                        <b-form-checkbox-group
                                                            id="checkbox-group-2"
                                                            v-model="challenge_values"
                                                            :aria-describedby="ariaDescribedby"
                                                            name="flavour-2"
                                                        >
                                                            <b-form-checkbox v-for="chlng in allChallenges" :key="chlng.name" :value="chlng.id">
                                                                {{chlng.name}}
                                                            </b-form-checkbox>
                                                        </b-form-checkbox-group>
                                                    </b-form-group>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <a class="btn btn-light" @click="showForm">{{text}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3" v-if="showmore == true">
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
                            <span class="input-group-text">Phone</span>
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
                <button type="submit" class="btn btn-primary btn-sm">Save</button>
            </div>
            </form>
        </div>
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
import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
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
        states:{}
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
        title: "EDUTAMS - Create Student"
        };
    },
    data() {
        return {
            showmore: false,
            getClassesLoading: false,
            text: "Show More",
            lgas:{},
            createStudentLoading: false,
            getLgaLoading: false,
            studyModes:{},
            programmes: {},
            subschid: this.$cookies.get("current_sub_school"),
            class_descriptions: {},
            birthLgas: {},
            allChallenges: {},
            challenge_values:[],
            getBirthLgaLoading: false,
            notFound: true,
            verifiedLearner: false,
            create_status: false,
            form: new Form({
                userId: '',
                firstName: '',
                lastName: '',
                middleName: '',
                email: '',
                phone: '',
                birthDate: '',
                sex: '',
                address: '',
                lga_id: '',
                state:'',
                religion:'',
                address: '',
                state:'',
                school:'',
                studyMode: '',
                prog_id: '',
                classDesc: '',
                classDescName: '',
                progName: '',
                stModeName: '',
                birth_state_id: '',
                lga_of_birth_id: '',
                birth_cert_no: '',
                physically_challenged: 'no',
                stateFrom: 'yes',
                learnerId: '',
                imgType: "image/x-png,image/gif,image/jpeg",
                image: ""
            })
        }
    },
    methods: {
        getImgData(data) {
            this.form.image = data;
        },
        closeMe() {
            this.my_modal.hide("create-ogun-student");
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
        clearData() {
            this.verifiedLearner  = false
            this.form.learnerId = ''
        },
        async fillData() {
            this.create_status  = true
            this.form.firstName = this.verifiedLearner.fname
            this.form.lastName  = this.verifiedLearner.lname
            this.form.middleName = this.verifiedLearner.middleName ? this.verifiedLearner.middleName : ''
            this.form.email = this.verifiedLearner.email ? this.verifiedLearner.email  : ''
            this.form.phone = this.verifiedLearner.phone ? this.verifiedLearner.phone : ''
            this.form.birthDate = this.verifiedLearner.dob
            this.form.sex = this.verifiedLearner.sex
            this.form.address = this.verifiedLearner.address
            this.form.lga_id = this.verifiedLearner.lga_id
            this.form.state = this.verifiedLearner.lga ? this.verifiedLearner.lga.state_id : ''
            await this.getLga()
            this.form.birth_state_id = this.verifiedLearner.student.lga_of_birth ?  this.verifiedLearner.student.lga_of_birth.state_id : ''
            await this.getLga2(this.form.birth_state_id)
            this.form.lga_of_birth_id = this.verifiedLearner.student.lga_of_birth_id
            this.form.birth_cert_no = this.verifiedLaerner.student.birth_cert_no
            this.form.physically_challenged = this.verifiedLearner.student.physically_challenged
            this.form.learnerId = this.verifiedLearner.userid
            this.form.image = this.verifiedLearner.image
        },
        getLga() {
            this.getLgaLoading = true;
            axios
                .get(this.$route("app.lgas", this.form.state))
                .then((res) => {
                    this.lgas = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getLgaLoading = false;
                });
        },
        getLga2(data) {
            this.getBirthLgaLoading = true;
            axios
                .get(this.$route("app.lgas", data))
                .then((res) => {
                    this.birthLgas = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getBirthLgaLoading= false;
                });
        },
        getAllPhysicalChallenges() {
            this.loading = true;
            axios.get(this.$route('users.student.physical_challenges'))
            .then(res => {
                this.allChallenges = res.data
            }).catch(err => {
                // toastr.error("Unable to fetch states, try again later");
            }).finally(() => this.loading = false);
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
        getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
        },
        getClassDesc(filters = null, url = false) {
        this.classDescId= '';
        if (this.form.prog_id !== ''){
            this.getClassesLoading = true;
            let uri = url ? url : this.$route("allocation.class_description", this.form.prog_id);
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
                })
                .catch((err) => {
                swal("Error", this.getMessage("fetchError", ['Class Description']), "error");
                })
                .finally(() => {
                this.getClassesLoading = false;
                });
        }
        },
        setProgName(id){
            this.programmes.forEach(prog => {
                if (id == ''){
                    this.form.progName = '';
                }
                if(prog.id == id){
                    this.form.progName = prog.prog_code;
                }
            });
        },
        setClassName(id, data){
            data.forEach(class_desc => {
                if (id == ''){
                    this.form.classDescName = '';
                }
                if(class_desc.id == id){
                    this.form.classDescName = class_desc.className;
                }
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
        reloadData(){
            this.getAllProgrammes();
            this.getStudyMode();
            this.getAllPhysicalChallenges();
        },
        createStudent(){
            this.createStudentLoading = true;
            this.form.challenge_values = this.challenge_values
            this.form.post('/users/student/create_student')
            .then(({ data }) => {
                this.createStudentLoading = false;
                this.$emit('student-created', data);
                toastr["success"](this.getMessage("createSuccess", ['Student']), "success");
                this.closeMe();
            })
            .catch((err) => {
                this.createStudentLoading = false;

                if(err.response.data.message) {
                    swal("Error", err.response.data.message, "error");
                }
                else {
                    swal("Error", this.getMessage("createFailed", ['Student']), "error");
                }
            });
        },
        fetchLearnersData(learner_id){
            this.createStudentLoading = true
            axios.post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/applicant/verify', {learnerId: learner_id})
                .then(res => {
                    this.verifiedLearner = res.data.data
                })
                .finally(() => {
                    this.createStudentLoading  =  false
                })
        },
    },
    mounted(){
        this.reloadData();
    }
}
</script>
<style scoped>
    .img {
        width: 40px;
        height: 40px;
    }
</style>
