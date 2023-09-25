<template>
    <div>
        <VueElementLoading :active="createMessage" spinner="line-scale" color="var(--primary)"/>
        <div class="alert alert-danger alert-dismissible" v-if="error.length">
            {{error[0].error}}
        </div>
        <textarea class="form-control" rows="15" id="comment" v-model="message" placeholder="Enter your message here..."></textarea>
        <span class="float-left pt-2">
            <p>{{message.length == 0 ? '' : message.length}} {{pages == 1 ? '' : ' / ' + pages}}</p> 
        </span>
        <span class="float-right pt-3">
            <button type="button" class="mr-2 btn btn-light btn-sm px-3" @click="clearMsg">Clear</button>
            <button @click="saveSelections" type="submit" class="btn btn-primary btn-sm" :disabled="message == ''">
                <i class="fa fa-paper-plane mr-2"></i> 
                Send Message
            </button>
        </span>
    </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
export default {
    props: {
        recipients: Array,
        unit_bought: Number
    },
    components: {
        VueElementLoading,
    },
    data(){
        return {
            createMessage: false,
            message: '',
            pages: 1,
            maxRange: [],
            numberArray: [],
            availableUnit: null,
            error: [],
            purchasedUnit: Number
        }
    },
    methods: {
        //  funvtion to clear message text area when the clear button is clicked
        clearMsg(){
            document.getElementById('comment').value = '';
        },

        // function to pass selected user / set of users to the server for saving 
        saveSelections(){
            this.createMessage = true;
            if(this.recipients.length){
                this.recipients.forEach(rec => {
                    let phone = '234'+rec.phone.slice(1)
                    this.numberArray.push(phone);
                });
            }
            let usedUnit = this.pages * this.recipients.length;
            axios
                .post(this.$route("messaging.sms.save"),
                {
                    message: this.message,
                    receivers: this.numberArray,
                    recipient: this.recipients,
                    unitUsed: usedUnit
                })        
                .then((res) => {
                    this.message = '';
                    if(res.status == 250){
                        toastr["error"]("Message not Sent", "Error");
                        this.error.push(res.data);
                    }else{
                        toastr["success"](this.getMessage('SuccessMessage'), "Success");
                        let remainingUnit =  this.pages * this.recipients.length;
                        this.$emit('message-added', remainingUnit);
                        this.error = [];
                    }
                })
                .catch((err) => {
                    //swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.createMessage = false;
                })
        },
    },
    mounted(){
        //  set maximum number of characters for each pages of messages
        var arr = []
            for (let i=1; i < 11; i++) {
                var value = i * 160 + 1
                arr.push(value)
            }
        
        this.maxRange = arr;

        eventBus.$on('show-bought', (data)=>{
            this.availableUnit = data;
        });
    },
    watch:{
        //  method to get page number once message length exceeds maximum character for a page
        message(){  
            var arr = []
            this.maxRange.forEach(e => {
                if (e > this.message.length) {
                   arr.push(e) 
                }
            });
            var length = arr[0];
            this.pages = this.maxRange.indexOf(length) + 1;
        }
    }
}
</script>