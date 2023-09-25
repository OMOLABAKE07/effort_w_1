<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.attendance')">Attendance</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Attendance Setup</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-cog icon-gradient bg-plum-plate"></i>
          Attendance Setup &nbsp;
          <b-badge href="#" variant="info" id="classManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'classManager'"
          :placement="'right'"
          title="ATTENDANCE SETUP"
          triggers="hover focus"
          :content="'Setup preferred attendance type.'"
        ></b-popover>
        <div class="card-body">
          <b-row>
            <b-col md="12">
              <div class="main-card mb-3 mt-3 card">
                <!-- <attendance-type/> -->
              </div>
            </b-col>
          </b-row>
        </div>
        <!-- <div class="card-footer"></div> -->
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";


library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Admission",
    // subheading: "Setup ",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    sessions: {},
    terms: {},
    subSchoolId: Number,
    subschname: String,
    my_modal: Object,
  }),

  methods: {
    getSubSchol(){
        axios
          .get(this.$route("app.sub-school", this.$cookies.get("current_sub_school")))
          .then((res) => {                
              this.subSchoolId = res.data.id
              this.subschname = res.data.name               
          })
          .catch((err) => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })                      
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  created () {
    this.getSubSchol()
  },
};
</script>
<style scoped>
</style>
