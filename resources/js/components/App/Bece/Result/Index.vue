<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div>
            <VueElementLoading
                :active="apploading || loading"
                spinner="line-scale"
                color="var(--primary)"
            />
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Session</span>
                                </div>
                                <select
                                    class="custom-select form-control"
                                    v-model="session_id"

                                >
                                    <option v-for="session in sessions" :key="session.id"
                                    :value="session.sesname"
                                    >{{session.sesname}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8" v-if="!show && applicants.length && freeSub">
                            <div class="alert alert-info">
                                You are expected to update all Applicants' Learner ID before Results can be viewed.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div :key="reloadKey">
                <ResultView v-if="showPayment==true"  :session="session_id" :school_code="schoolcode" :applicants="applicants" @showRes="checkComponent" :noLinCount="noLinCount" :show="show"/>
                <Broadsheet v-if="showResult==true" :sessId="sesId" :session="session_id" :school_code="schoolcode" :show="show" :freeSub="freeSub"/>
            </div>
        </div>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import ResultView from './ResultView';
import Broadsheet from '@/components/App/Bece/Broadsheet/Index';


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
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    ResultView,
    Broadsheet
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - BECE Result"
    };
  },
data () {
    return {
        heading: "BECE Result",
        subheading:"View and Print BECE Result",
        icon: "pe-7s-note2 icon-gradient bg-happy-fisher",
        sessions: {},
        schoolcode: "",
        session_id: '',
        reloadKey: 0,
        applicants: {},
        loading: false,
        show: false,
        noLinCount: 0,
        sesId: '',
        freeSub: false,
        apploading: false,
        showResult: false,
        showPayment: true
    }
},

mounted(){
    this.getAllSession()
    eventBus.$on('paid', () => {
        this.reloadKey += 1
    })
},
beforeCreate() {
    axios
        .get("/dashboard/admin/subSchool")
        .then((res) => {
        //   this.schoolcode = 'C14005'
            this.schoolcode = res.data.school_state_code == null
              ? this.$page.tenant.school_code
              : res.data.school_state_code;
        })

        .finally(() => {
          this.loading = false;
        });
},
methods: {
    getAllSession() {
      axios
        .get(this.$route("app.sessions"))
        .then((res) => {
          this.sessions = res.data
          res.data.forEach(ses => {
            if(ses.status == 'active') {
                this.session_id = ses.sesname
            }
          });
        })
        .catch((err) => {
        //   swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSessionId(session_name) {
        this.sessions.forEach(ses => {
            if(ses.sesname == session_name) {
                this.sesId = ses.id
            }
        })
        this.checkSchoolSubscription(this.sesId)
    },
    getApplicants(session) {
        this.apploading = true
        axios.post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/applicants/' + this.schoolcode, {session: session})
            .then(res => {
                this.applicants = res.data.data
                if(this.applicants.length) {
                    this.checkUnpaidApplicants(this.applicants)
                    let app = this.applicants.filter(applicant => {
                        if(!applicant.learner_id) return applicant.id
                    })
                    this.noLinCount = app.length
                }
            })
            .finally(() => this.apploading = false)
    },
    checkComponent() {
        if(this.freeSub == false) {
            this.showResult = true
            this.showPayment = false
        } 
        else if (this.freeSub == true && this.show == true){
            this.showResult = true
            this.showPayment = false
        }
        else {
            this.$bvModal.show('make-payment')
        }
    },
    checkUnpaidApplicants(applicants) {
        this.loading = true
        axios.post(this.$route('ogsera.bece.result.applicants.unpaid'), {applicants: applicants})
            .then(res => {
                this.show = res.data
            })
            .finally(() => this.loading = false)
    },
    checkSchoolSubscription(sessId) {
      this.loading = true;
      this.freeSub = false;
      axios
        .get(this.$route("ogsera.bece.result.subscription", sessId))
        .then((res) => {
          let sub = res.data;
          this.freeSub = sub.length == 0 ? true : false
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
},
watch: {
    session_id() {
        this.getApplicants(this.session_id)
        this.getSessionId(this.session_id)
        this.reloadKey += 1
    }
},

}
</script>

<style scoped>

</style>
