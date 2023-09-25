<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <input
                        autocomplete="off"
                        type="text"
                        v-model="query"
                        @keyup="searchSubject"
                        @keyup.enter="searchedSubject"
                        class="form-control input-circle-right"
                        placeholder="Search For Subjects here!!!"
                    />
                    <div
                        class="panel-footer bg-light"
                        v-if="subjects.length"
                        style="position:absolute; z-index:1000;"
                    >
                        <ul class="list-group">
                            <li
                            class="list-group-item"
                            id="hover"
                            v-for="subject in subjects"
                            :key="subject.id"
                            @click="getCurrent(subject)"
                            >{{subject.subject_code}} - {{subject.subject_name}}</li>
                        </ul>
                    </div>
                </div>
            </div> 
            <div class="col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Subject</th>
                      <th>Session</th>
                      <th>Term</th>
                      <th>Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                   <tr v-for="(reg, index) in registration" :key="index">
                       <td>{{index+1}}</td>
                       <td>{{reg.subject_name}}</td>
                       <td>{{reg.sesname}}</td>
                       <td>{{reg.term_name}}</td>
                       <td>{{reg.status}}</td>
                       <td class="text-center">
                            <i
                                class="text-danger fa fa-trash fa-1x"
                                @click=" removeRec(index, reg)"
                                style="cursor:pointer;"
                            ></i>
                        </td>
                   </tr>
                   <tr v-if="registration == ''">
                    <td colspan="6">
                        <div class="alert alert-info text-center">
                            Registered Courses not Found!
                        </div>
                    </td>
                   </tr>
                  </tbody>
                </table>  
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <button type="button" class="mr-2 btn btn-primary btn-sm" @click="saveSelections">Update</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
props :{
    student:{},
    my_modal: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        regLoading:false,
        registration : {},
        query: "",
        subjects: [],
        session: '',
        term: '',
        user: '',
        deletedSubjects: []
    }
},
methods : {
    getAllRegisteredCourses(user_id, sess_term){
        this.user = user_id;
        this.prog_id = '';
        this.regLoading = true;
        let url ="/registration/viewregisteredCourses";
        axios
            .post(url, {user_id, sess_term})
            .then((res) => {         
                this.registration = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(()=>{
                this.regLoading = false;
            })
    },
    //function to get active session term
    getActiveSessionTerm() {
        this.regLoading = true;
        axios
            .get(this.$route('sessionterm.active'))
            .then((st) => {
                this.st_active = st.data.data.id;
                this.session = st.data.session;
                this.term = st.data.term;

            })
            .catch((err) => {
                swal("Error", "Unable to fetch active session-term", "error");
            })
            .finally(() => {
                this.regLoading = false;
            });
    },
    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.$route("app.subschool.subject.searchsubject");
        axios
          .post(uri, { qry: this.query })
          .then((res) => {
            this.subjects = res.data;
            res.data.forEach(subj => {
                    Object.assign(subj, { sesname: this.session, term_name: this.term});          
            });
            this.loading = false;
          })
          .catch((err) => {
            toastr["error"]("record not found", "Error");
          });
      }
      this.loading = false;
      this.subjects = [];
    },

    getCurrent(rec) {
        if(this.registration.length == 0) {
            this.registration.push(rec);
        } else {
            // checks if the subject has been selected already and shows an error alert if true
            let valObj = this.registration.filter(function(elem){
                if(elem.id == rec.id) return elem.id;
            });

            if(valObj.length > 0){
                toastr['error']('Subject added already', "error");
            } else {
                this.registration.push(rec);
            }
        }
      this.subjects = [];
      this.query = "";
    },

    searchedSubject() {
      this.loading = true;
      let uri = this.$route("app.subschool.subject.searchedsubject");
      axios
        .post(uri, { qry: this.query })
        .then((res) => {
            res.data.forEach(subj => {
                    Object.assign(subj, { sesname: this.session, term_name: this.term});          
            });
            // checks if the subject has been selected already and shows an error alert if true
            if (res.data[0]){
                if(this.registration.length == 0) {
                    this.registration.push(res.data[0]);
                } else {
                    let valObj = this.registration.filter(function(elem){
                        if(elem.id == res.data[0].id) return elem.id;
                    });

                    if(valObj.length > 0){
                        toastr['error']('Subject added already', "error");
                    } else {
                        this.registration.push(res.data[0]);
                    }
                }
            }
            this.query = "";
            this.subjects = [];
            this.loading = false;
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },

    // function to pass selected subject to the server for saving 
    saveSelections(){
        this.regLoading = true;
        axios({
            method: 'post',
            url: this.$route("registration.update_registered_courses"),
            data: {
                user: this.user,
                data: this.registration,
                deletedRecord: this.deletedSubjects,
                sessTerm: this.student.sess_term_id
            }        
        })
        .then((res) => {
            this.regLoading = false;
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.students = [];
            this.$emit('courses-updated', res.data);
            this.closeMe()
        })
        .catch((err) => {
            swal("Error", this.getMessage('failedMessage'), "error");
        })
    },

    removeRec(id, subject) {
      this.registration.splice(id, 1);
      if(subject.course_reg_id != undefined){
          this.deletedSubjects.push(subject);
      }
    },
     // function to close modal
    closeMe() {
        this.my_modal.hide("registered-courses");
    },    

},
mounted () {
    this.getAllRegisteredCourses(this.student.uuid, this.student.sess_term_id);
    this.getActiveSessionTerm();
}

}
</script>

<style scoped>

</style>