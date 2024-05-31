<template>
  <div :class="headerbg" class="app-header header-shadow">
    <!-- <div class="logo-src" /> -->
    <div class="align-center logo-src" style="order:2;">
        <center>
          <img :src="'/webassets2/img/partners/wema-logo.png'" width="40px" alt />
        </center>
      </div>
    <div class="app-header__content">
      <div class="app-header-left">
        <SearchBox />
        <MegaMenu />
      </div>
      <div class="app-header-right">
        <HeaderDots />
        <UserArea />
      </div>
    </div>
    <div class="app-header__mobile-menu">
      <div>  
        <button
          type="button"
          class="hamburger close-sidebar-btn hamburger--elastic"
          id="hamburger-side"
          @click="toggleMobile('closed-sidebar-open')"
        >
          <span class="hamburger-box">
            <span class="hamburger-inner"></span>
          </span>
        </button>
      </div>
    </div>
    <div class="app-header__menu">
      <span>
        <b-button
          class="btn-icon btn-icon-only"
          variant="primary"
          size="sm"
          v-bind:class="{ 'active' : isOpenMobileMenu }"
          @click="toggleMobile2('header-menu-open')"
        >
          <div class="btn-icon-wrapper">
            <font-awesome-icon icon="ellipsis-v" />
          </div>
        </b-button>
      </span>
    </div>
  </div>
</template>

<script>
import SearchBox from "./Header/SearchBox";
import MegaMenu from "./Header/MegaMenu";
import HeaderDots from "./Header/HeaderDots";
import UserArea from "./Header/HeaderUserArea";

import { library } from "@fortawesome/fontawesome-svg-core";
import { faEllipsisV } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faEllipsisV);
export default {
  name: "Header",
  components: {
    SearchBox,
    MegaMenu,
    HeaderDots,
    UserArea,
    "font-awesome-icon": FontAwesomeIcon
  },

  data() {
    return {
      isOpenMobileMenu: false
    };
  },
  props: {
    headerbg: String
  },
  methods: {
    toggleMobile(className) {
      const el = document.body;

      let bar = document.getElementById("hamburger-side")       

      if (bar.classList.contains('is-active')) {
          el.classList.remove(className);
          bar.classList.remove('is-active');    
      } else {
          el.classList.add(className);
          bar.classList.add('is-active');               
      }
    },

    toggleMobile2(className) {
      const el = document.body;
      this.isOpenMobileMenu = !this.isOpenMobileMenu;

      if (this.isOpenMobileMenu) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    }
  }
};
</script>
