<template>
    <form @submit.prevent="createStudentTransfer" enctype="multipart/form-data">
        <div class="main-card card mb-2">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="alert alert-info shadow-sm" v-if="error_mssg">
                    <h4>{{ error_mssg }}</h4>
                </div>
                <div class="row">

                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <p class="font-weight-bold">Please enter your Learner's ID</p>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Learners ID</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.learners_id" required />
                                <div class="input-group-append">
                                    <button class="btn btn-primary" v-if="getStudentLoading" type="button">
                                        <span class="fa fa-spinner fa-spin"></span>
                                    </button>

                                    <button class="btn btn-primary" type="button" v-else
                                        @click.prevent="getDetails(form.learners_id)">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="details" class="my-3">
                        <div class="row">
                            <div class="col-md-3">
                                <img :src="details.user.image" alt="" class="w-100">
                            </div>
                            <div class="col-md-9">
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>Fullname</th>
                                        <th>{{ details.user.lname + ' ' + details.user.fname }}</th>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth </th>
                                        <th>{{ details.user.dob }}</th>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <th>{{ details.user.address }}</th>
                                    </tr>
                                    <tr>
                                        <th>Current School</th>
                                        <th>{{ details.school.school_name }}</th>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <th>{{ details.user.sex }}</th>
                                    </tr>
                                    <tr>
                                        <th>Current Class</th>
                                        <!-- <th>{{ details.class_school.class_description[0].class_programme[0].programme[0].name}} {{ details.class_school.class_description[0].name }}</th> -->
                                        <th
                                            v-if="details.class_school.class_description[0].class_programme[0].classess[0].division_id === 5">
                                            {{ details.class_school &&
        details.class_school.class_description[0].class_programme[0].classess[0].name
                                            }}{{
        details.class_school
        && details.class_school.class_description[0].name }} ({{
        details.class_school &&
        details.class_school.class_description[0].class_programme[0].programme[0].name
    }})
                                        </th>
                                        <th v-else>
                                            {{ details.class_school &&
        details.class_school.class_description[0].class_programme[0].classess[0].name
                                            }}{{
        details.class_school
        && details.class_school.class_description[0].name }}
                                        </th>

                                    </tr>
                                </table>
                                <div class="col-12 my-2">
                                    <span class="mr-3 font-weight-bold">Please Confirm your details before you create an
                                        account</span>
                                    <button type="button" class="mr-2 btn btn-link btn-sm"
                                        @click.prevent="clearDetails">
                                        No
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm"
                                        @click.prevent="confirmDetails">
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
                            <!-- <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text">LGA</span>
                                </div>
                                <select
                                class="form-control custom-select"
                                v-model="filters.lga"
                                @change="
                                    getPaginatedSchools(filters)
                                "
                                >
                                <option value="">-- choose one --</option>
                                <option
                                    v-for="(lg, index) in localGovt"
                                    :key="index"
                                    :value="lg.id"
                                >
                                    {{ lg.lganame }}
                                </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text">School Type</span>
                                </div>
                                <select
                                class="form-control custom-select"
                                v-model="filters.school_type_id"
                                @change="
                                    getPaginatedSchools(filters)
                                "
                                >
                                <option value="">-- choose type --</option>
                                <option
                                    v-for="(typ, index) in school_type"
                                    :key="index"
                                    :value="typ.id"
                                >
                                    {{ typ.type }}
                                </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">School Cat.</span>
                            </div>
                            <select
                            class="form-control custom-select"
                            v-model="filters.school_category"
                            @change="
                                getPaginatedSchools(filters)
                            "
                            >
                            <option value="">-- choose type --</option>
                            <option value="public">Public</option>
                            <option value="private">Private</option>
                            </select>
                        </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">School</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="form.to"
                                @change="getSchoolProgrammes(form.to)"
                            >
                                <option value="">-- choose one --</option>
                                <option
                                v-for="(sch, index) in schools.data"
                                :key="index+'w'"
                                :value="sch.schid"
                                >
                                {{ sch.school_name }}
                                </option>
                            </select>
                            </div>
                        </div> -->
                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getProgrammeLoading == true"><i
                                                class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>Programmes</span>
                                    </div>
                                    <!-- <select class="form-control custom-select" v-model="filters.programme_id" @change="
                                        getClasses(filters.programme_id);
                                    ">
                                        <option value="">-- choose type --</option>
                                        <option v-for="program in my_programmes" :key="program.id" :value="program.id">
                                            {{ program.prog_code }}
                                        </option>
                                    </select> -->
                                    <select class="form-control custom-select" v-model="filters.prog_code"
                                        @change="getOgseraClasses(filters.prog_code)">
                                        <option value="">-- Select Programme -- </option>
                                        <option v-for="program in programmes" :key="program.id"
                                            :value="program.prog_code">
                                            {{ program.prog_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getClassesLoading == true"><i
                                                class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>Class</span>
                                    </div>

                                    <select class="form-control custom-select" v-model="form.ogseraClassId">
                                        <option value="">--Select Class--</option>
                                        <option v-for="(cls, i) in classes" :key="i" :value="cls.class_sch_id">
                                            {{ cls.class_name + " - " + cls.armname }}
                                        </option>
                                    </select>
                                    <!-- <select class="form-control custom-select" v-model="form.class_school_id">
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
            <button type="submit" class="btn btn-primary btn-sm"
                v-if="confirm && exit_sch_code != entry_sch_code">Create
                Transfer</button>
        </div>
    </form>
</template>

<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from "@/AgentLayouts/Components/ImageUpload.vue";
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueMask,
        ImageUpload,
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
            getStudentLoading: false,
            searchLoading: false,
            filters: {},
            localGovt: {},
            school_adm_cat: {},
            school_type: {},
            schools: [],
            error_mssg: "",
            school_programmes: [],
            my_programmes: [],
            classes: [],
            getClassesLoading: false,
            programmes: {},
            entry_sch_code: this.$page.tenant.school_code,
            exit_sch_code: '',

        }
    },

    methods: {


        createStudentTransfer() {
            this.loading = true;
            this.form.transfer_type = "intra";
            // this.form.prev_sch_code = this.form.prev_school_code;
            this.form.current_school_code = this.form.school_code;
            this.form.learner_id = this.form.learners_id;
            this.form.prog_code = this.filters.prog_code;
            this.form.class_school_id = this.form.ogseraClassId;


            axios
                .post("/ogsera/create_transfer",

                    this.form
                    , {
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                        }
                    })
                .then((res) => {
                    this.loading = false;
                    toastr.success("Transfer created Successfully");
                    this.$emit("transfer-created");
                    this.closeMe();

                }).catch(err => {
                    this.loading = false;
                    toastr.error("Unable to create student");
                }).finally(() => { this.loading = false })
        },

        getDataImg(data) {
            this.form.image = data;
        },

        getSchoolProgrammes(schid) {
            this.getProgrammeLoading = true;
            let url = this.$route('api.school_programme', { school_id: schid });
            axios.get(url)
                .then(res => {
                    this.my_programmes = res.data.data;
                    this.getProgrammeLoading = false;
                }).catch(err => {
                    this.getProgrammeLoading = false;
                })
        },

        getOgseraClasses(programme_code) {
            this.getClassesLoading = true;
            axios
                .post("/ogsera/get_class",
                    {
                        regData: {
                            prog_code: programme_code,

                        },
                        school_code: this.$page.tenant.school_code
                    }, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    }
                })
                .then((res) => {
                    this.classes = res.data.data;
                })
                .catch((err) => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },

        closeMe() {
            this.my_modal.hide("make-transfer");
        },
        confirmDetails() {
            this.confirm = true;
        },
        clearDetails() {
            this.details = false;
            this.confirm = false;
        },


        getDetails(leaners_id) {

            this.getStudentLoading = true;
            axios
                .post("/ogsera/get_student_details",
                    {
                        leaners_id: leaners_id
                    }, {
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    }
                })
                .then((res) => {
                    this.details = res.data;
                    this.exit_sch_code = this.details.school.school_code;
                    console.log(this.exit_sch_code);
                    this.details = res.data;

                    this.form.userid = leaners_id;
                    this.form.user_id = res.data.user.id;
                    this.form.dob = res.data.user.dob;
                    this.form.image = res.data.user.image;
                    this.form.prev_school_code = res.data.school.school_code;

                    this.form.type = 'Screening Test';


                })
                .catch((err) => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.getStudentLoading = false;
                });
        },

        getAllProgrammes() {
            this.getProgrammeLoading = true;
            // this.loading = true;
            axios
                .get("/registration/programme")
                .then((res) => {
                    this.programmes = res.data;
                })
                .catch((err) => {
                    this.getProgrammeLoading = false;
                    //   swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.getProgrammeLoading = false;
                });
        },



    },
    mounted() {

        this.form.school_code = this.$page.tenant.school_code

        this.getAllProgrammes();
    },
}
</script>
