<template>
    <form @submit.prevent="editStudentTransfer" enctype="multipart/form-data">
        <div class="main-card card mb-2">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getProgrammeLoading == true"><i
                                        class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                <span class="input-group-text" v-else>Programmes</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.prog_code"
                                @change="getOgseraClasses(filters.prog_code)">
                                <option value="">-- Select Programme -- </option>
                                <option v-for="program in programmes" :key="program.id" :value="program.prog_code">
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
                                <option v-for="(cls, i) in class_school" :key="i" :value="cls.class_sch_id">
                                    {{ cls.class_name + " - " + cls.armname }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
                Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">Edit Class</button>
        </div>
    </form>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
// import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueMask,
        // ImageUpload,
        VueElementLoading,
        "v-select": vSelect,
    },
    props: {
        my_modal: Object,
        user: Object,
    },
    data() {
        return {
            form: this.user,
            selected: {},
            sch_n: "",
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
            programmes: [],
            my_programmes: [],
            class_school: [],
            getClassesLoading: false,
            classes: ""
        };
    },

    methods: {
        editStudentTransfer() {
            this.loading = true;

            this.form.current_school_code = this.form.school.school_code;
            this.form.learner_id = this.form.userid;
            // this.form.prog_code = this.filters.prog_code;
            this.form.class_school_id = this.form.ogseraClassId;


            axios
                .post("/ogsera/edit_transfer",

                    this.form
                    , {
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                        }
                    })
                .then((res) => {
                    this.loading = false;
                    toastr.success("Transfer Edited Successfully");
                    this.$emit("transfer-edit");
                    this.closeMe();

                }).catch(err => {
                    this.loading = false;
                    toastr.error("Unable to create student");
                }).finally(() => { this.loading = false })
        },
        getOgseraClasses(programme_code) {
            console.log(programme_code, 55555);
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
                    this.class_school = res.data.data;
                })
                .catch((err) => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },

        getAllProgrammes() {
            this.getProgrammeLoading = true;
            // this.loading = true;
            axios
                .get("/registration/programme")
                .then((res) => {
                    this.programmes = res.data;
                    console.log(this.programmes, 1111);
                })
                .catch((err) => {
                    this.getProgrammeLoading = false;
                    //   swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.getProgrammeLoading = false;
                });
        },

        closeMe() {
            this.my_modal.hide("edit-transfer");
        },
    },

    watch: {
        'filters.prog_code': function () {
            this.getOgseraClasses();

        },
    },
    mounted() {
        console.log(this.user, 333);
        console.log(this.form.userid, 2222);
        let prog_code = this.form.class_school.class_description[0].class_programme[0].programme[0].prog_code

        if (prog_code == 'JS') {
            this.filters.prog_code = "JSS";
        } else if (prog_code == 'SS_SCIENCE') {
            this.filters.prog_code = "SSS_SCIENCE;"
        } else if (prog_code == 'SS_HUMANITIES') {
            this.filters.prog_code = "SSS_HUMANITIES";
        } else if (prog_code == 'SS_BUSINESS') {
            this.filters.prog_code = "SSS_BUSINESS";
        } else if (prog_code == 'SS_TECHNOLOGY') {
            this.filters.prog_code = "SSS_TECHNOLOGY";
        } else if (prog_code == 'KG') {
            this.filters.prog_code = "NUR";
        } else if (prog_code == 'CRE') {
            this.filters.prog_code = "KG";
        } else if (prog_code == 'PRY') {
            this.filters.prog_code = "PRY";
        }
        this.getAllProgrammes();

        this.form.ogseraClassId = this.form.class_school.id;

        this.getOgseraClasses(this.form.class_school.class_description[0].class_programme[0].programme[0].prog_code);


    },


};
</script>
