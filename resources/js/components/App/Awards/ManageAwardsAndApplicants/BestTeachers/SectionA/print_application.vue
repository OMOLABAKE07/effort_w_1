<template>
    <div class="row" >
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center">BEST TEACHERS AWARD</h3>
                    <div class="mt-3 ml-2 mb-0 row" >
                        <div class="col-9 h5">
                            <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>
                        <strong> Personal Details & Eligibility Questionnaire</strong>
                        </div>
                        <div class="col-3">
                            <strong>Session:</strong>
                            <span v-if="session.length">
                                <strong> {{session.find(element => element.id == filters.ses_id).session_name}}</strong>
                            </span>
                            
                        </div>
                    </div>
                    <form action="" @submit.prevent="submitSectionA" >
                        <div class="row">
                            <div class="col-4">
                                <div class="input-group mb-3"> 
                                    <strong class="mr-2">Fullname:</strong> {{ form.full_name}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Mobile No:</strong> {{form.phone_no}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">State of Origin:</strong>
                                    <span v-if="states.length">
                                        {{states.find(element => element.id == form.state_of_origin).stname}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Current Employment LGA</strong>
                                    <span v-if="lgas.length">
                                        {{lgas.find(element => element.id == form.lga_of_employment).lganame}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">TRCN No.:</strong> {{form.trcn}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Division:</strong>{{form.division}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Years of Teaching Experience:</strong>{{form.years_of_exp}}
                                    <!-- <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Years of Teaching Experience</span>
                                    </div>
                                    <input type="number" v-model="form.years_of_exp" class="form-control form-diasble" placeholder="Enter Years " aria-label="" aria-describedby="basic-addon1"> -->
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Gender:</strong>{{form.gender}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Email:</strong>{{form.email}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">LGA of Origin:</strong>
                                    <span v-if="originStateLga.length">
                                        {{originStateLga.find(element => element.id == form.lga_of_origin).lganame}}
                                    </span>
                                </div>
                                 <div class="input-group mb-3">
                                    <strong class="mr-2">School LGA</strong>
                                    <span v-if="lgas.length">
                                        {{lgas.find(element => element.id == form.lga_of_sch).lganame}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">School Name:</strong>
                                    <span v-if="lga_schools.length">
                                        {{lga_schools.find(element => element.id == form.sch_name).school_name}}
                                    </span>
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Date Posted to Sch.:</strong>{{form.date_posted_to_sch}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Class Taught:</strong>
                                    <span v-if="classes.length">
                                        {{classes.find(element => element.id == form.class_taught).name}}
                                    </span>
                                </div>
                                                               
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="mr-2">DOB:</strong>{{form.dob}}
                                </div>
                                <div class="input-group mb-3"> 
                                    <strong class="mr-2">Home Address:</strong>{{form.home_address}}
                                </div>
                                
                                <div class="input-group mb-4">
                                    <strong class="mr-2">Latest Edu. Qualification:</strong>{{form.edu_qualification}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Sch. Address:</strong>{{form.school_address}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Date of 1st Appointment:</strong>
                                    {{form.date_of_first_appointment}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Subject Taught</strong>
                                    <span v-if="courses.length">
                                        {{courses.find(element => element.id == form.subject_taught).subject_name}}
                                    </span>
                                </div>
                                
                                <div class="mt-3" v-if="form.awards!=null">
                                    <strong class="mr-2"> Awards:</strong> 
                                    &nbsp; 
                                    <span v-for="(p,i) in form.awards" :key="i">
                                        {{p}},
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3 mt-3">
                                <strong class="mr-2">
                                    In not more than 150 words describe your teaching philosophy:
                                </strong>{{form.teaching_philosophy}}
                            </div>
                            <div class="mb-3 col-12">
                                <strong class="mr-2">Decribe your contribution to community and learner's performance:</strong>
                                {{form.contribution_to_community}}
                            </div>
                            <div class="col-12">
                                <strong class="mr-2">
                                    <p> How has this philosophy influenced your teaching? (Give Specific examples)</p>
                                </strong>{{form.philosophy_effect}}
                            </div>
                            <div class="col-12">
                                <strong class="mr-2">
                                    <p> Briefly explain why you should be considered as the Best Teacher: </p>
                                </strong>{{form.why_you}}
                            </div>
                        </div>
                       
                    </form>
                </div>
            </div> 
        </div>

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
// import vueEasyPrint from "vue-easy-print";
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
        // vueEasyPrint,
        // "print_application": print_application
    },

    data() {
        return {
            loading: false,
            // APloading: false,
            wordCount:0,
            awardLists:[],
            active_session: '',
            filters: {},
            session:{},
            countLetter:0,
            awVal:'',
            form:{lga_of_origin:'', division:'', lga_of_sch:'', lga_of_employment:'', state_of_origin:'', subject_taught:'', sch_name:'', class_taught:'', gender:''},
            lgas:{},
            states:{},
            courses:{},
            classes:{},
            lga_schools:{},
            originStateLga:{},
            editCondition:[]
        }
    },

    methods: {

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
            // console.log(this.awardLists);
        },
        getUserData(filters = null, url = false){
            // let uri = url ? url : this.$route("awards.admin.best_teachers.get_user_data");
            // axios
            // .post(uri, { filters:filters, awardTypeId:1})
            // .then(res => {
            //     this.editCondition = res.data.data;
            //     console.log(this.editCondition)
            //     if (this.editCondition != null){
            //         this.form = res.data.data;
            //         this.form.home_address = res.data.data.res_address;
            //         this.form.state_of_origin = res.data.data.state_id;
            //         this.form.lga_of_origin = res.data.data.lga_origin_id;
            //         this.form.edu_qualification = res.data.data.qualifications;
            //         this.form.lga_of_employment= res.data.data.lga_employment_id;
            //         this.form.lga_of_sch= res.data.data.lga_school_id;
            //         this.form.trcn = res.data.data.trcn_no;
            //         this.form.sch_name = res.data.data.school_id;
            //         this.form.division = res.data.data.state_division;
            //         this.form.date_of_first_appointment = res.data.data.date_first_appointment;
            //         this.form.years_of_exp = res.data.data.years_of_experience;
            //         this.form.criminal_rec = res.data.data.criminal_record;
            //         this.form.awards= res.data.data.award_recognition;
            //         this.form.philosophy_effect= res.data.data.philosophy_influence;
            //         this.form.why_you= res.data.data.why_consider_you;
            //         this.fetchOriginStateLgas(this.form.state_of_origin);
            //         this.fechLgSch( this.form.lga_of_sch);

            //         this.setEnable(Object.keys(this.form).length > 0 ? true : false)

            //     }else{
            //         this.form = {}
            //     }
                    
            // })
            // .catch(err => {
            //     toastr.error("Unable to fetch Data");
            // })
        },
        fetchMoestLgas() {
            // let url = this.$route('api.get_moest_lga');
            // axios.get(url)
            // .then(res => {
            //     this.lgas = res.data;
            // })
        },
       
        fetchStates() {
            // let url = this.$route('api.states');
            // axios.get(url)
            // .then(res => {
            //     this.states = res.data;
            // })
        },
      fetchOriginStateLgas(id){
            // axios.post(this.$route("awards.admin.best_teachers.get_origin_state_lgas"),{state_of_origin:id})
            // .then(res => {
            //     this.originStateLga = res.data.data;
            //     // console.log(this.lga_schools);
            // })
        },
        
        fetchCourses() {
            // let url = this.$route('api.get_all_subjects');
            // axios.get(url)
            // .then(res => {
            //     this.courses = res.data.all_subjects;
            // })
        },
        fetchClasses() {
            // let url = this.$route('api.get_all_classes');
            // axios.get(url)
            // .then(res => {
            //     this.classes = res.data.all_classes;
            // })
        },
        fechLgSch(id){
            // console.log('jhgfdsasdf')
            // axios.post(this.$route("awards.admin.best_teachers.get_paginated_schools"),{lga:id})
            // .then(res => {
            //     this.lga_schools = res.data.data;
            //     // console.log(this.lga_schools);
            // })
        },
        submitSectionA(){
            // this.form.awards = this.awardLists;
            // if (Object.keys(this.form).length <= 25) {
            //     toastr.error('Please Fill the form completely');
            // }else{
            //     axios.post(this.$route('awards.admin.best_teachers.submit_section_a'), this.form)
            //     .then(res => {
            //             toastr.success('Submited Successfully, Please proceed to Section B');
            //     }).catch( err => {
            //         toastr.error('Unable to  Submit');
            //     })
            // }
        },
        getAllSession(){
            // this.loading = true;
            // axios
            // .get(this.$route('api.sessions'))
            // .then((res) => {
            // this.session = res.data;
            // })
            // .catch((err) => {
            // this.$swal("Error", "Error", "error");
            // })
            // .finally(() => {
            // this.loading = false;
            // });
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
        }


    },
    mounted(){
        this.fetchMoestLgas(),
        this.fetchStates(),
        this.fetchCourses(),
        this.fetchClasses(),
        this.getUserData(),
        this.getAllSession()
        // this.filters.ses_id = this.$page.props.active_session.session_id;
        // this.active_session= this.$page.props.active_session.session_id;
    }


}
</script>

<style scoped>

</style>
