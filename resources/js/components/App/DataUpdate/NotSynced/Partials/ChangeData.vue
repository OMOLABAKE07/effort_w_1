<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"
            text="Making request please wait..." />
        <form @submit.prevent="save" enctype="multipart/form-data">
            <div class="card-body shadow-none">
                <div class="row">
                    <div class="col-md-12 my-1">

                        <div class="input-group">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    Please input your learner's Id (LIN) below
                                </div>
                            </div>
                            <input v-model="form.learnerId" type="text" class="form-control" name="" id="">
                            <div class="input-group-prepend">
                                <button type="button" @click="fetchLearnersData(form.learnerId)"
                                    class="btn btn btn-success">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive-sm" v-if="!notFound">
                    <table class="table table-bordered table-sm table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="2%">#</th>
                                <th width="45%">User record</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="vertical-align: middle;">1</td>
                                <td>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left mr-3">
                                                <img width="42" height="50" :src="user.image" alt="" class="rounded" />
                                            </div>
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    {{ user.lname + " " + user.fname + " " + user.mname }}
                                                </div>
                                                <div class="widget-subheading">
                                                    {{ user.sex }} {{ user.dob }}
                                                </div>
                                                <div class="widget-subheading mb-1">
                                                    <p class="mb-0" v-if="user.lga != null"><b>Lga </b>{{
                                                        user.lga.state.stname + ' - ' + user.lga.lganame }} </p>
                                                    <p class="mb-0" v-else><b>Lga: </b>Not set </p>
                                                </div>
                                                <div class="widget-subheading mb-1">
                                                    <b>Religion:</b> {{ user.religion != null ? user.religion : 'Not set' }}
                                                </div>
                                                <!-- <div class="widget-subheading mb-1" >
                                            <b>Class name:</b> {{ user.userRecords.class_name }}
                                        </div> -->

                                            </div>
                                            <div class="widget-content-right" v-if="user.userid">
                                                <div class="badge badge-danger">{{ user.userid }}</div>
                                            </div>

                                        </div>
                                    </div>

                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <div class="alert alert-info" v-if="!create_status">
                        <h4>Is this the student you are looking for ? <button type="button" @click="create_status = true"
                                class="btn-lg float-right btn btn-success">Yes</button></h4>
                    </div>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                    <h4>No records found</h4>
                </div>

            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" :disabled="create_status == false" class="btn btn-primary btn-sm">Make
                    payment</button>
            </div>
        </form>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

