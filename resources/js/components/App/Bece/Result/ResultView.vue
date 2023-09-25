<template>
  <div>
    <div class="main-card mb-4 card">
      <div class="card-header">
        <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i>BECE
        Result &nbsp;
        <b-badge href="#" variant="info" id="beceResult" pill
          ><i class="fa fa-question" aria-hidden="true"></i
        ></b-badge>
        <b-popover
          :target="'beceResult'"
          :placement="'right'"
          title="BECE Result"
          triggers="hover focus"
          :content="'Fetch, View and Print BECE result for your school from OGSERA'"
        >
        </b-popover>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="applicants.length">
        <!-- v-if="!trans.length" -->
          <button
            type="submit"
            class="btn btn-focus"
            :disabled="noLinCount > 0"
            @click="viewRes"
            v-if="userHasPermission('ogsera.bece.result.fetch')"
          >
            <i class="pe-7s-print"></i> Fetch Result
          </button>
          <button v-if="userHasPermission('ogsera.bece.result.fetch') && applicants.length" type="button" class="btn btn-dark btn-sm ml-2" @click="$bvModal.show('payment-history');">
            <i class="pe-7s-map"></i> View Transaction
          </button>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
            <div class="alert alert-danger mb-3" v-if="applicants.length && trans.length && show==false">
                <b>NOTE:</b> You won't be able to fetch result as you have a Pending/Declined transaction. Use the <b>"View Transaction"</b> button
                to view and requery. <br>
            </div>
          <div class="scroll-area-lg" v-if="applicants.length">
            <div class="row">
              <div class="col-md-12 table-responsive-sm">
                <table
                  class="
                    table
                    table-hover
                  "
                >
                  <thead>
                    <tr>
                      <th>#</th>
                      <th width="33%">Applicant Info</th>
                      <th width="30%">Learner ID</th>
                      <th>OGSERA Details</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="py-4" v-for="(applicant, i) in applicants" :key="applicant.id">
                      <td>{{i + 1}}</td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img data-v-d1e39166="" src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                              alt="Student Image" class="img-fluid rounded-circle" width="42" height="50">
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{applicant.lname}} {{applicant.fname}} {{applicant.mname}}
                              </div>
                              <div class="widget-subheading mt-1" style="opacity: 1 !important">
                                <span class="badge badge-danger mr-2">
                                    {{applicant.applicant_number}}
                                </span>
                                <span class="badge badge-secondary">{{applicant.gender == 'Male' ? 'M' : 'F'}}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div>
                            <div class="mr-3">
                                <input :value="applicant.learner_id" type="text" :id="`learnerId${i}`" class="form-control" placeholder="Enter Learner ID" @change="checkSchoolCode(i)">
                                <p :id="`errorMsg${i}`" class="text-danger d-none" style="margin-top: 1px; margin-bottom:2px; font-size: 12px"></p>
                            </div>
                        </div>
                      </td>
                      <td>
                        <div :id="`verifiedLoading${i}`" class="d-none text-center">
                            <i class="fa fa-spinner fa-2x fa-spin"></i>
                        </div>
                        <div class="widget-content p-0" :id="`verifiedLearner${i}`">

                        </div>
                      </td>
                      <td>
                        <button :id="`saveLin${i}`" v-if="userHasPermission('ogsera.bece.result.fetch')" title="Save" @click="checkSchoolCode(i); saveLin(i, applicant.applicant_number)" class="btn btn-success px-2" style="font-size: 13px">
                            <i :id="`saveLoading${i}`" class="fa fa-spinner fa-spin d-none"></i>
                            <span :id="`saveText${i}`">Save</span>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div v-else class="alert alert-info text-center font-weight-bold">
            NO RECORD FOUND FOR SELECTED SESSION
          </div>
        </div>
      </div>
    </div>

    <!-- Make Payment Modal  -->
    <b-modal id="make-payment" hide-footer :title="'Fetch BECE Result'">
        <MakePayment :my_modal="this.$bvModal" :applicants="applicants"/>
    </b-modal>

    <b-modal size="lg" id="payment-history" title="Payment history"
        hide-footer hide-header-close
        no-close-on-backdrop
    >
        <PaymentHistory :my_modal="$bvModal" @created="reload"    />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import MakePayment from './MakePayment'
import PaymentHistory from './PaymentHistory'

