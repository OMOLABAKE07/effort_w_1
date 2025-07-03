<template>
    <div>
        <div class="p-3" style="background-color: #f9f9f9">
            <div class="header-section d-flex justify-content-end align-items-center mb-3">
                <button class="btn btn-md btn-focus btn-custom" type="button" @click="generateOustandingAnalyticsExcel">
                    <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                    <span>View In CSV Format</span>
                    <i class="fa fa-spinner fa-pulse fa-fw" v-if="showPrintExcelLoading"></i>
                </button>
            </div>
            <div class="row mt-4">
                <div class="col-md-7">
                    <div class="card chart-card d-flex flex-column mb-5">
                        <div class="chart-container flex-fill ml-1">
                            <BarChart v-if="chartData.labels.length" :chartdata="chartData" :options="chartOptions" />
                            <div v-else class="text-center p-3">No data available for chart</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card table-card d-flex flex-column">
                        <table class="table ml-1">
                            <thead>
                                <tr>
                                    <th scope="col">Session</th>
                                    <th scope="col">Outstanding Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in outstandingData" :key="item.session">
                                    <td>{{ item.session }}</td>
                                    <td>
                                        <a href="#" class="text-primary" @click.prevent="showBreakdown(item.session)">
                                            {{ item.balance | toCurrency }}
                                        </a>
                                    </td>
                                </tr>
                                <tr v-if="!outstandingData.length">
                                    <td colspan="2" class="text-center">No data available</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <b-modal id="breakdown-modal" size="xl" :title="'Outstanding Breakdown for ' + selectedSession" hide-footer>
            <template #modal-header="{ close }">
                <h5 class="modal-title">{{ 'Outstanding Breakdown for ' + selectedSession }}</h5>
                <div class="header-button">
                    <button class="btn btn-md btn-focus btn-custom" type="button"
                        @click="generateOutstandingBreakdownExcel">
                        <i class="fa fa-file-excel-o mr-2" aria-hidden="true" />
                        <span>View In CSV Format</span>
                        <i class="fa fa-spinner fa-pulse fa-fw" v-if="showPrintExcelLoading"></i>
                    </button>
                    <button class="btn btn-link" @click="close">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </template>
            <div class="p-3">
                <VueElementLoading :active="breakdownLoading" spinner="line-scale" color="var(--primary)" />
                <div v-for="term in breakdownData" :key="term.term" class="mb-4">
                    <h5>{{ term.term }}</h5>
                    <div v-for="classItem in term.classes" :key="classItem.class_name" class="mb-3">
                        <h6>{{ classItem.class_name }}</h6>
                        <div v-for="arm in classItem.arms" :key="arm.arm_name" class="mb-2">
                            <h6 class="ml-2">{{ arm.arm_name }}</h6>
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Student Name</th>
                                        <th>Amount Owed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(student, index) in arm.students" :key="index">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ student.name }}</td>
                                        <td>{{ student.amount_owed | toCurrency }}</td>
                                    </tr>
                                    <tr v-if="!arm.students || !arm.students.length">
                                        <td colspan="3" class="text-center">No students owe for this arm</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div v-if="!term.classes || !term.classes.length" class="text-center">
                        No classes available for this term
                    </div>
                </div>
                <div v-if="!breakdownData.length" class="text-center">
                    No breakdown data available
                </div>
            </div>
        </b-modal>
    </div>
</template>

<script>
import BarChart from '../../Bursary/NewPaymentList/ChartAnalytics.js';
import VueElementLoading from 'vue-element-loading';

