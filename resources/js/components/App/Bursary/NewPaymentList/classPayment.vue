<template>
    <div class="card container-fluid">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 col-sm-12 ">
                    <div class="title text-center">
                        <i class="lnr-laptop-phone one text-warning opacity-8  small-icon"></i>
                        <h6 class="text-success title-txt pr-5">Compulsory Fees</h6>
                    </div>

                    <div class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                        <div class="widget-chart-content text-white">
                            <div class="widget-chart-flex">
                                <div class="widget-title pl-3">
                                    <span>Total Expected</span>
                                    <span class="widget-numbers1 text-warning">700,000</span>
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3">
                                    <span>Total Paid:<span class="text-right"
                                            style="color: #6dfcb2; font-weight:500; font-size: 16px">450,000</span></span><br>
                                    <span>Balance:<span class="ml-3 text-right"
                                            style="color: #6dfcb2; font-weight:500;  font-size: 16px">150,000</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 ">
                    <div class="title text-center">
                        <i class="lnr-graduation-hat oneOpt1 text-danger"></i>
                        <h6 class="text-success title-txt1 pr-5">Optional Fees</h6>
                    </div>

                    <div class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                        <div class="widget-chart-content text-white">
                            <div class="widget-chart-flex">
                                <div class="widget-title pl-3">
                                    <span>Total Expected</span>
                                    <span class="widget-numbers1 text-warning">700,000</span>
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3">
                                    <span>Total Paid:<span class="text-right"
                                            style="color: #6dfcb2; font-weight:500; font-size: 16px">450,000</span></span><br>
                                    <span>Balance:<span class="ml-3 text-right"
                                            style="color: #6dfcb2; font-weight:500;  font-size: 16px">150,000</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 ">
                    <div class="title text-center">
                        <i class="lnr-apartment one text-warning"></i>
                        <h6 class="text-success title-txt2">Arears Fees</h6>
                    </div>

                    <div class="card last-card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left b-color">
                        <div class="widget-chart-content text-white">
                            <div class="widget-chart-flex">
                                <div class="widget-title outstanding">
                                    <span>Outstanding Balance</span>
                                    <h4 class="widget-numbers2 text-warning">700,000</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <reportFilter @reportFIlter="getPayList($event)"></reportFilter>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
            <thead>
                <th>#</th>
                <th width="7%">Student Image</th>
                <th>Student Name</th>
                <th>Arrears</th>
                <th>Total Compulsory Bill</th>
                <th>Total Paid</th>
                <th> Balance </th>
                <th> Action </th>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>........</td>
                    <td>Opeyemi Esther
                        <span>FUNMC/202</span>
                    </td>
                    <td>........</td>
                    <td>250,000</td>
                    <td> 200,000</td>
                    <td> 50,000 </td>
                    <td>
                        <i class="fa fa-th" aria-hidden="true"></i>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>........</td>
                    <td>
                        Akindehin Isiaka
                        <span>FUNMC/212</span>
                    </td>
                    <td>50,000</td>
                    <td>250,000</td>
                    <td> 150,000</td>
                    <td> 100,000 </td>
                    <td>
                        <i class="fa fa-th" aria-hidden="true"></i>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>........</td>
                    <td>
                        Odetola Iyanu Joseph
                        <span>FUNMC/012</span>
                    </td>
                    <td>..........</td>
                    <td>250,000</td>
                    <td> 180,000</td>
                    <td> 70,000 </td>
                    <td>
                        <i class="fa fa-th" aria-hidden="true"></i>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</template>

