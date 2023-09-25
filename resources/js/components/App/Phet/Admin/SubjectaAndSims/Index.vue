<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage  Phet Subjects And Topics
        </div>

        <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-phet-subject')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Subject</span>
              </button>
            </div>
          </b-dropdown>
        </div> -->
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-2">
            <Subjects />
          </div>
          <div class="col-md-6 mb-2">
            <Topics />
          </div>
        </div>
      </div>
    </div>
   
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
import Subjects from "@/components/App/Phet/Admin/SubjectaAndSims/Subjects/Index.vue";
import Topics from "@/components/App/Phet/Admin/SubjectaAndSims/Topic/Index.vue";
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
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    ImageUpload,Subjects,Topics,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - phetSubjects Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllphetSubjects()
  },
  data() {
    return {
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      phetSubjects: { data: [] },
      currentSubject: {},
      stats: [
        { heading: "Total", user_type: "phetSubjects", value: 0 },
        { heading: "Male", user_type: "phetSubjects", value: 0 },
        { heading: "Female", user_type: "phetSubjects", value: 0 },
        { heading: "Female", user_type: "phetSubjects", value: 0 },
      ],
      componentKey: 0,
      formTitle: "Change Picture ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
      }),
      duplicates: {},
      currentPg:false,

    };
  },
  methods: {
    searchData() {
      this.filter.search = this.search;
      this.getAllphetSubjects(this.filter);
    },
    getAllphetSubjects(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.phet.admin.subjects.all");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.phetSubjects = res.data;
         
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Phet"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllphetSubjects(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    setCurrent(d) {
      this.currentSubject=d;
    },
    deletePhetSubject(rec) {
      this.loading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Phet Subject",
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
          axios.post(this.$route("agent.phet.admin.subjects.delete"), {id:rec.id})
            .then(({ data }) => {
                this.loading = false;
               
                this.getAllphetSubjects();
            })
            .catch((err) => {
                this.loading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
      });
    }
  },
  computed: {
  },
};
</script>



<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>