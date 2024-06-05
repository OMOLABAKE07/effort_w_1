<template>
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <div class="card-body">
        <VueElementLoading
          :active="false"
          spinner="line-scale"
          color="var(--primary)"
        />
        <b-row>
          <b-col md="6">
            <div class="main-card mb-3 mt-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i
                    class="header-icon lnr-list icon-gradient bg-primary"
                  ></i>
                  Manage Sessions & Session/Term
                  <b-badge
                    href="#"
                    variant="primary"
                    class="ml-2"
                    id="sesTerm"
                    pill
                    ><i class="fa fa-question" aria-hidden="true"></i
                  ></b-badge>
                  <b-popover
                    :target="'sesTerm'"
                    :placement="'right'"
                    title="Manage Sessions & Session/Term"
                    triggers="hover focus"
                    :content="'Here you can set, edit your session and term to your preference.'"
                  >
                  </b-popover>
                </div>
              </div>
              <div class="card-body">
                <b-tabs>
                  <b-tab>
                    <template v-slot:title> All Sessions </template>
                    <!-- <b-card-text>
                      <div> -->
                    <Session
                      v-if="
                        userHasPermission('setup.academics.session-week-term')
                      "
                    />
                    <!-- </div>
                  </b-card-text> -->
                  </b-tab>
                  <b-tab active>
                    <template v-slot:title> Session/Term </template>
                    <!-- <b-card-text>
                      <div> -->
                    <sessionTerm
                      :subschid="subSchoolId"
                      v-if="
                        userHasPermission('setup.academics.session-week-term')
                      "
                    />
                    <!-- </div>
                  </b-card-text> -->
                  </b-tab>
                </b-tabs>
              </div>
            </div>
          </b-col>
          <b-col md="6">
            <weekTerm
              :subschid="subSchoolId"
              v-if="userHasPermission('setup.academics.session-week-term')"
            />
          </b-col>
        </b-row>
      </div>
    </div>
  </div>
</template>

<script>
import Vue from "vue";
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import Session from "@/components/App/Academic/Session/Index.vue";
import SessionTerm from "@/components/App/SessionWeekManager/SessionTermManager/Index.vue";
import WeekTerm from "@/components/App/SessionWeekManager/manage-week.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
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
  props: {
    my_modal: Object,
    // subSchoolId: Number,
    // subschname: String
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Session,
    SessionTerm,
    WeekTerm,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      sessions: {},
      terms: {},
      subSchoolId: Number,
      subschname: String,
    };
  },

  methods: {
    getSubSchol() {
      axios
        .get(
          this.$route("app.sub-school", this.$cookies.get("current_sub_school"))
        )
        .then((res) => {
          this.subSchoolId = res.data.id;
          this.subschname = res.data.name;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        });
    },
  },
  created() {
    this.getSubSchol();
  },
};
</script>
