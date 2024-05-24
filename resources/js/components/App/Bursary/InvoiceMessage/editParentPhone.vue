<template>
    <!-- <b-modal size="md" id="edit-phone" hide-footer> -->
    <!-- <template v-slot:modal-title> Edit Parent Phone </template> -->

    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="editpHONE">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Phone</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.res_msg_phone_number" required />
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Update Parent Phone Number</button>
            </div>
        </form>
    </div>
    <!-- </b-modal> -->
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    props: {
        my_modal: Object,
        states: {},
        current_student: {}
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
            title: "EDUTAMS - Edit Student"
        };
    },
    data() {
        return {
            loading: false,
            editStudentLoading: false,
            getLgaLoading: false,
            getBirthLgaLoading: false,
            lgas: {},
            birthLgas: {},
            allChallenges: {},
            challenge_values: [],
            form: {
                res_msg_phone_number: this.current_student.res_msg_phone_number,
            },
            studyModes: {}
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-phone");
        },

        // editpHONE() {
        //     this.loading = true;
        //     console.log(this.form);
        //     axios
        //         .post(this.$route("invoice.messaging.sms.update_phone"), this.form)
        //         .then((res) => {
        //             this.loading = false;
        //             toastr.success("Parent Phone Changed");
        //             // this.FetchSmsData();
        //             this.$emit('student-updated', res);
        //             this.closeMe();
        //         })
        //         .catch((err) => {
        //             this.loading = false;
        //             // toastr.error("Unable to perform action");
        //         })
        //         .finally(() => {
        //             this.loading = false;
        //             this.FetchSmsData();
        //             this.closeMe();
        //         });
        // },

        editpHONE() {
            this.loading = true;
            const uri = this.$route("invoice.messaging.sms.update_phone");
            axios
                .post(uri, { current_data: this.current_student, form_data: this.form })
                .then((res) => {
                    this.loading = false;
                    toastr.success("Parent Phone Changed");

                })
                .catch((err) => {
                    this.loading = false;
                    toastr.error("Unable to perform action");
                })
                .finally(() => {
                    this.loading = false;
                    this.$emit('student-updated');
                    this.closeMe();
                });
        }

    },
    mounted() {
        console.log(this.current_student);
    }
}
</script>
<style scoped></style>
