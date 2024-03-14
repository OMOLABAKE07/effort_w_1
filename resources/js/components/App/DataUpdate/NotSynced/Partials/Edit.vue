<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"
            text="Making request please wait..." />
        <form @submit.prevent="save" enctype="multipart/form-data">
            <div class="card-body shadow-none">

                <div class="row mt-2" v-if="user.id">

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
                                                                v-model="user.lga_id" name="lga_id">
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
                                                    <select v-model="user.class_programme_id" name=""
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
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Create</button>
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
    props: ['user', 'my_modal', 'sub_sch_type'],
    data() {
        return {
            loading: false,
            form: {},
            schoolcode: '',
            states: [],
            data: {},
            sessionActive: {},
            getLgaLoading: false,
            lgas: [],
            classes: [],
            originalData: { userRecords: { class_programme_id: '', class_name: '' }, relatedClassess: [] },
        }
    },
    methods: {
        save() {
            this.$swal({
                icon: "warning",
                title: "Save Updated Student Record",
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
                    this.user.class_name = this.classes.find(el => el.class_programme_id == this.user.class_programme_id).class_name
                    this.loading = true;
                    let payload = {
                        ...this.user
                    }
                    axios
                        .post("/ogsera/data_update/update_data", payload)
                        .then((res) => {
                            toastr.success("Record updated sucessfully")
                            this.closeMe();
                            this.$emit("updated");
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


        closeMe() {
            this.my_modal.hide("data-update-edit");
        },
        getAllState() {
            this.loading = true;
            axios
                .get(this.$route("app.states"))
                .then((res) => {
                    this.states = res.data;
                    this.loading = false;
                    if (this.user.lga_id != null) {
                        this.user.state_of_origin = this.user.lga.state.id
                        this.getLga(this.user.lga.state_id)
                    }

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

        this.classes = this.user.initial_data.relatedClassess
        this.user.religion = this.user.religion != null ? this.user.religion.toLowerCase() : null
    }

}
</script>

<style></style>