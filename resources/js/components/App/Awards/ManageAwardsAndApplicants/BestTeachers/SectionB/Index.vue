<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                <strong> Strategic Approach to teaching </strong>
              </div>
            </div>
            <div class="card-body">
              <div class="alert alert-info p-5" role="alert">
                <h4>Follow the guidelines provided to answer this section.</h4>
                <!-- <strong>NB: the write-up should be emailed as an attachment, please use PDF.</strong> <br> -->
                <p>
                  <strong> Question:</strong> In not more than 750 words, write
                  a case of your strategic approach in teaching your learners
                  that has impacted or improved their performance in the last 12
                  months/3 terms.
                  <strong class="text-danger"
                    >You can only upload documents in ".docx" or ".pdf"
                    format</strong
                  >
                </p>
                <h4>Case guidelines</h4>
                <ul>
                  <li>Topic / background of strategy</li>
                  <li>Body of case study</li>
                  <li>Approach</li>
                  <li>Instructional resources used.</li>
                  <li>Challenges encountered</li>
                  <li>How did you resolve the challenges</li>
                  <li>
                    What would you have done differently given better resources
                  </li>
                  <li>
                    Outcome of strategy (testimonials from colleagues, students,
                    community leaders etc.)
                  </li>
                  <li>
                    What is the percentage of improvement recorded in your
                    administrative through this strategy
                  </li>
                </ul>
              </div>
              <form
                @submit.prevent="submitSectionB"
                enctype="multipart/form-data"
              >
                <div class="row">
                  <div class="col-md-4">
                    <h5 for="formFileLg" class="form-label">Upload Essay</h5>
                    <div class="row">
                      <div class="col-md-9">
                        <input
                          class="form-control form-control-lg"
                          v-on:change="onFileChange"
                          id="formFileLg"
                          type="file"
                        />
                      </div>
                      <div class="col-md-2 mt-1">
                        <div>
                          <button class="btn btn-outline-success" type="submit">
                            Submit
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    Pagination,
    // AttachUserPermission,
    // AttachRole,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      filename: "",
      file: "",
      success: "",
      sessions:[],
      activeSession:{},
    };
  },
  methods: {
    onFileChange(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    getAllSession(){
        this.loading = true;
        axios
        .get("/session")
        .then((res) => {
            this.sessions = res.data;
            this.getActiveSession()
        })
        .catch((err) => {
            this.loading = false;
        })
        .finally(() => {
            this.loading = false;
        });
    },
    getActiveSession(){
        this.loading = true;
        axios
        .get("/session/active")
        .then((res) => {
            this.activeSession = res.data;
            // console.log(this.activeSession)
            // this.filters.ses_id = this.activeSession.id;
        })
        .catch((err) => {
            this.loading = false;
        })
        .finally(() => {
            this.loading = false;
        });
    },
    submitSectionB(e) {
      this.loading = true;
      this.user_id = this.$page.auth.user.id
      let formData = new FormData();
      formData.append("file", this.file);
      axios
        .post(
          this.getOgseraUrl(`/api/edutams/awards/best_teachers/submit_section_b/${this.user_id}`),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success(
            "Essay Uploaded Successfully, Please proceed to Section Uploads"
          );
          this.loading = false;
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload Essay");
          }
          this.loading = false;
        })
        .finally(() => (this.loading = false));
      // formData= '';
    },
  },
  computed: {},
  mounted() {
    this.getAllSession()
  },
};
</script>

<style></style>
