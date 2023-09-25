<template>
  <div
    :class="sidebarbg"
    class="app-sidebar sidebar-shadow"
    @mouseover="toggleSidebarHover('add', 'closed-sidebar-open')"
    @mouseleave="toggleSidebarHover('remove', 'closed-sidebar-open')"
  >
    <div class="app-header__logo">
      <div class="align-center">

          <img :src="$page.auth.user.image" alt style="height: 40px;" />
          <b class="float-right sch-name" style="position: absolute; padding-left: 15px; top: 3%;">{{$page.auth.user.org_title}}</b>

      </div>
      <!-- <div class="align-center">
        <center>
          <img :src="'/images/tams-logo-inverse.png'" width="100px" alt />
        </center>
      </div> -->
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
      <!-- <Network></Network> -->
    </div>
    <div class="app-sidebar-content">
      <VuePerfectScrollbar class="app-sidebar-scroll">
        <sidebar-menu showOneChild :menu="menu" @item-click="onItemClick" />
      </VuePerfectScrollbar>
    </div>
  </div>
</template>

<script>
import { SidebarMenu } from "vue-sidebar-menu";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Network from "@/AgentLayouts/Components/Network";

export default {
  components: {
    SidebarMenu,
    VuePerfectScrollbar,
    Network,
  },
  data() {
    return {
      isOpen: false,
      sidebarActive: false,
      menu: [],
      // menu: [
      //   {
      //     header: true,
      //     title: "Main Navigation",
      //   },
      //   {
      //     title: "Dashboards",
      //     icon: "pe-7s-rocket",
      //     child: [
      //       {
      //         to: "/agent/",
      //         title: "Analytics",
      //       },
      //       {
      //         to: "/agent/dashboard2",
      //         title: "Analytics1",
      //       },
      //     ],
      //   },
      //   {
      //     title: "Schools",
      //     icon: "pe-7s-culture",
      //     to: "/agent/tenant",
      //   },
      //   {
      //     title: "Agents",
      //     icon: "pe-7s-users",
      //     to: "/agent/agent",
      //   },
      //   {
      //     title: "Modules",
      //     icon: "vsm-icon pe-7s-display2",
      //     to: "/agent/module",
      //   },
      //   {
      //     title: "Packages",
      //     icon: "pe-7s-safe",
      //     to: "/agent/package",
      //   },
      //   {
      //     title: "Plans",
      //     icon: "vsm-icon pe-7s-plugin",
      //     to: "/agent/plan",
      //   },
      //   {
      //     title: "Sessions",
      //     icon: "pe-7s-server",
      //     to: "/agent/session",
      //   },
      //   {
      //     title: "Terms",
      //     icon: "pe-7s-note2",
      //     to: "/agent/term",
      //   },
      //   {
      //     title: "Gateway",
      //     icon: "pe-7s-note2",
      //     to: "/agent/gateway",
      //   },
      //   {
      //     title: "Chats",
      //     icon: "pe-7s-mail",
      //     to: "/agent/chat",
      //   },
      //   {
      //     title: "Mail",
      //     icon: "pe-7s-mail",
      //     to: "/agent/chat",
      //   },
      // ],
      collapsed: true,

      windowWidth: 0,
    };
  },
  props: {
    sidebarbg: String,
  },
  methods: {
    onItemClick(event, item, node) {
      if (item.to) {
        this.$inertia.visit(item.to);

        const el = document.body;
        let bar = document.getElementById("hamburger-side");
        bar.classList.remove("is-active");

        var className = "closed-sidebar-open";
        el.classList.remove(className);
      }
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
    getMenu() {
      axios.get(this.$route("agent.menu")).then((res) => {
        this.menu = res.data;
      });
    },
  },
  mounted() {
    this.getMenu();
    this.$nextTick(function () {
      window.addEventListener("resize", this.getWindowWidth);

      //Init
      this.getWindowWidth();
    });
  },

  beforeDestroy() {
    window.removeEventListener("resize", this.getWindowWidth);
  },
};
</script>
