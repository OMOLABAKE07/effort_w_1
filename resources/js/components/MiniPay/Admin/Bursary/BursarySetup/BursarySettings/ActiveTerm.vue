<template>
  <div>

      <div class="row justify-content-center mb-4"  v-if="userHasPermission('bursary.settings.active-term')">
          <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
          <div class="col-md-12">
            <!-- <div class=" center"> -->
              <center>
                <div class="dropdown-menu-header-inner " style="border-radius: 10px;">
                <div class="menu-header-content" v-if="payterm.name">
                    <div><h5 class="menu-header-title p-2"> {{payterm.name}} </h5><h6 class="menu-header-subtitle mb-2"><b> {{payterm.sesname}} - {{payterm.term_name}}</b></h6></div>
                    <div class="menu-header-btn-pane">
                    <button class="mr-2 btn btn-focus btn-sm" @click="$bvModal.show('set-active-term');">Edit</button>
                    </div>
                </div>
                <div class="menu-header-content" v-else>
                    <div class="menu-header-btn-pane">
                      <button class="mr-2 btn btn-primary btn-sm" @click="syncSettings()">Sync Configuration</button>
                    </div>
                </div>
                </div>
              </center>
            <!-- </div>        -->
          </div>
      </div>   

        <!-- set session term modal -->
        <b-modal id="set-active-term" hide-footer v-if="userHasPermission('bursary.settings.active-term')">
          <template v-slot:modal-title>
            Set Bursary Active Session Term
            <b-badge href="#" variant="info" id="set-sesterm" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'set-sesterm'"
            :placement="'right'"
            title="Bursary Active Session Term"
            triggers="hover focus"
            :content="'Here allows you to set active payment term then click on set button.'"
          ></b-popover>

          <SetActiveTerm @pay-term="getPaymentTerm"
            :my_modal="this.$bvModal" :payterm="payterm"
          />
        </b-modal>

  </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import SetActiveTerm from './SetActiveTerm';
import toastr from "toastr";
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

  },
  components: {   
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    SetActiveTerm,
  },
  data(){
      return {
        loading: false,
        payterm:{},
      }
  },
  methods:{
    //function to get payment term
      getPaymentTerm() {
        this.loading = true;
        this.$emit('loading', this.loading);
        axios
          .get("/bursary/payment/term/get")
          .then((res) => {
            this.payterm = res.data;
            this.loading = false;
          })
          .catch((err) => {
            swal("Error", err.response.data.message, "error");
          })
          .finally(() => {
            this.loading = false;
            this.$emit('loading', this.loading);
          });
    },

    //sync bursary settings
    syncSettings(){
      this.loading = true;
        // this.$emit('loading', this.loading);
        axios
          .get("/minipay/bursary/sync-settings")
          .then((res) => {
            toastr["success"](
              this.getMessage("createSuccess", ["Payment Term"]),
              "Success"
          );
            window.location.reload();
            // this.payterm = res.data;
            this.loading = false;
          })
          .catch((err) => {
            // swal("Error", err.response.data.message, "error");
          })
          .finally(() => {
            this.loading = false;
            this.$emit('loading', this.loading);
          });
    },
  },
  mounted(){
      this.getPaymentTerm();
  },
}
</script>

<style scoped>

</style>