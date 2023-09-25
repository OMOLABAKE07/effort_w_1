<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
            <i class="pe-7s-info"/> Before Scheduling a live class, Please ensure you have <b>generated lesson notes at 
             the E-Learning module</b> for the <b>subject and week</b> you are planning to schedule a Live class for.
        </div>
      <form @submit.prevent="ScheduleClass()">
          <div class="row mb-3 mt-3">
            
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Class</span>
                    </div>
                    <select class="form-control custom-select"
                    name="class_id"
                    v-model="form.class_id"
                    @change="getSubject()"
                    :class="{ 'is-invalid': form.errors.has('class_id') }"
                    >
                        <option value="">--Select Class--</option>
                        <option v-for="(class_desc, index) in class_descriptions" :key="index" 
                            :value="class_desc.class_description_id">{{class_desc.className}}</option>
                    </select>
                    <has-error :form="form" field="class_id"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text" v-if="getSubjectLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                    <span class="input-group-text" v-else>Subject</span>
                    </div>
                    <select class="form-control custom-select"
                    name="subject_id"
                    v-model="form.subject_id"
                    :class="{ 'is-invalid': form.errors.has('subject_id') }"
                    >
                        <option value="">--Select Subject--</option>
                        <option v-for="(subj,index) in class_subject" :key="index" 
                            :value="subj.subject_id">{{subj.subject_name}}</option>
                    </select>
                    <has-error :form="form" field="subject_id"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Week</span>
                    </div>
                    <select class="form-control custom-select"
                    name="week_id"
                    v-model="form.week_id"
                    :class="{ 'is-invalid': form.errors.has('week_id') }"
                    @change="SchemeTopic"
                    >
                        <option value="">--Select Week--</option>
                        <option v-for="(week,index) in weeks" :key="index" 
                            :value="week.id">{{week.week_name}}</option>
                    </select>
                    <has-error :form="form" field="week_id"></has-error>
                </div>
            </div>
              
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text" v-if="topicLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                    <span class="input-group-text" v-else>Topic</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Enter Topic"
                    v-model="form.topic"
                    name="topic"
                    :class="{ 'is-invalid': form.errors.has('topic') }"
                    required
                    />
                    <has-error :form="form" field="topic"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Set Class Date</span>
                    </div>
                    <input
                    type="date"
                    class="form-control"
                    v-model="form.date_id"
                    name="date_id"
                    :class="{ 'is-invalid': form.errors.has('date_id') }"
                    required
                    />
                    <has-error :form="form" field="date_id"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Set Class Time</span>
                    </div>
                    <input
                    type="time"
                    class="form-control"
                    v-model="form.time_id"
                    name="time_id"
                    :class="{ 'is-invalid': form.errors.has('time_id') }"
                    required
                    />
                    <has-error :form="form" field="time_id"></has-error>
                </div>
            </div>
              
            <div class="col-md-12">                
                <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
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
data() {
    return {
    loading:false,
    topicLoading:false,
    getSubjectLoading:false,
    class_descriptions:{},
    class_subject:{},
    weeks:{},
    scheme:{},
    form: new Form({
        class_id: "",
        subject_id: "",
        week_id: "",
        topic: "",
        date_id: "",
        time_id: "",
    }),
    }
},
methods:{
    //func to get class based on the subject the teacher is taking
  getClasses(){
        this.loading = true;
        axios
        .get("/live_class/classes/get")
        .then((res) => {
            this.class_descriptions = res.data;
            this.class_descriptions.forEach(class_description => {              
                Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
            });
        })
        .catch((err) => {
        //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    //func to get subject based on the class selected
    getSubject(){
          this.subj_id = "";
          this.getSubjectLoading = true;
          axios
          .get("/live_class/subject/" + this.form.class_id)
          .then((res) => {
              this.class_subject = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getSubjectLoading = false;
          });
      },

    //func to get all weeks
    getWeeks(){
            this.loading = true;
            axios
            .get("/live_class/weeks/get")
            .then((res) => {
                this.weeks = res.data;
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.loading = false;
            });
        },

        //function to schedule live class
        ScheduleClass(){
            this.loading = true;
            this.form
                .post("/live_class/schedule")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["Live Class"]),
                    "Success"
                );
                this.$emit("class-Created");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    "Live Class not Scheduled",
                    "error"
                );
                // console.log(err)
                });

        },

        //func to get scheme topic
        SchemeTopic(filters = null, url = false){
            this.topicLoading = true;
              let uri = url ? url : this.$route("liveclass.get.scheme.topic");
              axios
                .post(uri, { filters: this.form }) 
                .then((res) => {
                this.form.topic = res.data[0].topic;
                })
                .catch((err) => {
                // swal("Error", this.getMessage("fetchError", ['topic']), "error");
                })
                .finally(() => {
                this.topicLoading = false;
                });
        },
    
    closeMe() {
            this.$bvModal.hide("create-class");
        },
},
mounted(){
    this.getClasses();
    this.getWeeks();
},
}
</script>

<style scoped>

</style>