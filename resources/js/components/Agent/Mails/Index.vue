<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon pe-7s-mail icon-gradient bg-amy-crisp"></i>
                Mail Box
              </div>
            </div>

            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <mailbox/>
                    </div>
                </div>
            </div>
            <div class="card-footer"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal to add new session  -->
    <b-modal id="create-session" hide-footer title="Create Session">
      <create-session :my_modal="this.$bvModal" />
    </b-modal>

    <!-- Modal to edit session details -->
    <b-modal id="edit-session" hide-footer title="Edit Session">
      <edit-session :my_modal="this.$bvModal" :current_sess="current_session" />
    </b-modal>
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import mailbox from '@/components/Agent/Mails/mailbox'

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
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    mailbox
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Mail Messages",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    
  },
  data: function () {
    return {
      loading: false,
      heading: "Mail Messages",
      subheading: "This where to manage all email messages",
      icon: "pe-7s-mail icon-gradient bg-tempting-azure",
      current_session: null,
      search: "",
    };
  },
  methods: {
    
  },
  computed: {
    // filteredSessions: function () {
    //   return this.sessions.data.filter((session) => {
    //     return session.sesname.match(this.search);
    //   });
    // },
  },
};
</script>

<style scoped>
</style>
