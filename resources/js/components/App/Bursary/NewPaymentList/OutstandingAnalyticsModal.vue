<template>
    <div>
        <div class="p-3" style="background-color: #f9f9f9">
            <div class="row mt-4">
                <div class="col-md-7">
                    <div class="card chart-card d-flex flex-column mb-5">
                        <div class="chart-container flex-fill ml-1">

                            <BarChart :chartdata="chartData" :options="chartOptions" />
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
                                    <th scope="col">Total Paid</th>
                                    <th scope="col">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                   
                                    <td>2021/2022</td>
                                    <td>15,800</td>
                                    <td>65,000</td>
                                    <td>65,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>
                                    <td>5,678</td>
                                    <td>5,678</td>
                                    <td>5,678</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>
                                    <td>5,678</td>
                                    <td>5,678</td>
                                    <td>67,678</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>45,678</td>
                                    <td>39,854</td>
                                    <td>9,854</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>35,678</td>
                                    <td>23,456</td>
                                    <td>11,456</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>34,567</td>
                                    <td>23,000</td>
                                    <td>14,567</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>123,478</td>
                                    <td>89,500</td>
                                    <td>27,098</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>45,000</td>
                                    <td>23,000</td>
                                    <td>22,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>50,000</td>
                                    <td>28,000</td>
                                    <td>22,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>50,000</td>
                                    <td>28,000</td>
                                    <td>22,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>50,000</td>
                                    <td>28,000</td>
                                    <td>22,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>25,000</td>
                                    <td>20,000</td>
                                    <td>5,000</td>

                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>40,000</td>
                                    <td>30,000</td>
                                    <td>10,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                    <td>30,000</td>
                                    <td>23,000</td>
                                    <td>7,000</td>
                                </tr>
                                <tr>
                                    <td>2021/2022</td>

                                 <td>27,000</td>
                                    <td>22,000</td>
                                    <td>5,000</td>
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
    data() {
        return {
            chartData: {
                labels: [
                    "2021/2022",
                    "2022/2023",
                    "2023/2024",
                    "2024/2025",
                    "2025/2026",
                ],
                datasets: [
                   
                    {
                        label: "Outstanding",
                        backgroundColor: "#d3fdc5",
                        borderColor: "#99fa7b",
                        borderWidth: 1,
                        hoverBackgroundColor: "#99fa7b",
                        hoverBorderColor: "#d3fdc5",
                        data: [13, 10, 35, 28, 28],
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