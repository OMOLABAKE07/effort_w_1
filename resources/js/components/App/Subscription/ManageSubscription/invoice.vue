<template>
    <div class="container">
        <vue-easy-print tableShow ref="easyPrint">
            <!-- <div>
                <p>Bill To</p>
            </div>
            <div>
                <h4>Anthony White Bridge Academy</h4>
            </div>
            <div>
                <p>Plot 30-40 Adetutu Avenue Off Ofada Road Loburo,<br>
                    Mowe,Ogun State <br>
                    01 <br>
                    (+234)-8033068757 <br>
                    <small>info@anthonywhitebridgeacademy.com</small>
                </p>
            </div> -->
            <div class="mt-2">
                <print-header />
            </div>

            <table class="table1">
                <tr>
                    <th class="baby">DESCRIPTION</th>
                    <th class="baby">RATE (&#8358;)</th>
                    <th class="baby">QTY</th>
                    <th class="baby">Discount (&#8358;)</th>
                    <th class="baby">AMOUNT (&#8358;)</th>
                </tr>
                <tr>
                    <td class="td1"><b>Wedu school portal ({{ subscription?.my_plans?.display_name }} {{
                        subscription?.my_plans.plan.data | getLimit }} Students)
                            <br> Subscription Fee ({{ subscription?.sessions?.sesname }} {{
                        subscription?.terms?.term_name
                    }})</b>
                    </td>
                    <td class="td1">{{ subscription?.amount | toNumber }}</td>
                    <td class="td1">1</td>
                    <td class="td1">{{ (subscription?.amount * subscription?.discount) / 100 | toNumber }}</td>
                    <td class="td1">{{ (subscription?.amount - (subscription?.amount * subscription?.discount) / 100) |
                        toNumber }} </td>
                    <!-- <td class="td1">{{subscription.amount - subscription.discount | toNumber}} </td> -->
                </tr>
                <tr>
                    <td class="td1"><b>Deployment/Training Fee Account Details:</b></td>
                    <td class="td1"></td>
                    <td class="td1"></td>
                </tr>
                <tr>
                    <td class="td1"><b>Account Number: </b> 0123940564</td>
                    <td class="td1"></td>
                    <td class="td1"></td>
                </tr>
                <tr>
                    <td class="td1"><b>Account Name: </b> EduTAMS</td>
                    <td class="td1"></td>
                    <td class="td1"></td>
                </tr>
                <tr>
                    <td class="td1"><b>Bank: </b> Wema Bank</td>
                    <td class="td1"></td>
                    <td class="td1"></td>
                </tr>
            </table>
            <hr>
            <div class="row">
                <div class="col-6 col-sm-6 mt-2 md-2">
                    <img src="http://wedu.test/webassets2/img/partners/wema-logo-text.png" alt="image" width="30%">
                </div>
                <div class="col-6 col-sm-6">
                    <table style="width: 100%;">
                        <tbody>
                            <tr>
                                <th>SUBTOTAL</th>
                                <td class=" float-right">&#8358; {{ subtotal | toNumber }}</td>
                            </tr>
                            <tr>
                                <th>TRANSACTION CHARGE</th>
                                <td class=" float-right">&#8358; {{ charge }}.00</td>
                            </tr>
                            <tr class="baby">
                                <th>TOTAL</th>
                                <td class=" float-right">&#8358; {{ total | toNumber }}</td>
                            </tr>
                            <!-- <tr class="baby">
                                    <th>BALANCE DUE</th>
                                    <td class=" float-right">&#8358; {{subscription.amount - subscription.discount + 500 | toNumber}}</td>
                                </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
        </vue-easy-print>
        <div class="text-center mt-5">
            <button class="btn btn-success" @click="printDemo"> <i class="pe-7s-print"></i> Print Invoice</button>
        </div>
    </div>
</template>
<script>
import PrintHeader from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";

export default {
    components: {
        "print-header": PrintHeader,
        'vue-easy-print': vueEasyPrint,
    },
    props: {
        my_modal: Object,
        subscription: Object
    },
    filters: {
        getLimit(value) {
            var limit = JSON.parse(value);
            return limit.students_limit;
        },
        toNumber(value) {
            return Number(value).toLocaleString();
        },
    },
    data() {
        return {
            subtotal: 0,
            charge: 0,
            total: 0,
        }
    },
    methods: {
        calc() {
            this.subtotal = this.subscription?.amount - (this.subscription?.amount * this.subscription?.discount) / 100;
            var charges = this.subtotal > 0 ? (this.subtotal / 100) + 100 : 0;
            this.charge = charges > 500 ? 500 : charges
            this.total = this.subtotal + this.charge;
        },
        printDemo() {
            this.$refs.easyPrint.print();
        },
    },
    mounted: function () {
        console.log(this.subscription);
        this.calc();
    },
};
</script>

<style scoped>
.baby {
    border-top: 1px solid black;
    border-bottom: 1px solid black;
    padding-top: 10px;
    padding-bottom: 10px;
}

.table1 {
    width: 100%;
}

.td1 {
    padding-top: 10px;
}

.border {
    border-top: 1px solid black;
}
</style>
