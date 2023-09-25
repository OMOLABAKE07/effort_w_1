<template>
    <div>
        <VueElementLoading :active="createMessage" spinner="line-scale" color="var(--primary)"/>
        <div class="row">
            <div class="col-sm-12 mt-2">
                <stats :statistics="stats" :key="componentKey"/>
            </div>
            <div class="table-secondary col-12 pt-3" id="filters">
                <div class="row">
                    <div class="col-sm-3 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">User Type</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.userType" @change="selectedUsers=[]; emptyNumbers=[]">
                                <option value="">-- Select -- </option>
                                <option value="parent">Parent</option>
                                <option value="student">Student</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-3" v-if="form.userType != ''">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">User Group</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.recipient" @change="selectedUsers=[]; emptyNumbers=[]">
                                <option value="">-- Select -- </option>
                                <option value="all">All</option>
                                <option value="individual">Individual</option>
                                <option value="group">Group</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-3" v-if="(form.userType == 'staff') && (form.recipient == 'group')">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Category</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.userCategory">
                                <option value="">-- Select -- </option>
                                <option value="teaching">Teaching</option>
                                <option value="non-teaching">Non-Teaching</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-3" 
                        v-if="(form.userType == 'parent' || form.userType == 'student' || form.userCategory == 'teaching') && 
                        (form.recipient == 'group')">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Class</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.userClass" @change="selectedUsers=[]; emptyNumbers=[]">
                                <option value="">-- Select -- </option>
                                <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                                :value="class_desc.class_description_id">
                                    {{class_desc.className}}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-3" v-if="form.recipient == 'individual'">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Search</span>
                            </div>
                            <input type="text" @keyup="searchUsers" @keyup.enter="''" 
                                v-model="form.search" class="form-control" 
                                placeholder="search by name, user ID or phone..." 
                            />
                        </div>
                        <div class="panel-footer bg-light" v-if="users.length" style="position:absolute; z-index:1000;  cursor:pointer">
                            <ul class="list-group">
                                <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrRecipient(user)">
                                    {{user.fullname + '  '+ ' - '+'  ' + '('+ user.userId + ')'}}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-3 mb-3" v-if="(form.recipient == 'all') || (form.recipient == 'group')">
                        <button @click="generateUsers" type="button" class="btn btn-info btn-lg px-4">Generate</button>
                    </div>
                </div>
            </div>
            <div class="col-12" id="phone">
                <div class="row">
                    <div class="col-sm-4 bg-light" style="height: 400px;">
                        <div class="text-danger pt-2" v-if="emptyNumbers.length">
                            <b>{{emptyNumbers.length}}</b> user(s) with no phone numbers 
                            <span><button class="btn btn-link" @click="removeUsers">Remove</button></span>
                        </div>
                        <ul class="list-group list-group-flush user-list pt-2">
                            <li class="list-group-item" v-for="(sel, index) in selectedUsers" :key="sel.id">
                                {{sel.fullname + ' ' + '(' + sel.phone + ')'}}
                                <span @click="removeRecipient(index)" class="text-danger float-right font-size-xlg" style="cursor:pointer;">&times;</span>
                            </li>
                        </ul>

                        <div class="input-group mt-3">
                            <input type="text" class="form-control" @keyup="searchMoreUsers" 
                                placeholder="Name, Phone number or user ID" 
                                v-model="moreSearch"
                            >
                            <div class="input-group-append">
                                <button type="button" class="btn btn-alternate btn-sm"><i class="fa fa-plus mr-2"></i> Add More</button>
                            </div>
                        </div>
                        <div class="panel-footer bg-light" v-if="moreUsers.length" style="position:absolute; z-index:1000;  cursor:pointer">
                            <ul class="list-group">
                                <li v-for="user in moreUsers" :key="user.id" class="list-group-item" id="hover" @click="setCurrRecipient(user)">
                                    {{user.fullname + '  '+ ' - '+'  ' + '('+ user.userId + ')'}}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-8 pt-4">
                        <message-body @message-added="reloadView" :recipients="selectedUsers" :unit_bought="boughtUnit" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import { quillEditor } from 'vue-quill-editor';
