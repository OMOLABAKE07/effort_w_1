<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Subject Bank
        </div>

        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('addSubject')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Subject</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Curriculum</span>
              </div>
              <select
                class="custom-select form-control"
                @change="getCurData(curid)"
                v-model="curid"
              >
                <option value>-- Choose --</option>
                <option :value="sub_school_id">Active Curriculum</option>
              </select>
            </div>
          </div>

          <!-- <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Category</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>-- Choose --</option>
                      <option value="1">General</option>
                      <option value="2">Trade</option>
                    </select>
                  </div>
          </div>-->

          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search</span>
              </div>
              <input type="text" class="form-control" v-model="search" />
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <table class="table table-sm table-striped table-bordered table-hover">
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="10%">Subject Code</th>
                <th width="70%">Subject</th>
                <!-- <th width="10%">Status</th> -->
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(subject, index) in filteredSubjects" :key="subject.id">
                <td>{{index + 1}}</td>
                <td>{{subject.subject_code}}</td>
                <td>{{subject.subject_name}}</td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="setCurrent(subject); $bvModal.show('editSubject')"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Subject</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="card-footer">
        <pagination :links="subjects.links" @fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Add New Subject  -->
    <b-modal id="addSubject" hide-footer title="Add New Subject">
      <addSubject @subjectAdded="getSubject" :my_modal="this.$bvModal" :sub_school_id="sub_school_id" />
    </b-modal>

    <!-- Edit Subject Details  -->
    <b-modal id="editSubject" hide-footer title="Edit Subject Detail">
      <editSubject @EditSubject="getSubject" :subject="current_subject" :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import addSubject from "./Add-Subjects.vue";
import editSubject from "./Edit-Subject.vue";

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
    sub_school_id: Number,
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    Pagination,
    addSubject,
    editSubject,
  },

  data() {
    return {
      loading: false,
      subjects: { data: [] },
      current_subject: "",
      search: "",
      curid: "",
    };
  },

  methods: {
    setCurrent(subject) {
      this.current_subject = subject;
    },
    //function to get subject
    getSubject(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("app.subschool.subject.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.subjects = res.data;
          this.loading = false;

          // console.log(this.subjects);
        })
        .catch((err) => {
          swal("Error", "unable to get data", "error");
        });
    },

    getNextPage(k) {
      this.getSubject(this.filter, k);
    },

    getCurData(id) {
      // console.log(id)
      this.loading = true;
      let route = this.$route("app.subschool.subject.get");
      axios
        .post(route, { filters: id })
        .then((res) => {
          this.subjects = res.data;
          this.loading = false;
        })
        .catch((err) => {
          swal("Error", "unable to get data", "error");
        });
    },
  },

  computed: {
    filteredSubjects: function () {
      return this.subjects.data.filter((subject) => {
        return subject.subject_name
          .toLowerCase()
          .match(this.search.toLowerCase());
      });
    },
  },

  mounted: function () {
    this.getSubject();
    // console.log(this.sub_school_id)
  },
};
</script>



<style scoped>
</style>