<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 mt-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-repeat icon-gradient bg-plum-plate"></i>Student Transfer Application Form
                &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'classManager'" :placement="'right'" title="Quiz Category" triggers="hover focus"
                    :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
                </b-popover>
            </div>
            <div class="card-body">
                <div class="wrapper">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card shadow p-3 mb-2 bg-white rounded">
                                    <img src="https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
                                        class="card-img-top" alt="Profile Picture">
                                </div>
                                <form>
                                    <div class="custom-file mt-2">
                                            <input type="file" class="custom-file-input" id="customFile">
                                        <label class="custom-file-label" for="customFile">Upload Picture</label>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-9">
                                <div class="card shadow p-3 mb-5 bg-white rounded">
                                    <div class="card-body">
                                        <h2 class="card-title text-center text-secondary">Please Fill in your
                                            Information</h2>
                                        <form action="" class="mt-5">
                                            <div class="form-group">
                                                <div class="row ">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">First Name
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control" placeholder=" John">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Last Name</span>
                                                            </div>
                                                            <input type="text" class="form-control" placeholder="Doe">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row ">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Other Name
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control" value=" David">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Student
                                                                    ID</span>
                                                            </div>
                                                            <input type="text" class="form-control"
                                                                placeholder="DMS/STD/001">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">State</span>
                                                            </div>
                                                            <input type="text" class="form-control" placeholder="Ogun">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Lga</span>
                                                            </div>
                                                            <select class="form-control text-center custom-select"
                                                                id="sel1">
                                                                <option class="text-dark text-center">-- Select LGA --
                                                                </option>
                                                                <option>Abeokuta North </option>
                                                                <option>Abeokuta South </option>
                                                                <option>Ado-Odo/Ota</option>
                                                                <option>Ewekoro </option>
                                                                <option>Ifo </option>
                                                                <option>Ijebu East </option>
                                                                <option>Ijebu North </option>
                                                                <option>Ijebu North East </option>
                                                                <option>Imeko Afon </option>
                                                                <option>Ipokia </option>
                                                                <option>Obafemi Owode </option>
                                                                <option>Odeda </option>
                                                                <option>Odogbolu </option>
                                                                <option>Ogun Waterside </option>
                                                                <option>Remo North </option>
                                                                <option>Sagamu </option>
                                                                <option>Yewa North </option>
                                                                <option>Yewa South </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row ">
                                                    <div class="col-md-12">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Transfer From:
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control"
                                                                placeholder="Demo Comprehensive High School">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Transfer To:
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control"
                                                                placeholder="Crownbirth Comprehensive High School">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="row ">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Reason: </span>
                                                            </div>
                                                            <select class="form-control custom-select" name="" id="">
                                                                <option class="text-dark text-center">
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-----
                                                                    Select ----- </option>
                                                                <option value="" id="">Parent got transferred</option>
                                                                <option value="" id="">Relocation</option>
                                                                <option value="" id="">Can't afford the fees any longer
                                                                </option>
                                                                <option value="" id="">Environment no longer conducive
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-light">Date of
                                                                    Application: </span>
                                                            </div>
                                                            <input type="date" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3 form">
                                                            <div class="input-group-prepend form">
                                                                <span class="input-group-text bg-light">Other: </span>
                                                            </div>
                                                            <textarea name="" id="" cols="38" class="form-control"
                                                                rows="5"
                                                                placeholder="I am leaving because my parents have been transferred to another location"></textarea>
                                                        </div>
                                                    </div>

                                                    <!-- <div class=" col-md-6 mt-5 pt-5 text-right">
                                          <div class="col">
                                              <input class="btn btn-danger float-right" type="button" value="Back"> 
                                              <a href="Table.html">
                                                  <input class="btn btn-success float-right" type="button" value="Apply"> 
                                              </a>
                                          </div>
                                      </div>  -->
                                                </div>
                                                <div class="col-md-12 mt-4">
                                                    <button type="button"
                                                        class="btn btn-outline-success btn-lg float-right "
                                                        @click="transferApplication"> Apply</button>
                                                    <button type="button"
                                                        class="btn btn-outline-danger btn-lg float-right mr-2"
                                                        @click="back">Back</button>
                                                </div>
                                            </div>
                                        </form>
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
import toastr from "toastr";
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
import showtransfered from "./ShowTransfered";


export default {
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        showtransfered,
    },

    layout: (h, page) => h(Main, [page]),
    metaInfo() {
        return {
            title: "EDUTAMS - Student Transfer"
        };
    },
    data() {
        return {
            heading: "Student Transfer",
            subheading: "Manage Student Transfers",
            icon: "header-icon pe-7s-repeat icon-gradient bg-plum-plate",
            loading: false,
        }
    },
    methods: {
        back() {
            this.$inertia.visit(this.$route("transfer.student.instruction"))
        },
        transferApplication() {
            this.$inertia.visit(this.$route("transfer.student.index"))
        }
    },

    mounted() {

    },

}
</script>

<style scoped></style>