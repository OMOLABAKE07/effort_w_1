<template>
  <div class="main-card card">
    <VueElementLoading
      :active="saveHolidayLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="saveHoliday">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="col-md-12 mb-3">
              <div class="card mb-3">
                <div class="card-header">
                  <div class="btn-actions-pane-right">
                    <button
                      type="button"
                      @click="addSearchResult(searchInputs)"
                      class="btn btn-primary btn-sm float-right mr-2"
                    >
                      <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                      Add More
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <!-- <thead>
                        <tr>
                          <th>#</th>
                          <th>Name Of Holiday</th>
                          <th>Date Of Holiday</th>
                        </tr>
                      </thead> -->
                      <tbody>
                        <tr v-for="(inp, i) in searchInputs" :key="'inp' + i">
                          <!-- <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Session Term</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="inp.sessTermId"
                              >
                                <option value="">-- Select Term --</option>
                                <option
                                  v-for="ses_term in sesTermAll"
                                  :key="ses_term.id"
                                  :value="ses_term.id"
                                >
                                  {{
                                    ses_term.session.sesname +
                                    " - " +
                                    ses_term.term.term_name
                                  }}
                                </option>
                              </select>
                            </div>
                          </td> -->
                          <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Date</span>
                              </div>
                              <input
                                type="date"
                                class="form-control"
                                :id="`search${i}`"
                                v-model="inp.holiday_date"
                                required
                              />
                            </div>
                          </td>
                          <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Description</span
                                >
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="inp.holiday_desc"
                                :id="`search${i}`"
                                required
                              />
                            </div>
                          </td>

                          <td
                            class="d-flex justify-content-center align-items-center"
                          >
                            <button
                              v-if="i > 0"
                              type="button"
                              @click="removeSearchResult(i, searchInputs)"
                              class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
                            ></button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div v-if="holidays" class="scroll-area-lg col-12">
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="10%">Session-Term</th>
                      <th width="10%">Week Name</th>
                      <th width="18%">Description</th>
                      <th width="12%">Holiday Date</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(selected, index) in holidays"
                      :key="selected.id"
                    >
                      <td>
                        {{ index + 1 }}
                      </td>

                      <td>
                        {{ selected.session_name + " - " + selected.term_name }}
                      </td>
                      <td>
                        <div class="float-left">
                          {{ selected.week_name }}
                        </div>
                      </td>
                      <td>
                        <div class="float-left">
                          {{ selected.holiday_description }}
                        </div>
                      </td>
                      <td>
                        <div class="float-left">
                          {{ selected.holiday_date }}
                        </div>
                      </td>
                      <td class="text-center">
                        <i
                          class="text-danger fa fa-trash fa-1x"
                          @click="removeHoliday(selected.holiday_id)"
                          style="cursor: pointer"
                        ></i>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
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
  props: {
    my_modal: Object,
    sessions: Array,
    term: Object,
    subschid: "",
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    toastr,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
      saveHolidayLoading: false,
      form: new Form({
        session_id: "",
        term_id: "",
        status: "",
      }),
      searchInputs: null,
      qualifications: "",
      sesTermAll: "",
      holidays: "",
    };
  },
  methods: {
    addSearchResult(searchInputs) {
      this.searchInputs.push({});
    },
    removeSearchResult(i) {
      this.searchInputs.splice(i, 1);
    },
    closeMe() {
      this.my_modal.hide("set-holiday");
    },

    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    saveHoliday() {
      this.saveHolidayLoading = true;

      let form_data = new FormData();
      let url = this.$route("holiday.create");
      form_data.append("holiday", JSON.stringify(this.searchInputs));

      axios
        .post(url, form_data)
        .then((res) => {
          if (res.status == 209) {
            this.error_mssg = res.data.message;
            toastr.error("Unable to Save");
            return;
          }
          this.error_mssg = "";
          this.getHolidays();

          toastr.success("Holiday Saved Successfully");

          this.searchInputs = [{ holiday_desc: "", holiday_date: "" }];
        })
        .catch((err) => {
          toastr.error(
            "The Selected Holiday Date Is Not Available In The Weeks For The Session-Term "
          );
        })
        .finally(() => {
          this.saveHolidayLoading = false;
        });
    },

    getHolidays() {
      this.saveHolidayLoading = true;
      axios
        .get("/holiday/get")
        .then((res) => {
          this.holidays = res.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.saveHolidayLoading = false;
        });
    },

    removeHoliday(holiday_id) {
      this.saveHolidayLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Holiday",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get("/holiday/delete?id=" + holiday_id)
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.getHolidays();
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.saveHolidayLoading = false;
        }
      });
    },
  },
  mounted: function () {
    this.searchInputs = [{ holiday_desc: "", holiday_date: "" }];
    this.getAllTerm();
    this.getHolidays();
  },
};
</script>
<style scoped>
</style>