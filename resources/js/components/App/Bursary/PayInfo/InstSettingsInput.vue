<template>
  <div>
      <div v-if="instSetting == 'percentage'">
            <select class="form-control custom-select" v-if="installment.code == '100'" v-model="value" @change="sendData()">
                <option value="">Select Installment</option>
                <option :value="installment.inst1">{{installment.inst1}}%</option>
            </select>
            <select class="form-control custom-select" v-if="installment.code != '100' && Number(paid) > 0" v-model="value" @change="sendData()">
                <option value="">Select Installment</option>
                <option :value="100">{{installment.inst2}}%</option>
            </select>
            <select class="form-control custom-select" v-if="installment.code != '100' && Number(paid) == 0" v-model="value" @change="sendData()">
                <option value="">Select Installment</option>
                <option value="100">100%</option>
                <option :value="installment.inst1">{{installment.inst1}}%</option>
            </select>
    </div>
    <div v-else>
        <center>
             <b-form-input
                style="width: 80%"
                id="amount"
                v-model="value"
                type="number"
                @change="sendData()"
                placeholder="Enter amount available"
                ></b-form-input>
        </center>
    </div>
  </div>
</template>

<script>
export default {

    props:{
        instSetting: '',
        paid: '',
        installment: '',
        scheID: '',
        payOption: '',
    },
    data(){
        return{
            type: this.instSetting,
            value: '',
            scheduleID: this.scheID,
            paynameOption: this.payOption,
        }
    },
    methods: {
        sendData(){
            this.$emit('instData', this.$data)
        }
    },
    mounted(){
        eventBus.$on('feePaymentCompleted', ()=>{ 
            this.value = '';
        })
    }

}
</script>

<style scoped>

</style>