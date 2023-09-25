<template>
  <div>
       <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="col-12 col-md-12">
        <form @submit.prevent="changeSchedule()">
            <div class=" mb-3 mt-1">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Session</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.sessTermId" @change="getClasses">
                        <option value="">-- Select Session --</option>
                        <option v-for="st in sesterm" :key="st.id" :value="st.id">
                            {{st.session.sesname}} - {{st.term.term_name}}
                        </option>
                    </select>
                </div>
            </div>
            <div class=" mb-3 mt-1">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.classId" @change="getSchedules">
                        <option value=""> --Select Class--</option>
                        <option :value="cl.id" v-for="cl in classes" :key="cl.id"> {{cl.class_name}} </option>
                    </select>
                </div>
            </div>
            <div><b>Change Payment From: {{transaction.name}} </b> </div>
            <div class="mt-3">
            <div class="input-group mb-4">
                <div class="input-group-prepend">
                    <span class="input-group-text">To</span>
                </div>
                <select class="form-control custom-select" v-model="new_schedule_id" required>
                    <option value="">-- select schedule -- </option>
                    <option v-for="pay in paySchedules" :value="pay.id" :key="pay.id">{{pay.name}}</option>
                </select>
            </div>
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
            </div>
        </form>

      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {

props:{
    transaction:{},
},
components: {
    VueElementLoading,
},
data(){
        return {
            loading: false,
            paySchedules:{},
            new_schedule_id:'',
            sesterm:{},
            classes: {},
            filter: {
                payNameId: '',
                sessTermId: this.transaction.session_term_id,
                statusID: '',
                classId: this.transaction.class_id
            },
        }
    },
methods:{
    getClasses(){
      this.loading = true;
      axios
      .get(this.$route("result.summarysheet.get.class"))
      .then(res => {
        this.classes= res.data;
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to fetch classes", "error");
        this.loading = false;
      })
    },
    getSchedules(){
        this.loading= true;
        this.transaction.session_term_id = this.filter.sessTermId;
        this.transaction.class_id = this.filter.classId;
        axios
            .post(this.$route("bursary.change.schedule"), this.transaction)
            .then((res) => {
                this.paySchedules = res.data;
                // console.log(this.paySchedules);
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.loading = false;
            });
    },
    changeSchedule(){
        // console.log(24);
        this.loading= true;
        this.transaction.session_term_id = this.filter.sessTermId;
        this.transaction.class_id = this.filter.classId;
        axios
            .post(this.$route("bursary.save.changed.schedule"), {'transaction':this.transaction, 'sch_id': this.new_schedule_id})
            .then((res) => {
                toastr["success"](
                    this.getMessage("createSuccess", ["Schedule changed"]),
                    "Success"
                );
                this.$emit("schedule-changed");
                this.closeMe();
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },

    getSessionTerm() {
        axios
            .get("/bursary/sessionterm")
            .then((res) => {
            this.sesterm = res.data;
            })
            .catch((err) => {
            swal("Error", "Unable to fetch session-term", "error");
            })
            .finally(() => {
            this.loading = false;
            });
        },


    closeMe() {
        this.$bvModal.hide("pay-schedule");
    },
},

mounted(){
    this.getSessionTerm();
    this.getClasses();
},
}
</script>

<style scoped>

</style>
