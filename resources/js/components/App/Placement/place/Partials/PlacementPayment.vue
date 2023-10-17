<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="save" enctype="multipart/form-data">
            <div class="card-body shadow-none">
                <div class="alert alert-info " v-if="data.length">
                    <p class="mb-1">Please click on the checkbox to select students that are ready for Placement. </p>
                    <p>You are to pay <b class="b">₦1000</b> per student</p>
                    <div class="row">
                        <div class="col-6 mb-1 text-center">
                            <div>
                                No of student ready for payment
                                <h2 class="display-2">{{ studentIds.length }}</h2>
                            </div>

                        </div>
                        <div class="col-6 mb-1 text-center">
                            <div>
                                Total price
                                <h2 class="display-2">₦{{ Math.floor(1000 * studentIds.length).toLocaleString() }}.00</h2>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="text-right">
                <button class="btn btn-success" type="button" @click="makePayment()">Make payment</button>
            </div> -->
                </div>
                <div class="row" v-if="data.length">
                    <div class="col-md-4 mb-2 ">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search</span>
                            </div>
                            <input type="text" v-model="filters.search" @input="fetchStudents()"
                                placeholder="Search with student ID" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="table-responsive-sm" v-if="data.length" style="height:400px;overflow-y: scroll;">
                    <table class="table table-bordered table-sm table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="2%">#</th>
                                <th width="35%">Student Information</th>
                                <th width="8%">Action <input v-if="!user_id" @change="setValue($event)" type="checkbox"
                                        value="1" class="tyle" /></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(stu, index) in data" :key="index">
                                <td>{{ index + 1 }}</td>
                                <td>
                                    <div class="widget-content p-0">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left mr-3">
                                                <img width="42" height="50" :src="stu.users.image" alt="" class="rounded" />
                                            </div>
                                            <div class="widget-content-left">
                                                <div class="widget-heading">
                                                    {{ stu.users.lname + " " + stu.users.fname + " " + stu.users.mname }}
                                                </div>
                                                <div class="widget-subheading">
                                                    {{ stu.users.sex }} {{ stu.users.dob }}
                                                </div>
                                            </div>
                                            <div class="widget-content-right" v-if="stu.users.user_id">
                                                <div class="badge badge-danger">{{ stu.users.user_id }}</div>
                                            </div>
                                        </div>
                                    </div>

                                </td>

                                <td>
                                    <input :value="stu.users.id" v-model="studentIds" type="checkbox" class="tyle">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                    <h4>No records found</h4>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button class="btn btn-success px-3" type="button" v-if="data.length" @click="makePayment()">Make
                    payment</button>

                <!-- <button  type="submit" class="btn btn-primary btn-sm" >Create</button> -->
            </div>
        </form>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    components: {
        VueElementLoading,
    },
    props: ['my_modal', 'activeSession', 'user_id'],
    data() {
        return {
            loading: false,
            form: {},
            studentIds: [],
            data: [],
            price: 1000,
            filters: {},
            trans_data: []
        }
    },
    computed: {
        allStudentIds() {
            return this.data.map(el => el.user_id);
        }
    },
    methods: {
        fetchStudents() {
            this.loading = true;
            axios.post('placement/all-students', { placed: true, notPaginated: true, activeSession: this.activeSession.id, filters: this.filters })
                .then(res => {
                    this.data = res.data;
                    this.loading = false;

                }).catch(err => {
                    this.loading = false;
                    toastr.error('Unable to fetch data please try again')

                }).finally(() => {
                    this.loading = false;

                })
        },
        setValue(d) {
            if (d.target.checked) this.studentIds = this.data.map(el => el.user_id)
            else {
                this.studentIds = []
            };
        },
        makePayment() {
            this.loading = true;
            axios
                .post("/ogsera/placement/transaction/create", { data: this.studentIds, price: this.price, session: this.activeSession.id })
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
                fee_bearer: "client",
                items: [
                    {
                        item: "Placement Payment",
                        unit_cost: this.trans_data.price,
                    },
                ],
                callback: function (response) {
                    $this.loading = true;
                    axios
                        .post("/ogsera/placement/transaction/create/response?transref=" + bulk_id)
                        .then((response) => {
                            $this.loading = false;
                            toastr["success"]("Payment succesful", "success");
                            $this.$emit('created');
                            $this.filters.search = ""
                            $this.fetchStudents()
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
        closeMe() {
            this.my_modal.hide("placemet-payment");
        },
    },
    mounted() {
        if (this.user_id != false) {
            this.filters.search = this.user_id
        }
        this.fetchStudents()
    }
}
</script>

<style>
.tyle {
    height: 18px !important;
    width: 18px !important;
}

.b {
    font-size: 18px !important;
}
</style>