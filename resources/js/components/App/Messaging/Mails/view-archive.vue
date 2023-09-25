<template>
    <div class="container">
        <div class="row">
            <div class="col-12 mb-3">
                <div type="button" class="btn mr-3 font-size-xlg" @click="goBack()"><i class="fa fa-arrow-left"></i></div>
                <div type="button" class="btn btn-info mr-1" @click="restoreArchive"><i class="fa fa-archive"></i> Restore</div>
                <div type="button" class="btn font-size-xlg" @click="deleteMessage()"><i class="fa fa-trash"></i></div>
            </div><hr>
            <div class="col-12 mb-3">
                <h4>{{msg.subject}}</h4>
            </div>
            <div class="col-12 mb-2">
                <div class="row">
                    <div class="col-8 text-left">
                        <img class="img-fluid rounded-circle mr-2" :src="msg.image" alt="user image" width="50" height="50">
                        <span>to: &nbsp;{{msg.fullname}} &nbsp; <{{msg.email}}></span>
                    </div>
                    <div class="col-4 text-right">
                        {{msg.created_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}}
                    </div>
                </div>
            </div>
            <div class="col-12 pl-3 pt-24" v-html="msg.message"></div>
        </div>    
    </div>
</template>

<script>
import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'
import Pagination from "@/AppLayouts/Components/Pagination";
import toastr from "toastr";
import swal from "sweetalert";
export default {
    props: {
        msgId: Number
    },
    components: {
        'font-awesome-icon': FontAwesomeIcon,
        Pagination,
    },
    data(){
        return {
            loading: false,
            msg: {}
        }
    },
    methods: {
        fetchArchive(id){
            this.loading = true;
            let url =  this.$route("messaging.mail.view_archive");
            axios
                .post(url, { id: id})
                .then((res) => {
                    this.msg = res.data[0];
                    res.data.forEach(msg => {
                        if(msg.mname == null){
                            Object.assign(msg, { fullname: msg.lname + '  ' + msg.fname   });
                        }     else{
                            Object.assign(msg, { fullname: msg.lname + '  ' + msg.fname + '  ' + msg.mname   });
                        } 
                        if(msg.user_id == null){
                        Object.assign(msg, { userId: msg.phone});
                        } else {
                        Object.assign(msg, { userId: msg.user_id});
                        }         
                    });    
                })
                .catch((err) => {
                    swal("Error", this.getMessage("fetchError", ['Inbox Messages']), "error");
                })
                .finally(() => {
                    this.loading = false
                })
        },

        //  method to delete message permanently
        deleteMessage(){
            this.loading = true;
            let url =  this.$route("messaging.mail.delete_archive");
            axios
                .post(url, { id: this.msgId})
                .then((res) => {
                    toastr["success"]("Message Deleted Successfully", "Success"); 
                    this.$emit('archive-deleted');
                })
                .catch((err) => {
                    swal("Error", "Unable to delete Message. Try again", "error");
                })
                .finally(() => {
                    this.loading = false
                })
        },

        //  method to restore archived message
        restoreArchive(){
            this.loading = true;
            let url =  this.$route("messaging.mail.restore_archive");
            axios
                .post(url, { id: this.msgId})
                .then((res) => {
                    toastr["success"]("Message Restored Successfully", "Success"); 
                    this.$emit('archive-restored');
                })
                .catch((err) => {
                    swal("Error", "Unable to restore Message. Try again", "error");
                })
                .finally(() => {
                    this.loading = false
                })
        },
        goBack(){
            this.$emit('back-to-all');
        }
    },
    created () {
        this.fetchArchive(this.msgId); 
    },
}
</script>