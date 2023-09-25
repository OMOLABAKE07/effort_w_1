<template>
    <div v-if="userHasPermission('setup.allocation.position_allocation')">
        <b-row>
            <b-col lg="12">
                <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go to session manager and set an active session-term for your school.
                </div>
                <div class="main-card mb-3 mt-3 card" v-else>
                <VueElementLoading :active="POSloading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Allocate Adminstrative Position for {{session_term}}
                        </div>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('setup.allocation.position.add')">
                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                    <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                    <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="$bvModal.show('Add-Position')"
                                    >
                                    <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                    <span> Add Position</span>
                                    </button>
                                </div>
                            </b-dropdown>
                        </div>
                    </div>
                    <div class="card-body">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="row">
                            <div class="col-12  col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="ses_termid" @change="getAllPositions()">
                                        <option value="">-- Select Session Term -- </option>
                                        <option v-for="st in sesterm" :key="st.id" :value="st.id">
                                            {{st.session.sesname}} - {{st.term.term_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div> <br>
                        <div v-if ="st_active == ses_termid" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Assign Staff to the listed positions
                        </div>
                        <div v-if ="st_active != ses_termid" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-warning">
                             Select an active session term to Assign Staff 
                        </div>
                        <div v-if ="ses_termid !== ''" class="mb-3 card card-body">
                                <table class="table table-hover table-responsive-sm">
                                    <thead>
                                        <th width="5%">#</th>
                                        <th width="25%">Position Name</th>
                                        <th width="50%" >Staff's Name</th>
                                        <th></th>
                                        <th v-if="st_active == ses_termid" width="7%">Action</th>
                                    </thead>
                                    <tbody v-for="(pos, index) in positions" :key="pos.id">
                                        <td>{{ index +1 }}</td>
                                        <td>{{ pos.position_name }}  </td>                                        
                                        <td>
                                            <select class="form-control custom-select" v-model="pos.user_id" :disabled ="st_active !== ses_termid" > 
                                                <option value="">--Choose Staff--</option>
                                                <option v-for="staff in staffs" :key="staff.user_id" :value="staff.id">
                                                    {{staff.user_id == null ? staff.fullname : staff.fullname + ' ' + '-' + ' ' + '(' + staff.user_id + ')' }}
                                                </option>
                                            </select>
                                        </td>
                                        <td></td>
                                        <td v-if="st_active == ses_termid">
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
                                                    v-if="userHasPermission('setup.allocation.position.edit')"
                                                    @click="$bvModal.show('edit-position'); setCurrentPos(pos)"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Edit Position Details</span>
                                                </button>
                                                <button v-if="pos.is_sys !== 'yes' && userHasPermission('setup.allocation.position.delete')"
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="setCurrentPos(pos); deletePosition(pos.id) "
                                                >
                                                    <i class="pe-7s-trash icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Delete Position</span>
                                                </button>
                                                </div>
                                            </b-dropdown>
                                            </div>
                                        </td>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col lg="12" v-if="st_active == ses_termid">
                                    <button type="button" tabindex="0" class="btn btn-primary btn-sm float-right" @click="savePosition()">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                </div>
            </b-col>
        </b-row>
        <!-- modal to create new Position -->
        <b-modal size="md" id="Add-Position" hide-footer title="Add Position" v-if="userHasPermission('setup.allocation.position.add')">
            <Create-Position :my_modal="this.$bvModal" @position-created="getAllPositions"/>
        </b-modal>

        <!-- modal to edit Position name-->
        <b-modal size="md" id="edit-position" hide-footer title="Edit Position" v-if="userHasPermission('setup.allocation.position.edit')">
            <edit-position :my_modal="this.$bvModal" @position-updated="getAllPositions" :currentpos="currentPosition"/>
        </b-modal>
    </div>
</template>

<script>
import Vue from 'vue'
import toastr from "toastr";
import CreatePosition from "./CreatePosition.vue";
import EditPosition from './EditPosition';
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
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
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    "Create-Position": CreatePosition,
    "edit-position": EditPosition,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  
  data(){
      return {
        posid : '',
        POSloading: false,
        loading : false, 
        loading2 : false,
        currentPosition:{}, 
        currentData : {},
        staffs:{},
        positions : {},
        appointments:{},
        filterSubj : [] ,
        st_active: Number,
        session_term:'',
        subschid: this.$cookies.get("current_sub_school"),
        sesterm:'',
        ses_termid:'',
      }
  },

  methods: {
      //function to get all session term
      getSessionTerm(subschid) {
      axios
        .get("/sessionterm/subschool")
        .then((st) => {
          this.sesterm = st.data.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch session-term", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
      //function to get active session term
      getActiveSessionTerm() {
      axios
        .get(this.$route('sessionterm.active'))
        .then((st) => {
          this.st_active = st.data.data.id;
          this.session_term = st.data.session + ' - ' + st.data.term;

        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    //function to get all positions
    getAllPositions(filters = null, url = false) {
      if (this.ses_termid !== ''){  
      this.POSloading = true;
      let uri = url ? url : this.$route("allocation.positions", this.ses_termid);
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.positions = res.data;
            this.positions.forEach(position => {
                if(position.mname == null){
                    Object.assign(position, {userName: position.lname+ '  ' + position.fname})
                } else {
                    Object.assign(position, { userName: position.lname + '  ' + position.fname + '  ' + position.mname});
                }
                if(position.user_id == null){
                    position.user_id = '';
                }
            });    
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Position']), "error");
        })
        .finally(() => {
          this.POSloading = false;
        });
        }
    },
    //function to get all staff
    getAllStaffs(filters = null, url = false) {
        this.loading = true;
        this.loading2=true;
        let uri = url ? url : this.$route("users.position.staff");
        axios
            .post(uri, { filters: filters })
            .then((res) => {
            this.staffs = res.data;
                res.data.forEach(staff => {
                if(staff.mname == null){
                    Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname   });
                }     else{
                    Object.assign(staff, { fullname: staff.lname + '  ' + staff.fname + '  ' + staff.mname   });
                }           
                });
                this.loading = false;
                this.loading2=false;
            })
            .catch((err) => {
                swal("Error", this.getMessage("fetchError", ['Staff']), "error");
            })
    },
    //function to save and update position allocated to staff
    savePosition(){
        this.POSloading = true;
            axios({
              method: 'post',
              url: this.$route("app.positions.staff.save"),
              data: {ses_term: this.st_active , data: this.positions}            
            })            
            .then(({ data }) => {
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.getAllPositions();
                this.POSloading = false;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.POSloading = false;
            })
    },
    setCurrentPos(pos){
        this.currentPosition = pos;
    },
    // func to delete position
        deletePosition(pos){
                this.$swal({
                    icon:'warning',
                    title: 'Delete Position ',
                    text: 'Are you sure you want to perform this operation?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes Continue!',
                    cancelButtonText: 'No, Exit!',
                    cancelButtonColor: '#d92550',
                    showCloseButton: true,
                    showLoaderOnConfirm: true
                    }).then((result) => {
                    if(result.value) {
                        axios({
                            method: 'post',
                            url: this.$route("allocation.position.delete", pos),
                            data: pos,
                            })
                            .then((response) => {
                                //handle success
                                this.$swal("Success", 'Position Successfully deleted!', "success");
                                this.loading = true;
                                this.getAllPositions();
                                this.loading = false;
                            })
                            .catch((response) => {
                                //handle error
                                this.loading = true;
                                this.$swal("Error", 'You cannot this delete Position', "error");
                                this.loading = false;
                        });
                    } else {
                            this.$swal('Cancelled', 'Operation Cancelled', 'info');
                            this.loading = false;
                    }
                });
            // }
    },
    reLoadData(){
          this.getSessionTerm();
          this.getActiveSessionTerm();
          this.getAllStaffs(); 
          
      }
  
  },
  mounted: function () {
    this.reLoadData();   
  },
};
</script>