import messageBody from './message-body';
import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    props: {
        my_modal: Object,
        unitbought: Number
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading,
        quillEditor,
        "message-body": messageBody,
        "stats": Statistics
    },
    metaInfo() {
        return {
            title: "EDUTAMS - SMS",
        };
    },
    data() {
        return {
            createMessage: false,
            form: {
                userType: '',
                recipient: '',
                userCategory: '',
                userClass: '',
                search: ''
            },
            boughtUnit: Number,
            moreSearch: '',
            class_descriptions: {},
            users: {},
            moreUsers: {},
            selectedUsers: [],
            emptyNumbers: [],
            stats: [
                {heading: 'Total', user_type: 'messages sent', value: 0},
                {heading: 'Total', user_type: 'messages sent in Active Term', value: 0},
                {heading: 'Total', user_type: 'messages to Parents', value: 0},
                {heading: 'Total', user_type: 'messages to Staff', value: 0},
                {heading: 'Total', user_type: 'messages to Students', value: 0},
            ],
            componentKey: 0,
            subschool: {},
            subschid: this.$cookies.get("current_sub_school"),
        }
    },
    methods: {
        getClasses(){
            // this.loading = true;
            axios
            .get("/messaging/sms/classes")
            .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
            })
            .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                //this.loading = false;
            });
        },

        //  function to generate recipients based on selected filters
        generateUsers(filters = null, url = false){
            this.createMessage = true;
            let uri = url ? url : this.$route("messaging.sms.users");
            axios
                .post(uri, { filters: this.form })
                .then((res) => {
                    this.users = res.data;
                    res.data.forEach(user => {
                        if(user.mname == null){
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                        }     else{
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                        } 
                        
                        if(user.user_id == null){
                            Object.assign(user, { userId: user.phone});
                        } else {
                            Object.assign(user, { userId: user.user_id});
                        }
                        
                        //  if selectedUser array is empty, push selected user
                        if(this.selectedUsers.length == 0) {
                            this.selectedUsers.push(user);
                        } else {
                            // checks if the user has been selected already and shows an error alert if true
                            let valObj = this.selectedUsers.filter(function(elem){
                                if(elem.id == user.id) return elem.id;
                            });

                            if(valObj.length > 0){
                                toastr['error']('User added already', "error");
                            } else {
                                this.selectedUsers.push(user);
                            }
                        }

                    });

                    //  check for users without phone numbers and push to a new array to be counted or removed
                    this.selectedUsers.forEach((element, index)=>{
                        if (element.phone == null) {
                            this.emptyNumbers.push(index);
                        }
                    })
                
                    this.users = [];
                    this.moreUsers = [];
                    this.form.search = '';
                    this.moreSearch = '';
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Sms Recipients']), "error");
                })
                .finally(() => {
                    this.createMessage = false;
                });
        },

        //  function to search for individual recipients
        searchUsers(filters = null, url = false){
            let uri = url ? url : this.$route("messaging.sms.user_search");
            axios
                .post(uri, { filters: this.form })
                .then((res) => {
                    this.users = res.data;
                    res.data.forEach(user => {
                        if(user.mname == null){
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                        }     else{
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                        }  
                        if(user.user_id == null){
                            Object.assign(user, { userId: user.phone});
                        } else {
                            Object.assign(user, { userId: user.user_id});
                        }          
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Sms Recipients']), "error");
                })
        },
        
        //  function to search for more individual users to add to existing list
        searchMoreUsers(filters = null, url = false){
            let uri = url ? url : this.$route("messaging.sms.more_users");
            axios
                .post(uri, { filters: this.moreSearch })
                .then((res) => {
                    this.moreUsers = res.data;
                    res.data.forEach(user => {
                        if(user.mname == null){
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                        }     else{
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                        } 

                        if(user.user_id == null){
                            Object.assign(user, { userId: user.phone});
                        } else {
                            Object.assign(user, { userId: user.user_id});
                        }

                        //  check for users without phone numbers and push to a new array to be counted or removed
                        this.selectedUsers.forEach((element, index)=>{
                            if (element.phone == null) {
                                this.emptyNumbers.push(index);
                            }
                        })
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Sms Recipients']), "error");
                })
        },
        
        //  function to add the clicked user from the search result
        setCurrRecipient(data){
            if(this.selectedUsers.length == 0) {
                this.selectedUsers.push(data);
            } else {
                // checks if the user has been selected already and shows an error alert if true
                let valObj = this.selectedUsers.filter(function(elem){
                    if(elem.id == data.id) return elem.id;
                });

                if(valObj.length > 0){
                    toastr['error']('User added already', "error");
                } else {
                    this.selectedUsers.push(data);
                }

                //  check for users without phone numbers and push to a new array to be counted or removed
                this.selectedUsers.forEach((element, index)=>{
                    if (element.phone == null) {
                        this.emptyNumbers.push(index);
                    }
                })
            }
            this.users = [];
            this.moreUsers = [];
            this.form.search = '';
            this.moreSearch = '';
        },
        
        //  function to remove a recipient from the array of recipients
        removeRecipient(id){
            this.selectedUsers.splice(id, 1)
        },

        //  function to remove users with no phone numbers from the array
        removeUsers(){
            let counter = 0;                                //  variable to hold loop count
                                  
            let id = this.emptyNumbers[0];                  //  variable to hold the content of the empty number array index
        	while (counter < this.emptyNumbers.length){
                this.selectedUsers.splice(id, 1);
                counter = counter + 1;
            }
            this.emptyNumbers = [];
        },

        //  function to get SMS statistics
        getSMSStats() {
            axios
                .get(this.$route("messaging.sms.statistics"))
                .then((res) => {
                  this.stats[0].value = res.data.data.all;
                  this.stats[1].value = res.data.data.term_message;
                  this.stats[2].value = res.data.data.to_parents;
                  this.stats[3].value = res.data.data.to_staff;
                  this.stats[4].value = res.data.data.to_students;
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch SMS Statistics ", "error");
                })
                .finally(() => {
                
                });
        },
        
        //  functio to reload view on sending new message
        reloadView(data){
            this.getSMSStats();
            this.componentKey += 1;
            this.$emit('message-sent', data);
        },

        //  function to get subschool
        getSubSchool(){
            if (this.$cookies.get("current_sub_school")) {
                axios
                    .get(this.$route("app.sub-school", this.subschid))
                    .then((res) => {                
                        this.subschool = res.data;                
                    })
                    .catch((err) => {
                        swal("Error", this.getMessage('failedMessage'), "error");
                    })        
            } else {
                this.getSchool()
            }               
        },

        //  function to get school details
        getSchool(){
            axios
                .get(this.$route("app.school"))
                .then((res) => {                
                    this.subschool = res.data;                
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })                     
        },

        closeMe() {
            this.my_modal.hide("create-message");
        },
    },
    mounted(){
        this.getClasses();  
        this.getSMSStats(); 
        this.getSubSchool(); 
        this.boughtUnit = this.unitbought;
    },
    computed: {
        editor() {
            return this.$refs.myQuillEditor.quill
        }
    }
}
</script>
<style lang="css">
    @import '~quill/dist/quill.core.css';
    @import '~quill/dist/quill.snow.css';
    @import '~quill/dist/quill.bubble.css';

    .ql-editor{
        min-height: 150px !important;
    }

    .user-list {
        height: 80%;
        overflow-y: auto;   
    }
</style>