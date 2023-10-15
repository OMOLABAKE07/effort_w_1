<template>
    <div>
        <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="editTransaction">

            <div class="row p-3 mb-3 mt-3">
                <!-- <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="instLoading">
                            <i class="fa fa-spinner fa-spin"></i>
                        </span>
                        <span class="input-group-text" v-else>Transaction Ref. No.</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.trans_bulk_id" name="name" required />
                </div> -->

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="instLoading">
                            <i class="fa fa-spinner fa-spin"></i>
                        </span>
                        <span class="input-group-text" v-else>Bank Ref. No.</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.bank_ref_no" name="name" required />

                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="instLoading">
                            <i class="fa fa-spinner fa-spin"></i>
                        </span>
                        <span class="input-group-text" v-else>Bank Pay Date</span>
                    </div>
                    <input type="date" class="form-control" v-model="form.bank_pay_date" name="name" required />

                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="instLoading">
                            <i class="fa fa-spinner fa-spin"></i>
                        </span>
                        <span class="input-group-text" v-else>Bank Amount</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.bank_paid_amount" name="name" required />

                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary btn-sm  float-right">Save</button>
                    <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
                </div>
            </div>

        </form>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import { text } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

export default {
    props: {
        my_modal: Object,
        transaction: {},

    },
    components: {
        VueElementLoading,
    },
    layout: (h, page) => h(Main, [page]),

    data: function () {
        return {
            form: new Form(
                this.transaction,
            ),
            instLoading: false,

        }
    },

    methods: {


        //function to edit subject
        editTransaction() {
            this.instLoading = true;
            this.form
                .post("/agent/pay_cash_subscription/edit")
                .then(({ data }) => {
                    this.$emit("getPayCashSubscription");
                    this.instLoading = false;
                    this.closeMe();
                    if (data.success) { // Check for a success property in the response
                        this.getMessage(data.success);
                    }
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
        closeMe() {
            this.$bvModal.hide("edit-transaction");
        },

        getMessage(errorMessage) {
            this.$swal("Error", errorMessage, "error");
        },

        getMessage(message) {
            this.$swal("Success", message, "success"); // Set "success" as the type
        },
    },

    mounted() {
    },
};
</script>
