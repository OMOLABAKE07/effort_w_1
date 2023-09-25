<template>
  <transition name="fade" mode="out-in">
  <div>
    
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Payment Schedule</li>
        </ol>
      </nav>

      <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Payment Schedule    &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche"
                      :placement="'right'"
                      title="Payment Schedule"
                      triggers="hover focus"
                      :content="'Here allows you to set amount for payment name in each category and also to choose installment plan for each payment name.'">
            </b-popover>
          </div>
          <!-- <div class="btn-actions-pane-right">
            <button class="btn btn-md btn-focus float-right" type="button" @click="$bvModal.show('add-paynamet')">
              <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                <span>Add Payment Name</span>
            </button>
          </div> -->
        </div>
        <div class="card-body">
          <payschedule/>
        </div>
      </div>

        <!-- Create payname modal  here -->
        <b-modal id="add-paynamet" hide-footer>
          <template v-slot:modal-title>
            Add New Payment Name
            <b-badge href="#" variant="info" id="payname" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'payname'"
            :placement="'right'"
            title="Create School"
            triggers="hover focus"
            :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
          ></b-popover>

          <AddPayName :my_modal="this.$bvModal"/>
        </b-modal>


  </div>
  </transition>
</template>

<script>
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import PageTitle from "@/AModularLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import payschedule from "./PaySchedule";
import AddPayName from "../BursarySetup/PaymentName/AddPayName"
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
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    payschedule,
    AddPayName
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Payment Schedule",
    subheading:"Manage Payment Schedule",
    icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },

  }},

}
</script>

<style scoped>

</style>