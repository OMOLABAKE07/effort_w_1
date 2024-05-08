<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info p-3">
            <div class="row">
                <div class="col-12 col-md-4 mb-3" v-if="componentType == 'bursary'">
                    <div class="bg-body-light py-2 mb-2">
                        <b>Select Payment Purpose </b>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="payPurpose" id="customRadio1"
                            value="admission">
                        <label class="custom-control-label" for="customRadio1">Admission</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline mt-2">
                        <input type="radio" class="custom-control-input" v-model="payPurpose" id="customRadio2"
                            value="">
                        <label class="custom-control-label" for="customRadio2">Registered Students</label>
                    </div>
                </div>

                <!-- admission batch filter if admission -->
                <div class="col-12  col-md-4" v-if="payPurpose == 'admission'">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Next, Select Admission Batch </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Admission Batch</span>
                        </div>
                        <select class="form-control custom-select" v-model="appBatchID" @change="getProspectives()">
                            <option value="">-- Select Admission Batch -- </option>
                            <option v-for="batch in allBatches" :key="batch.batch_id" :value="batch.batch_id">
                                {{ batch.sesname + ' - ' + batch.prog_name + ' (' + batch.batchname + ')' }}
                            </option>
                        </select>
                    </div>
                </div>
                <!-- End of admission batch filter -->

                <!-- applicants list if admission -->
                <div class="col-12  col-md-4" v-if="applicants.length > 0 && payPurpose == 'admission'">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Finally, select the Applicant </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Applicant</span>
                        </div>
                        <select class="form-control custom-select" v-model="studentID" @change="setCurrApplicant()">
                            <option value="">-- Select Applicant -- </option>
                            <option v-for="app in applicants" :key="app.id" :value="app.user_id">{{ app.fullname }}
                            </option>
                        </select>
                    </div>
                </div>
                <!-- End of applicant list -->


                <!-- Session term filter for registered students -->
                <div class="col-12  col-md-4" v-if="payPurpose == ''">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Select session term registration </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Session & Term</span>
                        </div>
                        <select class="form-control custom-select" v-model="sesTermID" @change="getStudents()">
                            <option value="">-- Select Session & Term -- </option>
                            <option v-for="st in sesterm" :value="st.id" :key="st.id">{{ st.session.sesname + " " +
            st.term.term_name }}</option>
                        </select>
                    </div>
                </div>
                <!-- End of session term filter for registered students -->


                <div class="col-12  col-md-4" v-if="sesTermID != '' && payPurpose == ''">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Next, search student by name </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Search</span>
                        </div>

                        <!-- <input type="text" class="form-control" v-model="student" placeholder="Input student's name" /> -->

                        <input autocomplete="off" type="text" v-model="search" @keyup="search_input"
                            class="form-control input-circle-right" placeholder="Search for Students...">
                        <div class="panel-footer bg-light" style="position: absolute; top: 100%; left: 0; right: 0;"
                            v-if="students.length && (search.trim() !== '' || search)">
                            <ul class="list-group" style="max-height: 120px; overflow-y: auto;">
                                <li v-for="student in students" :key="student.id" class="list-group-item" id="hover"
                                    cursor="pointer"
                                    @click="setCurrSearchStudent(student.user_id, student.class_description_id)">
                                    {{ student.fullname + ' ' + ' - ' + ' ' + '(' + student.user_uuid + ')' }}
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

                <div class="col-12  col-md-4" v-if="sesTermID != '' && payPurpose == ''">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Next, select the student's class </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="classDescID" @change="getStudents()">
                            <option value="">-- Select Class -- </option>
                            <!-- <option value="0">Prospective </option> -->
                            <option v-for="class_desc in class_descriptions" :key="class_desc.id"
                                :value="class_desc.id">{{ class_desc.className }}</option>
                        </select>
                    </div>
                </div>




                <div class="col-12  col-md-4" v-if="regStudents.length > 0 && payPurpose == ''">
                    <div class="text-center bg-body-light py-2 mb-2">
                        <b>Finally, select the student </b>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Student</span>
                        </div>
                        <select class="form-control custom-select" v-model="studentID" @change="setCurrStudent()">
                            <option value="">-- Select Student -- </option>
                            <option v-for="stu in regStudents" :key="stu.id" :value="stu.user_id">{{ stu.fullname }}
                            </option>
                        </select>
                    </div>
                </div>

            </div><br>
        </div><br>
        <div class="col-12 col-md-12" v-if="student != '' && studentID != '' && payPurpose == ''">
            <div class="row">
                <div class="col-12 col-md-5">
                    <!-- <div class="row " v-if="student != ''"> -->
                    <!-- <div class="col-md-5"> -->
                    <div class="card-shadow-primary card-border mb-3 profile-responsive card">
                        <div class="dropdown-menu-header">
                            <div class="dropdown-menu-header-inner">
                                <div class="menu-header-image"></div>
                                <div class="menu-header-content btn-pane-right">
                                    <div class="avatar-icon-wrapper mr-3 avatar-icon-xl btn-hover-shine">
                                        <div class="avatar-icon rounded"><img :src="student.image" :alt="student.lname">
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="menu-header-title text-focus">{{ student.lname }} {{ student.fname }}
                                            {{ student.mname ? student.mname : '' }}</h5>
                                        <h6 class="menu-header-subtitle text-focus">({{ student.user_id }})</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- </div> -->
                    <!-- </div> -->
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-5 card p-3 ">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th width="40%">Payment Type <br>(Compulsory/Optional)</th>
                            <th> Amount Due (NGN)</th>
                            <th>Amount Paid (NGN)</th>
                            <th>Balance (NGN)</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong> </strong><button class="btn btn-alternate btn-sm ml-2"
                                        @click="breakdown('comp', 'Compulsory Fees Breakdown'); $bvModal.show('pay-breakdown')">Compulsory
                                        Fees<i class="pe-7s-graph1 ml-2" /></button> </td>
                                <td><strong>{{ stats.Compschedule }}</strong></td>
                                <td><strong>{{ stats.Comptransaction }}</strong></td>
                                <td><strong>{{ stats.Compbalance }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong> </strong><button class="btn btn-focus btn-sm ml-2"
                                        @click="breakdown('opt', 'Optional Fees Breakdown'); $bvModal.show('pay-breakdown')">Optional
                                        Fees<i class="pe-7s-graph1 ml-2" /></button> </td>
                                <td><strong>{{ stats.Optionschedule }}</strong></td>
                                <td><strong>{{ stats.Optransaction }}</strong></td>
                                <td><strong>{{ stats.Optbalance }}</strong></td>
                            </tr>

                        </tbody>
                    </table>
                </div><br>
            </div>
        </div>

        <div class="col-12 col-md-12" v-else-if="sesTermID != '' && payPurpose == '' && studentSelected">
            <div class="row">
                <div class="col-12 col-md-5">
                    <!-- <div class="row " v-if="student != ''"> -->
                    <!-- <div class="col-md-5"> -->
                    <div class="card-shadow-primary card-border mb-3 profile-responsive card">
                        <div class="dropdown-menu-header">
                            <div class="dropdown-menu-header-inner">
                                <div class="menu-header-image"></div>
                                <div class="menu-header-content btn-pane-right">
                                    <div class="avatar-icon-wrapper mr-3 avatar-icon-xl btn-hover-shine">
                                        <div class="avatar-icon rounded"><img :src="student.image" :alt="student.lname">
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="menu-header-title text-focus">{{ student.lname }} {{ student.fname }}
                                            {{ student.mname ? student.mname : '' }}</h5>
                                        <h6 class="menu-header-subtitle text-focus">({{ student.user_id }})</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- </div> -->
                    <!-- </div> -->
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-5 card p-3 ">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th width="40%">Payment Type <br>(Compulsory/Optional)</th>
                            <th> Amount Due (NGN)</th>
                            <th>Amount Paid (NGN)</th>
                            <th>Balance (NGN)</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong> </strong><button class="btn btn-alternate btn-sm ml-2"
                                        @click="breakdown('comp', 'Compulsory Fees Breakdown'); $bvModal.show('pay-breakdown')">Compulsory
                                        Fees<i class="pe-7s-graph1 ml-2" /></button> </td>
                                <td><strong>{{ stats.Compschedule }}</strong></td>
                                <td><strong>{{ stats.Comptransaction }}</strong></td>
                                <td><strong>{{ stats.Compbalance }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong> </strong><button class="btn btn-focus btn-sm ml-2"
                                        @click="breakdown('opt', 'Optional Fees Breakdown'); $bvModal.show('pay-breakdown')">Optional
                                        Fees<i class="pe-7s-graph1 ml-2" /></button> </td>
                                <td><strong>{{ stats.Optionschedule }}</strong></td>
                                <td><strong>{{ stats.Optransaction }}</strong></td>
                                <td><strong>{{ stats.Optbalance }}</strong></td>
                            </tr>

                        </tbody>
                    </table>
                </div><br>
            </div>
        </div>
        <!--  pay breakdown modal  -->
        <b-modal id="pay-breakdown" size="xl" hide-footer :title="payname">
            <!-- v-if="userHasPermission('bursary.payhistory.status')" -->
            <paybreakdown :my_modal="this.$bvModal" :paytype="paytype" :studentID="studentID" :sesTermID="sesTermID"
                :classDescID="classDescID" />
        </b-modal>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import paybreakdown from "./PayBreakdown";
export default {
    props: ['componentType'],
    components: {
        VueElementLoading,
        paybreakdown,
    },
    data() {
        return {
            class_descriptions: [],
            regStudents: [],
            sesterm: [],
            classDescID: '',
            sesTermID: '',
            appBatchID: '',
            studentID: '',
            search: '',
            payPurpose: '',
            allBatches: {},
            applicants: {},
            applicantID: '',
            filter: {
                sessTermId: '',
                classDescId: '',
            },
            loading: false,
            student: '',
            stats: '',
            paytype: '',
            payname: '',
            query: '',
            students: {},
            studentSelected: false

        }
    },
    methods: {


        // function to get all classes
        getClasses() {
            this.loading = true;
            axios
                .get("/registration/all/classes/")
                .then((res) => {
                    this.class_descriptions = res.data;
                    this.class_descriptions.forEach(class_description => {
                        Object.assign(class_description, { className: class_description.my_class.my_class.class_name + '  ' + class_description.arm_name.toUpperCase() })
                    });
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        ////get all session term
        getAllSesterm() {
            this.loading = true;
            axios
                .get(this.$route("bursary.get.all-ses-term"))
                .then(res => {
                    this.sesterm = res.data.sesterm;
                })
                .catch(err => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.loading = false;
                });
        },
        showRegStudents(filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("bursary.students");
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.regStudents = res.data;
                    this.regStudents.forEach(student => {
                        if (student.mname == null) {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + ' - ' + student.user_uuid });
                        } else {
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname + ' - ' + student.user_uuid });
                        }
                    });
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        getProspectives(url = false) {
            this.loading = true;
            this.studentID = '';
            let uri = url ? url : this.$route("bursary.admission.applicants");
            axios
                .post(uri, { batchId: this.appBatchID })
                .then((res) => {
                    this.applicants = res.data;
                    this.applicants.forEach(applicant => {
                        if (applicant.mname == null) {
                            Object.assign(applicant, { fullname: applicant.lname + '  ' + applicant.fname + ' - (' + applicant.user_uuid + ')' });
                        } else {
                            Object.assign(applicant, { fullname: applicant.lname + '  ' + applicant.fname + '  ' + applicant.mname + ' - (' + applicant.user_uuid + ')' });
                        }
                    });
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        getStudents() {
            if (this.sesTermID != '' && this.classDescID != '') {
                this.studentID = '';
                this.filter.sessTermId = this.sesTermID
                this.filter.classDescId = this.classDescID
                this.showRegStudents(this.filter)
            }
        },
        getUserDetails(data) {
            this.loading = true;
            axios
                .get(this.$route("bursary.student.details", data))
                .then(res => {
                    this.student = res.data;
                    this.loading = false;
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                    this.loading = false;
                })
        },
        // function to query DB based on the Student selected
        setCurrStudent() {
            this.getUserDetails(this.studentID)
            this.$emit('studentID', this.studentID);
            this.$emit('payPurpose', this.payPurpose);
            this.payStats();
        },

        setCurrSearchStudent(id, class_desc_id) {
            this.studentSelected = true;

            this.getUserDetails(id)
            this.$emit('studentID', id);
            this.$emit('payPurpose', this.payPurpose);
            this.payStatsSearch(id, class_desc_id);
        },
        setCurrApplicant() {
            this.$emit('studentID', this.studentID);
            this.$emit('payPurpose', this.payPurpose);
            this.$emit('batchId', this.appBatchID);
        },
        //get student pay stat
        payStats() {
            this.loading = true;
            axios

                .post(this.$route("bursary.get.student.pay.stats"), { sesTermID: this.sesTermID, classDescID: this.classDescID, studentID: this.studentID })
                .then(res => {
                    this.stats = res.data;
                    this.loading = false;

                })
                .catch(err => {
                    // swal("Error", "Unable to get stats", "error");
                    this.loading = false;
                })
        },

        payStatsSearch(id, class_desc_id) {
            this.loading = true;
            axios

                .post(this.$route("bursary.get.student.pay.stats"), { sesTermID: this.sesTermID, classDescID: class_desc_id, studentID: id })
                .then(res => {
                    this.stats = res.data;
                    this.loading = false;

                })
                .catch(err => {
                    // swal("Error", "Unable to get stats", "error");
                    this.loading = false;
                })
        },

        //get compulsory payments
        breakdown(paytype, payname) {
            this.paytype = paytype;
            this.payname = payname;
        },

        //  method to get all Admission Batches
        getAllAdmBatches() {
            this.loading = true;
            axios
                .post(this.$route("app.admission.setup.fetch_all_admission_batches"))
                .then((res) => {
                    this.allBatches = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        // function to search students to be added to class (returns 5 at a time)
        searchStudent(filters = null, url = false) {
            this.reGloading = true;
            let uri = url ? url : this.$route("bursary.fee.search_student");
            axios
                .post(uri, { search: this.search, sesTermID: this.sesTermID })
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

        search_input() {
            this.searchStudent(this.filter);
        }

    },

    // watch: {
    //     'filter.sessTermId': function () {
    //         this.searchStudent(this.filter);
    //     }
    // },

    mounted() {
        this.getAllSesterm();
        this.getClasses();
        this.getAllAdmBatches();

    },

}
</script>

<style scoped></style>