<template>
    <transition name="fade" mode="out-in">
        <div>


            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                    <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
                    <li class="breadcrumb-item active" aria-current="page"> Payment Schedule</li>
                </ol>
            </nav>

            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
                        View Payment Schedule &nbsp;
                        <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question"
                                aria-hidden="true"></i></b-badge>
                        <b-popover target="sche" :placement="'right'" title="Payment Schedule" triggers="hover focus"
                            :content="'Here allows you to set amount for payment name in each category and also to choose installment plan for each payment name.'">
                        </b-popover>
                    </div>
                </div>




                <div>
                    <!-- pay history -->
                    <div class="main-card mb-3 card shadow" v-if="userHasPermission('bursary.payschedule.view')">

                        <div class="row justify-content-around">

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">JSS 1</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span class="fa fa-check"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">JSS 2</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-danger">
                                            <span class="fa fa-times"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">JSS 3</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span class="fa fa-check"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">SSS 1</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span class="fa fa-check"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">SSS 2</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-danger">
                                            <span class="fa fa-times"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1 card mt-3 ml-1 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">SSS 3</div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                            <span class="fa fa-check"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card-body mt-3">
                            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
                            <div class="row">
                                <div class="col-12  col-md-5 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Session Term</span>
                                        </div>
                                        <select class="form-control custom-select" v-model="selectedSesTerm">
                                            <option v-for="st in sesterm" :value="st.id" :key="st.id">{{
                st.session.sesname + " " +
                st.term.term_name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12  col-md-5 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Class</span>
                                        </div>
                                        <select class="form-control custom-select" v-model="selectedClass">

                                            <option v-for="cl in classes" :key="cl.id" :value="cl.id">{{ cl.class_name
                                                }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 btn-large mb-3 d-flex justify-content-center">
                                    <button class="btn btn-lg btn-success" type="button"
                                        @click="fetchPayCategories(selectedSesTerm, selectedClass)">
                                        <i class="" aria-hidden="true"></i>
                                        <span>Fetch</span>
                                    </button>
                                </div>


                            </div><br>
                            <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                                <div class="col-sm-12">
                                    <div class="text-center bg-body-light py-2 mb-2">
                                        <h4>Payment Schedule for <b>{{ selectedSesterm }} </b>
                                        </h4>

                                    </div>
                                </div>
                            </div>

                            <div class="btn-actions-pane-right mr-2">
                                <!-- v-if="sch_length" -->
                                <button class="btn btn-lg btn-alternate float-right mb-3" type="button"
                                    @click="generateInvoice()">
                                    <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                                    <span>Generate Invoice</span>
                                </button>
                            </div>



                            <table class="table table-lg table-striped table-bordered table-hover table-responsive-sm">
                                <thead>
                                    <tr>
                                        <th rowspan="2" width="1%">#</th>
                                        <th width="20%" rowspan="2" class="text-center align-middle">Payment Name</th>
                                        <th colspan="7" class="text-center">Payment Categories</th>
                                    </tr>
                                    <tr style="font-weight:800">
                                        <td class="slant align-middle">New Student </td>
                                        <td class="slant align-middle">Returning Student </td>
                                        <td class="slant align-middle">Staff Ward</td>
                                        <td class="slant align-middle">Half Sponsorship</td>
                                        <td class="slant align-middle">Full Sponsorship</td>
                                        <td class="slant align-middle">New Boarding Students</td>
                                        <td class="slant align-middle">Returning Students</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>School Fees</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Uniform</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Text Books</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Lesson Fee</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Transport</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                        <td class="text-center">50000</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Add your table rows here -->
                                </tbody>
                            </table>

                        </div>
                    </div>


                </div>
            </div>

            <!-- Create payname modal  here -->
            <b-modal id="add-paynamet" hide-footer>
                <template v-slot:modal-title>
                    Add New Payment Name
                    <b-badge href="#" variant="info" id="payname" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                </template>
                <b-popover :target="'payname'" :placement="'right'" title="Create School" triggers="hover focus"
                    :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"></b-popover>

                <AddPayName :my_modal="this.$bvModal" />
            </b-modal>


        </div>
    </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
// import payschedule from "./PaySchedule";
import AddPayName from "../BursarySetup/PaymentName/AddPayName"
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
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        // payschedule,
        AddPayName
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Payment Schedule",
            subheading: "View Payment Schedule",
            icon: "header-icon pe-7s-piggy icon-gradient bg-tempting-azure",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            Loading: false,
            selectedSesTerm: '',
            sesterm: [],
            selectedCat: '',
            payCategpries: [],
            filter: {
                selectedSesTerm: "",
                // classDescID:"",
                selectedSubject: "",
                progId: "",

            },
            selectedClass: '',
            class_descriptions: "",
            classes: [],
        }
    },

    methods: {
        getAllSesterm() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.all-ses-term"))
                .then(res => {
                    this.sesterm = res.data.sesterm;
                    this.burActiveSesTerm = res.data.burActiveSesTerm;
                    this.selectedSesTerm = res.data.burActiveSesTerm.value
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },

        getClasses() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.attach-schedule-data"))
                .then(res => {
                    this.classes = res.data.classes;


                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },

        // getClasses() {
        //     this.getClassesLoading = true;
        //     axios
        //         .post(this.$route('learning.get.classes'))
        //         .then((res) => {
        //             this.class_descriptions = res.data;
        //             this.filter.selectedClass = res.data[0].class_description_id;
        //             this.class_descriptions.forEach(class_description => {
        //                 Object.assign(class_description, { className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase() })
        //             });
        //         })
        //         .catch((err) => {
        //         })
        //         .finally(() => {
        //             this.getClassesLoading = false;
        //         });
        // },



        fetchPayCategories(selectedSesTerm, selectedClass) {
            axios.post('/bursary/generate_invoice/schedule/fetch', { selectedSessterm: selectedSesTerm, selectedClass: selectedClass })
                .then(res => {
                    toastr["success"](this.getMessage("SuccessMessage"), "Success");
                    this.getLesson()
                })
                .catch(err => {
                    this.$swal("Error", this.getMessage("failedMessage"), "error")
                    console.log(err.response.data.message)
                })
                .finally(() => this.Loading = false)
        },


        generateInvoice() {
            this.$swal({
                icon: "warning",
                title: "Generate Invoice",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.Loading = true;
                    axios
                        .get(
                        // "/learning/activate?id=" + ls.lsid + "&status=" + status
                    )
                        .then((data) => {
                            toastr["success"](this.getMessage("SuccessMessage"), "Success");
                            this.getLesson();
                        })
                        .catch((error) => {
                            // this.$swal("Error", this.getMessage("failedMessage"), "error");
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
        },
    },

    computed: {
        selectedSesterm() {
            let val
            this.sesterm.forEach(st => {
                if (st.id == this.selectedSesTerm) {
                    val = st.session.sesname + ' - ' + st.term.term_name
                }
            });
            return val;
        },
        selectedClassData() {
            let val
            this.class_descriptions.forEach(class_desc => {
                if (class_desc.id == this.selectedClass) {
                    val = class_desc.class_name + '  ' + class_des.arm_name.toUpperCase()
                }
            });
            return val;
        },
    },

    mounted() {
        this.getAllSesterm();
        this.getClasses();
    },


}
</script>

<style scoped>
.slant {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    margin-left: 30px;

    /* text-transform: uppercase; */
}
</style>