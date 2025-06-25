<template>
    <div>
        <div class="p-3" style="background-color: #f9f9f9">
            <div class="row mt-4">
                <div class="col-md-7">
                    <div class="card chart-card d-flex flex-column mb-5">
                        <div class="chart-container flex-fill ml-1">
                            <BarChart
                                v-if="optionalAnalytics.length > 0"
                                :chartdata="chartData"
                                :options="chartOptions"
                            />
                            <div v-else>
                                <p class="text-center alert alert-info mt-3">
                                    No Data Available
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card table-card d-flex flex-column">
                        <table class="table ml-1">
                            <thead>
                                <tr>
                                    <th scope="col">Class</th>
                                    <th scope="col">Total Expected</th>
                                    <th scope="col">Total Paid</th>
                                    <th scope="col">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="item in optionalAnalytics"
                                    :key="item.class_name"
                                >
                                    <td>{{ item.class_name }}</td>
                                    <td>
                                        {{ item.total_expected | toCurrency }}
                                    </td>
                                    <td>{{ item.total_paid | toCurrency }}</td>
                                    <td>{{ item.balance | toCurrency }}</td>
                                </tr>
                                <tr v-if="optionalAnalytics.length === 0">
                                    <td
                                        colspan="4"
                                        class="text-center alert alert-info"
                                    >
                                        No data available
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="optionalAnalytics.length > 0">
                                <tr class="font-weight-bold">
                                    <td>Total</td>
                                    <td>{{ totalExpected | toCurrency }}</td>
                                    <td>{{ totalPaid | toCurrency }}</td>
                                    <td>{{ totalBalance | toCurrency }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import BarChart from "../../Bursary/NewPaymentList/ChartAnalytics.js";

export default {
    props: {
        my_modal: Object,
        filter: {
            type: Object,
        },
    },
    components: {
        BarChart,
    },
    computed: {
        chartData() {
            return {
                labels: this.optionalAnalytics.map((item) => item.class_name),
                datasets: [
                    {
                        label: "Total Expected",
                        backgroundColor: "#b6b5e7",
                        borderColor: "#404d67",
                        borderWidth: 1,
                        hoverBackgroundColor: "#4dc750",
                        hoverBorderColor: "#b6b5e7",
                        data: this.optionalAnalytics.map(
                            (item) => item.total_expected
                        ),
                    },
                    {
                        label: "Total Paid",
                        backgroundColor: "#d3fdc5",
                        borderColor: "#99fa7b",
                        borderWidth: 1,
                        hoverBackgroundColor: "#99fa7b",
                        hoverBorderColor: "#d3fdc5",
                        data: this.optionalAnalytics.map(
                            (item) => item.total_paid
                        ),
                    },
                    {
                        label: "Balance",
                        backgroundColor: "#f8b7b7",
                        borderColor: "#f44336",
                        borderWidth: 1,
                        hoverBackgroundColor: "#f44336",
                        hoverBorderColor: "#f8b7b7",
                        data: this.optionalAnalytics.map(
                            (item) => item.balance
                        ),
                    },
                ],
            };
        },
        totalExpected() {
            return this.optionalAnalytics.reduce(
                (sum, item) => sum + parseFloat(item.total_expected || 0),
                0
            );
        },
        totalPaid() {
            return this.optionalAnalytics.reduce(
                (sum, item) => sum + parseFloat(item.total_paid || 0),
                0
            );
        },
        totalBalance() {
            return this.optionalAnalytics.reduce(
                (sum, item) => sum + parseFloat(item.balance || 0),
                0
            );
        },
    },
    data() {
        return {
            optionalAnalytics: [],
            chartOptions: {
                responsive: true,
                scales: {
                    xAxes: [
                        {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45,
                            },
                        },
                    ],
                    yAxes: [
                        {
                            ticks: {
                                beginAtZero: true,
                                callback: function (value) {
                                    return "₦" + value.toLocaleString("en-NG");
                                },
                            },
                        },
                    ],
                },
                tooltips: {
                    callbacks: {
                        label: function (tooltipItem, data) {
                            let label =
                                data.datasets[tooltipItem.datasetIndex].label ||
                                "";
                            let value = tooltipItem.yLabel;
                            return `${label}: ₦${value.toLocaleString(
                                "en-NG"
                            )}`;
                        },
                    },
                },
            },
        };
    },
    filters: {
        toCurrency(value) {
            const num = parseFloat(value);
            if (!isNaN(num)) {
                return new Intl.NumberFormat("en-NG", {
                    style: "currency",
                    currency: "NGN",
                    minimumFractionDigits: 2,
                }).format(num);
            }
            return value;
        },
    },
    methods: {
        close() {
            this.$emit("close");
        },
        fetchOptionalAnalytics() {
            this.loading = true;
            axios
                .post("/bursary/fetch-optional-analytics", {
                    filters: this.filter,
                })
                .then((response) => {
                    this.optionalAnalytics = response.data.analytics;
                })
                .catch((error) => {
                    console.error(
                        "Error fetching optional analytics classes:",
                        error
                    );
                    this.optionalAnalytics = [];
                })
                .finally(() => {
                    this.loading = false;
                });
        },
    },
    mounted() {
        this.fetchOptionalAnalytics();
    },
};
</script>

<style scoped>
.card {
    display: flex;
    flex-direction: column;
}

.table-card {
    display: flex;
    flex-direction: column;
}

a.text-primary {
    text-decoration: none;
    font-weight: 500;
}

a.text-primary:hover {
    text-decoration: underline;
    color: #0056b3 !important;
}
</style>
