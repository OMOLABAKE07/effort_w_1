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
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 col-sm-12 mb-3">
              <div class="card">
                <div class="card-header">
                  <span class="d-block font-weight-bold text-sm text-capitalize"
                    >FAQS about school loan</span
                  >
                </div>
                <div class="card-body">
                  <div>
                    <div class="mt-3 mb-3">
                      <div id="accordion">
                        <div class="card shadow-lg">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto text-sm wema-text"
                              >What is WEMA School loan?</span
                            >
                            <a
                              data-toggle="collapse"
                              href="#collapseOne"
                              class="collapsed ml-auto"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                            <!-- <button data-toggle="collapse">click</button> -->
                          </div>
                          <div
                            id="collapseOne"
                            class="collapse show"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                <div class="text-sm">
                                  This is a debt fund option available to
                                  private schools in Nigeria to shore up their
                                  working capital need and provide readily
                                  available cash flow source to mitigate threats
                                  of business continuity in schools.
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text"
                              >Are customers of another bank eligible?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseTwo"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseTwo"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                Yes. New to bank and existing customers are
                                eligible for this loan.
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text"
                              >What are the objectives of this facility?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseThree"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseThree"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                The objective is to keep schools in business;
                                grow the school MSME sector; provide fund at a
                                competitive rate; attract schools to the Wema
                                brand and ensure inclusive banking.
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text"
                              >Which businesses/sectors can apply?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseFour"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseFour"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                All Privately owned schools and vocational
                                centres in Nigeria.
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text"
                              >What is the Maximum Loan Amount per school?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseFive"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseFive"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                Loan amount: up to N20million for each private
                                school
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              What is the Maximum Tenor?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseSix"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseSix"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">12 months (1 year)</div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              What is the interest rate?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseSix"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseSix"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                26% pa on a reducing balance plan
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              Are there other charges?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseEight"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseEight"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                Yes: Management Fee (1%) Advisory fee (1.5%)
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              Will there be a moratorium period?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseSeven"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseSeven"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                Yes but on case by case basis as per request.
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              What are the documentations required for this
                              facility?</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseNine"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseNine"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                <ul>
                                  <li>Executed offer letter</li>
                                  <li>Post-dated cheque</li>
                                  <li>Repayment Schedule</li>
                                  <li>
                                    Personal Guarantee agreement & executed GSI
                                    instruction
                                  </li>
                                  <li>Letter of set-off</li>
                                  <li>
                                    Utility bills and copies of means of
                                    identification of school & promoter
                                  </li>
                                  <li>TIN number</li>
                                  <li>
                                    School Board resolution or Acceptance letter
                                  </li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="card shadow-lg mt-1">
                          <div class="card-header border border-0">
                            <span class="d-block mr-auto wema-text">
                              What are the qualification criteria? Includes the
                              following</span
                            >
                            <a
                              class="collapsed ml-auto"
                              data-toggle="collapse"
                              href="#collapseTen"
                            >
                              <i
                                class="
                                  pe-7s-plus
                                  icon-gradient
                                  bg-grow-early
                                  mr-2
                                "
                              ></i>
                            </a>
                          </div>
                          <div
                            id="collapseTen"
                            class="collapse"
                            data-parent="#accordion"
                          >
                            <div class="card-body">
                              <div class="text-sm">
                                <ol>
                                  <li>
                                    Be a private school registered with CAC in
                                    your business/school name
                                  </li>
                                  <li>
                                    School must have been in operation for at
                                    least 2 years
                                  </li>
                                  <li>Schools must have necessary approval</li>
                                  <li>
                                    School requesting with NO collateral must
                                    have sufficient turnover & inflow count with
                                    Wema or any other bank
                                  </li>
                                </ol>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-sm-12 mb-3">
              <div class="row">
                <div class="col-md-12 col-sm-12">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="rounded px-3 py-3 detail-div shadow-md">
                        <div>
                          <span class="d-block text-sm font-weight-bold"
                            >Review FAQ</span
                          >
                          <div>
                            Check through the FAQ for details about the Wema School Support Loan, Eligibility e.t.c
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3 mt-3">
                    <div class="col-md-12">
                      <div class="rounded px-3 py-3 detail-div shadow-md">
                        <div>
                          <span class="d-block text-sm font-weight-bold"
                            >Apply</span
                          >
                          <div>
                            Apply by filling the information to request for the Support Loan
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3 mt-3">
                    <div class="col-md-12">
                      <div class="rounded px-3 py-3 detail-div shadow-md">
                        <div>
                          <span class="d-block text-sm font-weight-bold"
                            >Feedback</span
                          >
                          <div>
                            Once your application is completed, our loan officer would review and get back to you for further details
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="float-right">
                        <inertia-link
                          :href="$route('wema.loanapp.apply')"
                          class="btn btn-success-colored btn-md"
                          >Continue-></inertia-link
                        >
                        <!-- <button class="btn btn-success btn-md">Continue-></button> -->
                      </div>
                    </div>
                  </div>
                </div>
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
      subheading: "",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      my_modal: Object,
      loading: false,
      form: {},
    };
  },

  methods: {},
  mounted: function () {},
};
</script>
  <style scoped>
.detail-div {
  height: 100px !important;
  border: 2px solid #8a3f81 !important;
}
.btn-success-colored {
  background-color: #8a3f81 !important;
  color: #ffffff;
}
.wema-text {
  font-size: 11px !important;
  font-weight: 800 !important;
}

/* @media screen and(max-width: 992px) {
  .b {
    border: 1px solid #8a3f81 !important;
    height: 105px !important;
    margin-left: -1px !important;
  }
  .detail-div {
    height: 220px !important;
    border: 2px solid #8a3f81 !important;
  }
} */
@media (max-width: 375px) {
  .detail-div {
    height: 168 !important;
    border: 2px solid #8a3f81 !important;
  }
}
</style>
  