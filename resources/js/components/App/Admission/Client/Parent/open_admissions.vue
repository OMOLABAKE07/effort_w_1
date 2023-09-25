<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission.my_application')">My Applications</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Open Admissions</li>
      </ol>
    </nav>

    <div class="content">
      <div class="main-card mb-3 mt-3 card">
            <VueElementLoading :active="admLoading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                  <h5>Open Admissions</h5>
                </div>
            </div>
            <div class="card-body">
                  <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <tr>
                            <th>#</th>
                            <th>School</th>
                            <th >Application Batch</th>
                            <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for= "(adm, index) in admission" :key ="adm.id">
                                <td>{{index+1}}</td>
                                <td>{{adm.sub_sch_name}}</td>
                                <td>{{adm.sesname}} {{adm.prog_name}} ( {{adm.batchname}} )</td>
                                <td>
                                    <inertia-link
                                    class="btn-lg btn btn-primary"
                                    :href="$route('app.admission.application.appform',{id: adm.batchid})"
                                    v-if="userHasPermission('app.admission.my_application.appform')"
                                    >Apply Now
                                    </inertia-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
             </div>
        </div>
    </div>
 </div>
</template>
<script>
import Vue from "vue";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  props: {
    // my_modal: Object,
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Open Admissions",
    icon: "pe-7s-add icon-gradient bg-tempting-azure",
    admLoading:false,
    tenant: {},
    admission: {}
  }},
  methods: {
    getAdmission() {
      this.admLoading = true;
      axios
        .get("/admission/get_open_admissions")
        .then((res) => {
          this.admission = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch subscriptions", "error");
        })
        .finally(() => {
          this.admLoading = false;
        });
    },
  },
  created() {
    this.getAdmission();
  }

}
</script>