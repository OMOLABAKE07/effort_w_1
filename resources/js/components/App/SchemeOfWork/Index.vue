<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="content">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-hover-shadow-2x mb-3 card">
                        <div class="card-header-tab card-header ">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal col-md-8">
                                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                Scheme Of Work For
                            </div>



                        </div>

                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-md-3 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Term</span>
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value="">-- Select Term --</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Programme</span>
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value="">--Select Programme--</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <!-- <span class="input-group-text" v-if="getClassesLoading == true">
                                                <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span class="input-group-text" v-else>Class</span> -->
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value="">-- Select Class --</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <!-- <span class="input-group-text" v-if="getSubjectLoading == true">
                                                <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span class="input-group-text" v-else>Subject</span> -->
                                        </div>
                                        <select class="form-control custom-select">
                                            <option value="">-- Select Subject --</option>
                                            <!-- <option v-for="subj in subjects" :key="subj.subject_id"
                                                :value="subj.subject_id">
                                                {{ subj.subject_name }}
                                            </option> -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1 mb-2 d-flex align-items-center">
                                    <button class="btn btn-sm btn-alternate btn-block">
                                        FETCH
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div class="alert alert-warning text-center" v-if="scheme == 1">
                            <i class="fas fa-info-circle"></i>
                            <b>Select all filters to fetch scheme of work</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from "@/components/Agent/Plan/create.vue";
import edit from '@/components/Agent/Plan/edit.vue';
import showPackages from '@/components/Agent/Plan/show-packages.vue'
import { ToggleButton } from 'vue-js-toggle-button';

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
// import Permission from "./permission";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode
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
        "create-plan": create,
        "edit-plan": edit,
        "font-awesome-icon": FontAwesomeIcon,
        showPackages,
        // Permission,
        Spinner,
        VueElementLoading,
        ToggleButton,
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Plans Management"
        };
    },
    layout: (h, page) => h(Main, [page]),

    mounted: function () {



    },
    props: {
        plans: {},
    },
    data: function () {
        return {
            loading: false,
            PPloading: false,
            heading: "Scheme Of Work",
            subheading: "Manage Scheme Of Work",
            icon: "pe-7s-plugin icon-gradient bg-tempting-azure",
            current_plan: null,
            filter: {},
            packages: {},
            plan_name: '',
            single_pack: '',
            search: '',
            scheme: 1,
        };
    },

    methods: {

    }


};
</script>

<style scoped></style>
