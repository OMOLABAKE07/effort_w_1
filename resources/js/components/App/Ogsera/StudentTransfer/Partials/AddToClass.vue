<template>
    <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Study Mode</span>
                    </div>
                    <select class="form-control custom-select" v-model="st_mod" required>
                        <option value="">--Select Study Mode--</option>
                        <option v-for="st_mode in studyModes" :key="st_mode.id" :value="st_mode.id">
                            {{ st_mode.studymode_name }}</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="prog_id" @change="getClasses">
                        <option value="">--Select Programme--</option>
                        <option v-for="program in programmes" :key="program.id" :value="program.id">
                            {{ program.prog_name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i
                                class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="class_desc">
                        <option value="">--Select Class--</option>
                        <option v-for="class_des in class_descriptions" :key="class_des.class_description_id"
                            :value="class_des.class_description_id">{{ class_des.className }}</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Student Pay Category</span>
                    </div>
                    <select class="form-control custom-select" v-model="selectedCat">
                        <option value="">Select Pay Category</option>
                        <option v-for="paycat in payCategories" :key="paycat.id" :value="paycat.id">{{ paycat.name }}
                        </option>
                    </select>
                </div>
            </div>


        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" @click="addStudentToClass()">Save</button>
        </div>
    </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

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
    props: ['my_modal', 'subschid', 'student_det'],
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data() {
        return {
            regLoading: false,             //  variable to show and hide loader
            query: '',                       //  variable to hold text from search field
            st_active: Number,              //  variable to hold active session-term Id
            session_term: '',                //  variable to hold sessiom-term full details
            programmes: {},                  //  variable to hold fetched programmes from DB
            studyModes: {},                  //  variable to hold study modes from DB 
            st_mod: '',                      //  variable to hold study mode Id
            class_desc: '',                  //  variable to hold class description Id
            prog_id: '',                     //  variable to hold programme Id
            students: {},                    //  variable to hold all students from the DB
            selectedStudent: [],             //  variable to hold selected students that was gotten through searching
            getProgrammeLoading: false,      //  variale to show and hide programme fetch loader
            payCategories: [],
            class_descriptions: {},
            getClassesLoading: false,
            selectedCat: ''
        }
    },
    methods: {
        //function to get active session term
        getActiveSessionTerm() {
            axios
                .get(this.$route('sessionterm.active'))
                .then((res) => {
                    this.st_active = res.data.data.id;
                    this.session_term = res.data.session + ' - ' + res.data.term;
                })
                .catch((err) => {
                    console.log(err);
                    swal("Error", "Unable to fetch active session-term", "error");
                })
                .finally(() => {
                    this.regLoading = false;
                });
        },

        //  method to get pay categories
        getPayCategories() {
            axios
                .get(this.$route("bursary.get.all-pay-category"))
                .then(res => {
                    this.payCategories = res.data;
                    this.selectedCat = res.data[0].id
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                })
        },

        getAllProgrammes() {
            this.regLoading = true;
            axios
                .get("/registration/programme")
                .then((res) => {
                    this.programmes = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        getClasses() {
            this.getClassesLoading = true;
            this.class_desc = '';
            axios
                .post("/registration/classes", { progId: this.prog_id })
                .then((res) => {
                    this.class_descriptions = res.data;
                    this.class_descriptions.forEach((class_description) => {
                        Object.assign(class_description, {
                            className:
                                class_description.class_name +
                                "  " +
                                class_description.arm_name.toUpperCase(),
                        });
                    });
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },

        // function to get study modes
        getStudyMode() {
            this.regLoading = true;
            axios
                .get(this.$route("registration.studymode.get"))
                .then((res) => {
                    this.studyModes = res.data;
                    this.regLoading = false;
                })
                .catch((err) => {
                    swal("Error", "unable to get study mode", "error");
                });

        },


        // function to search students to be added to class (returns 5 at a time)
        searchStudent(filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("registration.search_student");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    this.students = res.data;
                    this.students.forEach(student => {
                        if (student.mname == null) {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname });
                        } else {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname });
                        }
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Student']), "error");
                })
            this.students = [];
        },


        // function to pass selected student / set of students to the server for saving 
        addStudentToClass() {
            this.regLoading = true;
            axios({
                method: 'post',
                url: this.$route("ogsera.add_to_class"),
                data: {
                    studyMode: this.st_mod,
                    classId: this.class_desc,
                    progId: this.prog_id,
                    sessTerm: this.st_active,
                    payCatId: this.selectedCat,
                    data: this.student_det,
                    school_code: this.student_det.data[0].school.school_code,
                    class_school_id: this.student_det.data[0].class_school_id,
                    user_id: this.student_det.data[0].user_id,
                    fname: this.student_det.data[0].fname,
                    lname: this.student_det.data[0].lname,
                    mname: this.student_det.data[0].mname,
                    sex: this.student_det.data[0].sex,
                    dob: this.student_det.data[0].dob,
                    image: this.student_det.data[0].image,
                    learner_id: this.student_det.data[0].userid,
                }
            })
                .then((res) => {
                    this.regLoading = false;
                    toastr["success"](this.getMessage('SuccessMessage'), "Success");
                    this.students = [];
                    this.$emit('students-added', res.data);
                    this.closeMe()
                })
                .catch((err) => {

                    if (err.response.data.message) {
                        swal("Error", err.response.data.message, "error");
                    }
                    else {
                        swal("Error", this.getMessage('failedMessage'), "error");
                    }

                })
        },

        // function to be called on mounting the component
        reloadData() {
            this.getStudyMode();
            this.getActiveSessionTerm();
            this.getPayCategories();
            this.getAllProgrammes();
        },

        // function to close modal
        closeMe() {
            this.my_modal.hide("add-student-to-class");
        },

    },

    mounted: function () {
        this.reloadData();
        console.log(this.student_det, 222);
    }
};
</script>

<style scoped>
.img {
    width: 40px;
    height: 40px;
}

.closed-alert {
    display: none !important;
}
</style>
