<template>
  <!-- term_ended !== null && -->
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <VueElementLoading :active="SessTermLoading" spinner="line-scale" color="var(--primary)" />
        <div class="alert alert-info mt-4 d-flex mr-auto" v-if="term_ended !== null && newTermCheck.data ==false">
          <b>Click here to set {{ next_term.term_name }} for {{ next_session.sesname }} session.</b>
          <button class="btn btn-primary btn-sm float-right " @click="$bvModal.show('create-session-term')">
              <span>Set Session/Term</span>
          </button>
        </div> 
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Session/Term
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('setup.academics.session-week-term.add-session-term')">
          <!-- <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-session-term')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Set Session/Term</span>
              </button>
            </div>
          </b-dropdown> -->
          
                <button   class="btn btn-primary btn-sm float-right " @click="$bvModal.show('create-session-term')">
                        <span>Set Session/Term</span>
                </button>
          
        </div>
      </div>

      
      <div class="card-body">
          <div class="row">
            <div class="col-sm-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Filter</span>
                </div>
                <select class="form-control custom-select" v-model="filter.session_id" @change="requery()">
                  <option value="">-- Select Session -- </option>
                  <option v-for="s in all_sessions" :key="s.id" :value="s.id">
                    {{s.sesname}}
                  </option>
                </select>
                </div>
            </div>
            <div class="col-sm-6 mb-3" v-if="showBtn && userHasPermission('setup.academics.session-week-term.add-session-term')">
              <button class="btn btn-sm btn-info float-md-right" @click="$bvModal.show('enrol-student')">Enrol Students for Active Term</button>
            </div>
          </div>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if = "ses.length != 0 && userHasPermission('setup.academics.session-week-term')">
          <thead>
            <tr>
              <th width="80%">Session/Term</th>
              <th width="10%">Status</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(ses_term) in sesterm.data" :key="ses_term.id" :value="ses_term.id">
              <td>{{ses_term.session.sesname}} - {{ses_term.term.term_name}}</td>
              <td>
                <div
                  class="mb-2 mr-2 badge badge-pill"
                  :class="{'badge-success': ses_term.status == 'active',
                                            'badge-danger': ses_term.status == 'inactive' }"
                >{{ses_term.status}}</div>
              </td>
              <td>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                  <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                    <span slot="button-content">
                      <font-awesome-icon icon="th" />
                    </span>
                    <div v-if="ses_term.status == 'inactive' && userHasPermission('setup.academics.session-week-term.edit-session-term')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeSesTermStatus(ses_term, 'active'), importSubscription(ses_term)"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Activate Session/Term</span>
                      </button>
                    </div>
                    <div v-if="ses_term.status == 'active' && userHasPermission('setup.academics.session-week-term.edit-session-term')">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="changeSesTermStatus(ses_term, 'inactive')"
                      >
                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                        <span>Deactivate Session/Term</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="alert alert-info" v-if = "ses.length == 0">
            <p>You are yet to set a session-term, kindly click on the option button and select <b>Set Session/Term</b> to start setting session-term.</p>
        </div> 
      </div>
      <div class="card-footer">
        <pagination :links="sesterm.links" @fetchDataFrom="getNextPage($event)"></pagination>
     </div>
    </div>

    <!-- Create Session/Term Modal  -->
    <b-modal id="create-session-term" v-if="userHasPermission('setup.academics.session-week-term.add-session-term')" hide-footer>
        <template v-slot:modal-title>
          Attach Term to Session
          <b-badge href="#" variant="info" id="sessTermCreate" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'sessTermCreate'"
          :placement="'right'"
          title="attach Session/Term Help"
          triggers="hover focus"
          :content="'Here, you can attach term to session and set it active.'"
        ></b-popover>
        <create-session-term
          :my_modal="this.$bvModal"
          :sessions="all_sessions"
          :term="terms"
          :subschid="sub_school_id"
        />
    </b-modal>

    <!-- Enrol Student -->
    <b-modal
      size="md"
      id="enrol-student"
      hide-footer
      title="Enrol Students to Active Term"
    >
      <enrol-student :my_modal="this.$bvModal" @enrol-success="showAdded"/>
    </b-modal>

  </div>
