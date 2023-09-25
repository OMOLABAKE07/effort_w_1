<template>
  <div>
     <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createHomework">
      <div class="row ">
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
                    <span class="input-group-text">Applicable To</span>
                </div>
                <select class="form-control custom-select" v-model="form.applicable_to" required>   
                    <option value="">-- Select --</option>                        
                    <option value="returning">Returning</option>                       
                    <option value="staff">Staff</option>   
                    <!-- <option value="prospective">Prospective</option>  -->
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
                    <option v-for="(ab, index) in allAdmBatches" :key="index" :value="ab.id">{{ab.batchname}}</option>                       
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
                  <!-- <b-form-checkbox :value="cd.id" v-for="(cd, index) in c.program_class.my_class_description" :key="index">{{c.class_name}} {{cd.arm_name}}</b-form-checkbox> -->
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
                    <span class="input-group-text">Enable Report View</span>
                </div>
                <select class="form-control custom-select" v-model="form.view_report">                          
                    <option value="">--Select--</option>
                    <option value="no">No</option>                       
                    <option value="yes">Yes</option>
                </select>
                <has-error :form="form" field="view_report"></has-error>
            </div>
        </div>
      </div>
        <div class="d-block text-right card-footer ">
            <b-button variant="primary" type="button" class="float-right" @click="updateHomework" v-if="homework">Update</b-button>
            <b-button variant="primary" type="submit" class="float-right" v-else>Save</b-button>            
            <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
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
        homework: Object,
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
                view_report: 'no',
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
        }
    },

    methods:{
        closeMe() {
            this.my_modal.hide("createName");
            this.my_modal.hide("edit-homework");
        },
        closeMeTwo() {
            this.my_modal.hide("edit-homework");
        },
         getAllClasses(){             
            this.Loading = true;
            axios
            .get("/homework/admin/all/classes")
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
            .get("/homework/admin/all/roles")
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
            .get("/homework/admin/all/admissions")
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
              .get(this.$route("homework.admin.settings.get.category"))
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
        createHomework(){
            this.Loading = true;
            if (this.form.applicable_to == 'prospective') {
                  this.form.application_data = {type: 'prospective', applicationBatchID: this.applicationBatchID}
            }
            if (this.form.applicable_to == 'returning') {
                  this.form.application_data = {type: 'returning', classDescID: this.selectedCLasses, program: this.selectedProgram}
            }
            if (this.form.applicable_to == 'staff') {
                  this.form.application_data = {type: 'staff', roles: this.selectedRoles}
            }
            this.form.post('/homework/admin/create-homework')
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"),"Success");
              this.$emit('homeworkCreated')
              this.closeMe()              
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        },
        updateHomework(){
            this.Loading = true;
            if (this.form.applicable_to == 'prospective') {
                  this.form.application_data = {type: 'prospective', applicationBatchID: this.applicationBatchID}
            }
            if (this.form.applicable_to == 'returning') {
                  this.form.application_data = {type: 'returning', classDescID: this.selectedCLasses, program: this.selectedProgram}
            }
            if (this.form.applicable_to == 'staff') {
                  this.form.application_data = {type: 'staff', roles: this.selectedRoles}
            }
            this.form.id = this.homework.id
            this.form.post('/homework/admin/update-homework')
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"),"Success");
              this.$emit('homeworkUpdated')
              this.closeMe()              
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

         if (this.homework) {        
            this.form.title = this.homework.title
            this.form.category = this.homework.homework_cat_id
            this.form.duration = this.homework.duration
            this.form.closing_date = this.homework.closing_date
            this.form.applicable_to = this.homework.applicable_to
            if (this.homework.applicable_to == 'prospective') {
                this.applicationBatchID = this.homework.applicable_data         
            }
            if (this.homework.applicable_to == 'returning') {
                  this.selectedCLasses = JSON.parse(this.homework.applicable_data)['classDescID']
                  this.selectedProgram = JSON.parse(this.homework.applicable_data)['program']
            }
            if (this.form.applicable_to == 'staff') {
                  this.selectedRoles = JSON.parse(this.homework.applicable_data)['roles']
            }
            this.form.view_report = this.homework.view_report            
            this.form.enable_random = this.homework.enable_random    
        }
    }
}
</script>

<style scoped>

</style>