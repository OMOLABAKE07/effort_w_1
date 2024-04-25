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
                            value="registered">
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
                        <select class="form-control custom-select" v-model="appBatchID" @change="setCurrApplicant()">
                            <option value="">-- Select Admission Batch -- </option>
                            <option v-for="batch in allBatches" :key="batch.batch_id" :value="batch.batch_id">
                                {{ batch.sesname + ' - ' + batch.prog_name + ' (' + batch.batchname + ')' }}
                            </option>
                        </select>
                    </div>
                </div>
                <!-- End of admission batch filter -->
            </div><br>
        </div><br>
        <div class="col-12 col-md-12" v-if="student != '' && studentID != '' && payPurpose == 'registered'">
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
                <!-- <div class="col-md-5 card p-3 ">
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
                </div> -->
                <br>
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
    props: ['componentType', 'studentID'],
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
            payPurpose: 'registered',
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
            this.$emit('payPurpose', this.payPurpose);
            this.payStats();
        },
        setCurrApplicant() {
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
    },
    mounted() {
        this.getAllSesterm();
        this.getClasses();
        this.getAllAdmBatches();
        this.setCurrStudent()
    },
    watch: {
        'payPurpose': function () {
            if (this.payPurpose == 'registered') {
                this.appBatchID = ''
                this.setCurrStudent();
            } else {
                this.setCurrApplicant()
            }
        },
    }

}
</script>

<style scoped></style>