export default {
    components: {
        BarChart,
        VueElementLoading,
    },
    props: {
        my_modal: Object,
        filter: Object,
    },
    data() {
        return {
            loading: false,
            breakdownLoading: false,
            outstandingData: [],
            breakdownData: [],
            selectedSession: null,
            showPrintExcelLoading: false,
            chartData: {
                labels: [],
                datasets: [
                    {
                        label: 'Outstanding Balance',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(75, 192, 192, 0.4)',
                        hoverBorderColor: 'rgba(75, 192, 192, 1)',
                        data: [],
                    },
                ],
            },
            chartOptions: {
                responsive: true,
                scales: {
                    xAxes: [{
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                        },
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            callback: function (value) {
                                return new Intl.NumberFormat('en-NG', {
                                    style: 'currency',
                                    currency: 'NGN',
                                    minimumFractionDigits: 0,
                                }).format(value);
                            },
                        },
                    }],
                },
            },
        };
    },
    filters: {
        toCurrency(value) {
            const num = parseFloat(value);
            if (!isNaN(num)) {
                return new Intl.NumberFormat('en-NG', {
                    style: 'currency',
                    currency: 'NGN',
                    minimumFractionDigits: 2,
                }).format(num);
            }
            return value;
        },
    },
    watch: {
        chartData: {
            handler(newData) {
                if (this.chartInstance) {
                    this.chartInstance.data = newData;
                    this.chartInstance.update();
                }
            },
            deep: true,
        },
        filter: {
            handler() {
                this.fetchOutstandingAnalytics();
            },
            deep: true,
        },
    },
    methods: {
        generateOutstandingBreakdownExcel() {
            this.showPrintExcelLoading = true;
            const encodedSession = encodeURIComponent(this.selectedSession);
            axios
                .post(`/bursary/outstanding-breakdown-excel/${encodedSession}`, { filters: this.filter }, { responseType: 'blob' })
                .then((response) => {
                    const fileURL = window.URL.createObjectURL(new Blob([response.data]));
                    const fileLink = document.createElement('a');
                    fileLink.href = fileURL;
                    fileLink.setAttribute('download', `Outstanding_Breakdown_${this.selectedSession.replace('/', '_')}.csv`);
                    document.body.appendChild(fileLink);
                    fileLink.click();
                    document.body.removeChild(fileLink);
                    window.URL.revokeObjectURL(fileURL);
                })
                .catch((error) => {
                    console.error('Error generating CSV:', error);
                    this.$bvToast.toast('Failed to generate CSV file', {
                        title: 'Error',
                        variant: 'danger',
                        solid: true,
                    });
                })
                .finally(() => {
                    this.showPrintExcelLoading = false;
                });
        },
        fetchOutstandingAnalytics() {
            this.loading = true;
            axios
                .post('/bursary/outstanding-analytics', { filters: this.filter })
                .then((response) => {
                    this.outstandingData = response.data.analytics || [];
                    this.updateChartData();
                })
                .catch((error) => {
                    console.error('Error fetching analytics:', error.response ? error.response.data : error);
                    this.$bvToast.toast('Failed to load analytics data', {
                        title: 'Error',
                        variant: 'danger',
                        solid: true,
                    });
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        showBreakdown(session) {
            this.selectedSession = session;
            this.fetchBreakdownData();
            this.$bvModal.show('breakdown-modal');
        },
        fetchBreakdownData() {
            this.breakdownLoading = true;
            const encodedSession = encodeURIComponent(this.selectedSession);
            axios
                .post(`/bursary/outstanding-breakdown/${encodedSession}`, { filters: this.filter })
                .then((response) => {
                    this.breakdownData = response.data.data || [];
                })
                .catch((error) => {
                    console.error('Error fetching breakdown data:', error.response ? error.response.data : error);
                    this.$bvToast.toast('Failed to load breakdown data', {
                        title: 'Error',
                        variant: 'danger',
                        solid: true,
                    });
                })
                .finally(() => {
                    this.breakdownLoading = false;
                });
        },
        updateChartData() {
            if (!this.outstandingData || !this.outstandingData.length) {
                this.chartData = { labels: [], datasets: [] };
                this.$bvToast.toast('No data available for the chart', {
                    title: 'Info',
                    variant: 'info',
                    solid: true,
                });
                return;
            }

            const sessions = this.outstandingData.map(item => item.session);
            const balances = this.outstandingData.map(item => item.balance);

            this.chartData = {
                labels: sessions,
                datasets: [
                    {
                        label: 'Outstanding Balance',
                        data: balances,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(75, 192, 192, 0.4)',
                        hoverBorderColor: 'rgba(75, 192, 192, 1)',
                    },
                ],
            };
        },
        generateOustandingAnalyticsExcel() {
            this.showPrintExcelLoading = true;
            axios
                .post('/bursary/generate-outstanding-analytics-excel', { filters: this.filter }, { responseType: 'blob' })
                .then((response) => {
                    const fileURL = window.URL.createObjectURL(new Blob([response.data]));
                    const fileLink = document.createElement('a');
                    fileLink.href = fileURL;
                    fileLink.setAttribute('download', 'Outstanding_Analytics.csv');
                    document.body.appendChild(fileLink);
                    fileLink.click();
                    document.body.removeChild(fileLink);
                    window.URL.revokeObjectURL(fileURL);
                })
                .catch((error) => {
                    console.error('Error generating CSV:', error);
                    this.$bvToast.toast('Failed to generate CSV file', {
                        title: 'Error',
                        variant: 'danger',
                        solid: true,
                    });
                })
                .finally(() => {
                    this.showPrintExcelLoading = false;
                });
        },
    },
    mounted() {
        this.fetchOutstandingAnalytics();
        this.$root.$on('bv::modal::shown', (bvEvent, modalId) => {
            if (modalId === 'view-outstanding') {
                this.fetchOutstandingAnalytics();
            }
        });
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