export default {
    components: {
        VueElementLoading,
        'font-awesome-icon': FontAwesomeIcon,
    },
    props: ['current', 'my_modal', 'sub_sch_type'],
    data() {
        return {
            trans_data: {},
            loading: false,
            form: {},
            schoolcode: '',
            user: { state_of_origin: '' },
            states: [],
            data: {},
            create_status: false,
            sessionActive: {},
            getLgaLoading: false,
            lgas: [],
            classes: [],
            originalData: { userRecords: { class_programme_id: '', class_name: '' }, relatedClassess: [] },
            notFound: true,
            filename: '',
            file: '',
            validExtensions: [{ name: 'pdf', ext: 'application/pdf' }, { name: 'docx', ext: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' }, { name: 'jpg', ext: 'image/jpeg' }, { name: ' jpeg', ext: 'image/jpeg' }, { name: 'png', ext: 'image/png' }],
            errorMessage: '',
            price: 500,
            studentIds: [],
        }
    },
    methods: {
        handleFile(e) {
            this.filename = "Selected File: " + e.target.files[0].name;
            let validateFile = this.validExtensions.some(el => el.ext == e.target.files[0].type);
            if (!validateFile) {
                return this.errorMessage = "Invalid file uploaded. Please select file between the format of valid extensions as listed above"
            }
            this.errorMessage = ""

            let file = e.target.files[0];
            let reader = new FileReader();
            reader.onloadend = (e) => {
                let photo = e.target;
                this.file = photo.result;
            };
            reader.readAsDataURL(file);

        },
        save() {
            this.$swal({
                icon: "warning",
                title: "Make payment",
                text: "Are you sure you want to Perform this operation ? ",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes i agree",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    // this.user.class_name = this.classes.find(el => el.class_programme_id == this.user.user_class_programme_id).class_name
                    this.loading = true;
                    let payload = { originalData: JSON.parse(localStorage.getItem("vbnx")) }
                    // return console.log(payload.originalData)
                    // let formData=new FormData;
                    // formData.append("change_of_data_prove", this.file)
                    // return console.log(this.file)
                    axios
                        .post("/ogsera/data_update/save_data", payload)
                        .then((res) => {
                            toastr.success("Record added sucessfully")
                            // console.log(res.data);
                            this.studentIds.length = 0;
                            this.studentIds.push(res.data.id)
                            this.makePayment()
                        })
                        .catch((err) => {
                            if (err.response.status == 520) {
                                this.$swal("Error", "This student already have an untreated request\
                            please ensure the request has been treated \
                            before making a new request\
                            ", "error");
                                return;
                            }
                            this.$swal("Error", "Something went wrong", "error");
                            this.loading = false;

                        })
                        .finally(() => {
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");

                }
            });

        },
        makePayment() {
            this.loading = true;
            axios
                .post("/ogsera/data_update/transaction/create", { data: this.studentIds, price: this.price })
                .then(({ data }) => {
                    this.trans_data = data;
                    this.payWithAutocredit(this);
                })
                .catch((err) => {
                    this.$swal(
                        "Error",
                        this.getMessage("createFailed", ["Transaction"]),
                        "error"
                    );
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        payWithAutocredit($this) {
            let bulk_id = this.trans_data.bulk_id;
            // alert();
            let handler = PayDirect.invoice({
                public_key: this.$page.app.auto_credit_pub_key,
                order_id: this.trans_data.bulk_id,
                customer: {
                    first_name: '"' + this.$page.tenant.admin_fname + '"',
                    last_name: '"' + this.$page.tenant.admin_lname + '"',
                    email: this.$page.tenant.admin_email,
                    phone: '"' + this.$page.tenant.admin_phone + '"',
                },
                due_date: "12/30/2016",
                fee_bearer: "merchant",
                items: [
                    {
                        item: "Biodata and change of class Payment",
                        unit_cost: this.trans_data.price,
                        revenue_head_code: this.trans_data.revenue_code,
                        quantity: 1
                    },
                ],
                callback: function (response) {
                    $this.loading = true;
                    axios
                        .post("/ogsera/data_update/transaction/create/response?transref=" + bulk_id)
                        .then((response) => {
                            $this.loading = false;
                            toastr["success"]("Payment succesful", "success");
                            $this.$emit("added");
                            $this.closeMe()
                        })
                        .catch((error) => {
                            $this.loading = false;
                            toastr["error"]("Payment not succesful, something went wrong", "error");

                        });
                },
                onClose: function () {
                    console.log("Window Closed.");
                },
            });
            handler.openIframe();
        },
        getActiveSession() {
            this.loading = true;
            axios
                .get("/session/active")
                .then((res) => {
                    this.sessionActive = res.data;
                })
                .catch((err) => {
                    this.$swal("Error", "Error", "error");
                    this.loading = false;

                })
                .finally(() => {
                    this.loading = false;
                });
        },
        continueProcess(d) {
            if (d.data.status == false) {
                // console.log(d.data.status)
                this.notFound = true;
                return;
            }
            // console.log(typeof d.data.data)
            this.notFound = false;

            this.user = d.data.data;
            this.user.address = this.user.address != null ? this.user.address : ''
            this.user.religion = this.user.religion != null ? this.user.religion.toLowerCase() : null

            this.user.user_class_programme_id = this.user.registration[0].class_school.class_description[0].class_programme_id
            this.classes = d.data.classes.filter(el => {
                if (this.sub_sch_type == 1 || (el.programme_name == "Kindergarten" || el.programme_name == "Nursery" || el.programme_name == "Primary")) return true;
                if (this.sub_sch_type == 2 && el.programme_name == "Junior Secondary") return true;
                if (this.sub_sch_type == 3 && el.programme_name == "Senior Secondary Science") return true;
                if (this.sub_sch_type == 4 && (el.programme_name == "Junior Secondary" || el.programme_name == "Senior Secondary Science")) return true;
            });
            // this.user.dob = this.user.dob.split('-').reverse().join('-');
            if (this.user.lga !== null) {
                this.user.state_of_origin = this.user.lga.state_id

                this.getLga(this.user.lga.state_id)
            } else {
                this.user.state_of_origin = ''
            }

            this.originalData.userRecords = d.data.data
            this.originalData.relatedClassess = d.data.classes
            this.originalData.userRecords.class_programme_id = this.user.registration[0].class_school.class_description[0].class_programme_id
            this.originalData.userRecords.class_name = this.classes.find(el => el.class_programme_id == this.originalData.userRecords.class_programme_id).class_name
            localStorage.setItem("vbnx", JSON.stringify(this.originalData));
        },
        fetchLearnersData(id) {
            this.loading = true;
            let payload = {
                learnerid: id,
                session_name: this.sessionActive.sesname
            }
            axios
                // .post(`http://edu_moest.test/api/edutams/data_update/student_information/${this.schoolcode}`, payload)
                .post(this.getOgseraUrl(`/api/edutams/data_update/student_information/${this.schoolcode}`), payload)
                .then((res) => {
                    this.continueProcess(res)
                })
                .catch((err) => {
                    if (err.response.status == 405) {

                        this.$swal("Error", err.response.data, "error");
                    }
                    this.loading = false;

                })
                .finally(() => {
                    this.loading = false;
                });
        },
        closeMe() {
            this.my_modal.hide("data-update");
        },
        getAllState() {
            this.loading = true;
            axios
                .get(this.$route("app.states"))
                .then((res) => {
                    this.states = res.data;
                    this.loading = false;

                })
                .catch((err) => {
                    this.$swal("Error", this.getMessage("fetchStateError") + err, "error");
                    this.loading = false;

                })
                .finally(() => {
                    this.loading = false;
                });
        },
        getLga(data) {
            this.getLgaLoading = true;
            axios
                .get(this.$route("app.lgas", data))
                .then((res) => {
                    this.lgas = res.data;
                })
                .catch((err) => {
                    this.$swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getLgaLoading = false;
                });
        },

    },

    mounted() {
        this.getActiveSession()
        this.getAllState()
        axios
            .get('/dashboard/admin/subSchool')
            .then((res) => {
                this.schoolcode = res.data.school_state_code ?? this.$page.tenant.school_code;

            })
    }

}
</script>

<style></style>
