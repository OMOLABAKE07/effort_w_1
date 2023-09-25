<template>
  <div>
      <div class="card mb-5">
        <div class="row card-body">
            <div class="col-sm-4 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Session</span>
                    </div>
                <select
                class="form-control custom-select"
                v-model="form.ses_id"
                @change="getConfig()"
                >
                <option
                    v-for="ses in sessions"
                    :key="ses.id"
                    :value="ses.id"
                >
                    {{ ses.sesname }}
                </option>
                
                </select>
                </div>
            </div>

            <div class="col-sm-4 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                    </div>
                <select class="form-control custom-select"
                 v-model="form.prog_id"
                @change="getConfig()"
                >
                  <option v-for="program in programmes" :key="program.id" :value="program.id">
                      {{program.prog_name}}
                  </option>
                </select>
                </div>
            </div>

            <div class="col-sm-4 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Use cummulative passmark</span>
                    </div>
                <select
                class="form-control custom-select"
                v-model="form.use_mark"
                @change="getConfig()"
                >
                <option value="">-- Select --</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
                
                </select>
                </div>
            </div>

        </div>
      </div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />


      <div class="card mt-5" v-if="form.use_mark === 'yes' && form.ses_id != '' && form.prog_id != ''">
        <div class="card-body col-12">
              <form @submit.prevent="SubmitPassmark" >
            <div class="container row">
                <div class="col-sm-4 col-12 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">passmark (%)</span>
                        </div>
                        <input type="number" class="form-control" v-model="cummulative_mark" required/>
                    </div>
                </div>
                <div class="col-sm-4 mb-3">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>

            </div>
              </form>
        </div>
      </div>

      <div class="card mt-5" v-if="form.use_mark === 'no' && form.ses_id != '' && form.prog_id != ''">
        <div class="card-body">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="4%">#</th>
                      <th width="10%">Subject Type</th> 
                      <th width="10%">Total Subjects</th>
                      <th width="10%">Pass Mark</th>
                      <th width="61%">Subjects</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr >
                      <td> 1 </td>
                      <td> Compulsory </td>
                      <td v-if="compulsory.total_subj" class="text-center"> 
                          {{compulsory.total_subj}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                     <td v-if="compulsory.pass_mark" class="text-center"> 
                          {{compulsory.pass_mark}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                      <td v-if="compulsory.subjects.length">
                          <small v-for="(sub,index) in compulsory.subjects" :key="index" >
                              <b-badge  variant="secondary">{{sub.subject_name}}</b-badge> &nbsp;
                          </small>
                      </td>      
                      <td v-else>
                          <small>
                              <b-badge  variant="warning">No Subject Selected</b-badge> &nbsp;
                          </small>
                      </td>                  
                       
                      <td>
                           <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="showModal('compulsory');"
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Edit </span>
                                  </button>
                                </div>                               
                              </b-dropdown>
                            </div>
                      </td>                 
                    </tr>    
                    <tr >
                      <td> 2</td>
                      <td> Elective </td>
                      <td v-if="elective.total_subj" class="text-center"> 
                          {{elective.total_subj}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                     <td v-if="elective.pass_mark" class="text-center"> 
                          {{elective.pass_mark}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                      <td v-if="elective.subjects.length">
                          <small v-for="(sub,index) in elective.subjects" :key="index" >
                              <b-badge  variant="secondary">{{sub.subject_name}}</b-badge> &nbsp;
                          </small>
                      </td>      
                      <td v-else>
                          <small>
                              <b-badge  variant="warning">No Subject Selected</b-badge> &nbsp;
                          </small>
                      </td>  
                      <td>
                           <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="showModal('elective');"
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Edit </span>
                                  </button>
                                </div>                               
                              </b-dropdown>
                            </div>
                      </td>                 
                    </tr> 
                    <tr >
                      <td> 3 </td>
                      <td> Trade </td>
                      <td v-if="trade.total_subj" class="text-center"> 
                          {{trade.total_subj}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                     <td v-if="trade.pass_mark" class="text-center"> 
                          {{trade.pass_mark}}
                     </td>
                     <td v-else class="text-center"> 
                          -
                     </td>
                      <td v-if="trade.subjects.length">
                          <small v-for="(sub,index) in trade.subjects" :key="index" >
                              <b-badge  variant="secondary">{{sub.subject_name}}</b-badge> &nbsp;
                          </small>
                      </td>      
                      <td v-else>
                          <small>
                              <b-badge  variant="warning">No Subject Selected</b-badge> &nbsp;
                          </small>
                      </td>  
                      <td>
                           <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="showModal('trade');"
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Edit</span>
                                  </button>
                                </div>                               
                              </b-dropdown>
                            </div>
                      </td>                 
                    </tr>             
                  </tbody>
                </table>
        </div>
      </div>
      <!-- Edit promotion settings  -->
    <b-modal :id="'edit-promotion'" hide-footer>
        <template v-slot:modal-title>
          Edit Promotion settings for {{subj_type}} Subjects
        </template>
        <editpromotion
          :my_modal="this.$bvModal" :prog_id="form.prog_id"
          :ses_id="form.ses_id" :subj_type="subj_type"
          @promotionEdited="getConfig"
        />
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import editpromotion from "./EditPromotion";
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
components: {
    VueElementLoading,  
    "font-awesome-icon": FontAwesomeIcon, 
    Pagination,
    editpromotion,
    },
data() {
return {
        subj_type:'',
      loading:false,
      programmes:{},
      subschid: this.$cookies.get("current_sub_school"),
      // filter: {
      //   prog_id: "",
      //   ses_id: '',
      // },
      sessions:'',
      cummulative_mark:'',
      form:new Form({
        prog_id: "",
        ses_id:"",
        use_mark:"",
      }),
          compulsory:{
              total_subj:'',
              pass_mark:'',
              subjects:[]
          },
          elective:{
              total_subj:'',
              pass_mark:'',
              subjects:[]
          },
          trade:{
              total_subj:'',
              pass_mark:'',
              subjects:[]
          },

      config:{},
      
    };
},
methods:{
    showModal(type){
        this.subj_type = type;
        this.$bvModal.show("edit-promotion");
    },
    //get programmes
    getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data; 
                this.form.prog_id = res.data[0].id;        
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
    },
    getAllSession() {
        this.loading = true;
        axios
        .get(this.$route("result.get.sessions"))
        .then((res) => {
        this.sessions = res.data;
        this.form.ses_id = res.data[0].id
        })
        .catch((err) => {
        // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
        this.loading = false;
        });
    },
    getConfig(){
      if (this.form.use_mark != '' && this.form.ses_id != '' && this.form.prog_id != '') {
        this.cummulative_mark = '';
        this.compulsory ={
              total_subj:'',
              pass_mark:'',
              subjects:[]
          };
          this.elective={
              total_subj:'',
              pass_mark:'',
              subjects:[]
          };
          this.trade={
              total_subj:'',
              pass_mark:'',
              subjects:[]
          };
        this.loading = true;
          axios
          .post(this.$route("result.get.promotion.config", {'form':this.form}))
          .then((res) => {
            this.config = res.data;
    
            if (this.config.compulsory) {
              this.compulsory = this.config.compulsory;
            }
            if(this.config.elective){
              this.elective = this.config.elective;
            }
            if(this.config.trade){
              this.trade = this.config.trade;
            }
            this.cummulative_mark = this.config.cummulative_mark.cummulative_mark;
          })
          .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
          this.loading = false;
          });
        
      }
    },
    SubmitPassmark(){
      if(this.cummulative_mark <= 100){
        this.loading = true
          axios
          .post(this.$route("result.save.cummulative",{'form':this.form, 'cummulative_mark':this.cummulative_mark}))
          .then(() => {
              this.loading = false
              toastr["success"](this.getMessage('SuccessMessage'), "Success");                
          })
          .catch((err) => {
              // this.$swal(
              //         "Not Saved",
              //         err.response.data.message,
              //         "error"
              //     );
              this.loading = false
          })

      } else{
          swal("Sorry", 'cummulative passmark more than 100%', "error");

      }
    },
},
mounted: function(){
    this.getAllProgrammes();
    this.getAllSession();
    // console.log(this.config);
  }
}
</script>

<style scoped>

</style>