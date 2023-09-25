<template>
  <div class="main-card card">    
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
          <form @submit.prevent="editPromotion" >
                <div class="row">  
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Total Number Of Subjects</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.total_subj"  required/>  
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Pass Mark</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.pass_mark"  required/>  
                        </div>
                    </div>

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
                        class="panel-footer bg-light "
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

                    <div v-if="promotion_subj.length" class="scroll-area-xs col-12">
                        <table class="table table-sm table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                            <th width="5%">#</th>
                            <th width="8%">Subject code</th>
                            <th width="8%">Subject</th>
                            <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(selected, index) in promotion_subj" :key="selected.id">
                            <td>
                                {{index+1}}
                            </td>
                            <td>
                                {{selected.subject_code}}
                            </td>
                            <td>
                                {{selected.subject_name}}
                            </td>
                            <td class="text-center">
                                <i class="text-danger fa fa-trash fa-1x" @click="removeSubject(index)" style="cursor:pointer;"></i> 
                            </td>
                            </tr>
                        </tbody>
                        </table>  
                    </div>

                    <div class="col-md-12 mb-3">
                        <b-button variant="primary" type="submit" class="float-right">Save</b-button>
                        <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>          
                    </div>
                </div>
            </form>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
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
  props: {
    subschid: '',
    my_modal: Object,
    prog_id:'',
    ses_id: '',
    subj_type: '',

  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data(){
      return{  
    loading : false,
    divisions: {},
    query: "",
    subjects:[],
    current:[],

    form:{
      total_subj:'',
      pass_mark:'',

    },
    promotion_subj:[],
  }},
  
  methods: {

    closeMe() {
      this.my_modal.hide("edit-promotion");
    },
    // function to remove subject from the list before sending to the server for storage
        removeSubject(id){
            this.promotion_subj.splice(id, 1);
        },

    editPromotion() {
        this.loading = true
        axios
        .post(this.$route("result.promotion.edit",{'form':this.form, 'subject':this.promotion_subj, 
                            prog_id:this.prog_id, ses_id:this.ses_id, subj_type:this.subj_type,}))
        .then(() => {
            this.loading = false
            this.$emit('promotionEdited');
            this.closeMe();
            toastr["success"](this.getMessage('SuccessMessage'), "Success");                
        })
        .catch((err) => {
            this.$swal(
                    "Not Saved",
                    err.response.data.message,
                    "error"
                );
            this.loading = false
        })
    },

    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.$route("result.subject.searchsubject");
        axios
          .post(uri, { qry: this.query, prog_id:this.prog_id })
          .then((res) => {
            this.subjects = res.data;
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
        // console.log(rec, this.form.subjects);
      this.promotion_subj.push(rec);
      
      this.subjects = [];
      this.query = "";
    },

    searchedSubject() {
      this.loading = true;
      let uri = this.$route("app.subschool.subject.searchedsubject");
      axios
        .post(uri, { qry: this.query })
        .then((res) => {
          if (res.data[0]) {
            this.current.push(res.data[0]);
          }
          this.query = "";
          this.subjects = [];
          this.loading = false;
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },
    getSettings(){
      this.loading = true;

      let uri = this.$route("result.subject.getpromotion");
      axios
        .post(uri, { ses_id: this.ses_id, prog_id:this.prog_id, subj_type:this.subj_type })
        .then((res) => {
          
          if (res.data) {
            if (!res.data.cummulative_mark) {
              this.form = res.data;
              this.promotion_subj = this.form.subjects;
            }
          }
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    }

  },

  mounted: function() {
    this.getSettings();
        // console.log(this.prog_id, this.ses_id)        
  }
};
</script>

<style scoped>
</style>
