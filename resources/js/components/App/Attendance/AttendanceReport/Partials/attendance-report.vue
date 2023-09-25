<template>
  <div>
    <div class="content">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="main-card mb-3 card shadow-none">
        <b-popover
          :target="'takeAttendance'"
          :placement="'right'"
          title="Attendance Report Help"
          triggers="hover focus"
          :content="'Here is the overview of admission applications. You can view the total number of applicants, admitted, declined and pending.'"
        ></b-popover>
        <div class="card-body" id="printReport">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <div class="mb-3 card">
                <div class="card-body">
                  <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"
                            >Select Session/Term</span
                          >
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filter.sesTermId"
                          @change="requery"
                        >
                          <option value="">-- Select Term --</option>
                          <option
                            v-for="ses_term in sesterm"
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
                    </div>
                    <div class="col-md-4 mb-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Select Class</span>
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filter.classDescId"
                          @change="requery"
                        >
                          <option value="">-- Select Class --</option>
                          <option
                            v-for="class_desc in class_descriptions"
                            :key="class_desc.class_description_id"
                            :value="class_desc.class_description_id"
                          >
                            {{ class_desc.className }}
                          </option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="text-md-right mt-3 mb-3" v-if="report.length > 0">
                    <button
                      class="btn btn-lg btn-focus mr-2"
                      @click="printPage()"
                    >
                      <i class="fa fa-print mr-2"></i> Print Attendance Report
                    </button>
                  </div>
                  <vue-easy-print tableShow ref="easyPrint">
                    <div class="attnd-header">
                      <PrintHeaderInfo />
                      <h4 class="text-center mb-5">Attendance Report</h4>
                    </div>
                    <table
                      class="table table-sm table-bordered table-striped table-hover table-responsive-sm"
                      v-if="report.length > 0"
                    >
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th width="25%">Fullname</th>
                          <th v-for="(wk, index) in weeks" :key="index">
                            {{ "Week " + wk.week_id }}
                          </th>
                          <th>Days Present</th>
                          <th>Days School Opened</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(rep, index) in report" :key="index">
                          <td>{{ index + 1 }}</td>
                          <td>
                            {{ rep.name }}
                          </td>
                          <td
                            class="text-center"
                            v-for="(atten, index) in rep.atten"
                            :key="index"
                          >
                            {{ atten.present }}
                          </td>
                          <td class="text-center">{{ rep.atten | total }}</td>
                          <td class="text-center">{{ totalDays }}</td>
                        </tr>
                      </tbody>
                    </table>
                    <div v-else class="text-center">
                      <div class="alert alert-warning">
                        <h5>No record found</h5>
                      </div>
                    </div>
                  </vue-easy-print>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import vueEasyPrint from "vue-easy-print";
import PrintHeaderInfo from "@/components/App/Academic/PrintHeaderInfo";

library.add(faTh);

export default {
  props: {
    class_descriptions: {},
    sesterm: {},
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    vueEasyPrint,
    PrintHeaderInfo,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      filter: {
        classDescId: "",
        sesTermId: "",
      },
      weeks: [],
      report: [],
      totalDays: "",
    };
  },
  methods: {
    getweeklyReport(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("app.attendance.weekly-report");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.report = res.data.report;
          this.weeks = res.data.weeks;
          this.totalDays = res.data.total_days;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    requery() {
      this.getweeklyReport(this.filter);
    },
    printPage() {
      // this.$htmlToPaper("printReport");
      this.$refs.easyPrint.print();
    },
  },
  filters: {
    total(value) {
      let tot = 0;
      value.forEach((e) => {
        tot = Number(tot + e.present);
      });
      return tot;
    },
  },
  beforeCreate() {
    axios
      .get(this.$route("app.attendance.take-attendance.get-classes"))
      .then((res) => {
        this.filter.classDescId = res.data[0].class_description_id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });

    axios
      .get(this.$route("sessionterm.active"))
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
  created() {
    this.getweeklyReport(this.filter);
  },
};
</script>
<style scoped>
.attnd-header {
  display: none;
}

@media print {
  .attnd-header {
    display: block;
  }
}
</style>