</template>
<script>
import Vue from "vue";
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import CreateSessionTerm from "@/components/App/SessionWeekManager/SessionTermManager/Partials/Create-session-term";
import EnrolStudent from '@/components/App/SessionWeekManager/SessionTermManager/Partials/Enrol-student';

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
    "create-session-term": CreateSessionTerm,
    "enrol-student": EnrolStudent,
    Spinner,
    Pagination
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
    this.endedTerm()
    this.getNewTerm()
  },
  data: () => ({
    SessTermLoading: false,
    sessions: {},
    terms: {},
    all_sessions: {},
    sesterm: {},
    ses: {},
    filter: {},
    showBtn: false,
    filters: {
      name: { value: "", keys: [module.name] },
    },
    sub_school_id: "",
    next_term: '',
    next_session: '',
    term_ended: '',
    previous_term: '',
    previous_session: '',
    newTermCheck:false,
   
  }),

  methods: {
    getSessionTerm(filters = null, url = false) {
      this.SessTermLoading = true;
      let uri = url ? url : this.$route("sessionterm.subschool")
      axios
        .post(uri,{filters: filters})
        .then((st) => {
          this.sesterm = st.data;
          this.ses = this.sesterm.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch session-term", "error");
        })
        .finally(() => {
          this.SessTermLoading = false;
        });
    },
    requery() {
      this.getSessionTerm(this.filter);
    },
    getActiveSession() {
      axios
        .get(this.$route("app.sessions.active"))
        .then((res) => {
          this.sessions = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllSession() {
      axios
        .get(this.$route("app.sessions"))
        .then((res) => {
          this.all_sessions = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }, 
    getNextPage(k) {
      this.getSessionTerm(k);
      
    },
    getTerm() {
      axios
        .get(this.$route("app.terms"))
        .then((ter) => {
          this.terms = ter.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch terms", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }, 

    getNewTerm() {
      axios
        .get(this.$route("app.get.new.term"))
        .then((ter) => {
          this.newTermCheck = ter.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch terms", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

   getSubSchol(){
        axios
          .get(this.$route("app.sub-school", this.$cookies.get("current_sub_school")))
          .then((res) => {                
              this.sub_school_id = res.data.id             
          })
          .catch((err) => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })                      
    },
    closeMe() {
      this.my_modal.hide("Create-session-term");
    },
    showAdded(){
      this.reloadData();
      this.showBtn = false;
    },
    changeSesTermStatus(sesterm, status) {
      this.$swal({
        icon: "warning",
        title: "Change Session-Term Status",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.SessTermLoading = true;
          axios
            .get(
              "/sessionterm/manage_status?id=" +
                sesterm.id +
                "&status=" +
                status
            )
            .then((response) => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.getSessionTerm();
              this.SessTermLoading = false;
              this.endedTerm();
              this.getNewTerm();
               eventBus.$emit("sestermCreated");
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.errored = true;
              this.SessTermLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
    reloadData() {
      this.getActiveSession();
      this.getAllSession();
      this.getTerm();
      this.getSessionTerm();
      this.getSubSchol();
    },

    endedTerm() {
      axios
        .get(this.$route("app.activeterm"))
        .then(res => {
          if (res.data.session) {
            this.term_ended = res.data.term_ended;

          }
        });
    }, 

    importSubscription(sess){

    let url = this.$route("app.subscription.import_previous_subscription", { sess_id: sess });
      axios
        .post(url)
        .then((ter) => {
          this.newTermCheck = ter.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch terms", "error");
        })
        .finally(() => {
          this.loading = false;
        });


      // this.form
      //   .post("/subscription/create")
      //   .then(({ data }) => {
      //     this.createSubscriptionLoading = false;
      //     toastr["success"](
      //       this.getMessage("createSuccess", ["Subscription"]),
      //       "Success"
      //     );
      //     this.$emit("subscriptionCreated");
      //     this.closeMe();
      //   })
      //   .catch((err) => {
      //     this.createSubscriptionLoading = false;
      //     this.$swal(
      //       "Error",
      //       this.getMessage("createFailed", ["Subscription"]),
      //       "error"
      //     );
      //   });
    },
  },

  beforeCreate() {
    this.Loading = true;
    axios
      .get(this.$route('session.getNextTerm'))
      .then((res) => {
        this.next_term = res.data.next_term;
        this.next_session = res.data.next_session;
        this.previous_term = res.data.previous_term;
        this.previous_session = res.data.previous_session;
      })

      .finally(() => {
        this.Loading = false;
      });
  },


  created: function () {
     this.reloadData()
    eventBus.$on('sestermCreated', ()=>{
        this.reloadData()
        this.showBtn = true;
    });
    
  },
};
</script>
