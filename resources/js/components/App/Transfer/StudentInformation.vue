<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 mt-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-repeat icon-gradient bg-plum-plate"></i>Student Transfers &nbsp; <b-badge
                    href="#" variant="info" id="classManager" pill><i class="fa fa-question"
                        aria-hidden="true"></i></b-badge>
                <b-popover :target="'classManager'" :placement="'right'" title="Quiz Category" triggers="hover focus"
                    :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
                </b-popover>
            </div>
            <div class="card-body">
                <div class="wrapper ">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card shadow p-3 mb-5 bg-white rounded">
                                    <img src="https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
                                        class="card-img-top" alt="Profile Picture">

                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="card shadow p-3 mb-5 bg-white rounded">
                                    <div class="card-body">
                                        <h2 class="card-title text-center text-secondary">Student Information</h2>
                                        <form action="" class="mt-5">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Student ID: </span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                value=" DMS/STD/001" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Full Name: </span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                value=" Dele Alli" readonly>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row ">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Class (Transfer From)
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                value=" JSS 3" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Class (Transfer
                                                                    to)</span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                placeholder="JSS 3" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row ">
                                                    <div class="col-md-12">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Transfer From: </span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                value="Demo Comprehensive High School" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Transfer To: </span>
                                                            </div>
                                                            <input type="text" class="form-control bg-light"
                                                                value="Crownbirth Comprehensive High School" readonly>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="row ">
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Reason: </span>
                                                            </div>
                                                            <textarea name="" id="" cols="30"
                                                                class="form-control bg-light" rows="5"
                                                                placeholder="I am leaving because my parents have been transferred to anothe location"
                                                                readonly></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Date of Application:
                                                                </span>
                                                            </div>
                                                            <input type="date" class="form-control bg-light"
                                                                value=" John Doe" readonly>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="row text-right">
                                                    <div class="col-md-12">
                                                        <input class="btn btn-success float-right" type="button"
                                                            value="Print">
                                                        <input class="btn btn-danger float-right mr-2" type="button"
                                                            value="Back" @click="back">
                                                    </div>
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
            // this.$inertia.visit(this.$route("transfer.student.index"))
            window.history.go(-1); return false;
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