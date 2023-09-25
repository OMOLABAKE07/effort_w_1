<template>
  <div
    :class="sidebarbg"
    class="app-sidebar sidebar-shadow"
    @mouseover="toggleSidebarHover('add', 'closed-sidebar-open')"
    @mouseleave="toggleSidebarHover('remove', 'closed-sidebar-open')"
  >
    <div class="app-header__logo">
      <div class="align-center">
        <center>
          <div class="row mb-3 mt-3">
            <div class="col-md-1"></div>
            <div class="col-md-12">
              <center>
                <selectSubSchoolSB :key="subschid" />
              </center>
            </div>
            <div class="col-md-1"></div>
          </div>
        </center>
        <!-- <img :src="tenant.image" alt style="height: 40px" />
        <b
          class="float-right sch-name"
          style="position: absolute; padding-left: 15px; top: 3%"
          >{{ tenant.org_title }}</b
        > -->
      </div>

      <!-- <div class="logo-src" /> -->
      <div class="header__pane ml-auto">
        <button
          type="button"
          class="hamburger close-sidebar-btn hamburger--elastic"
          v-bind:class="{ 'is-active': isOpen }"
          @click="toggleBodyClass('closed-sidebar')"
        >
          <span class="hamburger-box">
            <span class="hamburger-inner"></span>
          </span>
        </button>
      </div>
    </div>
    <div class="app-sidebar-content">
      <VuePerfectScrollbar class="app-sidebar-scroll">
        <sidebar-menu
          showOneChild
          :menu="userMenuQuery"
          @item-click="onItemClick"
          :key="menuLoaded"
        />
      </VuePerfectScrollbar>
    </div>
  </div>
</template>

<script>
import { SidebarMenu } from "vue-sidebar-menu";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import selectSubSchoolSB from "@/components/App/Academic/selectSubSchoolSB.vue";

