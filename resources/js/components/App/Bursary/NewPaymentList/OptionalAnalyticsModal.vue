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
                                    <th scope="col">Class</th>
                                    <th scope="col">Total Expected</th>
                                    <th scope="col">Total Paid</th>
                                    <th scope="col">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Jss 1</td>
                                    <td>15,800</td>
                                    <td>65,000</td>
                                    <td>65,000</td>
                                </tr>
                                <tr>
                                   
                                      <td>Jss 2</td>
                                   <td>45,678</td>
                                    <td>5,678</td>
                                    <td>10,000</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>50,600</td>
                                    <td>50,000</td>
                                </tr>
                                <tr>
                                     <td>SSS 1</td>
                                    <td>50,600</td>
                                    <td>45,678</td>
                                    <td>9,854</td>
                                </tr>
                                <tr>
                                     <td>SSS 2</td>
                                    <td>50,600</td>
                                    <td>35,678</td>
                                    <td>23,456</td>
                                </tr>
                                <tr>
                                     <td>SSS 3</td>
                                    <td>50,600</td>
                                    <td>65,758</td>
                                    <td>23,869</td>
                                </tr>
                                <tr>
                                     <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>65,575</td>
                                    <td>28,869</td>
                                </tr>
                                <tr>
                                     <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>98,096</td>
                                    <td>18,960</td>
                                </tr>
                                <tr>
                                     <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>76,578</td>
                                    <td>36,578</td>
                                </tr>
                                <tr>
                                     <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>76,768</td>
                                    <td>25,768</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>66,786</td>
                                    <td>70,000</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>150,000</td>
                                    <td>98,787</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>45,678</td>
                                    <td>30,567</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>98,789</td>
                                    <td>29,678</td>
                                </tr>
                                <tr>
                                    <td>Jss 3</td>
                                    <td>50,600</td>
                                    <td>45,678</td>
                                    <td>23</td>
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
                    "JSS 1 ", 
                    "JSS 2",
                    "JSS 3",
                    "SSS 1",
                    "SSS 2",
                    "SSS 3",
                ],
                datasets: [
                    {
                        label: "Total Expected",
                        backgroundColor: "#b6b5e7",
                        borderColor: "#404d67",
                        borderWidth: 1,
                        hoverBackgroundColor: "#4dc750",
                        hoverBorderColor: "#b6b5e7",
                        data: [7, 15, 20, 12, 6],
                    },
                    {
                        label: "Total Paid",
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