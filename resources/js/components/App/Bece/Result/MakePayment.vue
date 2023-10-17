<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-body shadow-none">
            <div class="alert alert-info">
                <h5><b>NOTE:</b> This is a paid service!</h5>
                <p style="margin-bottom: 0 !important">You are to pay <b class="text-danger">₦{{ price }}</b> per Applicant
                </p>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-aside mr-2 align-self-start">
                                    <span class="b-avatar badge-light-info rounded-circle"
                                        style="width: 48px; height: 48px;">
                                        <span class="b-avatar-custom">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                <!-- <circle cx="12" cy="7" r="4"></circle> -->
                                            </svg>
                                        </span><!---->
                                    </span>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0"> {{ applicants.length }} </h4>
                                    <p class="card-text font-small-3 mb-0"> Applicants </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-aside mr-2 align-self-start">
                                    <span class="b-avatar badge-light-primary rounded-circle"
                                        style="width: 48px; height: 48px;">
                                        <span class="b-avatar-custom">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-credit-card">
                                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                                <line x1="1" y1="10" x2="23" y2="10"></line>
                                            </svg>
                                        </span><!---->
                                    </span>
                                </div>
                                <div class="media-body my-auto">
                                    <h4 class="font-weight-bolder mb-0"> ₦{{ Math.floor(price *
                                        applicants.length).toLocaleString() }} </h4>
                                    <p class="card-text font-small-3 mb-0"> Price </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button class="btn btn-success px-3" type="button" v-if="applicants.length" @click="makePayment()">Make
                payment</button>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    components: {
        VueElementLoading,
    },
    props: ['my_modal', 'applicants'],
    data() {
        return {
            loading: false,
            price: this.$page.app.bece_result_pay
        }
    },

    methods: {
        makePayment() {
            this.loading = true;
            axios
                .post("/ogsera/bece/result/transaction/create", { data: this.applicants, price: this.price })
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
                        item: "BECE Result fetch",
                        unit_cost: this.trans_data.price,
                        revenue_head_code: this.trans_data.revenue_code,
                        quantity: 1
                    },
                ],
                callback: function (response) {
                    $this.loading = true;
                    axios
                        .post("/ogsera/bece/result/transaction/create/response?transref=" + bulk_id)
                        .then((response) => {
                            $this.loading = false;
                            toastr["success"]("Payment succesful", "success");
                            $this.closeMe()
                            location.reload()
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
            this.my_modal.hide("make-payment");
        },
    },
    mounted() {
    }
}
</script>

<style>
.media {
    display: flex;
    -webkit-box-align: start;
    align-items: flex-start;
}

.media-aside {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
}

.b-avatar.badge-light-info {
    background-color: rgba(0, 207, 232, .12);
}

.b-avatar.badge-light-info {
    color: #00cfe8;
}

.b-avatar.badge-light-primary {
    background-color: rgba(115, 103, 240, .12);
}

.b-avatar.badge-light-primary {
    color: #7367f0;
}

.b-avatar {
    font-size: .857rem;
    font-weight: 600;
    color: #fff;
    display: inline-flex;
    -webkit-box-align: center;
    align-items: center;
    -webkit-box-pack: center;
    justify-content: center;
    vertical-align: middle;
    line-height: 1;
    max-width: 100%;
    overflow: visible;
    position: relative;
    transition: color .15s ease-in-out, background-color .15s ease-in-out, box-shadow .15s ease-in-out, -webkit-box-shadow .15s ease-in-out;
}

.b-avatar .b-avatar-custom,
.b-avatar .b-avatar-img,
.b-avatar .b-avatar-text {
    width: 100%;
    height: 100%;
    overflow: hidden;
    display: flex;
    -webkit-box-pack: center;
    justify-content: center;
    -webkit-box-align: center;
    align-items: center;
}
</style>