<script>
    import { library } from "@fortawesome/fontawesome-svg-core";
    import VueElementLoading from "vue-element-loading";
    import reportFilter from "../reportFilter";
    import vueEasyPrint from "vue-easy-print";
    import {
        faTrashAlt,
        faCheck,
        faCalendarAlt,
        faAngleDown,
        faAngleUp,
        faTh,
    } from "@fortawesome/free-solid-svg-icons";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

    library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
    export default {
        components: {
            "font-awesome-icon": FontAwesomeIcon,
            VueElementLoading,
            reportFilter,
            'vue-easy-print': vueEasyPrint,

        },
        props: {
            overview: String,
            filterdata: Object,
            class_id: Number,
        },

        data() {
            return {
                loading: false,
                paymentList: {},
                // filter:{},
                comSum: '',
                optSum: '',
                totSum: '',
                singlePayList: {},
                pageData: {},
                filter: {
                    paynameID: this.filterdata ? this.filterdata.paynameID : '',
                    sessionTermID: this.filterdata ? this.filterdata.sessionTermID : '',
                    classID: this.class_id ? this.class_id : '',
                },
                currentFilter: {},
                showPrintExcelLoading: false,
            }
        },
        methods: {
            //set current transaction
            setCurrent(trans) {
                this.current_trans = trans;
            },
            //get payment list
            getPayList(data, url = false) {
                if (data.classID != '') {
                    this.currentFilter = data
                    this.loading = true;
                    let uri = url ? url : this.$route("bursary.get.payment-list");
                    axios.post(uri, { filters: data })
                        .then(res => {
                            this.paymentList = res.data.schedules;
                            this.comSum = res.data.comSum;
                            this.optSum = res.data.optSum;
                            this.totSum = res.data.totSum;

                            this.paymentList.forEach(list => {
                                if (list.mname == null) {
                                    Object.assign(list, { fullname: list.lname + '  ' + list.fname });
                                } else {
                                    Object.assign(list, { fullname: list.lname + '  ' + list.fname + '  ' + list.mname });
                                }
                            });
                        })
                        .catch(err => {
                            swal("Error", err.response.data.message, "error");
                        })
                        .finally(er => {
                            this.loading = false;
                        });
                }
            },
            generateExcel() {
                this.showPrintExcelLoading = true;
                let uri = '/bursary/get/payment-list/excel';
                axios({
                    url: uri,
                    method: 'post',
                    data: {
                        filters: this.currentFilter
                    },
                    responseType: 'blob',
                })
                    .then((response) => {
                        var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                        var fileLink = document.createElement('a');

                        fileLink.href = fileURL;
                        fileLink.setAttribute('download', 'Payment List.xlsx');
                        document.body.appendChild(fileLink);

                        fileLink.click();
                    })
                    .catch(err => {
                        swal("Error", err.response.data.message, "error");
                    })
                    .finally(er => {
                        this.showPrintExcelLoading = false;
                    });
            },

            //get payment list for single class
            getSinglePayList(url = false) {
                this.loading = true;
                let uri = url ? url : this.$route("bursary.get.class-pay-list");
                axios.post(uri, { filters: this.filterdata, classID: this.class_id })
                    .then(res => {
                        this.singlePayList = res.data;

                        this.singlePayList.forEach(list => {
                            if (list.mname == null) {
                                Object.assign(list, { fullname: list.lname + '  ' + list.fname });
                            } else {
                                Object.assign(list, { fullname: list.lname + '  ' + list.fname + '  ' + list.mname });
                            }
                        });
                    })
                    .catch(err => {
                        swal("Error", 'Unable to fetch Data', "error");
                    })
                    .finally(er => {
                        this.loading = false;
                    });
            },

            printDemo() {
                this.$refs.easyPrint.print();
            },

            //get filter data
            getData() {
                this.Loading = true;
                axios
                    .post(this.$route("bursary.class.overview"), this.filter)
                    .then((res) => {
                        this.pageData = res.data;
                    })
                    .catch((err) => {
                        swal("Error", this.getMessage('failedMessage'), "error");
                    })
                    .finally(() => {
                        this.Loading = false;
                    });
            },

            closeMe() {
                this.$bvModal.hide("paylist");
            },


        },

        mounted() {
            this.getSinglePayList();
            this.overview ? this.getData() : '';
            // this.getData();
        },

        filters: {
            toCurrency(value) {
                return Number(value).toLocaleString();
            },
        },

    }
</script>

<style scoped>
.widget-chart {
    text-align: center;
    padding: 0.5rem !important;
    position: relative;
}

.b-color {
    background-color: #e9ecef !important;
}

.widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
    font-size: 1.25rem !important;
}

.widget-chart2 .widget-chart-flex {
    font-size: 1.0rem !important;
    line-height: 1.75;
}

.widget-chart .widget-numbers {
    font-weight: 600 !important;
    font-size: 2rem !important;
    display: block;
    letter-spacing: 2px;
}

.title {
    display: flex;
    margin-left: 20px;
}

.rounded-circle {
    margin-bottom: 5px;
}

.widget-subtitle {
    border-left: 1px solid white;
    height: 50px;
    margin-top: 20px !important;

}

.outstanding {
    margin-top: 20px;
    margin-left: 20px;
}

.last-card {
    padding-bottom: 13px !important;
}

.small-icon-wrapper {
    width: 30px;
    height: 30px;
}

.small-icon {
    font-size: 25px;
    line-height: 30px;
    text-align: center;
}

.one {
    margin-top: 20px;
}

.oneOpt {
    margin-top: 25px;
}

.oneOpt1 {
    margin-top: 25px;
    height: 25px;
    width: 25px;
}

.title-txt {
    margin: 30px 60px 0 10px;
}

.title-txt1 {
    margin: 30px 90px 0 10px;
}

.title-txt2 {
    margin: 30px 150px 0 10px;
}

.widget-numbers1 {
    font-weight: bold;
    font-size: 25px;
}

.widget-numbers2 {
    font-weight: bold;
    font-size: 25px;
    /* margin-top: 50px; */
}
</style>