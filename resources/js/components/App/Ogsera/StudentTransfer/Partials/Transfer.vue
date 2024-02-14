<template>
    <form @submit.prevent="createTransfer" enctype="multipart/form-data">
        <div class="main-card card mb-2">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="alert alert-info shadow-sm">
                    <h4></h4>
                </div>
                <div class="row">

                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <p class="font-weight-bold">Please enter your Learner's ID</p>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Learners ID</span>
                                </div>
                                <input type="text" class="form-control" required />
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button">
                                        <span class="fa fa-spinner fa-spin"></span>
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="my-3">
                        <div class="row">
                            <div class="col-md-3">
                                <!-- <img :src="details.user.image" alt="" class="w-100"> -->
                            </div>
                            <div class="col-md-9">
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>Fullname</th>
                                        <th>Chukss</th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth </th>
                                        <th>26/04/1990</th>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th>Current School</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th>Current Class</th>
                                        <!-- <th>{{ details.class_school.class_description[0].class_programme[0].programme[0].name}} {{ details.class_school.class_description[0].name }}</th> -->
                                        <th>

                                        </th>


                                    </tr>
                                </table>
                                <div class="col-12 my-2">
                                    <span class="mr-3 font-weight-bold">Please Confirm your details before you create an
                                        account</span>
                                    <button type="button" class="mr-2 btn btn-link btn-sm">
                                        No
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm">
                                        Yes it's me
                                    </button>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="">
                    <h6><i>For Admin Only</i></h6>
                </div>
                <div class="">

                    <div class="col-12 my-3">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class=" fa-1x"></i></span>
                                    </div>
                                    <!-- <select class="form-control custom-select" 
                                    >
                                        <option value="">-- choose type --</option>
                                        <option v-for="program in my_programmes" :key="program.id" :value="program.id">
                                        </option>
                                    </select> -->
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class=" fa-1x"></i></span>
                                    </div>
                                    <!-- <select class="form-control custom-select" >
                                        <option value="">--Select Class--</option>
                                        <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">
                                            {{ cl_sch.name }}{{ cl_sch.armname }}</option>
                                    </select> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" v-if="confirm">Create Transfer</button>
        </div>
    </form>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
// import ImageUpload from '@/Layout/Components/ImageUpload';
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueMask,
        // ImageUpload,
        VueElementLoading,
        'v-select': vSelect,
    },
    props: ['my_modal', 'data'],
    data() {
        return {
            form: {},
            selected: {},
            sch_n: '',
            loading: false,
            details: false,
            confirm: false,
            getClassesLoading: false,
            getProgrammeLoading: false,
            searchLoading: false,
            filters: {},
            localGovt: {},
            school_adm_cat: {},
            school_type: {},
            schools: [],
            error_mssg: "",
            school_programmes: [],
            my_programmes: [],
            class_school: [],
            getClassesLoading: false,
        }
    },

    methods: {
        closeMe() {
            this.my_modal.hide("make-transfer");
        },

    },
    mounted() {

    },
}
</script>
