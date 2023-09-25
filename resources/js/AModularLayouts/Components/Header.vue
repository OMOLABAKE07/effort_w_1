<template>
  <div :class="headerbg" class="app-header header-shadow">
    <div class="logo-src" />
    <div class="app-header__content">
      <div class="app-header-left" style="width: 50%;">
        <SearchBox :key="subschid"/> 
        <!-- <MegaMenu />         -->
      </div>
      <div class="app-header-right">
        <HeaderDots :key="componentKey" />
        <UserArea :key="componentKey" />
      </div>
    </div>
    <div class="app-header__mobile-menu" style="width: 100%;">
      <div>        
        <button
          id="hamburger-side"
          type="button"
          class="hamburger close-sidebar-btn hamburger--elastic"
          v-bind:class="{ 'is-active' : isOpen }"
          @click="toggleMobile('closed-sidebar-open')"
        >
          <span class="hamburger-box">
            <span class="hamburger-inner"></span>
          </span>
        </button>
      </div>
      <center>
          <div class="row ml-2 mb-3 mt-3">
            <div class="col-md-1"></div>
            <div class="col-md-12">
              <center>
                <selectSubSchoolSB :key="subschid" />
              </center>
            </div>
            <div class="col-md-1"></div>
          </div>
        </center>
      <div v-show="show" class="sch-name" style="padding-left:10px; text-transform: capitalize !important; width: 174px;">Active Term: <br> <small>{{session + ' - ' + term}}</small></div>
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
import selectSubSchoolSB from "@/components/App/Academic/selectSubSchoolSB.vue";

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
    selectSubSchoolSB,
    UserArea,
    "font-awesome-icon": FontAwesomeIcon
  },

  data() {
    return {
      isOpen: false,
      isOpenMobileMenu: false,
      subschid: this.$cookies.get("current_sub_school"),
      session: '',
      term: '',
      show: false,
      componentKey: Math.random()
    };
  },
  props: {
    headerbg: String
  },
  methods: {
    toggleMobile(className) {
      const el = document.body;
      this.isOpen = !this.isOpen;

      if (this.isOpen) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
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
  },
  created(){
    eventBus.$on('subSchoolFirst', (data)=>{
        this.subschid = data.id
    })
    eventBus.$on('appSidebarClose', (data)=>{
        this.isOpen = false     
    })
    eventBus.$on('searched', ()=>{
      this.componentKey = Math.random();
    });
  },
  beforeCreate(){
        let url = '';
        if (this.$page.auth.user) {
          url = this.$route("app.activeterm");
        } else {
          url = this.$route("minipay.app.activeterm")
        }
        axios
        .get(url)
        .then(res => {
            if (res.data.session) {
                this.show = true

                this.session = res.data.session
                this.term = res.data.term
            }                                       
        })
  }
  
};
</script>
