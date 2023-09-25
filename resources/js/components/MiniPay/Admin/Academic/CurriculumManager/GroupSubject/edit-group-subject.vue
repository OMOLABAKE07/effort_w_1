<template>
  <div class="main-card card">    
      <VueElementLoading :active="ACLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
          <form @submit.prevent="addGroup" >
                <div class="row">  
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Program</span>
                        </div>
                        <select class="form-control custom-select" required v-model="form.programme_id" name="division" :class="{ 'is-invalid': form.errors.has('division') }">
                            <option value="">-- choose --</option>
                            <option v-for="div in programs" :key="div.id" :value="div.id">{{div.prog_name}}</option>
                        </select>
                        <has-error :form="form" field="division"></has-error>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Group Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.name" name="name" :class="{ 'is-invalid': form.errors.has('name') }" required/>  
                        <has-error :form="form" field="name"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Unit</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.unit" name="unit" :class="{ 'is-invalid': form.errors.has('unit') }" required/>  
                        <has-error :form="form" field="unit"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Pass Mark</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.pass_mark" name="mark" :class="{ 'is-invalid': form.errors.has('pass_mark') }" required/>  
                        <has-error :form="form" field="pass_mark"></has-error>            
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

                    <div v-if="form.subjects.length" class="scroll-area-xs col-12">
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
                            <tr v-for="(selected, index) in form.subjects" :key="selected.id">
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
    programs:Array,
    currentGroup: Object,
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data(){
      return{  
    ACLoading : false,
    divisions: {},
    query: "",
    subjects:[],
    current:[],

    form: new Form(
      this.currentGroup,
    ),
  }},
  
  methods: {

    closeMe() {
      this.my_modal.hide("edit-group-subject");
    },
    // function to remove subject from the list before sending to the server for storage
        removeSubject(id){
            this.form.subjects.splice(id, 1);
        },

    addGroup() {
        this.ACLoading = true
        this.form.post(this.$route("academics.subject.group.edit",{'subject':this.form}))
        .then(({ data }) => {
            this.ACLoading = false
            this.$emit('groupEdited');
            this.closeMe();
            toastr["success"](this.getMessage('SuccessMessage'), "Success");                
        })
        .catch((err) => {
            this.$swal(
                    "Not Saved",
                    err.response.data.message,
                    "error"
                );
            this.ACLoading = false
        })
    },

    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.$route("app.subschool.subject.searchsubject");
        axios
          .post(uri, { qry: this.query })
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
        // console.log(rec);
      this.form.subjects.push(rec);
      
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
            // Object.assign(res.data[0], {unit:2})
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

  },

  mounted: function() {
        // console.log(this.currentGroup)        
  }
};
</script>

<style scoped>
</style>
