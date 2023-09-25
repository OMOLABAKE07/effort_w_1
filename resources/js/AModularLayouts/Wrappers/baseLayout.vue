<template>
  <div id="benesApp">
    <div class="app-container app-theme-white">
      <transition name="fade" mode="out-in" appear>
        <Header :headerbg="headercolor" :key="randnum"/>
      </transition>
      <transition name="fade" mode="out-in" appear>
        <Sidebar :sidebarbg="sidebarcolor" :key="randnum"/>
      </transition>
      <div class="app-main__outer" :class="bodycolor">
        <div class="app-main__inner">
        <!-- <network></network> -->
          <slot></slot>
        </div>
        <transition name="fade" mode="out-in" appear>
          <Footer :footerbg="bodycolor"/>
        </transition>
      </div>
      <!-- Modal Component -->
      <b-modal id="modal1" title="Bootstrap-Vue">
        <p class="my-4">Hello from modal!</p>
      </b-modal>
      <b-modal id="modallg" size="lg" title="Large Modal">Hello Modal!</b-modal>
      <b-modal id="modalsm" size="sm" title="Small Modal">Hello Modal!</b-modal>

      <div class="ui-theme-settings">
        <!-- <button
          type="button"
          class="btn-open-options btn btn-warning"
          v-bind:class="{ 'is-active' : isConfigOpen }"
          @click="toggleConfig('settings-open')"
        >
          <font-awesome-icon icon="cog" size="2x" spin />
        </button> -->
        <div class="theme-settings__inner">
          <VuePerfectScrollbar class="scrollbar-container" v-once>
            <div class="theme-settings__options-wrapper">
              <h3 class="themeoptions-heading">
                <div>Header Style</div>
                <button
                  type="button"
                  @click="headercolor('default', 'head')"
                  class="btn-pill btn-shadow btn-wide ml-auto btn btn-focus btn-sm"
                >Restore Default</button>
              </h3>
              <div class="p-3">
                <ul class="list-group">
                  <li class="list-group-item">
                    <h5 class="pb-2">Choose Color Scheme</h5>
                    <div class="theme-settings-swatches">
                      <div
                        v-for="color in colors" :key="color"
                        @click="headercolor(color, 'head')"
                        :class="color"
                        class="swatch-holder swatch-holder-md"
                      ></div>
                    </div>
                  </li>
                </ul>
              </div>
              <h3 class="themeoptions-heading">
                <div>Sidebar Style</div>
                <button
                  type="button"
                  @click="sidebarcolor('default', 'side')"
                  class="btn-pill btn-shadow btn-wide ml-auto btn btn-focus btn-sm"
                >Restore Default</button>
              </h3>
              <div class="p-3">
                <ul class="list-group">
                  <li class="list-group-item">
                    <h5 class="pb-2">Choose Color Scheme</h5>
                    <div class="theme-settings-swatches">
                      <div
                        v-for="color in colors" :key="color"
                        @click="sidebarcolor(color, 'side')"
                        :class="color"
                        class="swatch-holder swatch-holder-md"
                      ></div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </VuePerfectScrollbar>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Header from "../Components/Header";
import Sidebar from "../Components/Sidebar";
import Footer from "../Components/Footer";
import Network from "@/AppLayouts/Components/Network";
import VuePerfectScrollbar from "vue-perfect-scrollbar";

import { library } from "@fortawesome/fontawesome-svg-core";
import { faCog } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faCog);
export default {
  name: "app",
  components: {
    Header,
    Sidebar,
    Network,
    Footer,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon
  },
  methods: {
    toggleConfig(className) {
      const el = document.body;
      this.isConfigOpen = !this.isConfigOpen;

      if (this.isConfigOpen) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    }
  },

  data() {
    return {
      headercolor: null,
      sidebarcolor: null,
      bodycolor:null,
      isConfigOpen: false,
      randnum: this.$cookies.get("current_sub_school"),

      colors: [
        "bg-primary text-lighter",
        "bg-secondary text-lighter",
        "bg-success text-lighter",
        "bg-info text-lighter",
        "bg-warning text-darker",
        "bg-danger text-lighter",
        "bg-light text-darker",
        "bg-dark text-lighter",
        "bg-focus text-lighter",
        "bg-alternate text-lighter",

        "bg-vicious-stance text-lighter",
        "bg-midnight-bloom text-lighter",
        "bg-night-sky text-lighter",
        "bg-slick-carbon text-lighter",
        "bg-asteroid text-lighter",
        "bg-royal text-lighter",
        "bg-warm-flame text-darker",
        "bg-night-fade text-darker",
        "bg-sunny-morning text-darker",
        "bg-tempting-azure text-darker",
        "bg-amy-crisp text-darker",
        "bg-heavy-rain text-darker",
        "bg-mean-fruit text-darker",
        "bg-malibu-beach text-darker",
        "bg-deep-blue text-darker",
        "bg-ripe-malin text-lighter",
        "bg-arielle-smile text-lighter",
        "bg-plum-plate text-lighter",
        "bg-happy-fisher text-darker",
        "bg-happy-itmeo text-darker",
        "bg-mixed-hopes text-lighter",
        "bg-strong-bliss text-lighter",
        "bg-grow-early text-lighter",
        "bg-love-kiss text-lighter",
        "bg-premium-dark text-lighter",
        "bg-happy-green text-lighter"
      ]
    };
  },
  beforeCreate: function() {
      this.randnum =  Math.random();  
      /////////axios request to get colors from DB
      let url = '';
      if (this.$page.auth.user) {
        url = "app.app.color";
      } else {
        url = "minipay.app.app.color";
      }
       axios
        .get(this.$route(url, 1))
        .then(res => {

              this.headercolor = res.data.headcolor;
              this.sidebarcolor = res.data.sidecolor;
              this.bodycolor = res.data.bodycolor;
        })

        axios
        .get(this.$route("app.user.subschools"))
        .then(res => {
              if(this.$cookies.get("current_sub_school") == "undefined" || this.$cookies.get("current_sub_school") == null){
                if (res.data.length > 0) {
                    this.$cookies.set("current_sub_school", res.data[0].id);
                    eventBus.$emit('subSchoolFirst', {'id' : res.data[0].id})
                }                  
              }

        })
  },

  created(){  
    eventBus.$on('searched', ()=>{
      this.randnum = Math.random();
    });
    eventBus.$on('colourChanged', ()=>{
        let url = '';
        if (this.$page.auth.user) {
          url = "app.app.color";
        } else {
          url = "minipay.app.app.color";
        }
        axios
        .get(this.$route(url, 1))
        .then(res => {

              this.headercolor = res.data.headcolor; 
              this.sidebarcolor = res.data.sidecolor;
              this.bodycolor = res.data.bodycolor;

               this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: []
              });
        })
    })
     eventBus.$on('subSchoolSelected', (data)=>{      
        this.randnum =  Math.random();
        this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
    })
    eventBus.$on('subschoolUpdatedGlobal', ()=>{
        this.randnum =  Math.random();   
    }) 
     eventBus.$on('WeekAutoCreated', ()=>{
        this.randnum =  Math.random();   
    }) 
     eventBus.$on('sestermCreated', ()=>{
        this.randnum =  Math.random();   
    }) 
     eventBus.$on('schLicenseTypeUpdated', ()=>{
        this.randnum =  Math.random();
        this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });             

    }) 
  }

};
</script>
