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

                            <!-- <BarChart :chartdata="chartData" :options="chartOptions" /> -->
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
                                    <th scope="col">Sessions</th>
                                    <th scope="col">Total Expected</th>
                                    <th scope="col">Class</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in outstandingData" :key="item.session + item.class">
                                    <td>{{ item.session }}</td>
                                    <td>
                                        <a href="#" class="text-primary" @click.prevent="showBreakdown(item.session)">
                                            {{ item.total_expected | toCurrency }}
                                        </a>
                                    </td>
                                    <td>{{ item.class }}</td>
                                </tr>
                                <tr v-if="!outstandingData.length">
                                    <td colspan="3" class="text-center">No data available</td>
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
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Student Name</th>
                                <th>Amount Owed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(student, index) in term.students" :key="index">
                                <td>{{ index + 1 }}</td>
                                <td>{{ student.name }}</td>
                                <td>{{ student.amount_owed | toCurrency }}</td>
                            </tr>
                            <tr v-if="!term.students.length">
                                <td colspan="2" class="text-center">No students owe for this term</td>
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
import BarChart from '../../Bursary/NewPaymentList/ChartAnalytics.js';
import VueElementLoading from 'vue-element-loading';

export default {
    components: {
        BarChart,
        VueElementLoading,
    },
    props: {
        my_modal: Object, // BootstrapVue modal instance
        filter: Object, // Filters from parent component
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
                        label: 'Outstanding',
                        backgroundColor: '#d3fdc5',
                        borderColor: '#99fa7b',
                        borderWidth: 1,
                        hoverBackgroundColor: '#99fa7b',
                        hoverBorderColor: '#d3fdc5',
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
            deep: true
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
            const encodedSession = encodeURIComponent(this.selectedSession); // Encode session (e.g., 2022/2023 -> 2022%2F2023)
            console.log('Session:', this.selectedSession, 'Encoded:', encodedSession, 838);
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
                    this.outstandingData = response.data.data;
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
            const encodedSession = encodeURIComponent(this.selectedSession); // Encode session (e.g., 2022/2023 -> 2022%2F2023)
            axios
                .post(`/bursary/outstanding-breakdown/${encodedSession}`, { filters: this.filter })
                .then((response) => {
                    this.breakdownData = response.data.data;
                })
                .catch((error) => {
                    toastr.error('Failed to load breakdown data', {
                    });
                })
                .finally(() => {
                    this.breakdownLoading = false;
                });
        },
        updateChartData() {
            if (!this.outstandingData || !this.outstandingData.length) {
                this.chartData = { labels: [], datasets: [] };
                toastr.info('No data available for the chart', {
                });
                return;
            }

            const sessions = [...new Set(this.outstandingData.map(item => item.session))];
            const datasets = [{
                label: 'Total Expected',
                data: sessions.map(session => {
                    const total = this.outstandingData
                        .filter(item => item.session === session)
                        .reduce((sum, item) => sum + (parseFloat(item.total_expected) || 0), 0);
                    return total;
                }),
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }];

            this.chartData = {
                labels: sessions,
                datasets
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
        // Refresh data when modal is shown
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

/* Style the button to prevent it from stretching */
.btn-custom {
    min-width: 180px;
    /* Prevent button from shrinking too much */
    max-width: 220px;
    /* Prevent button from stretching too wide */
    white-space: nowrap;
    /* Keep button text on one line */
}

/* Style for the modal header button */
.header-button {
    display: flex;
    align-items: center;
    gap: 10px;
    /* Space between the CSV button and close button */
}

/* Ensure the modal header aligns buttons correctly */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
}

/* Override any BootstrapVue styles causing the button to stretch */
.d-flex.justify-content-end {
    display: flex;
    justify-content: flex-end;
    width: auto;
    /* Prevent stretching */
    margin-bottom: 1rem;
}
</style>
