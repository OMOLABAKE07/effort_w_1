<template>
    <div>
       <div class="main-card mb-3 mt-3 card">
          <VueElementLoading :active="weekTermLoading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-primary"></i>
                Manage Weeks
                <b-badge href="#" variant="primary" class="ml-2" id="weekTermI" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'weekTermI'"
                           :placement="'right'"
                            title="Week/Term Help"
                            triggers="hover focus"
                            :content="'Here allows you to set and edit your weeks.'">
               </b-popover>
              </div>
            </div>
            <div class="card-body">
                        <div class="alert alert-info" v-if = "st_active.length == 0">
                               An active session-term is required to set weeks , kindly set a session-term to active to start managing weeks.
                        </div> 
                        <form action="" method="post" @submit.prevent="autoSaveWeekTerm" class="mb-3" v-if="userHasPermission('setup.academics.session-week-term.generate-weeks')">
                          <div class="alert alert-info" v-if = "weekterm.length == 0">
                             <b>You need to create weeks for this term. </b> 
                          </div>
                           <div class="alert alert-warning">
                           <b>Set the first Monday of the term from the calendar, click generate weeks, then click "Save All".</b>
                          </div>  
                          <!-- <div class="alert alert-info">
                           To automatically generate all weeks with their respective start and end date ,simply set the first monday of the term in the input field below.  
                          </div>  -->
                         <b-row>
                            <b-col lg="8">
                              <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">1st monday of the term</span>
                                  </div>
                                  <input type="date" class="form-control" v-model="form.start_date">
                                  <has-error :form="form" field="date"></has-error>
                              </div>
                            </b-col> 
                            <b-col lg="4">
                                <button type="submit" tabindex="0" class="btn btn-primary btn-sm float-right form-control">
                                        <span>Generate Weeks</span>
                                </button>
                            </b-col>
                          </b-row>
                        </form>                      
                        <div class="card-border mb-3 border-primary" v-if = "weekterm.length != 0 && st_active.length !=0 && userHasPermission('setup.academics.session-week-term.generate-weeks')">
                            <!-- <div class="alert alert-info">
                               Set the corresponding start and end date for each week and use the <b>Save All</b> button to submit.
                            </div>  -->
                            <form action="" method="post" @submit.prevent="saveWeekTerm">
                                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                                    <thead>
                                        <th width="30%">Week</th>
                                        <th width="25%">Starts On</th>
                                        <th width="25%">Ends On</th>
                                        <!-- <th>Action</th> -->
                                    </thead>
                                    <tbody>
                                        <tr v-for = "(week) in weekterm" :key = "week.id">
                                            <td width="30%">{{week.week_name}}</td>
                                            <td width="30%">
                                                <input type="date" class="form-control" v-model="week.start_date" disabled>
                                            </td>
                                            <td width="30%">
                                                <input type="date" class="form-control" v-model="week.end_date" disabled>
                                            </td>
                                            <!-- <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div v-if="week.wk_status == 'inactive'">
                                                            <button
                                                                type="button"
                                                                tabindex="0"
                                                                class="dropdown-item"
                                                                @click="changeWeekTermStatus(week, 'active')"
                                                            >
                                                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                                <span>Activate Week</span>
                                                            </button>
                                                        </div>
                                                        <div v-if="week.wk_status  == 'active'">
                                                            <button
                                                                type="button"
                                                                tabindex="0"
                                                                class="dropdown-item"
                                                                @click="changeWeekTermStatus(week, 'inactive')"
                                                            >
                                                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                                <span>Deactivate Week</span>
                                                            </button>
                                                        </div>
                                                    </b-dropdown>
                                                </div>
                                            </td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col lg="12">
                                    <button type="submit" tabindex="0" class="btn btn-primary btn-sm float-right">
                                       
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Vue from 'vue'
import toastr from "toastr";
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
    subschid: "",
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    weekTermLoading: false,
    st_active: [],
    weekterm: {},
    form: new Form({
        start_date: "",
    }),
  }),

  methods: {
   getActiveSessionTerm() {
      axios
        .get("/sessionterm/active/")
        .then((st) => {
          this.st_active = st.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getWeekTerm() {
      this.weekTermLoading = true;
        axios({
          method: 'get',
          url: this.$route("app.weekterm"),        
        })   
        .then((wk) => {
          this.weekterm = wk.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch weeks", "error");
        })
        .finally(() => {
          this.weekTermLoading = false;
        });
    },
    saveWeekTerm(){
        this.weekTermLoading = true; 
            axios({
              method: 'post',
              url: this.$route("weekterm.update",this.st_active.data.id),
              data: this.weekterm         
            })            
            .then(({ data }) => {
                this.weekTermLoading = false; 
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.getWeekTerm();
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.weekTermLoading = false
            });
     },
      autoSaveWeekTerm(){
        this.weekTermLoading = true; 
            axios({
              method: 'post',
              url: this.$route("weekterm.autosave",this.st_active.data.id),
              data: this.form           
            })            
            .then(({ data }) => {
                this.weekTermLoading = false; 
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                eventBus.$emit("WeekAutoCreated");
                this.getWeekTerm();
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.weekTermLoading = false
            });
     },
    changeWeekTermStatus(week, status) {
      this.$swal({
        icon: "warning",
        title: "Change Week Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.weekTermLoading = true;
          axios
            .get(
              "/weekterm/manage_status?id=" +
                week.wk_id +
                "&status=" +
                status
            )
            .then((response) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getWeekTerm();
              this.weekTermLoading  = false;
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
             this.weekTermLoading  = false;
            });
        } else {
          this.$swal("Canceled", "Operation Canceled", "info");
        }
      });
    },
  reloadData(){
    this.getActiveSessionTerm()
    this.getWeekTerm();
    },
  },
  created(){         
    this.reloadData()  
    eventBus.$on('sestermCreated', ()=>{
          this.reloadData();
    }) 
  },
  // mounted: function () {
  //    this.getWeekTerm();
  // },
};
</script>
