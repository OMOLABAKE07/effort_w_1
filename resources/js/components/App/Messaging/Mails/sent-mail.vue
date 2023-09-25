<template>
    <div>
        <div class="table-responsive">
            <table class="text-nowrap table-lg mb-0 table table-hover align-middle" v-if="messages.data.length">
                <tbody>
                <tr style="cursor: pointer" v-for="(msg, index) in messages.data" :key="msg.id" @click="viewMessage(msg.id)">
                    <!-- <td class="text-center" width="5%">
                        <div class="custom-checkbox custom-control">
                            <input type="checkbox" id="eCheckbox1" class="custom-control-input">
                            <label class="custom-control-label" for="eCheckbox1"></label>
                        </div>
                    </td> -->
                    <td class="text-left" width="3%">
                        <font-awesome-icon icon="star" />
                    </td>
                    <td>
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <!-- <div class="widget-content-left mr-3">
                                    <img width="42" class="rounded-circle" src="" alt="">
                                </div> -->
                                <div class="widget-content-left" :class="{'font-weight-bold':msg.is_read == 0}">
                                    <div class="widget-subheading" style="opacity: .9 !important">{{msg.fullname}}</div>
                                    <div class="widget-subheading" style="opacity: .9 !important">{{msg.user_id}}</div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-left">
                        <span style="text-transform: capitalize"  :class="{'font-weight-bold':msg.is_read == 0}">{{msg.subject}}</span>
                        <!-- <span class="msg" style="display: inline !important" v-html="msg.message"></span> -->
                    </td>
                    <td class="text-right">
                        <font-awesome-icon icon="calendar-alt" class="opacity-4 mr-2" />
                        {{msg.created_at | moment("D MMM ")}}
                    </td>
                </tr>
                </tbody>
            </table>
            <div class="text-center pl-3" v-else>
                <div class="alert alert-info">
                    <h5>No message found</h5>
                </div>
            </div>
        </div>
        <div class="text-right card-footer">
            <pagination :links="messages.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
        </div>   
    </div>
</template>

<script>
import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'
import Pagination from "@/AppLayouts/Components/Pagination";
import toastr from "toastr";
import swal from "sweetalert";
export default {
    components: {
        'font-awesome-icon': FontAwesomeIcon,
        Pagination,
    },
    data(){
        return {
            loading: false,
            messages: {data:[]},
            filter: {}
        }
    },
    methods: {
        fetchInbox(filters = null, url = false){
            this.loading = true;
            let uri = url ? url : this.$route("messaging.mail.sent");
            axios
                .post(uri, { filters: filters})
                .then((res) => {
                    this.messages = res.data;
                    res.data.data.forEach(msg => {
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
                    swal("Error", this.getMessage("fetchError", ['Sent Messages']), "error");
                })
                .finally(() => {
                    this.loading = false
                })
        },
        getNextPage(k) {
            this.fetchInbox(this.filter, k);
        },
        viewMessage(id){
            eventBus.$emit('showSent', id)
        }   
    },
    mounted(){
        this.fetchInbox();
    }
}
</script>
<style scoped>
    .msg{
        overflow: hidden !important;
        text-overflow: ellipsis;
        white-space: nowrap !important;
    }
</style>