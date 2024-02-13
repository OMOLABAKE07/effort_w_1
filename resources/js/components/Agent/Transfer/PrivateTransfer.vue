<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="content">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="box shadow-sm">
                                    <table class="table table-borderless">
                                        <th width="50%" class="border-right">
                                            <span class="h5 text-primary">All <br />
                                                Transfer</span>
                                        </th>
                                        <br />
                                        <th width="50%">
                                            <!-- <span class="h5 text-danger">{{
                                    analytics.total_transfer || 0
                                }}</span> -->
                                        </th>
                                    </table>
                                </div>
                            </div>
                            <div class="col">
                                <div class="box shadow-sm">
                                    <table class="table table-borderless">
                                        <th width="50%" class="border-right">
                                            <span class="h5 text-primary">Processed <br />
                                                Transfer</span>
                                        </th>
                                        <br />
                                        <th width="50%">
                                            <!-- <span class="h5 text-danger">{{
                                    analytics.processed_transfer || 0
                                }}</span> -->
                                        </th>
                                    </table>
                                </div>
                            </div>
                            <div class="col">
                                <div class="box shadow-sm">
                                    <table class="table table-borderless">
                                        <th width="50%" class="border-right">
                                            <span class="h5 text-primary">Approved <br />
                                                Transfer</span>
                                        </th>
                                        <th width="50%">
                                            <!-- <span class="h5 text-danger">{{
                                    analytics.approved_transfer || 0
                                }}</span> -->
                                        </th>
                                    </table>
                                </div>
                            </div>
                            <div class="col">
                                <div class="box shadow-sm">
                                    <table class="table table-borderless">
                                        <th width="50%" class="border-right">
                                            <span class="h5 text-primary">Declined <br />
                                                Transfer</span>
                                        </th>
                                        <th width="50%">
                                            <!-- <span class="h5 text-danger">{{
                                    analytics.declined_transfer || 0
                                }}</span> -->
                                        </th>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- <form @submit.prevent="getTransferHistory"> -->
                        <div class="row mb-3 mt-4">
                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">--select--</option>
                                        <option>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- v-if="$page.props.auth.user.user_type_id == 1" -->

                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">LGA</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">--select--</option>
                                        <option>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- v-if="$page.props.auth.user.user_type_id == 1" -->
                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">School Type</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">--select--</option>
                                        <option>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Current Class</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">--choose--</option>
                                        <option>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Transfer Status</span>
                                    </div>
                                    <select class="form-control custom-select">
                                        <option value="">--select--</option>
                                        <option>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Search School</span>
                                    </div>
                                    <input type="text" class="form-control" id=""
                                        placeholder="Search by school name, school_code" />
                                    <div class="input-group-append">
                                        <button class="btn btn-primary">
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <button class="btn btn-success px-5">
                                    FETCH
                                </button>
                            </div>
                        </div>

                        <div class="card mt-4 mb-3">
                            <div class="card-body">
                                <div class="row justify-content-center">
                                    <div class="col-md-12">
                                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                        <div class="table-responsive-sm">
                                            <table class="table table-sm table-striped table-bordered table-hover bordered">
                                                <thead>
                                                    <th style="background-color: darkseagreen">#</th>
                                                    <th style="background-color: darkseagreen" class="text-center">
                                                        User Details
                                                    </th>
                                                    <th class="text-center" style="background-color: blanchedalmond">
                                                        Previous School
                                                    </th>
                                                    <th style="background-color: darkseagreen" class="text-center">
                                                        Session
                                                    </th>
                                                    <th style="background-color: aquamarine" class="text-center">
                                                        Current School
                                                    </th>
                                                    <th style="background-color: darkseagreen" class="text-center">
                                                        Transfer Status
                                                    </th>
                                                    <th style="background-color: darkseagreen">Action</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            <div class="widget-content p-0">
                                                                <div class="widget-content-wrapper">
                                                                    <div class="widget-content-left mr-3">

                                                                        <img width="42" height="50"
                                                                            src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                                                            alt="" />
                                                                    </div>
                                                                    <div class="widget-content-left">
                                                                        <div class="widget-heading">

                                                                            ADEJUMOBI Samuel
                                                                        </div>
                                                                        <div class="widget-subheading">

                                                                            male Christian
                                                                        </div>
                                                                    </div>
                                                                    <div class="widget-content-right">
                                                                        <div class="badge badge-danger">
                                                                            2023G120030063
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="widget-content p-0">
                                                                <div class="widget-content-wrapper">
                                                                    <div class="widget-content-left mr-3">
                                                                        <img width="42" height="50"
                                                                            src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                                                            alt="" />


                                                                    </div>
                                                                    <div class="widget-content-left">
                                                                        <div class="widget-heading">
                                                                            TALENTED KIDDIES MONTESSORI

                                                                        </div>
                                                                        <div class="widget-subheading">

                                                                            Yewa South LGA
                                                                        </div>
                                                                        <div class="widget-subheading">


                                                                            Primary School (private)
                                                                        </div>
                                                                        <div class="widget-subheading">



                                                                            Primary School (private)
                                                                        </div>
                                                                    </div>
                                                                    <div class="widget-content-right">
                                                                        <div>

                                                                            PRY 6 A
                                                                        </div>
                                                                        <div class="badge badge-danger mt-3">

                                                                            E21151
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" style="vertical-align: middle">

                                                            2022/2023(Third Term)

                                                            <div>
                                                                <i class="fa fa-arrow-right fa-2x mt-2 mb-2"
                                                                    aria-hidden="true"></i>

                                                            </div>

                                                        </td>
                                                        <td>
                                                            <div class="widget-content p-0">
                                                                <div class="widget-content-wrapper">
                                                                    <div class="widget-content-left mr-3">
                                                                        <!-- <img
                                width="42"
                                height="50"
                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                                alt=""
                              /> -->
                                                                        <img width="42" height="50" alt=""
                                                                            class="rounded" />
                                                                    </div>
                                                                    <div class="widget-content-left">
                                                                        <div class="widget-heading">
                                                                            <!-- Olujumobi KIDDIES agbaje -->

                                                                        </div>
                                                                        <div class="widget-subheading">

                                                                            <!-- Yewa South LGA -->
                                                                        </div>
                                                                        <div class="widget-subheading">

                                                                            <!-- Primary School (private) -->
                                                                        </div>
                                                                        <div class="widget-subheading">



                                                                            <!-- Primary School (private) -->
                                                                        </div>
                                                                    </div>

                                                                    <div class="widget-content-right">
                                                                        <div>

                                                                            PRY 6 A
                                                                        </div>
                                                                        <div class="badge badge-danger mt-3">
                                                                            E21151
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>


                                                        <td class="text-center" style="vertical-align: middle">
                                                            <span class="badge">
                                                                Released
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div
                                                                class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                                <b-dropdown toggle-class="btn-icon btn-icon-only"
                                                                    variant="link" right>
                                                                    <span slot="button-content">
                                                                        <font-awesome-icon icon="th" />
                                                                    </span>
                                                                    <button tapproveTransferype="button" tabindex="0"
                                                                        class="dropdown-item">
                                                                        <i
                                                                            class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                        <span>Decline</span>
                                                                        <span>Release</span>
                                                                    </button>

                                                                </b-dropdown>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!-- <div class="alert alert-info text-center">
                                    <h3>No record found</h3>
                                </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <!-- <pagination :links="quickTransfer.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
                    </div>
                    <!-- Add student to  class -->
                    <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
                        <!-- <Transfer :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id"
                @transfer-created="getQuickTransferHistory()" /> -->
                    </b-modal>

                    <!-- Add student to  class -->
                    <!-- <b-modal id="change-class" size="md" hide-footer title="Add Students to Class">
    <ChangeClass :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" :programmes="school_programmes" :user="user_info.user_id" @students-class-changed="getRegisteredStudents(filters)" />
    </b-modal> -->

                    <!-- Add student to  class -->
                    <b-modal id="details" size="md" hide-footer title="Details">
                        <div class="main-card card">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                            <div class="alert alert-info">
                                <pre v-if="user_info.comment">
                {{ user_info.comment }}
            </pre>
                                <span>No Record Found</span>
                            </div>
                        </div>
                    </b-modal>
                    <!-- END Add student to  class -->
                </div>
            </div>

        </div>
    </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Term/create.vue";
import edit from "@/components/Agent/Term/edit.vue";

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);
export default {
    components: {
        PageTitle,
        VuePerfectScrollbar,
        Pagination,
        "create-term": create,
        "edit-term": edit,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading,
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Terms Management",
        };
    },
    layout: (h, page) => h(Main, [page]),

    data: function () {
        return {
            loading: false,
            MPloading: false,
            heading: "Transfer",
            subheading: "This where to manage all Student Transfer Information",
            icon: "pe-7s-safe icon-gradient bg-tempting-azure",
            current_term: null,
            terms: { data: [] },
            search: "",
            quickTransfer: { data: [] },
            user_info: {},

        };
    },

};


</script>

<style scoped>
.bordered td {
    border: 1px solid #8f98a0;
}

.box {
    padding: 10px;
    text-align: center;
    background: white;
    border-radius: 7px;
    transition: all 0.5s linear;
}

.box:hover {
    padding: 12px;
    background: #fafff8;
}
</style>
