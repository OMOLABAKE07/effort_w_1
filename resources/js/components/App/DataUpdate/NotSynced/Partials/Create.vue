<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"
            text="Making request please wait..." />
        <form @submit.prevent="persistUpdateToOgsera" enctype="multipart/form-data">
            <div class="card-body shadow-none">
                <!-- <div class="row">
            <div class="col-md-12 my-1">
                
                <div class="input-group">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            Please input your learner's Id (LIN) below
                        </div>
                    </div>                        
                    <input v-model="form.learnerId" type="text" class="form-control" name="" id="">
                    <div class="input-group-prepend">
                        <button type="button" @click="fetchLearnersData(form.learnerId)" class="btn btn btn-success">Search</button>
                    </div>
                </div>
            </div>
        </div> -->

                <div class="row mt-2" v-if="!notFound">

                    <div class="col-sm-12 mb-2">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-hover-shadow-2x mb-3 card">
                                    <div class="card-header-tab card-header">
                                        <div class="card-header-title  font-size-lg text-capitalize font-weight-normal">
                                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                            Biodata Information
                                        </div>
                                        <div class="btn-actions-pane-right actions-icon-btn">
                                            <p v-if="user.userid"> <span
                                                    class="badge badge-warning text-white">{{ user.userid }}</span></p>

                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- <div class="col-sm-3 mb-2">
                                        <center>
                                            <img class="shadow-sm" :src="(user.image) ? user.image:'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'" alt="Avatar 5" style="width:100%; border: 4px solid #eee; border-radius: 15px;"/>
                                        </center>
                                            
                                    </div> -->
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">First Name</span>
                                                            </div>
                                                            <input type="text" class="form-control" v-model="user.fname"
                                                                required />
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Last Name</span>
                                                            </div>
                                                            <input type="text" class="form-control" v-model="user.lname"
                                                                required />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Other Name</span>
                                                            </div>
                                                            <input type="text" class="form-control"
                                                                v-model="user.mname" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Gender</span>
                                                            </div>
                                                            <select name="" class="form-control custom-select" required
                                                                v-model="user.sex">
                                                                <option value="">--Select Gender--</option>
                                                                <option value="male">Male</option>
                                                                <option value="female">Female</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-md-6 mb-4">
                                            <div class="input-group">
                                                <div class="input-group-prepend" >
                                                <span class="input-group-text">Email</span>
                                                </div>
                                                <input
                                                type="text"
                                                class="form-control"
                                                v-model="user.email"
                                                required
                                                />
                                            </div>
                                            </div> -->
                                                </div>
                                                <div class="row">


                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"> State of origin</span>
                                                            </div>
                                                            <select name="" class="form-control custom-select" required
                                                                v-model="user.state_of_origin"
                                                                @change="getLga(user.state_of_origin)">
                                                                <option value="">--Select --</option>
                                                                <option v-for="(st, i) in states" :key="i"
                                                                    :value="st.id">{{ st.stname }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 mb-3">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"
                                                                    v-if="getLgaLoading == true"><i
                                                                        class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                                                <span class="input-group-text" v-else>Lga</span>
                                                            </div>
                                                            <select class="form-control custom-select" required
                                                                v-model="user.lga_id"
                                                                @change="user.new_lga_id = user.lga_id" name="lga_id">
                                                                <option>-- Choose --</option>
                                                                <option v-for="lga in lgas" :key="lga.id"
                                                                    :value="lga.id">{{ lga.lganame }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Date of birth</span>
                                                            </div>
                                                            <input type="date" class="form-control" v-model="user.dob"
                                                                required />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">Religion</span>
                                                            </div>
                                                            <select name="" class="form-control custom-select" required
                                                                v-model="user.religion">
                                                                <option value="">--Select --</option>
                                                                <option value="islam">Islam</option>
                                                                <option value="christianity">Christianity</option>
                                                                <option value="traditional">Traditional</option>
                                                                <option value="others">Others</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-4">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"> Home Address</span>
                                                            </div>
                                                            <textarea name id class="form-control"
                                                                v-model="user.address" required></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Hello -->
                                            </div>
                                        </div>

                                    </div>
                                    <div class="d-block text-right card-footer"></div>
                                    <div class="col-sm-12">
                                        <div class="card-hover-shadow-2x mb-3 card">
                                            <div class="card-header-tab card-header">
                                                <div
                                                    class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                                    Class Information
                                                </div>

                                            </div>
                                            <div class="card-body">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Student class</span>
                                                    </div>
                                                    <select v-model="user.user_class_programme_id" name=""
                                                        class="form-control custom-select" id="">
                                                        <option value="">--select--</option>
                                                        <option v-for="(c, i) in classes" :key="i"
                                                            :value="c.class_programme_id">{{ c.programme_name }} ({{
            c.class_name }})</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="d-block text-right card-footer"></div>
                                        </div>
                                    </div>
                                    <div class="d-block text-right card-footer"></div>
                                    <div class="col-sm-12">
                                        <div class="card-hover-shadow-2x mb-3 card">
                                            <div class="card-header-tab card-header">
                                                <div
                                                    class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                                    Proof of data update
                                                </div>

                                            </div>
                                            <div class="card-body">
                                                <div class="alert alert-info shadow-sm">
                                                    <p><strong>Note</strong> Upload of evidence of promotion ( Report
                                                        Card or Broadsheet) to the desired class.</p>
                                                </div>
                                                <p>Valid extension. <span
                                                        class="text-danger px-1">{{ validExtensions.map(el =>
            el.name).join(" * ") }}</span></p>
                                                <p class="text-danger" v-if="errorMessage">{{ errorMessage }}</p>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Upload Document </span>
                                                    </div>
                                                    <input required type="file" class="form-control"
                                                        @change="handleFile">
                                                </div>
                                            </div>
                                            <div class="d-block text-right card-footer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="alert alert-info" v-else>
                    <p>NO RECORDS FOUND</p>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" :disabled="errorMessage != ''" class="btn btn-primary btn-sm">Send Update To
                    Ogsera</button>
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
            loading: false,
            form: {},
            schoolcode: '',
            user: { state_of_origin: '' },
            states: [],
            data: {},
            sessionActive: {},
            getLgaLoading: false,
            lgas: [],
            classes: [],
            originalData: { userRecords: { class_programme_id: '', class_name: '' }, relatedClassess: [] },
            notFound: true,
            filename: '',
            file: '',
            validExtensions: [{ name: 'pdf', ext: 'application/pdf' }, { name: 'docx', ext: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' }, { name: 'jpg', ext: 'image/jpeg' }, { name: ' jpeg', ext: 'image/jpeg' }, { name: 'png', ext: 'image/png' }],
            errorMessage: ''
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
        persistUpdateToOgsera() {
            let data = this.user;
            data.webhook_url = this.$page.app.url + '/data_update/auto_update';
            data.new_class_name = this.classes.find(el => el.class_programme_id == this.user.user_class_programme_id).class_name

            data.change_of_data_prove = this.file
            data.initial_data = JSON.parse(localStorage.getItem("vbnx"))
            data.reference_id = data.id;
            data.session_name = this.sessionActive.sesname
            // alert(data.session_name)

            // let payload={...data}

            // return console.log(data)
            this.$swal({
                icon: "warning",
                title: "Send Data Update request  to OGSERA",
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
                    this.loading = true;
                    let payload = { ...data }
                    axios
                        // .post(`http://edu_moest.test/api/edutams/data_update/create/${this.schoolcode}`, data)
                        .post(this.getOgseraUrl("/api/edutams/data_update/create/" + this.schoolcode), data)
                        .then((res) => {
                            toastr.success("Action  sucessful")
                            this.changeStudentStatus(data)
                            // setTimeout(() => {
                            //     this.$swal("Success", "Your request for Biodata and change of class\
                            //     for this student record has been sent to OGSERA. Please visit the next tab to track your request status", "success");

                            // }, 1000);
                        })
                        .catch((err) => {
                            if (err.response.status == 500) {
                                this.$swal("Error", "Unable to process request, please try again later", "error");
                                return;
                            }
                            if (err.response.status == 405) {
                                this.$swal("Error", err.response.data, "error");
                                return;
                            }
                            this.$swal("Error", "Something went wrong", "error");
                            // this.loading=false;

                        })
                        .finally(() => {
                            // this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");

                }
            });
        },
        changeStudentStatus(data) {
            this.loading = true;
            axios
                .post(`/ogsera/data_update/change_status_to_synced/${data.id}`, data)
                .then((res) => {
                    this.loading = false;

                    this.$swal("Success", "Your request for Biodata and change of class\
                    for this student record has been sent to OGSERA. Please visit the next tab to track your request status",
                        "success");
                    this.$emit("added");
                    this.closeMe()
                })
                .catch((err) => {
                    this.loading = false;

                    if (err.response.status == 500) {
                        this.$swal("Error", "Unable to process request, please try again later", "error");
                        return;
                    }
                    this.$swal("Error", "Something went wrong", "error");

                })
                .finally(() => {
                    this.loading = false;
                });
        },
        // save(){
        //     this.$swal({
        //         icon: "warning",
        //         title: "Save Updated Student Record",
        //         text: "Are you sure you want to Perform this operation ? ",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "Yes i agree, (this action is irreversable!)",
        //         cancelButtonText: "No, Exit!",
        //         cancelButtonColor: "#d92550",
        //         showCloseButton: true,
        //         showLoaderOnConfirm: true,
        //     }).then((result) => {
        //         if (result.value) {
        //             this.user.class_name = this.classes.find(el => el.class_programme_id == this.user.user_class_programme_id).class_name
        //             this.loading = true;
        //             let payload={...this.user,file:this.file , originalData: JSON.parse(localStorage.getItem("vbnx"))}


        //             axios
        //             .post("/ogsera/data_update/save_data", payload)
        //             .then((res) => {
        //                 toastr.success("Record added sucessfully")
        //                 localStorage.removeItem("vbnx")
        //                 this.closeMe();
        //                 this.$emit("added");
        //             })
        //             .catch((err) => {
        //                 if(err.response.status==520) {
        //                     this.$swal("Error", "This student already have an untreated request\
        //                     please ensure the request has been treated \
        //                     before making a new request\
        //                     ", "error");
        //                     return ;
        //                 }
        //                 this.$swal("Error", "Something went wrong", "error");
        //                 this.loading=false;

        //             })
        //             .finally(() => {
        //                 this.loading = false;
        //             });
        //         } else {
        //         this.$swal("Cancelled", "Operation Cancelled", "info");

        //         }
        //     });

        // },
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

            this.notFound = false;

            this.user = d.data.data;
            this.user.id = this.current.id;
            this.user.address = this.user.address != null ? this.user.address : ''
            this.user.religion = this.user.religion != null ? this.user.religion.toLowerCase() : null

            this.user.user_class_programme_id = this.user.registration[0].class_school.class_description[0].class_programme_id
            this.classes = d.data.classes.filter(el => {
                if (this.sub_sch_type == 1 && (el.programme_name == "Kindergarten" || el.programme_name == "Nursery" || el.programme_name == "Primary")) return true;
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
        // fetchLearnersData(id){
        //     this.loading=true;
        //     let payload={
        //         learnerid : id,
        //         session_name:this.sessionActive.sesname
        //     }
        //     axios
        //     .post(this.getOgseraUrl(`/api/edutams/data_update/student_information/${this.schoolcode}`), payload)
        //     .then((res) => {
        //         this.continueProcess(res)
        //     })
        //     .catch((err) => {
        //         this.$swal("Error", "Network error", "error");
        //         this.loading = false;

        //     })
        //     .finally(() => {
        //         this.loading = false;
        //     });
        // },
        closeMe() {
            this.my_modal.hide("make-request");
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
                    swal("Error", this.getMessage("fetchStateError") + err, "error");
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
                    swal("Error", "Unable to fetch Local Govt Data ", "error");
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
        let rec = { data: { data: this.current.initial_data.userRecords, classes: this.current.initial_data.relatedClassess } }
        this.continueProcess(rec)
    }

}
</script>

<style></style>