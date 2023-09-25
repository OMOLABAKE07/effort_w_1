<template>
  <div>
     <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createQuiz">
      <div class="row mb-3">
        <div class="col-sm-12" v-if="error">
          <div class="alert alert-danger">{{error}}</div>
        </div>
        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Title</span>
                </div>
                <input
                type="text"
                class="form-control"
                v-model="form.title"
                name="name"
                :class="{ 'is-invalid': form.errors.has('title') }"
                required
                />
                <has-error :form="form" field="title"></has-error>
          </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Category</span>
                </div>
                <select class="form-control custom-select" v-model="form.category" required>
                    <option value="">-- All Category -- </option>                           
                    <option v-for="(c, index) in categories" :key="index" :value="c.id">{{c.name}}</option>                   
                </select>
                <has-error :form="form" field="category"></has-error>
            </div>
        </div>
        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Duration (Minutes)</span>
                </div>
                <input
                type="number"
                class="form-control"
                v-model="form.duration"
                name="duration"
                :class="{ 'is-invalid': form.errors.has('duration') }"
                required
                />
                <has-error :form="form" field="duration"></has-error>
          </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Applicable To</span>
                </div>
                <select class="form-control custom-select" v-model="form.applicable_to" required>   
                    <option value="">Select One</option>                        
                    <option value="returning">Returning</option>                       
                    <option value="staff">Staff</option> 
                    <option value="prospective">Prospective</option> 
                </select>
                <has-error :form="form" field="applicable_to"></has-error>
            </div>
        </div>
        <div class="col-sm-6 mb-3" v-if="form.applicable_to == 'prospective'">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Select Application</span>
                </div>
                <select class="form-control custom-select" v-model="applicationID">                          
                    <option v-for="(a, index) in allAdmissions" :key="index" :value="a.id">{{a.sesname}} {{a.prog_name}} </option>                       
                </select>
                <has-error :form="form" field="application_data"></has-error>
            </div>
        </div>
        <div class="col-sm-6 mb-3" v-if="form.applicable_to == 'prospective'">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Select Application Batch</span>
                </div>
                <select class="form-control custom-select" v-model="applicationBatchID">                          
                    <option v-for="(ab, index) in allAdmBatches" :key="index" :value="ab.admission_batch_id">{{ab.batchname}}</option>                       
                </select>
                <has-error :form="form" field="application_data"></has-error>
            </div>
        </div>
        <div class="col-sm-12 mb-3" v-if="form.applicable_to == 'returning'">
          <b>Select classes:</b>
          <div class="row"> 
            <div class="col-sm-6" v-for="(c, index) in classes" :key="index">
              <b-form-group :label="c.class_name" v-slot="{ ariaDescribedby }">
                <b-form-checkbox-group
                  id="checkbox-group-class"
                  v-model="selectedCLasses"
                  :aria-describedby="ariaDescribedby"
                  name="checkbox-group-class"              
                >
                <div v-for="(pc, index) in c.program_class_new" :key="index">
                  <b-form-checkbox :value="cd.id" v-for="(cd, index) in pc.my_class_description" :key="index">{{cd.my_class.my_programme.prog_name}} {{c.class_name}} {{cd.arm_name}}</b-form-checkbox>
                  <!-- <b-form-checkbox :value="cd.id" v-for="(cd, index) in c.program_class_new.my_class_description" :key="index">{{c.class_name}} {{cd.arm_name}}</b-form-checkbox> -->
                </div>
                </b-form-checkbox-group> 
              </b-form-group>
            </div>
          </div>                              
        </div> 
        <div class="col-sm-6 mb-3" v-if="form.applicable_to == 'returning'">        
          <b-form-group label="Select program:" v-slot="{ ariaDescribedby }">
            <b-form-checkbox-group
              id="checkbox-group-class"
              v-model="selectedProgram"
              :aria-describedby="ariaDescribedby"
              name="checkbox-group-program"              
            >
              <b-form-checkbox :value="p.id" v-for="(p, index) in programmes" :key="index">{{p.prog_name}}</b-form-checkbox>
            </b-form-checkbox-group> 
          </b-form-group>                                         
        </div>  
        <div class="col-sm-6 mb-3" v-if="form.applicable_to == 'staff'">        
          <b-form-group label="Select staff role:" v-slot="{ ariaDescribedby }">
            <b-form-checkbox-group
              id="checkbox-group-class"
              v-model="selectedRoles"
              :aria-describedby="ariaDescribedby"
              name="checkbox-group-program"              
            >
              <b-form-checkbox :value="r.id" v-for="(r, index) in roles" :key="index">{{r.display_name}}</b-form-checkbox>
            </b-form-checkbox-group> 
          </b-form-group>                                         
        </div>      
        <div class="col-sm-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Closing Date</span>
                </div>
                <input
                type="date"
                class="form-control"
                v-model="form.closing_date"
                name="closing_date"
                :class="{ 'is-invalid': form.errors.has('closing_date') }"
                required
                />
                <has-error :form="form" field="closing_date"></has-error>
          </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Enable Quiz Report View</span>
                </div>
                <select class="form-control custom-select" v-model="form.view_report">                          
                    <option value="">--Select--</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>                       
                </select>
                <has-error :form="form" field="view_report"></has-error>
            </div>
        </div>
         <div class="col-sm-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Enable Random Questions</span>
                </div>
                <select class="form-control custom-select" v-model="form.enable_random">                          
                    <option value="">--Select--</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>                       
                </select>
                <has-error :form="form" field="enable_random"></has-error>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <b-button variant="primary" type="button" class="float-right" @click="updateQuiz" v-if="quiz">Update</b-button>
            <b-button variant="primary" type="submit" class="float-right" v-else>Save</b-button>            
            <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
        </div>
      </div>
    </form>    

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
export default {
     components:{
        VueElementLoading,
    },

    props: {
        my_modal: Object,
        quiz: Object,
    },
    data() {
        return {
            form: new Form({
                title: '',
                category: '',
                duration: '',
                applicable_to: '',
                closing_date: '',
                application_data: '',
                view_report: '',
                enable_random: 'no',
            }),
            selectedCLasses: [],
            selectedProgram:[],
            Loading: false,
            applicationID: '',
            applicationBatchID: '',
            classes: [],
            programmes: [],
            categories: [],
            allAdmissions: [],
            allAdmBatches: [],
            roles: [],
            selectedRoles: [],
            subschid: this.$cookies.get("current_sub_school"),
            error: ''
        }
    },

    methods:{
        closeMe() {
            this.my_modal.hide("createName");
            this.my_modal.hide("edit-quiz");
        },
        closeMeTwo() {
            this.my_modal.hide("edit-quiz");
        },
         getAllClasses(){             
            this.Loading = true;
            axios
            .get("/quiz/admin/all/classes")
            .then((res) => {
                this.classes = res.data;
            })
            .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        },
        getAllProgram(){             
            this.Loading = true;
           axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;         
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
        },
        getAlRoles(){             
            this.Loading = true;
           axios
            .get("/quiz/admin/all/roles")
            .then(res => {            
                this.roles = res.data;
                this.Loading = false;
            })
            .catch(err => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.Loading = false;
            })
        },
        getAllAdmissions(){
          this.Loading = true;
          axios
            .get("/quiz/admin/all/admissions")
            .then((res) => {
              this.allAdmissions = res.data;
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        },
         getAllCategories(){
            this.Loading = true;
            axios
              .get("/quiz/admin/all/categories")
              .then((res) => {
                this.categories = res.data;
              })
              .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
              })
              .finally(() => {
                this.Loading = false;
              });
          },
          getAdmBatches(id){
          this.Loading = true;
          let url = this.$route("app.admission.setup.fetch_admission_batches");
          axios
            .post(url, { admId: id })
            .then((res) => {
              this.allAdmBatches = res.data;              
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        },
        createQuiz(){
            this.Loading = true;
            if (this.form.applicable_to == 'prospective') {
                if(this.applicationID == '' && this.applicationBatchID == ''){
                  this.error = 'Please, select a corresponding Application and Application Batch for this Quiz';
                  this.Loading = false;
                  return
                }else {
                  this.form.application_data = {type: 'prospective', applicationBatchID: this.applicationBatchID}
                }
            }
            if (this.form.applicable_to == 'returning') {
                  this.form.application_data = {type: 'returning', classDescID: this.selectedCLasses, program: this.selectedProgram}
            }
            if (this.form.applicable_to == 'staff') {
                  this.form.application_data = {type: 'staff', roles: this.selectedRoles}
            }
            this.form.post('/quiz/admin/createQuiz')
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"),"Success");
              this.$emit('quizCreated')
              this.closeMe()              
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        },
        updateQuiz(){
            this.Loading = true;
            if (this.form.applicable_to == 'prospective') {
                if(this.applicationID == '' && this.applicationBatchID == ''){
                  this.error = 'Please, select a corresponding Application and Application Batch for this Quiz';
                  this.Loading = false;
                  return
                }else {
                  this.form.application_data = {type: 'prospective', applicationBatchID: this.applicationBatchID}
                }
            }
            if (this.form.applicable_to == 'returning') {
                  this.form.application_data = {type: 'returning', classDescID: this.selectedCLasses, program: this.selectedProgram}
            }
            if (this.form.applicable_to == 'staff') {
                  this.form.application_data = {type: 'staff', roles: this.selectedRoles}
            }
            this.form.id = this.quiz.id
            this.form.post('/quiz/admin/updateQuiz')
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"),"Success");
              this.$emit('quizUpdated')
              this.closeMeTwo()              
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        }
    },
    watch:{
      'applicationID': function () {
          this.getAdmBatches(this.applicationID)
      }
    },
    mounted(){
        this.getAllClasses();
        this.getAllProgram();
        this.getAlRoles();
        this.getAllAdmissions();
        this.getAllCategories();

         if (this.quiz) {        
            this.form.title = this.quiz.title
            this.form.category = this.quiz.quiz_category_id
            this.form.duration = this.quiz.duration
            this.form.closing_date = this.quiz.closing_date
            this.form.applicable_to = this.quiz.applicable_to
            if (this.quiz.applicable_to == 'prospective') {
                this.applicationBatchID = this.quiz.applicable_data         
            }
            if (this.quiz.applicable_to == 'returning') {
                  this.selectedCLasses = JSON.parse(this.quiz.applicable_data)['classDescID']
                  this.selectedProgram = JSON.parse(this.quiz.applicable_data)['program']
            }
            if (this.form.applicable_to == 'staff') {
                  this.selectedRoles = JSON.parse(this.quiz.applicable_data)['roles']
            }
            this.form.view_report = this.quiz.view_report            
            this.form.enable_random = this.quiz.enable_random    
        }
    }
}
</script>

<style scoped>

</style>