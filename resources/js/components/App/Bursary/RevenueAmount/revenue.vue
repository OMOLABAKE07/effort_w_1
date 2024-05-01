<template>
    <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <!-- <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <input autocomplete="off" type="text" v-model="query" @keyup="searchSubject"
                        @keyup.enter="searchedSubject" class="form-control input-circle-right"
                        placeholder="Search For Subjects here!!!" />
                    <div class="panel-footer bg-light" v-if="subjects.length" style="position:absolute; z-index:1000;">
                        <ul class="list-group">
                            <li class="list-group-item" id="hover" v-for="subject in subjects" :key="subject.id"
                                @click="getCurrent(subject)">{{ subject.subject_code }} - {{ subject.subject_name }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div> -->
            <div class="col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr class="sticky-top bg-white">
                            <th width="1%">#</th>
                            <th> Transaction ID </th>
                            <th> Paid By </th>
                            <th> Payment Description </th>
                            <th> Amount &#8358; </th>
                            <th> Transaction Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(data, index) in revenueDetails.data" :key="index">
                            <td>{{ index + 1 }}</td>
                            <td>{{ data.bulk_orderid }} </td>
                            <td>
                                <p class="mb-0"><b>{{ data.lname }} {{ data.fname }} {{ data.mname }}</b></p>
                                <p class="mb-0">{{ data.class_name }} {{ data.arm_name }}</p>
                            </td>
                            <td>{{ data.description }}</td>
                            <td>{{ Number(data.amount_paid).toLocaleString() }}</td>
                            <td>{{ data.trans_date }}</td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="revenueDetails.data != ''" class="card-footer">
                    <pagination :links="revenueDetails.links" v-on:fetchDataFrom="getNextPage($event)">
                    </pagination>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
            <!-- <button type="button" class="mr-2 btn btn-primary btn-sm">Update</button> -->
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/AppLayouts/Components/Pagination.vue";

export default {
    props: {
        student: {},
        my_modal: Object,
        revenue: {}
    },
    components: {
        VueElementLoading,
        Pagination,
    },
    data() {
        return {
            regLoading: false,
            revenueDetails: {}
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("revenue_list");
        },

        getNextPage(k) {
            this.fetchRevenueDetails(this.filter, k);
        },

        fetchRevenueDetails(filters = null, url = false) {
            this.regLoading = true;
            let uri = url ? url : this.$route("bursary.revenue.revenue.revenue-amount-details");
            axios
                .post(uri, { payment_id: this.revenue.bursary_payment_id, filters: filters })
                .then(res => {
                    this.revenueDetails = res.data;
                })
                .catch(err => {
                    // swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.regLoading = false;
                });
        },

    },
    mounted() {
        this.fetchRevenueDetails();
    }

}
</script>

<style scoped></style>