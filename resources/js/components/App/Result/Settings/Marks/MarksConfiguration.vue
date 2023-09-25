<template>
  <div class="main-card mb-4 card shadow-none">    
    <div class="card-body">        
      <!-- <div class="row"> -->       
         <div class="col-md-12">
              <VueElementLoading :active="configurationLoading" spinner="line-scale" color="var(--primary)" />
            <!-- Elements to add class arm -->
            <div class="col-md-4 mb-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Select Session/Term</span>
                  </div>
                  <select class="form-control custom-select" v-model="filter.sesTermId" @change="getConfiguration(filter)">
                    <option value="">-- Select Session/Term -- </option>
                    <option v-for="ses_term in sesterm" :key="ses_term.id"
                            :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                    </option>
                  </select>
                </div>
            </div> 
              <!-- <br> -->
              <table class="table table-sm table-striped table-bordered table-hover" v-if="configurations.length != 0">
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="15%">Division</th>
                    <th width="10%">Exam/C.A Ratio</th>
                     <th width="10%">No of C.As</th>
                     <th width="15%">C.As</th>
                     <th width="10%">Maximum Point</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr v-for="(cf,index) in configurations" :key="cf.id">
                     <td>{{index+1}}</td>
                     <td>{{cf.division.div_name}}</td>
                     <td>{{cf.exam_max_score}} : {{cf.ca_max_score}}</td>
                     <td>{{cf.no_of_ca}}</td>
                     <td>
                       <small v-for="(t,i) in tests[index]" :key="i">
                          <b-badge  variant="secondary">{{t.display_name}}</b-badge> &nbsp;
                      </small>
                    </td>
                    <td>{{cf.max_point}}</td>
                     <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                          </span>
                            <div v-if="userHasPermission('result.admin.setup')">
                              <inertia-link
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                :href="'/result/admin/setup/marks_configuration/'+cf.id"
                              >
                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                <span>Adjust Settings</span>
                              </inertia-link>
                            </div>
                          </b-dropdown>
                        </div>
                     </td>
                   </tr>         
                </tbody>
              </table>
              <div class="alert alert-warning" v-else>
                <p>Marks Configuration is not yet set for this school, click the <b>Sync Configuration</b> button below to synchronize default settings.</p>
                <button class="btn btn-success" @click="syncMarksConfig">Sync Configuration</button>
              </div>   
          </div>
      <!-- </div> -->
      
    </div>


  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
     VueElementLoading
  },
  data() {
    return {
    sesterm: {},
    configurationLoading:false,
    filter: {
          sesTermId: '',
      },
    configurations: [],
    tests:{}
    };
  },
methods: {
    getAllSessionTerm(){
        this.configurationLoading = true;
        axios
        .get("/sessionterm/get/all-ses-term")
        .then((res) => {
          this.sesterm = res.data.sesterm;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.configurationLoading = false;
        });
    },
    getConfiguration(filters = null, url = false){
       this.configurationLoading = true;
    let uri = url ? url : this.$route("result.admin.setup.get_marks_configuration");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
            this.configurations = res.data;
            let tt = [];
            this.configurations.forEach(r => {
              tt.push(JSON.parse(r.ca_content))
            });
            this.tests = tt;
            // eventBus.$emit("getData");
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
           this.configurationLoading = false;
        })
    },
    syncMarksConfig (){
      this.configurationLoading = true;
        axios({
          method: 'get',
          url: this.$route("result.admin.setup.sync_marks_config"),        
        })   
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.configurationLoading   = false;
          this.getAllSessionTerm();
          this.getConfiguration(this.filter);
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.configurationLoading  = false;
        });
    }
},
beforeCreate(){
      axios
        .get(this.$route('sessionterm.active'))
        .then((res) => {
            // this.st_active = res.data.data.id;
            this.filter.sesTermId = res.data.data.id;
            //this.session_term = res.data.session + ' - ' + res.data.term;
        })
        .catch((err) => {
            swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
            // this.loading = false;
        });
  },
  created(){
      this.getAllSessionTerm();
     this.getConfiguration(this.filter);

  },
mounted(){
 
}
}
</script>

<style scoped>

</style>