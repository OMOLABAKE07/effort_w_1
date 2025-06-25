<template>
    <div>
        <div class="p-3" style="background-color: #f9f9f9">
            <div class="row mt-4">
                <div class="col-md-7">
                    <div class="card chart-card d-flex flex-column mb-5">
                        <div class="chart-container flex-fill ml-1">
                            <BarChart
                                v-if="chartData.labels.length > 0"
                                :chartdata="chartData"
                                :options="chartOptions"
                                ref="barChart"
                            />
                            <div v-else class="alert alert-warning text-center p-3">
                                No data available for chart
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
                            <tbody >
                                <tr v-for="item in analyticsData" :key="item.class_name">
                                    <td>{{ item.class_name }}</td>
                                    <td>{{ formatNumber(item.total_expected) }}</td>
                                    <td>{{ formatNumber(item.total_paid) }}</td>
                                    <td>{{ formatNumber(item.balance) }}</td>
                                </tr>
                                <tr v-if="analyticsData.length > 0"  class="total-row">
                                    <td><strong>Total</strong></td>
                                    <td><strong>{{ formatNumber(totals.total_expected) }}</strong></td>
                                    <td><strong>{{ formatNumber(totals.total_paid) }}</strong></td>
                                    <td><strong>{{ formatNumber(totals.balance) }}</strong></td>
                                </tr>
                            <tr v-else class="alert alert-warning text-center p-3">
                                <td colspan="4">No data available for chart</td>
                            </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import BarChart from '../../Bursary/NewPaymentList/ChartAnalytics.js';

export default {
    components: {
        BarChart,
    },
    props: {
        filter: Object,
    },
    data() {
        return {
            analyticsData: [],
            chartData: {
                labels: [],
                datasets: [
                    {
                        label: 'Total Expected',
                        backgroundColor: '#b6b5e7',
                        borderColor: '#404d67',
                        borderWidth: 1,
                        hoverBackgroundColor: '#4dc750',
                        hoverBorderColor: '#b6b5e7',
                        data: [],
                    },
                    {
                        label: 'Total Paid',
                        backgroundColor: '#d3fdc5',
                        borderColor: '#99fa7b',
                        borderWidth: 1,
                        hoverBackgroundColor: '#99fa7b',
                        hoverBorderColor: '#d3fdc5',
                        data: [],
                    },
                    {
                        label: 'Balance',
                        backgroundColor: '#f8b7b7',
                        borderColor: '#f44336',
                        borderWidth: 1,
                        hoverBackgroundColor: '#f44336',
                        hoverBorderColor: '#f8b7b7',
                        data: [],
                    },
                ],
            },
            chartOptions: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                        },
                    },
                    y: {
                        ticks: {
                            beginAtZero: true,
                            callback: function (value) {
                                return value.toLocaleString();
                            },
                        },
                    },
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return `${context.dataset.label}: ${context.raw.toLocaleString()}`;
                            },
                        },
                    },
                },
            },
        };
    },
    computed: {
        totals() {
            return this.analyticsData.reduce(
                (acc, item) => ({
                    total_expected: acc.total_expected + (item.total_expected || 0),
                    total_paid: acc.total_paid + (item.total_paid || 0),
                    balance: acc.balance + (item.balance || 0),
                }),
                { total_expected: 0, total_paid: 0, balance: 0 }
            );
        },
    },
    methods: {
        fetchCompulsoryAnalytics() {
            console.log('Sending filters:', this.filter);
            axios
                .post(this.$route('bursary.compulsory_analytics'), { filters: this.filter })
                .then((response) => {
                    console.log('Analytics response:', response.data);
                    this.analyticsData = response.data.analytics || [];

                    // Update chart data
                    this.chartData = {
                        ...this.chartData,
                        labels: this.analyticsData.map((item) => item.class_name),
                        datasets: [
                            {
                                ...this.chartData.datasets[0],
                                data: this.analyticsData.map((item) => item.total_expected),
                            },
                            {
                                ...this.chartData.datasets[1],
                                data: this.analyticsData.map((item) => item.total_paid),
                            },
                            {
                                ...this.chartData.datasets[2],
                                data: this.analyticsData.map((item) => item.balance),
                            },
                        ],
                    };

                    // Force chart update
                    this.$nextTick(() => {
                        if (this.$refs.barChart) {
                            console.log('Updating chart with data:', this.chartData);
                            this.$refs.barChart.renderChart(this.chartData, this.chartOptions);
                        } else {
                            console.error('BarChart ref not found');
                        }
                    });
                })
                .catch((error) => {
                    console.error('Error fetching analytics:', error.response ? error.response.data : error.message);
                });
        },
        formatNumber(value) {
            return value ? value.toLocaleString() : '0';
        },
    },
    mounted() {
        console.log('Component mounted');
        this.fetchCompulsoryAnalytics();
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

.chart-card {
    min-height: 400px;
}

.chart-container {
    position: relative;
    height: 100%;
    width: 100%;
    min-height: 300px;
}

.total-row {
    font-weight: bold;
    background-color: #f0f0f0;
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
