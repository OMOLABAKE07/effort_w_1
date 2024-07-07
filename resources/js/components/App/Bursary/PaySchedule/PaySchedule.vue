<template>
    <div>
        <!-- pay history -->
        <div class="main-card mb-3 card shadow" v-if="userHasPermission('bursary.payschedule.view.new')">
            <div class="card-body">
                <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
                <div class="row">
                    <div class="col-12  col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="selectedSesTerm">
                                <option v-for="st in sesterm" :value="st.id" :key="st.id">{{ st.session.sesname + " " +
                                    st.term.term_name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12  col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Student Pay Category</span>
                            </div>
                            <select class="form-control custom-select" v-model="selectedCat">
                                <option v-for="paycat in payCategpries" :key="paycat.id" :value="paycat.id">{{ paycat.name
                                }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="btn-actions-pane-right mr-2">
                        <!-- v-if="sch_length" -->
                        <button class="btn btn-md btn-alternate float-right" type="button"
                            @click="$bvModal.show('import-modal')">
                            <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                            <span>Import schedule for current term</span>
                        </button>
                    </div>
                </div><br>
                <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                    <div class="col-sm-12">
                        <div class="text-center bg-body-light py-2 mb-2">
                            <h4>Payment Schedules for <b>{{ selectedSesterm }} ({{ selectedCategory }}) </b></h4>
                        </div>
                    </div>
                </div>
                <div class="my-3 ml-2 d-flex w-lg-50">
                    <div class="d-flex">
                        <span class="bg-dark tags mr-2"></span>
                        <a class="text-dark mr-2">Active Payment Schedules</a>
                    </div>
                    <div class="d-flex">
                        <span class="bg-danger tags mr-2"></span>
                        <a class="text-danger">Inactive Payment Schedules</a>
                    </div>
                </div>

                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <th>#</th>
                        <th>Payment Name</th>
                        <th>Class</th>
                        <th width="8%">Action </th>
                    </thead>
                    <tbody>
                        <tr v-for="(sche, index) in paySchedules" :key="sche.id">
                            <td>{{ index + 1 }}</td>
                            <td>{{ sche.name }}</td>
                            <td>
                                <h5 v-if="sche.payschedules.length > 0">
                                    <b-badge type="badge" tabindex="0" class="badge-icon-wrapper mb-2 ml-2"
                                        v-for="cls in sche.payschedules" :key="cls.id"
                                        :variant="cls.status === 'inactive' ? 'danger' : 'dark'">
                                        <span>
                                            {{ cls.my_class.class_name }} - ({{ cls.amount | toCurrency }})
                                        </span>
                                        <i class="pe-7s-trash btn-icon-wrapper text-white mr-1 ml-1"
                                            @click="DeleteSchedule(cls.id)"
                                            style="cursor: pointer; font-weight: 700 !important;" title="Delete">
                                        </i>
                                        <i class="fa fa-shield" @click="toggleInactive(cls)" title="Toggle Status"></i>
                                    </b-badge>
                                </h5>
                                <div v-else>
                                    <p class="text-danger">
                                        You are yet to set
                                        <b>{{ sche.name }}</b> for all classes
                                    </p>
                                </div>
                            </td>
                            <td>
                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                        <span slot="button-content">
                                            <font-awesome-icon icon="th" />
                                        </span>
                                        <button type="button" tabindex="0" class="dropdown-item"
                                            @click="$bvModal.show('attachAmount'); setCurrent(sche)"
                                            v-if="userHasPermission('bursary.payschedule.edit.new')">
                                            <i class="pe-7s-note icon-gradient bg-primary mr-2"></i>
                                            <b>Set/Edit Amount</b>
                                        </button>
                                    </b-dropdown>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- modal to attach amount  -->
        <b-modal id="attachAmount" hide-footer size="lg" v-if="userHasPermission('bursary.payschedule.edit.new')">
            <template v-slot:modal-title>
                {{ selectedSesterm }} ({{ selectedCategory }}) <b>{{ currentSche.name }}</b>
                <b-badge href="#" variant="primary" id="setamount" pill>
                    <i class="fa fa-question" aria-hidden="true"></i>
                </b-badge>
                <b-popover :target="'setamount'" :placement="'right'" title="set pay schedule" triggers="hover focus"
                    :content="'Kindly set amount for payment name and also choose installment plan for each then click on save button.'"></b-popover>
            </template>
            <attach :my_modal="this.$bvModal" :paynameDetails="currentSche" :selectedSesTerm="selectedSesTerm"
                :selectedCat="selectedCat" @amountAttached="getPayschedules" />
        </b-modal>
        <!-- modal to import schedule  -->
        <b-modal id="import-modal" hide-footer v-if="userHasPermission('bursary.payschedule.edit.new')">
            <template v-slot:modal-title>
                Import Schedule for {{ selectedSesterm }} ({{ selectedCategory }})
            </template>
            <importschedule :my_modal="this.$bvModal" :sesterm="sesterm" :payCat="selectedCat" :selSesTerm="selectedSesTerm"
                @sch-imported="getPayschedules" />
        </b-modal>
    </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import attach from "./AttachSchedule";
import importschedule from "./ImportSchedule";
import toastr from "toastr";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    props: ['sessTerm', 'payCategoryId'],
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        attach,
        VueElementLoading,
        importschedule,
    },
    data() {
        return {
            sesterm: [],
            burActiveSesTerm: '',
            payCategpries: [],
            Loading: false,
            selectedCat: '',
            selectedSesTerm: '',
            paySchedules: [],
            currentSche: {},
            // sch_length:'',
        }
    },
    methods: {
        setCurrent(data) {
            this.currentSche = data
        },
        getAllSesterm() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.all-ses-term"))
                .then(res => {
                    this.sesterm = res.data.sesterm;
                    this.burActiveSesTerm = res.data.burActiveSesTerm;
                    this.selectedSesTerm = this.sessTerm ? this.sessTerm : res.data.burActiveSesTerm.value
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },
        getPayCategories() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.all-pay-category"))
                .then(res => {
                    this.payCategpries = res.data;
                    this.selectedCat = this.payCategoryId ? this.payCategoryId : res.data[0].id
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },
        getPayschedules(url = false) {
            this.Loading = true;
            let uri = url ? url : this.$route("bursary.get.pay-schedules");
            axios.post(uri, { sesterm: this.selectedSesTerm, paycat: this.selectedCat })
                .then(res => {
                    this.paySchedules = res.data;
                    // this.sch_length = false;
                    // this.paySchedules.forEach(e => {
                    //     if (e.payschedules.length == 0) {
                    //         this.sch_length = true;
                    //     }
                    // });
                    // this.sch_length = res.data[0].payschedules.length;
                })
                .catch(err => {
                    swal("Error", err.response.data.message, "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },
        // Method Payment Name module status
        DeleteSchedule(id) {
            this.$swal({
                icon: "warning",
                title: "Delete Payment Schedule",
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
                            "/bursary/payschedule/delete?id=" + id
                        )
                        .then((data) => {
                            toastr["success"](this.getMessage("SuccessMessage"), "Success");
                            this.getPayschedules();
                        })
                        .catch((error) => {
                            this.$swal("Error", error.response.data.message, "error");
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
        },
        toggleInactive(cls) {
            const actionText = cls.status === 'active' ? 'deactivate' : 'activate';
            this.$swal({
                icon: 'warning',
                title: `Confirm ${actionText} Payment Schedule`,
                text: `Are you sure you want to ${actionText} this schedule?`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: `Yes, ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}`,
                cancelButtonText: 'No, Cancel',
                cancelButtonColor: '#d92550',
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.loading = true;
                    const action = cls.status === 'active' ? 'deactivate' : 'activate';

                    axios
                        .post('/bursary/payschedule/deactivate', {
                            id: cls.id,
                            action: action,
                        })
                        .then((response) => {
                            toastr['success'](response.data.message, 'Success');
                            cls.status = action === 'activate' ? 'active' : 'inactive';

                            // Update the status in the paySchedules array
                            const updatedSchedule = this.paySchedules.find(
                                (schedule) => schedule.id === cls.id
                            );
                            if (updatedSchedule) {
                                updatedSchedule.status = cls.status;
                            }
                        })
                        .catch((error) => {
                            this.$swal('Error', error.response.data.message, 'error');
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info');
                }
            });
        },

    },
    mounted() {
        this.getAllSesterm();
        this.getPayCategories();
        this.getPayschedules()
    },
    watch: {
        selectedSesTerm: function () {
            if (this.selectedCat != '' && this.selectedSesTerm != '') {
                this.getPayschedules()
            }
        },
        selectedCat: function () {
            if (this.selectedCat != '' && this.selectedSesTerm != '') {
                this.getPayschedules()
            }
        }
    },
    filters: {
        toCurrency(value) {
            return Number(value).toLocaleString() + ' NGN';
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
        selectedCategory() {
            let val
            this.payCategpries.forEach(paycat => {
                if (paycat.id == this.selectedCat) {
                    val = paycat.name
                }
            });
            return val;
        },
    }

}
</script>

<style scoped>
.tags {
    max-width: 15px;
    max-height: 15px;
    border-radius: 5px;
    width: 15px;
}
</style>