<template>
  <div>
      <div class="row">
        <div class="col-12  col-md-4 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Session</span>
                </div>
                <select class="form-control custom-select" v-model="filter.selectedSesTerm">
                    <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                </select>
            </div> 
        </div> 
        <div class="col-12  col-md-4 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Class</span>
                </div>
                <select class="form-control custom-select" v-model="filter.selectedClass">
                    <option v-for="class_desc in class_descriptions" :key="class_desc.id" 
                    :value="class_desc.my_class.class_id + ', ' + class_desc.id">{{class_desc.className}}</option>
                </select>
            </div>
        </div> 
        <div class="col-12  col-md-4 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Subject</span>
                </div>
                <select class="form-control custom-select" v-model="filter.selectedSubject">
                    <option v-for="subj in subjects" :key="subj.id" 
                    :value="subj.id">{{subj.subject_name}}</option>
                </select>
            </div>
        </div>                                                                      
    </div><br>
    <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
        <div class="col-sm-12">
            <div class="text-center bg-body-light py-2 mb-2">
                <h4><b> {{module}} for {{selectedSubjectName}} {{selectedClassName}} ({{selectedSesTermName}}) </b></h4>
            </div>
        </div>
    </div>
  </div>
</template>

<script>
export default {

    props:{
        module: String,
    },

    data () {
        return { 
            filter: {
                selectedClass: '',
                selectedSubject: '',
                selectedSesTerm: '',
            },      
            sesterm: [],
            class_descriptions: [],
            subjects: [],
            selectedSubjectName: '',
            selectedClassName: '',
            selectedSesTermName: '',
        }
    },

    methods: {
      setCurrent(data){
          this.currentLesson = data
      },
      //get all subject
        getAllSubject(){
            if (this.filter.selectedClass != '') {
                this.Loading = true;
                let uri = '/learning/get/all/subjects';
                axios
                    .post(uri, this.filter)
                    .then((res) => {
                    this.Loading = false;
                    this.subjects = res.data;
                    this.filter.selectedSubject = this.subjects[0].id
                    })
                    .catch((err) => {
                    this.Loading = false;
                    // swal("Error", "Unable to fetch Data", "error");
                    })   
            }            
        },      
        //get all session term
        getAllSesTerm(){
            this.Loading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.selectedSesTerm = res.data.activeSesTerm.id                
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            }); 
        },
        // function to get all classes
        getAllClasses(){             
            this.Loading = true;
            axios
            .get("/learning/all/classes/"+this.filter.selectedSesTerm)
            .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.my_class.my_class.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
                this.filter.selectedClass = this.class_descriptions[0].my_class.class_id + ', ' + this.class_descriptions[0].id
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        },
        selectedDataName(){
            this.subjects.forEach(subj => {
                if(subj.id == this.filter.selectedSubject){
                    this.selectedSubjectName = subj.subject_name
                }
            });
            this.class_descriptions.forEach(cd => {
                if(cd.id == this.filter.selectedClass.split(', ')[1]){
                    this.selectedClassName = cd.my_class.my_class.class_name + ' ' + cd.arm_name.toUpperCase()
                }
            });
            this.sesterm.forEach(st => {
                if(st.id == this.filter.selectedSesTerm){
                    this.selectedSesTermName = st.session.sesname + " " + st.term.term_name
                }
            });
        },       
  },
  mounted : function(){
      this.getAllSesTerm()
  },  
 
    watch:{
        'filter.selectedSesTerm':function() {
            this.getAllSubject();
            this.getAllClasses();
            this.selectedDataName();
        }, 
        'filter.selectedClass':function() {
            this.getAllSubject();
            this.selectedDataName();
        }, 
        'filter.selectedSubject':function() {
            this.$emit("classSubjectSelected", this.filter);
            this.selectedDataName();
        }, 
    }

}
</script>

<style scoped>

</style>