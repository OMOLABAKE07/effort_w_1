<template>
    <div>
        <div class="main-card mb-4 card">
            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-calculator icon-gradient bg-plum-plate"></i>SEND RESULT BY MAIL &nbsp;
                <b-badge href="#" variant="info" id="quizLibrary" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'quizLibrary'" :placement="'right'" title="SEND RESULT BY MAIL"
                    triggers="hover focus" :content="'Manage result mail here '">
                </b-popover>
            </div>
            <div class="card-body">
                <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
                    <div class="col-md-6">
                        <div class="card mb-3 widget-content pink" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">
                                        <strong>Total</strong>
                                    </div>
                                    <div class="widget-subheading text-dark">
                                        Result sent by mail
                                    </div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-dark">
                                        <h1 class="font-weight-bold">300</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3 widget-content pink" style="height: 80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">
                                        <strong>Total</strong>
                                    </div>
                                    <div class="widget-subheading text-dark">
                                        Result sent in Active Term
                                    </div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-dark">
                                        <h1 class="font-weight-bold">600</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="card-body"> -->
                <div class="row mb-3">
                    <div data-v-d1e39166="" class="col-md-4 mb-3">
                        <div data-v-d1e39166="" class="input-group">
                            <div data-v-d1e39166="" class="input-group-prepend">
                                <span data-v-d1e39166="" class="input-group-text">Session-Term</span>
                            </div>
                            <select data-v-d1e39166="" class="form-control custom-select">
                                <option data-v-d1e39166="" value="">
                                    -- Select Term --
                                </option>
                                <option data-v-d1e39166="" value="6">
                                    2022/2023 - First Term
                                </option>
                                <option data-v-d1e39166="" value="7">
                                    2021/2022 - Third Term
                                </option>
                                <option data-v-d1e39166="" value="5">
                                    2021/2022 - Second Term
                                </option>
                                <option data-v-d1e39166="" value="4">
                                    2021/2022 - First Term
                                </option>
                                <option data-v-d1e39166="" value="3">
                                    2020/2021 - Third Term
                                </option>
                                <option data-v-d1e39166="" value="2">
                                    2020/2021 - Second Term
                                </option>
                                <option data-v-d1e39166="" value="1">
                                    2020/2021 - First Term
                                </option>
                            </select>
                        </div>
                    </div>

                    <div data-v-d1e39166="" class="col-md-4 mb-3">
                        <div data-v-d1e39166="" class="input-group">
                            <div data-v-d1e39166="" class="input-group-prepend">
                                <span data-v-d1e39166="" class="input-group-text">School Division</span>
                            </div>
                            <select data-v-d1e39166="" class="form-control custom-select">
                                <option data-v-d1e39166="" value="">
                                    -- Select Programme --
                                </option>
                                <option data-v-d1e39166="" value="1">
                                    Junior Secondary
                                </option>
                                <option data-v-d1e39166="" value="2">
                                    Senior Secondary Science
                                </option>
                                <option data-v-d1e39166="" value="3">
                                    Senior Secondary Humanities
                                </option>
                                <option data-v-d1e39166="" value="4">
                                    Senior Secondary Business
                                </option>
                                <option data-v-d1e39166="" value="5">
                                    Senior Secondary Technology
                                </option>
                            </select>
                        </div>
                    </div>

                    <div data-v-d1e39166="" class="col-md-4 mb-2">
                        <div data-v-d1e39166="" class="input-group">
                            <div data-v-d1e39166="" class="input-group-prepend">
                                <span data-v-d1e39166="" class="input-group-text">Class</span>
                            </div>
                            <select data-v-d1e39166="" class="form-control custom-select">
                                <option data-v-d1e39166="" value="">
                                    -- Select Class --
                                </option>
                            </select>
                        </div>
                    </div>
                    <div data-v-d1e39166="" class="col-md-4 mb-3">
                        <div data-v-d1e39166="" class="input-group">
                            <div data-v-d1e39166="" class="input-group-append">
                                <span data-v-d1e39166="" class="input-group-text">Student</span>
                            </div>
                            <input data-v-d1e39166="" type="text" placeholder="Name or User ID" class="form-control" />
                        </div>
                    </div>
                    <div data-v-d1e39166="" class="col-md-6 ml-auto">
                        <button data-v-d1e39166="" class="btn btn-success float-right ms-4 btn-deep">
                            Fetch Parent Mail
                        </button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table
                                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm font-weight-bold">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Student name</th>
                                            <th>Parent Mail</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Akindehin Isiaka <br> FUNMC/212</td>
                                            <td>akindeyin@gmail.com</td>
                                            <td class="text-center"><button class="ml-1 badge badge-pill badge-success badge-success">sent</button></td>
                                            <td class="text-center"><i class="fa fa-th action" aria-hidden="true"></i></td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Ademilade feyi <br> FUNMC/212</td>
                                            <td>ademil@gmail.com</td>
                                            <td class="text-center"><button class="ml-1 badge badge-pill badge-success badge-success">sent</button></td>
                                            <td class="text-center"><i class="fa fa-th action" aria-hidden="true"></i></td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Alabi Joseph <br> FUNMC/212</td>
                                            <td>alabi@gmail.com</td>
                                            <td class="text-center"><button class="ml-1 badge badge-pill badge-success badge-success">sent</button></td>
                                            <td class="text-center"><i class="fa fa-th action" aria-hidden="true"></i></td>

                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Lamidi John <br> FUNMC/212</td>
                                            <td>john@gmail.com</td>
                                            <td class="text-center"><button class="ml-1 badge badge-pill badge-success badge-warning">pending</button></td>
                                            <td class="text-center"><i class="fa fa-th action" aria-hidden="true"></i></td>

                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Lamidi John <br> FUNMC/212</td>
                                            <td>john@gmail.com</td>
                                            <td class="text-center"><button class="ml-1 badge badge-pill badge-success badge-warning">pending</button></td>
                                            <td class="text-center"><i class="fa fa-th action" aria-hidden="true"></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="card parent p-5 text-bold">
                                    <p><b>Dear Parent,</b> <br /></p>
                                    <p>(Adebayo Seun) Result for the first Term 2023/2024 Academic Session <br /> </p>
                                    <p><b>Download Result here:</b> <br /></p>
                                    <a href="#"
                                        style="color: green">https//ademolabadmus-Result-jss2.potters-college.net</a><br>
                                    <p> You can login to the School portal to download your child Result <br /></p>
                                    <p>Regards, <br /></p>
                                    <p>Potter's Model College</p>
                                </div>
                                <button data-v-d1e39166="" class="btn btn-success print float-right mt-3">Send Result
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
          
        </div>
    </div>

    <!-- create quiz name  -->
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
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
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Payment List",
      subheading: "Manage Payment List",
      icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
    };
  },
};
</script>

<style scoped>
.ratingstyle .Rate__star {
    padding: 0 !important;
}

.pink {
    background-color: #fff5f5 !important;
}

.btn-deep {
    background-color: #157323 !important;
}

.parent{
    border: 1px solid green;
    font-size: 16px;
    font-weight: 20px;
}
</style>
