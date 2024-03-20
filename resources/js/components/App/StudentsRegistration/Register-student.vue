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

            <div class="col-md-12 mb-3 mt-3 p-4 table-info w-100">
                <input autocomplete="off" type="text" v-model="query" @keyup="searchStudent"
                    @keyup.enter="searchedStudent" class="form-control input-circle-right"
                    placeholder="Search for Students...">
                <div class="panel-footer bg-light" v-if="students.length" style="position:absolute; z-index:1000;">
                    <ul class="list-group">
                        <li v-for="student in students" :key="student.id" class="list-group-item" id="hover"
                            @click="setCurrStudent(student)">
                            {{ student.fullname + ' ' + ' - ' + ' ' + '(' + student.user_id + ')' }}
                        </li>
                    </ul>
                </div>
            </div>

            <div v-if="selectedStudent.length" class="scroll-area-xs col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="8%">Photo</th>
                            <th width="12%">Student ID</th>
                            <th>Student Name</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(selected, index) in selectedStudent" :key="selected.id">
                            <td>
                                {{ index + 1 }}
                            </td>
                            <td>
                                <div class="img mx-2">
                                    <a href="" target="_blank"><img class="img-fluid rounded-circle"
                                            :src="selected.image" alt="Student Image"></a>
                                </div>
                            </td>
                            <td>
                                {{ selected.user_id }}
                            </td>
                            <td>
                                <div class="float-left">{{ selected.fullname }}</div>
                            </td>
                            <td class="text-center">
                                <i class="text-danger fa fa-trash fa-1x" @click="removeStudent(index)"
                                    style="cursor:pointer;"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" @click="saveSelections()">Save</button>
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
    props: {
        my_modal: Object,
        subschid: String,
    },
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

        // function to search single student to be added to class
        searchedStudent(filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("registration.searched_student");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    res.data.forEach(student => {
                        if (student.mname == null) {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname });
                        } else {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname });
                        }
                    });

                    // checks if the student has been selected already and shows an error alert if true
                    if (res.data[0]) {
                        if (this.selectedStudent.length == 0) {
                            this.selectedStudent.push(res.data[0]);
                        } else {
                            let valObj = this.selectedStudent.filter(function (elem) {
                                if (elem.id == res.data[0].id) return elem.id;
                            });

                            if (valObj.length > 0) {
                                toastr['error']('Student added already', "error");
                            } else {
                                this.selectedStudent.push(res.data[0]);
                            }
                        }
                    }
                    this.query = '';
                    this.students = [];
                    this.loading = false
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Student']), "error");
                })
        },

        // function to add selected student to the list to be passed to the server for saving
        setCurrStudent(data) {
            if (this.selectedStudent.length == 0) {
                this.selectedStudent.push(data);
            } else {
                // checks if the student has been selected already and shows an error alert if true
                let valObj = this.selectedStudent.filter(function (elem) {
                    if (elem.id == data.id) return elem.id;
                });

                if (valObj.length > 0) {
                    toastr['error']('Student added already', "error");
                } else {
                    this.selectedStudent.push(data);
                }
            }
            this.students = [];
            this.query = '';
        },

        // function to remove single student from the list before sending to the server for storage
        removeStudent(id) {
            this.selectedStudent.splice(id, 1)
        },

        // function to pass selected student / set of students to the server for saving 
        saveSelections() {
            this.regLoading = true;
            axios({
                method: 'post',
                url: this.$route("registration.class.save"),
                data: {
                    studyMode: this.st_mod,
                    classId: this.class_desc,
                    progId: this.prog_id,
                    sessTerm: this.st_active,
                    payCatId: this.selectedCat,
                    data: this.selectedStudent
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
            this.my_modal.hide("register-student");
        },

    },

    mounted: function () {
        this.reloadData();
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
