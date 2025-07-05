<template>
    <div>
        <div class="p-3" style="background-color: #f9f9f9">
            <div
                class="header-section d-flex justify-content-end align-items-center mb-3"
            >
                <button
                    class="btn btn-md btn-focus btn-custom"
                    type="button"
                    @click="generateOptionalAnalyticsExcel"
                >
                    <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                    <span>View In CSV Format</span>
                    <i
                        class="fa fa-spinner fa-pulse fa-fw"
                        v-if="showPrintExcelLoading"
                    ></i>
                </button>
            </div>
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
                                    :key="item.session + item.class_name"
                                >
                                    <td>{{ item.class_name }}</td>
                                    <td>
                                        {{ item.total_expected | toCurrency }}
                                    </td>
                                    <td>
                                        <a
                                            href="#"
                                            class="text-primary"
                                            @click.prevent="
                                                showBreakdown(
                                                    item.session,
                                                    'paid',
                                                    item.class_name
                                                )
                                            "
                                        >
                                            {{ item.total_paid | toCurrency }}
                                        </a>
                                    </td>
                                    <td>
                                        <a
                                            href="#"
                                            class="text-primary"
                                            @click.prevent="
                                                showBreakdown(
                                                    item.session,
                                                    'owed',
                                                    item.class_name
                                                )
                                            "
                                        >
                                            {{ item.balance | toCurrency }}
                                        </a>
                                    </td>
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
        <b-modal
            id="breakdown-modal"
            size="xl"
            :title="
                'Optional ' +
                (breakdownMetric === 'paid' ? 'Paid' : 'Owed') +
                ' Breakdown for ' +
                selectedSession
            "
            hide-footer
        >
            <template #modal-header="{ close }">
                <h5 class="modal-title">
                    {{
                        "Optional " +
                        (breakdownMetric === "paid" ? "Paid" : "Owed") +
                        " Breakdown for " +
                        selectedSession
                    }}
                </h5>
                <div class="header-button">
                    <button
                        class="btn btn-md btn-focus btn-custom"
                        type="button"
                        @click="generateOptionalBreakdownExcel"
                    >
                        <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                        <span>View In CSV Format</span>
                        <i
                            class="fa fa-spinner fa-pulse fa-fw"
                            v-if="showPrintExcelLoading"
                        ></i>
                    </button>
                    <button class="btn btn-link" @click="close">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </template>
            <div class="p-3">
                <VueElementLoading
                    :active="breakdownLoading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <div
                    v-for="term in breakdownData"
                    :key="term.term"
                    class="mb-4"
                >
                    <h5>{{ term.term }}</h5>
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Student Name</th>
                                <th>
                                    {{
                                        breakdownMetric === "paid"
                                            ? "Amount Paid"
                                            : "Amount Owed"
                                    }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(student, index) in term.students"
                                :key="index"
                            >
                                <td>{{ index + 1 }}</td>
                                <td>{{ student.name }}</td>
                                <td>
                                    {{
                                        (breakdownMetric === "paid"
                                            ? student.amount_paid
                                            : student.amount_owed) | toCurrency
                                    }}
                                </td>
                            </tr>
                            <tr v-if="!term.students.length">
                                <td colspan="2" class="text-center">
                                    No students owe for this term
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="!breakdownData.length" class="text-center">
                    No breakdown data available
                </div>
            </div>
        </b-modal>
    </div>
</template>

<script>
import BarChart from "../../Bursary/NewPaymentList/ChartAnalytics.js";
import VueElementLoading from "vue-element-loading";

export default {
    props: {
        my_modal: Object,
        filter: {
            type: Object,
        },
    },
    components: {
        VueElementLoading,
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
            loading: false,
            selectedSession: null,
            selectedClassName: null,
            optionalAnalytics: [],
            paidStudents: [], // Store paid_students from response
            owingStudents: [],
            breakdownData: [],
            breakdownLoading: false,
            breakdownMetric: "owed",
            showPrintExcelLoading: false,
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
                    this.paidStudents = response.data.paid_students;
                    this.owingStudents = response.data.owing_students;
                })
                .catch((error) => {
                    console.error(
                        "Error fetching optional analytics classes:",
                        error
                    );
                    this.optionalAnalytics = [];
                    this.paidStudents = [];
                    this.owingStudents = [];
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        showBreakdown(session, metric, class_name) {
            this.selectedSession = this.paidStudents[0]?.session_name || null;
            this.breakdownMetric = metric;
            this.selectedClassName = class_name;
            this.breakdownData = this.getBreakdownData(metric);
            this.$bvModal.show("breakdown-modal");
        },

        getBreakdownData(metric) {
            const dataSource =
                metric === "paid" ? this.paidStudents : this.owingStudents;
            const sessionData = dataSource.find(
                (item) => item.session_name === this.selectedSession
            );

            if (!sessionData) {
                return [];
            }

            return sessionData.term
                .map((term) => {
                    const filteredClasses = term.classes.filter((cls) =>
                        cls.arms.some((arm) => {
                            const fullClassName = `${
                                cls.class_name
                            } ${arm.arm_name.toUpperCase()}`;
                            return fullClassName === this.selectedClassName;
                        })
                    );

                    return {
                        term: term.term,
                        students: filteredClasses.flatMap((cls) =>
                            cls.arms
                                .filter((arm) => {
                                    const fullClassName = `${
                                        cls.class_name
                                    } ${arm.arm_name.toUpperCase()}`;
                                    return (
                                        fullClassName === this.selectedClassName
                                    );
                                })
                                .flatMap((arm) =>
                                    arm.students.map((student) => ({
                                        name: student.student_name,
                                        amount_paid: student.paid_amount || 0,
                                        amount_owed: student.balance || 0,
                                    }))
                                )
                        ),
                    };
                })
                .filter((term) => term.students.length > 0);
        },

        generateOptionalBreakdownExcel() {
            this.showPrintExcelLoading = true;
            const data = this.getBreakdownData(this.breakdownMetric);
            axios
                .post(
                    "/bursary/generate-optional-breakdown-excel",
                    {
                        filters: this.filter,
                        session: this.selectedSession,
                        metric: this.breakdownMetric,
                        data: data,
                    },
                    { responseType: "blob" }
                )
                .then((response) => {
                    const fileURL = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const fileLink = document.createElement("a");
                    fileLink.href = fileURL;
                    fileLink.setAttribute(
                        "download",
                        `Optional_${this.breakdownMetric}_Breakdown.csv`
                    );
                    document.body.appendChild(fileLink);
                    fileLink.click();
                    document.body.removeChild(fileLink);
                    window.URL.revokeObjectURL(fileURL);
                })
                .catch((error) => {
                    console.error("Error generating breakdown CSV:", error);
                    this.$bvToast.toast(
                        "Failed to generate breakdown CSV file",
                        {
                            title: "Error",
                            variant: "danger",
                            solid: true,
                        }
                    );
                })
                .finally(() => {
                    this.showPrintExcelLoading = false;
                });
        },

        generateOptionalAnalyticsExcel() {
            this.showPrintExcelLoading = true;
            axios
                .post(
                    "/bursary/generate-optional-analytics-excel",
                    {
                        filters: this.filter,
                        analytics: this.optionalAnalytics,
                        paid_students: this.paidStudents,
                        owing_students: this.owingStudents,
                    },
                    { responseType: "blob" }
                )
                .then((response) => {
                    const fileURL = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const fileLink = document.createElement("a");
                    fileLink.href = fileURL;
                    fileLink.setAttribute("download", "Optional_Analytics.csv");
                    document.body.appendChild(fileLink);
                    fileLink.click();
                    document.body.removeChild(fileLink);
                    window.URL.revokeObjectURL(fileURL);
                })
                .catch((error) => {
                    console.error("Error generating CSV:", error);
                    this.$bvToast.toast("Failed to generate CSV file", {
                        title: "Error",
                        variant: "danger",
                        solid: true,
                    });
                })
                .finally(() => {
                    this.showPrintExcelLoading = false;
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

.header-section {
    height: 50px;
    padding: 0 15px;
}

.btn-custom {
    min-width: 180px;
    max-width: 220px;
    white-space: nowrap;
}

.header-button {
    display: flex;
    align-items: center;
    gap: 10px;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
}

.d-flex.justify-content-end {
    display: flex;
    justify-content: flex-end;
    width: auto;
    margin-bottom: 1rem;
}
</style>