export default {
  props: ['session_id', 'applicants', 'show', 'noLinCount', 'school_code'] ,
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    MakePayment,
    PaymentHistory
  },

  data() {
    return {
      loading: false,
      verifyLoading: false,
      verifiedLearner: {},
      trans: {}
    };
  },
  mounted() {
    this.checkTransaction()
  },
  methods: {
    viewRes() {
        this.$emit("showRes")
    },
    checkTransaction() {
        this.loading = true
        axios.get(this.$route('ogsera.bece.result.check_transactions'))
            .then(res => {
                this.trans = res.data
            })
            .finally(() => this.loading = false)
    },
    checkSchoolCode(index) {
        let msg = ''
        let msgDiv = document.getElementById(`errorMsg${index}`)
        let saveBtn = document.getElementById(`saveLin${index}`)

        msgDiv.classList.add('d-none')
        let str = document.getElementById(`learnerId${index}`).value
        let sliced = str.slice(4,10)
        if (sliced && this.school_code != sliced) {
            msg = 'Learner ID not for this school'
            msgDiv.innerHTML = msg
            msgDiv.classList.remove('d-none')
            saveBtn.disabled = true
            return
        } else {
            if(str.length == 14) {
                this.verifyLearner(str, index)
            } else {
              saveBtn.disabled = true
            }
        }
    },
    verifyLearner(learner_id, index){
        let loadDiv = document.getElementById(`verifiedLoading${index}`)
        let verifyDiv = document.getElementById(`verifiedLearner${index}`)
        let saveBtn = document.getElementById(`saveLin${index}`)

        loadDiv.classList.remove('d-none')
        verifyDiv.classList.add('d-none')
      axios.post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/applicant/verify', {learnerId: learner_id})
            .then(res => {
                let verifiedLearner = res.data.data

                if(verifiedLearner) {
                    verifyDiv.innerHTML = `
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                                <img data-v-d1e39166="" src="${verifiedLearner.image}"
                                alt="Learner Image" class="img-fluid rounded-lg" width="42" height="50">
                            </div>
                            <div class="widget-content-left">
                                <div class="widget-heading">
                                    ${verifiedLearner.lname} ${verifiedLearner.fname} ${verifiedLearner.mname}
                                </div>
                                <div class="widget-subheading mt-1" style="opacity: 1 !important">

                                    <span class="badge badge-secondary ml-2">
                                        ${verifiedLearner.sex}
                                    </span>
                                </div>
                            </div>
                        </div>
                    `
                    saveBtn.disabled = false
                } else {
                    verifyDiv.innerHTML = '<span> - </span>'
                }
            })
            .finally(() => {
                loadDiv.classList.add('d-none')
                verifyDiv.classList.remove('d-none')
            })
    },
    saveLin(index, beceId) {
        let loadDiv = document.getElementById(`saveLoading${index}`)
        let saveDiv = document.getElementById(`saveText${index}`)

        loadDiv.classList.remove('d-none')
        saveDiv.classList.add('d-none')

        let str = document.getElementById(`learnerId${index}`).value
        let sliced = str.slice(4,10)
        if(str) {
          if(str.length == 14 && sliced && this.school_code == sliced) {
            axios.post('https://ogsera.ogunstate.gov.ng/api/ogsera/bece/applicant/update_lin',
                  {applicant_no: beceId, learnerId: str})
                  .then(res => {
                      this.applicants[index] = res.data.data
                      let app = this.applicants.filter(applicant => {
                          if(!applicant.learner_id) return applicant.id
                      })
                      this.noLinCount = app.length
                      toastr["success"]("Operation successful", "Success");
                  })
                  .catch(() => {
                      toastr["error"]("An error occured. Please, try again", "Error");
                  })
                  .finally(() => {
                      loadDiv.classList.add('d-none')
                      saveDiv.classList.remove('d-none')
                  })
          } else {
            toastr["error"]("Invalid Learner ID", "Error");
            loadDiv.classList.add('d-none')
            saveDiv.classList.remove('d-none')
          }
        } else {
            toastr["error"]("Learner ID cannot be empty", "Error");
            loadDiv.classList.add('d-none')
            saveDiv.classList.remove('d-none')
        }
    },
    reload() {
        location.reload()
    }
  },
};
</script>

<style >
</style>
