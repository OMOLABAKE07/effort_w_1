<template>
    <div class="card-body">
        <VueElementLoading :active="createSubscriptionLoading" spinner="line-scale" color="var(--primary)" />

        <div class="row p-1">

            <!-- <div class="input-group mt-2 mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Select Session</span>
                </div>
                <select class="form-control custom-select" v-model="form.session_id" @change="getTerm(form.session_id)">
                    <option value>-- Select Session --</option>
                    <option v-for="ses in session" :key="ses.id" :value="ses.id">{{ ses.sesname }}</option>
                </select>
            </div> -->



            <!-- <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="termLoading">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span class="input-group-text" v-else>Select Term</span>
                </div>
                <select class="form-control custom-select" v-model="form.term_id">
                    <option value>-- Select Term --</option>
                    <option v-for="t in term" :key="t.id" :value="t.id">{{ t.term_name }}</option>
                </select>
            </div> -->


            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="termLoading">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span class="input-group-text" v-else>Transaction Ref. No.</span>
                </div>
                <input type="text" class="form-control" v-model="form.trans_ref_no" name="name" required />
            </div>

            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="termLoading">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span class="input-group-text" v-else>Bank Ref. No.</span>
                </div>
                <input type="text" class="form-control" v-model="form.bank_ref_no" name="name" required />

            </div>

            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="termLoading">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span class="input-group-text" v-else>Bank Pay Date</span>
                </div>
                <input type="date" class="form-control" v-model="form.bank_pay_date" name="name" required />

            </div>

            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="termLoading">
                        <i class="fa fa-spinner fa-spin"></i>
                    </span>
                    <span class="input-group-text" v-else>Bank Amount</span>
                </div>
                <input type="text" class="form-control" v-model="form.bank_amount" name="name" required />

            </div>

            <div class="btn-actions-pane-right text-right justify-content-right text-capitalize actions-icon-btn">
                <button class="btn btn-primary float-right" type="button" @click="createSubscription()">

                    <span>Proceed</span>
                </button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
            </div>

        </div>


    </div>
</template>  
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
export default {
    props: {
        my_modal: Object,
        subschid: Number,
    },
    components: {
        VueElementLoading,
    },
    data() {
        return {
            loading_a: false,
            createSubscriptionLoading: false,
            planActionLoading_a: false,
            planAction_a: true,
            termLoading: false,
            session: {},
            term: {},
            form: new Form({
                // session_id: "",
                // term_id: "",
                trans_ref_no: "",
                bank_ref_no: "",
                bank_pay_date: "",
                bank_amount: "",
            }),
        };
    },
    filters: {
        toNumber(value) {
            return Number(value).toLocaleString();
        },
    },
    methods: {



        createSubscription() {
            this.createSubscriptionLoading = true;

            this.form
                .post("/agent/pay_cash_subscription/create")
                .then(({ data }) => {
                    this.createSubscriptionLoading = false;
                    if (data.success) { // Check for a success property in the response
                        this.getMessage(data.success);
                    }
                    this.$emit("getPayCashSubscription");
                    this.closeMe();
                })
                .catch((error) => {
                    this.createSubscriptionLoading = false;
                    if (error.response && error.response.status === 409) { // Check if error.response is available
                        this.getMessage(error.response.data.error);
                    } else {
                        // Handle other errors here
                    }
                });
        },

        getMessage(errorMessage) {
            this.$swal("Error", errorMessage, "error");
        },

        getMessage(message) {
            this.$swal("Success", message, "success"); // Set "success" as the type
        },


        closeMe() {
            this.my_modal.hide("create-transaction");
        },
    },
    created() {
        // this.getActiveSessions();
    },
};
</script>