export default {
  components: {
    SidebarMenu,
    VuePerfectScrollbar,
    selectSubSchoolSB,
  },
  data() {
    return {
      isOpen: false,
      sidebarActive: false,
      subschid: this.$cookies.get("current_sub_school"),
      tenant: Object,

      // menu: [
      //   {
      //     header: true,
      //     title: "Main School Navigation",
      //   },
      //   {
      //     title: "Dashboards",
      //     icon: "pe-7s-rocket",
      //     child: [
      //       {
      //         to: "/",
      //         title: "Chart",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Installation Process",
      //     icon: "pe-7s-tools",
      //     to: "/setup",
      //   },
      //   {
      //     title: "Academics ",
      //     icon: "pe-7s-tools",
      //     child: [
      //       {
      //         title: "School Manager",
      //         to: "/academics/school",
      //       },
      //       {
      //         title: "Class Manager",
      //         to: "/academics/class",
      //       },
      //       {
      //         title: "Division/Programme Manager",
      //         to: "/academics/division",
      //       },
      //       // {
      //       //   title: "Session Manager",
      //       //   to: "/academics/session",
      //       // },
      //       {
      //         title: "Session-Term/Weeks Manager",
      //         to: "/academics/session-term-week",
      //       },
      //       {
      //         title: "Class Subject Manager",
      //         to: "/academics/class-subject-manager",
      //       },
      //       {
      //         title: "Scheme Of Work",
      //         to: "/academics/scheme-of-work",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Subscriptions",
      //     icon: "pe-7s-menu",
      //     child: [
      //       {
      //         to: "/subscription",
      //         title: "Manage Subscriptions",
      //       },
      //       {
      //         to: "/subscription_transaction",
      //         title: "Transaction History",
      //       },
      //     ],
      //   },
      //   {
      //     title: "User Management",
      //     icon: "pe-7s-users",
      //     child: [
      //       {
      //         to: "/user_management/staff",
      //         title: "Staff Manager",
      //       },
      //       {
      //         to: "/user_management/parents",
      //         title: "Parents Manager",
      //       },
      //       {
      //         to: "/user_management/students",
      //         title: "Student Manager",
      //       },
      //     ],
      //   },
      //   {
      //     title: "ACL Manager",
      //     icon: "pe-7s-lock",
      //     child: [
      //       {
      //         to: "/alc",
      //         title: "Roles & Permission",
      //       },
      //       {
      //         to: "#",
      //         title: "Assignment",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Allocations",
      //     icon: "pe-7s-users",
      //     child: [
      //       {
      //         to: "/allocation/position_allocation",
      //         title: "Position Allocation",
      //       },
      //       {
      //         to: "/allocation/subject_teacher",
      //         title: "Subject-Teacher Allocation",
      //       },
      //       {
      //         to: "/allocation/class_teacher",
      //         title: "Class-teacher Allocation",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Activity Log",
      //     icon: "pe-7s-menu",
      //     to: "/activitylog",
      //   },
      //   {
      //     title: "Student Registration",
      //     icon: "pe-7s-tools",
      //     to: "/registration/student_registration",
      //   },
      //   {
      //     header: true,
      //     title: "Module Navigation",
      //   },
      //   {
      //     title: "Bursary",
      //     icon: "pe-7s-piggy",
      //     to: "/bursary",
      //     child: [
      //       {
      //         to: "/bursary/payment/info",
      //         title: "Payment Information",
      //       },
      //       {
      //         to: "/bursary/payment/history",
      //         title: "Payment History",
      //       },
      //       {
      //         to: "/bursary/overview",
      //         title: "Payment Overview",
      //       },
      //       {
      //         to: "/bursary/payment/list",
      //         title: "Payment List",
      //       },
      //       {
      //         to: "/bursary/debtor/list",
      //         title: "Debtor List",
      //       },
      //       {
      //         to: "/bursary/payment/schedule",
      //         title: "Payment Schedule",
      //       },
      //       {
      //         to: "/bursary/payment/edit",
      //         title: "Edit Payment ",
      //       },
      //       {
      //         to: "/bursary/payment/cash",
      //         title: "Cash Payment ",
      //       },
      //     ],
      //   },
      //   {
      //     title: "User Management",
      //     icon: "pe-7s-browser",
      //     child: [
      //       {
      //         title: "Staff Manager",
      //         child: [
      //           {
      //             to: "#",
      //             title: "Teaching Staff",
      //           },
      //           {
      //             to: "#",
      //             title: "Non-teaching Staff",
      //           },
      //         ],
      //       },
      //       {
      //         to: "#",
      //         title: "Parents Manager",
      //       },
      //       {
      //         to: "#",
      //         title: "Student Manager",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Admissions",
      //     icon: "pe-7s-study",
      //     to: "/admission",
      //     child: [
      //       {
      //         to: "/admission/setup",
      //         title: "Admission Setup",
      //       },
      //       {
      //         to: "/admission/process_admission",
      //         title: "Application Processing",
      //       },
      //       {
      //         to: "/admission/report",
      //         title: "Admission Report",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Class Mananagement",
      //     icon: "pe-7s-browser",
      //     child: [
      //       {
      //         to: "/agent/",
      //         title: "Admission Setup",
      //       },
      //       {
      //         to: "/agent/",
      //         title: "Manage Applicant",
      //       },
      //       {
      //         to: "/agent/",
      //         title: "Analytics",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Messaging",
      //     icon: "pe-7s-comment",
      //     to: "/messaing",
      //   },
      // ],
      collapsed: true,
      menuLoaded: 1,
      userMenuQuery: [],

      windowWidth: 0,
    };
  },
  props: {
    sidebarbg: String,
  },
  methods: {
    onItemClick(event, item, node) {
      if (item.to) {
        eventBus.$emit("appSidebarClose");
        return this.$inertia.visit(this.$route(item.to));
      }
      return false;
    },
    toggleBodyClass(className) {
      const el = document.body;
      this.isOpen = !this.isOpen;

      if (this.isOpen) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    },
    toggleSidebarHover(add, className) {
      const el = document.body;
      this.sidebarActive = !this.sidebarActive;

      this.windowWidth = document.documentElement.clientWidth;

      if (this.windowWidth > "992") {
        if (add === "add") {
          el.classList.add(className);
        } else {
          el.classList.remove(className);
        }
      }
    },
    getWindowWidth() {
      const el = document.body;

      this.windowWidth = document.documentElement.clientWidth;

      if (this.windowWidth < "1350") {
        el.classList.add("closed-sidebar", "closed-sidebar-md");
      } else {
        el.classList.remove("closed-sidebar", "closed-sidebar-md");
      }
    },
    getTenant() {
      axios.get(this.$route("app.tenant")).then((res) => {
        this.tenant = res.data;
        eventBus.$emit("tenantInfo", res.data);
      });
    },
    getUserMenu() {
      axios.get(this.$route("user.menu")).then((res) => {
        this.userMenuQuery = res.data.menu;
      });
    },
  },
  mounted() {
    this.$nextTick(function () {
      window.addEventListener("resize", this.getWindowWidth);

      //Init
      this.getWindowWidth();
      this.getUserMenu();

      eventBus.$on("subscriptionSuccessful", function () {
        this.getUserMenu();
      });

      eventBus.$on("loginAsSuccess", function () {
        this.getUserMenu();
      });
    });
    // this.getTenant();

    eventBus.$on("planRevert", function () {
      axios.get(this.$route("user.menu")).then((res) => {
        this.userMenuQuery = res.data.menu;
      });
    });

    eventBus.$on("appSidebarClose", (data) => {
      const el = document.body;
      el.classList.remove("closed-sidebar-open");

      let bar = document.getElementById("hamburger-side");
      bar.classList.remove("is-active");
    });
  },

  created() {
    this.getTenant();
  },

  beforeDestroy() {
    window.removeEventListener("resize", this.getWindowWidth);
  },
  // computed:{
  //     userMenu() {
  //       this.menuLoaded = Math.random()
  //       console.log(this.userMenuQuery)
  //       return this.userMenuQuery
  //     }
  // }
  // beforeCreate: function () {
  //    axios
  //       .get(this.$route("user.menu"))
  //       .then(res => {
  //             this.userMenuQuery = res.data.menu;
  //             console.log(this.userMenuQuery)
  //             console.log('this.userMenuQuery')
  //       })
  // },
};
</script>
