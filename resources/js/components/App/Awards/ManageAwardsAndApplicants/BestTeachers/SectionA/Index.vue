<template>
    <div class="row" >
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                    <div class="mt-3 ml-2 mb-0 row" >
                        <div class="col-md-5 h4">
                            <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>
                            Personal Details & Eligibility Questionnaire
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select
                                @change="getUserData(filters)"
                                class="form-control custom-select mr-3"
                                v-model="filters.ses_id"
                            >
                                <option value="">-- Select -- </option>
                                <option v-for="ses_term in sessions" :key="ses_term.id"
                                    :value="ses_term.id">{{ses_term.sesname}}
                                </option>
                            </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="button" @click="print" class="btn btn-success float-right mr-3">Print</button>
                            <!-- <button v-if="active_session==filters.ses_id" id="hideEdit"  @click="setEnable(false)" type="button" class="btn btn-info float-right mr-2">Edit</button> -->
                        </div>
                    </div>
                    <hr>
                <div class="card-body">
                    <div class="alert alert-danger" role="alert">
                        <h3>GENERAL INFORMATION</h3>
                        <ul>
                            <li>
                                Any intending Applicant that has once benefitted or
                                recieved any award in the State, National and International is not eligible to apply.
                            </li>

                            <li>
                                All information in this section must be completed.
                            </li>
                            <li>
                                All information supplied by you will be verified, thus any false claim automatically
                                will disqualify the Applicant.
                            </li>
                            <li>
                                This form should be submitted once, double submission will automatically disqualify the applicant
                            </li>

                        </ul>
                    </div>
                    <form action="" @submit.prevent="submitSectionA" >
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Fullname</span>
                                    </div>
                                    <input type="text" v-model="form.full_name" class="form-control form-diasble" placeholder="Enter Your Full Name" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Mobile No</span>
                                    </div>
                                    <input type="number" v-model="form.phone_no" class="form-control form-diasble" placeholder="08011223344" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">State of Origin</label>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.state_of_origin" required @change="fetchOriginStateLgas(form.state_of_origin)"
                                        >
                                        <option  value="">--Choose State--</option>
                                        <option v-for="state in states" :value="state.id" :key="state.id">{{state.stname}}</option>
                                    </select>


                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Current Employment LGA</label>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.lga_of_employment" required
                                        >
                                        <option  value="">--Choose LGA--</option>
                                        <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">TRCN No.</span>
                                    </div>
                                    <input type="number" v-model="form.trcn" class="form-control form-diasble" placeholder="Enter TRCN Number" aria-label="" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Division</label>
                                    </div>
                                    <select class="custom-select form-diasble" id="inputGroupSelect01" v-model="form.division">
                                        <option selected >-Select Division-</option>
                                        <option value="egba"> Egba </option>
                                        <option value="ijebu"> Ijebu </option>
                                        <option value="remo" > Remo </option>
                                        <option value="yewa" > Yewa </option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Years of Teaching Experience</span>
                                    </div>
                                    <input type="number" v-model="form.years_of_exp" class="form-control form-diasble" placeholder="Enter Years " aria-label="" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Have Criminal Record?</label>
                                    </div>
                                    <select class="custom-select" id="inputGroupSelect01" v-model="form.criminal_rec">
                                        <option selected>-Select Answer-</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <strong>Decribe your contribution to community and learner's performance</strong>
                                    <textarea v-model="form.contribution_to_community" class="form-control form-diasble" aria-label="With textarea"></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Gender</label>
                                    </div>
                                    <select class="custom-select form-diasble" id="inputGroupSelect01" required v-model="form.gender">
                                        <option selected >-Select Gender-</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Email</span>
                                    </div>
                                    <input type="email" v-model="form.email" class="form-control form-diasble" placeholder="apply@edumoest.com" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">LGA of Origin</label>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.lga_of_origin" required
                                        >
                                        <option  value="">--Choose LGA--</option>
                                        <option v-for="lga in originStateLga" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">School LGA</label>
                                    </div>
                                     <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.lga_of_sch" @change="fechLgSch(form.lga_of_sch)" required
                                        >
                                        <option  value="">--Choose LGA--</option>
                                        <option  v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">School Name</span>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.sch_name" required
                                        >
                                        <option  value="">--Choose School--</option>
                                        <option  v-for="sch in lga_schools" :value="sch.id" :key="sch.id">{{sch.school_name}}</option>
                                    </select>
                                </div>

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Date Posted to Sch.</span>
                                    </div>
                                    <input type="date" v-model="form.date_posted_to_sch" class="form-control form-diasble" placeholder="" aria-label="" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Class Taught</label>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.class_taught" required
                                        >
                                        <option  value="">--Choose Class--</option>
                                        <option v-for="classe in classes" :value="classe.id" :key="classe.id">{{classe.name}}</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">If have Criminal Record</span>
                                    </div>
                                    <input type="text" v-model="form.criminal_desc" :disabled="form.criminal_rec != 'yes'" class="form-control form-diasble" placeholder="Describe Criminal Record" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <strong>
                                        In not more than 150 words describe your teaching philosophy
                                        <span class="badge badge-warning"> {{(wordCount ? wordCount : 0)+' word(s)'}} </span>
                                    </strong>
                                    <textarea @input="getWordCount" v-model="form.teaching_philosophy" class="form-control form-diasble" aria-label="With textarea" id="countValue"></textarea>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">DOB</span>
                                    </div>
                                    <input type="date" v-model="form.dob" class="form-control form-diasble" placeholder=""  aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend ">
                                        <span class="input-group-text">Home Address</span>
                                    </div>
                                    <textarea v-model="form.home_address" class="form-control form-diasble" aria-label="With textarea"></textarea>
                                </div>

                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Latest Edu. Qualification</label>
                                    </div>
                                    <input  v-model="form.edu_qualification" type="text" class="form-control form-diasble" placeholder="Enter Qualifications" aria-label="" aria-describedby="basic-addon1">

                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Sch. Address</span>
                                    </div>
                                    <textarea v-model="form.school_address" class="form-control form-diasble" aria-label="With textarea"></textarea>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Date of 1st Appointment</span>
                                    </div>
                                    <input type="date" v-model="form.date_of_first_appointment" class="form-control form-diasble" placeholder="" aria-label="" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Subject Taught</label>
                                    </div>
                                    <select
                                        class="form-control form-diasble custom-select"
                                        v-model="form.subject_taught" required
                                        >
                                        <option  value="">--Choose Courses--</option>
                                        <option v-for="course in courses" :value="course.id" :key="course.id">{{course.subject_name}}</option>
                                    </select>
                                </div>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="alert alert-success p-1 mt-1" role="alert">
                                          <strong>
                                                List all Awards/Recognitions you have recieved between 2017 till date <br>
                                          </strong>
                                                👇🏿 Please separate with a comma ( , ) if more than one

                                        </div>
                                    </div>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">List</span>
                                    </div>
                                    <textarea @input="getBadgeWords" @change="getBadgeWords" v-model="awVal"  type="text" class="form-control form-diasble" Placeholder="List if available"></textarea>
                                </div>
                                <div id="awardBadges">
                                </div>
                                <div class="mt-3 alert alert-info" v-if="form.awards!=null">
                                    <strong> Awards:</strong>
                                    &nbsp;
                                    <span v-for="(p,i) in form.awards" :key="i">
                                        {{p}},
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>
                                    <p> How has this philosophy influenced your teaching? (Give Specific examples)</p>
                                </strong>
                                <div class="form-group">
                                    <textarea v-model="form.philosophy_effect" class="form-control form-diasble" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong>
                                    <p> Briefly explain why you should be considered as the Best Teacher: </p>
                                </strong>
                                <div class="form-group">
                                    <textarea v-model="form.why_you" class="form-control form-diasble" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button id="hideSubmit" class="btn btn-outline-success float-right" type="submit" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <vue-easy-print style="display:none;"
            tableShow
            ref="easyPrint"
        >
            <print_application />
        </vue-easy-print>

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
import vueEasyPrint from "vue-easy-print";
import print_application from './print_application';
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
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        vueEasyPrint,
        "print_application": print_application
    },

    data() {
        return {
            loading: false,
            wordCount:0,
            awardLists:[],
            filters: {},
            sessions:[],
            countLetter:0,
            awVal:'',
            form:{lga_of_origin:'', division:'', lga_of_sch:'', lga_of_employment:'', state_of_origin:'', subject_taught:'', sch_name:'', class_taught:'', gender:''},
            lgas:{},
            states:{},
            courses:{},
            classes:{},
            lga_schools:{},
            originStateLga:{},
            editCondition:[],
            activeSession:{},
            award_status:false,
            user_id:''
        }
    },
 
    methods: {
        check_award_status(){
            axios.get(this.getOgseraUrl('/api/edutams/awards/best_teachers/check_active_award/1'))
            .then(res => {
                this.award_status = true;
            })
            .catch(err => {
                if(err.response.status == 404){
                    this.$swal("Cancelled",err.response.data , "info");
                }else if(err.response.status == 405){
                    this.$swal("Cancelled",err.response.data , "info");
                }
            })
        },
        getWordCount(){
           let word = document.getElementById("countValue").value;
            this.wordCount = word.split(' ').filter(function(n) { return n != '' }).length;

            if (this.wordCount == 3) {

            }

        },
        getBadgeWords(e){
            let word = e.target.value

            if(word.length && word != ','){
                this.countLetter++
                if(word.charAt(this.countLetter -1) == ','){
                    document.getElementById('awardBadges').innerHTML +=`<span class="badge badge-secondary badge-pill">${word.split(',').join('')}</span>`
                    this.awardLists.push(word.split(',').join(''))
                    this.awVal=''
                    this.countLetter=0
                }
            }
        },
        fetchStates() {
           axios.get(this.getOgseraUrl('/api/edutams/awards/best_teachers/get_all_states'))
            .then(res => {
                this.states = res.data;
            })
            .catch(err => {
                if(err.response.status == 405){
                    this.$swal("Cancelled",err.response.data , "info");
                }
            })
        },
        getUserData(filters = null, url = false){
            this.loading = true;
            this.user_id = this.$page.auth.user.user_id
            let session_name = this.sessions.find(el => el.id == this.filters.ses_id).sesname
            // console.log(this.$page.auth.user.user_id)
            let payload={
                session_name:session_name
            }
            axios
            .post(this.getOgseraUrl(`/api/edutams/awards/best_teachers/get_user_data/${this.user_id}`),payload)
            .then(res => {
                this.editCondition = res.data.data;
                dd(res.data);
                if (this.editCondition != null){
                    this.form = res.data.data;
                    this.form.home_address = res.data.data.res_address;
                    this.form.state_of_origin = res.data.data.state_id;
                    this.form.lga_of_origin = res.data.data.lga_origin_id;
                    this.form.edu_qualification = res.data.data.qualifications;
                    this.form.lga_of_employment= res.data.data.lga_employment_id;
                    this.form.lga_of_sch= res.data.data.lga_school_id;
                    this.form.trcn = res.data.data.trcn_no;
                    this.form.sch_name = res.data.data.school_id;
                    this.form.division = res.data.data.state_division;
                    this.form.date_of_first_appointment = res.data.data.date_first_appointment;
                    this.form.years_of_exp = res.data.data.years_of_experience;
                    this.form.criminal_rec = res.data.data.criminal_record;
                    this.form.awards= res.data.data.award_recognition;
                    this.form.philosophy_effect= res.data.data.philosophy_influence;
                    this.form.why_you= res.data.data.why_consider_you;
                    this.fetchOriginStateLgas(this.form.state_of_origin);
                    this.fechLgSch( this.form.lga_of_sch);

                    this.setEnable(Object.keys(this.form).length > 0 ? true : false)
                    this.loading = false;

                }else{
                    this.form = {}
                }
                this.loading = false;
            })
            .catch(err => {
                toastr.error("Unable to fetch Data");
                this.loading = false;
            })
        },
        fetchMoestLgas() {
            axios.get("/lgas/state/"+27)
            .then(res => {
                this.lgas = res.data;
            })
        },
       
        fetchOriginStateLgas(id){
            axios.get("/lgas/state/"+id)
            .then(res => {
                this.originStateLga = res.data;
            })
        },
        fetchCourses() {
            axios.get(this.getOgseraUrl('/api/edutams/awards/best_teachers/get_all_subjects'))
            .then(res => {
                this.courses = res.data;
            })
            .catch(err => {
                if(err.response.status == 405){
                    this.$swal("Cancelled",err.response.data , "info");
                }
            })
        },
        fetchClasses() {
            axios.get(this.getOgseraUrl('/api/edutams/awards/best_teachers/get_all_classes'))
            .then(res => {
                this.classes = res.data;
            })
            .catch(err => {
                if(err.response.status == 405){
                    this.$swal("Cancelled",err.response.data , "info");
                }
            })
        },
        fechLgSch(id){
            axios.get(this.getOgseraUrl('/api/edutams/awards/best_teachers/get_schools/'+id))
            .then(res => {
                this.lga_schools = res.data;
            })
        },
        submitSectionA(){
            this.form.awards = this.awardLists;
            let data={
                ...this.form,
                session_name:this.activeSession.sesname,
                staff_id:this.$page.auth.user.user_id,
            }
            if (Object.keys(this.form).length <= 25) {
                toastr.error('Please Fill the form completely');
            }else{
                this.loading = true;
                axios.post(this.getOgseraUrl('/api/edutams/awards/best_teachers/submit_section_a'), data)
                .then(res => {
                        toastr.success('Submited Successfully, Please proceed to Section B');
                }).catch( err => {
                    if(err.response.status == 519) {
                        return this.$swal("Error", "Failed to save data, Award not active for this session", "error");
                    }
                    toastr.error('Unable to  Submit');
                })
                .finally(() => this.loading = false)
            }
        },
        getAllSession(){
            this.loading = true;
            axios
            .get("/session")
            .then((res) => {
                this.sessions = res.data;
                this.getActiveSession()
                this.getUserData()
            })
            .catch((err) => {
                this.loading = false;
            })
            .finally(() => {
                this.loading = false;
            });
        },
        getActiveSession(){
            this.loading = true;
            axios
            .get("/session/active")
            .then((res) => {
                this.activeSession = res.data;
                this.filters.ses_id=this.activeSession.id
                this.fetchMoestLgas()
                this.fetchStates()
                this.fetchCourses()
                this.fetchClasses()
                // this.filters.ses_id = this.activeSession.id;
                this.getUserData()

            })
            .catch((err) => {
                this.loading = false;
            })
            .finally(() => {
                this.loading = false;
            });
        },
        setEnable(status){
            let allfields= document.querySelectorAll('.form-diasble');

            if(status){
                allfields.forEach(item =>{
                    item.setAttribute("disabled", true)
                })
            } else {
                allfields.forEach(item =>{
                    item.removeAttribute("disabled", true)
                })
            }
            if(status == false){
                    document.getElementById('hideSubmit').style.display = 'block';
            }else{
                    document.getElementById('hideSubmit').style.display = 'none';
            }
        },
        print(){
            this.$refs.easyPrint.print()
        }


    },
    mounted(){
        this.check_award_status()
        this.getAllSession()
        // this.getUserData()
        // this.filters.ses_id = this.activeSession.id;
        // this.fetchMoestLgas()
        // this.fetchStates()
        // this.fetchCourses()
        // this.fetchClasses()
        // this.filters.ses_id = this.activeSession.id;
        // console.log(this.filters.ses_id)
        // setTimeout(() => {
        //     this.getUserData()
        // }, 5000);


        // console.log(this.$page.auth.user.user_id)
        // console.log(this.$page.auth.user.id)
        // console.log(this.activeSession.id)
    }


}
</script>

<style scoped>

</style>
