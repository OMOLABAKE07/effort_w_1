<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="main-card mt-5 card mb-5">
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <div class="row mt-3 mb-3">
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle"></span>
                    </div>
                    <div class="ml-2">
                      <h3 class="wema-heading">Review FAQ</h3>
                      <div class="wema-text">
                        Check through the FAQ for details about the Wema School Support Loan, Eligibility e.t.c
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle"></span>
                    </div>
                    <div class="ml-2">
                      <h3 class="wema-heading">Apply</h3>
                      <div class="wema-text">
                        Apply by filling the information to request for the Support Loan
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mb-3">
                  <div
                    class="
                      rounded
                      detail-div-colored
                      d-flex
                      justify-content-between
                      py-2
                      px-2
                    "
                  >
                    <div class="">
                      <span class="rounded-circle-colored"></span>
                    </div>
                    <div class="ml-2">
                      <h3 style="color: #ffffff" class="wema-heading">
                        Feedback
                      </h3>
                      <div style="color: #ffffff" class="wema-text">
                        Once you application is completed, our loan officer would review and get back to you for further details
                      </div>
                    </div>
                  </div>
                </div>
               
              </div>
            </div>
          </div>
            </div>
          </div>

          <div class="card">
            <!-- <div class="card-header">
              <div><span class="px-3 py-2 ref">Ref Code:</span> WEMA0000000000000</div>
            </div> -->
            <div class="card-body">
                <!-- <font-awesome-icon :icon="['fasl', 'circle-xmark']" /> -->
              <div>
                <div
                  id="bg-success-wema"
                  class="text-center px-3 py-3"
                  style="position: relative;"
                >
                  <!-- <i style="">X</i> -->
                  <div class="img-fluid img-container">
                    <img
                      class="img-fluid"
                      src="./image/wemalogo.png"
                      alt=""
                    />
                  </div>
                  <div class="">
                    <span class="text-dark font-weight-bold"
                      >Your Application is under verification. please we will
                      get feedback to you.</span
                    >
                  </div>
                </div>
              </div>

              <div class="text-center mt-4">
                <inertia-link
                  type="submit"
                  class="btn btn submit-btn"
                  href="/wema/loans"
                >
                  Go back home
                </inertia-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
    
    
    
    
    <script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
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
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data: function () {
    return {
      heading: "Welcome To WEMA SCHOOL Loan ",
      subheading: "Manage Profile Information",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      my_modal: Object,
      loading: false,
    };
  },

  methods: {},
  mounted: function () {},
};
</script>
    <style scoped>
    /* .{
      position: absolute;
    right: -3px;
    top: -8px;
    } */
.img-container img {
  width: 230px !important;
  height: 230px !important;
}
#bg-success-wema {
  width: 600px !important;
  height: 300px !important;
  background-color: #efedfb !important;
  margin: auto !important;
  border-radius: 5px !important;
}
.wema-heading {
  font-size: 13px !important;
  font-weight: 800 !important;
}
.b {
  border: 1px solid #8a3f81 !important;
  height: fit-content !important;
  margin-left: -1px !important;
}
input[type="text"],
input[type="date"],
textarea,
select,
input[type="radio"] {
  border: 1px solid #8a3f81 !important;
}
.detail-div {
  height: 95px !important;
  border: 1px solid #8a3f81 !important;
}
.detail-div-colored {
  height: 95px !important;
  border: 1px solid #8a3f81 !important;
  background-color: #8a3f81 !important;
}
.rounded-circle {
  height: 20px !important;
  width: 20px !important;
  background-color: #8a3f81 !important;
  border-radius: 50% !important;
  display: inline-block !important;
}
.rounded-circle-colored {
  background-color: #ffffff !important;
  height: 20px !important;
  width: 20px !important;
  border-radius: 50% !important;
  display: inline-block !important;
}
.submit-btn {
  background-color: #8a3f81 !important;
  color: #ffffff;
}
.ref {
  background-color: #8a3f81 !important;
  color: #ffffff;
}
.wema-text {
  font-size: 10px !important;
  font-weight: 800 !important;
}
.input-tex {
  margin-left: -12px !important;
}
.b-two {
  height: fit-content !important;
  border: 1px solid #8a3f81 !important;
  margin-left: -1px !important;
}
.bg-colored {
  background: #f5eaf3 !important;
  padding: 20px !important;
  padding-top: 20px !important;
}
@media screen and (max-width: 767px) {
  .img-container img {
  width: 230px !important;
  height: 230px !important;
}
#bg-success-wema {
  width: 300px !important;
  height: 300px !important;
  background-color: #efedfb !important;
  margin: auto !important;
  border-radius: 5px !important;
}
}
</style>
    