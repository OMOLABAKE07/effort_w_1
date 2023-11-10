<template>
    <div>
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="updateSchedule">
            <p class="alert alert-info" v-if="instSetting != 'percentage'">
                You cannot attach Instalment percentage to this fee because your present bursary settings is to pay on
                amount available.
            </p>
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                    <th>#</th>
                    <th>Class</th>
                    <th>Amount</th>
                    <th v-if="instSetting == 'percentage'">Installment</th>
                </thead>
                <tbody>
                    <tr v-for="(cl, index) in classes" :key="cl.id">
                        <td>{{ index + 1 }}</td>
                        <td>{{ cl.class_name }}</td>
                        <td>
                            <input type="number" v-model="cl.amount" class="form-control" style="width: 100%;">
                        </td>
                        <td v-if="instSetting == 'percentage'">
                            <select class="form-control custom-select" v-model="cl.inst">
                                <option value="">--Choose Installment--</option>
                                <option v-for="inst in instalments" :key="inst.id" :value="inst.id"> {{ inst.inst1 + ' : ' +
                                    inst.inst2 }} </option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary btn-sm  float-right">Save</button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
            </div>
        </form>
    </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
    components: {
        VueElementLoading,
    },
    props: {
        paynameDetails: {},
        selectedSesTerm: '',
        selectedCat: '',
    },
    data() {
        return {
            classes: [],
            instalments: [],
            Loading: false,
            instSetting: '',
        }
    },
    methods: {
        closeMe() {
            this.$bvModal.hide("attachAmount");
        },
        getAttachScheduleData() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.attach-schedule-data"))
                .then(res => {
                    this.classes = res.data.classes;
                    this.instalments = res.data.instalments;

                    res.data.classes.forEach(cls => {
                        Object.assign(cls, { amount: "" })
                        Object.assign(cls, { inst: "" })
                        Object.assign(cls, { scheid: "" })
                        if (this.paynameDetails.payschedules.length > 0) {
                            this.paynameDetails.payschedules.forEach(sche => {
                                if (sche.class_id == cls.id) {
                                    cls.amount = sche.amount
                                    cls.inst = sche.bursary_instalment_id
                                    cls.scheid = sche.id
                                }
                            });
                        }
                    });

                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        },
        updateSchedule() {
            this.Loading = true;
            let formData = new Form({
                sub_school_id: this.$cookies.get("current_sub_school"),
                class: this.classes,
                session_term_id: this.selectedSesTerm,
                paycategoryid: this.selectedCat,
                paynameid: this.paynameDetails.id,
                payname: this.paynameDetails.name
            })
            formData.post("/bursary/attach/amount")
                .then(({ data }) => {
                    this.Loading = false;
                    toastr["success"](this.getMessage("SuccessMessage"), "Success");
                    this.$emit("amountAttached");
                    this.closeMe();
                })
                .catch((err) => {
                    this.Loading = false;
                    this.$swal("Error", err.response.data.message, "error");
                });
        },
        getBursaryInstSetting() {
            this.Loading = true;
            axios
                .get(this.$route("bursary.get.inst-setting"))
                .then(res => {
                    this.instSetting = res.data;
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data ", "error");
                })
                .finally(er => {
                    this.Loading = false;
                });
        }
    },
    mounted() {
        this.getAttachScheduleData()
        this.getBursaryInstSetting()
    },
    computed: {

    }

}
</script>

<style scoped></style>