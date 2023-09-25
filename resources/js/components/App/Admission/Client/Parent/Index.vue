<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">My Applications</li>
      </ol>
    </nav>

    <div class="btn-actions-pane-right text-capitalize actions-icon-btn mb-3 text-right" v-if="showNew == true">
        <inertia-link class="btn btn-focus" :href = "$route('app.admission.open')"><span class="fa fa-plus"></span> Open Admissions</inertia-link>
    </div>

    <div class="content">
      <my-application :applicants="applicants" v-if="userHasPermission('app.admission.my_application.view')"/>  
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
import MyApplication from "@/components/App/Admission/Client/Parent/my-application.vue";

library.add(faTh);

export default {
  props: {
    applicants: {}
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    "my-application" : MyApplication
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "My Applications",
    // subheading: "Setup ",
    icon: "pe-7s-users icon-gradient bg-tempting-azure",
    loading: false,
    subSchoolId: Number,
    subschname: String,
    showNew:false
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
    checkPending(){
        this.applicants.forEach(element => {                    
            if (element.form_submit == 'no') {
              this.showNew = false;  
           }  else if (element.form_submit == 'yes')  {
             this.showNew = true;
           }                
     });
   },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  created () {
    this.getSubSchol()
    // console.log(this.applicants)
  },
  mounted: function () {
    this.checkPending()
  },
};
</script>
<style scoped>
</style>
