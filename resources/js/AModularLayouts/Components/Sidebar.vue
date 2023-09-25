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
import selectSubSchoolSB from "@/components/MiniPay/Admin/Academic/selectSubSchoolSB.vue";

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
      let url = '';
      if (this.$page.auth.user) {
        url = this.$route("app.tenant");
      } else {
        url = this.$route("minipay.app.tenant")
      }
      axios.get(url).then((res) => {
        this.tenant = res.data;
        eventBus.$emit("tenantInfo", res.data);
      });
    },
    getUserMenu() {
      axios.get(this.$route("minipay.user.menu")).then((res) => {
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
};
</script>
