<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createMessage"
      spinner="line-scale"
      color="var(--primary)"
    />
    
      <div class="card-body">
        <div class="row">
          <div class="col-sm-6 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Recipient Type</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.userType" @change="selectedRecipient = []; form.userCategory = ''; form.userLevel=''">
                      <option value="">-- Select -- </option>
                      <option value="agent">Agents</option>
                      <option value="school">Schools</option>
                  </select>
              </div>
          </div>
          <div class="col-sm-6 mb-3" v-if="form.userType == 'agent'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Level</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.userLevel" @change="fetchAllAgent(form.userLevel); selectedRecipient = []; form.userCategory = ''">
                      <option value="">-- Select -- </option>
                      <option value="2">Level 2</option>
                      <option value="3">Level 3</option>
                      <option value="all">All</option>
                  </select>
              </div>
          </div>
          <div class="col-sm-6 mb-3" v-if="(form.userLevel == '2') || (form.userLevel == '3') || (form.userType == 'school')">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Category</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.userCategory" @change="fetchAgentCategory(form.userCategory)">
                      <option value="">-- Select -- </option>
                      <option value="individual">Individual</option>
                      <option value="all">All</option>
                  </select>
              </div>
          </div>
          <div class="col-sm-6" v-if="form.userCategory == 'individual'">
            <div class="input-group mb-2">
              <div class="input-group-prepend">
                <span class="input-group-text">Search</span>
              </div>
              <input autocomplete="off" type="text" v-model="form.receiver" 
                    @keyup="searchRecipient" @keyup.enter="searchedRecipient" 
                    class="form-control input-circle-right" 
                    placeholder="Search for Recipients..."
              >
            </div>
            <div class="panel-footer bg-light" v-if="recipients.length" style="position:absolute; z-index:1000;  cursor:pointer">
                <ul class="list-group">
                    <li v-for="recipient in recipients" :key="recipient.id" class="list-group-item" id="hover" @click="setCurrRecipient(recipient)">
                        {{recipient.name + '  '+ ' - '+'  ' + '('+ recipient.email + ')'}}
                    </li>
                </ul>
            </div>
          </div>
          <div class="col-12" v-if="selectedRecipient.length">
              <span v-for="(sel, index) in selectedRecipient" :key="sel.id" class="badge badge-pill badge-secondary mr-2 mb-2">
                {{sel.email}} <button type="button" @click="removeRecipient(index)" class="btn btn-xs py-0"><b>X</b></button>
              </span>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Subject</span>
              </div>
              <input type="text" class="form-control" v-model="form.subject" required />
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <quill-editor v-model="form.content"
                ref="myQuillEditor"
                :options="editorOption">
            </quill-editor>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="saveSelections"><i class="fa fa-paper-plane mr-2"></i> Send Message</button>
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
    sessions: {},
    programmes:{},
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    quillEditor,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Send Mails",
    };
  },
  data() {
    return {
        createMessage: false,
        form: {
            receiver: '',
            content: '',
            subject: '',
            userType: '',
            userLevel: '',
            userCategory: ''                     
        },
        recipients: {},
        selectedRecipient: [],
        editorOption: {
        // some quill options
        },
        editorConfig: {
        // The configuration of the editor.
        },
        packages:{}
    }
  },
  methods: {
    //  function to fetch all agent
    fetchAllAgent(level){
      if (level == 'all'){
        this.createMessage = true;
        axios
            .post(this.$route("agent.mail.all_agents"))
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    // checks if the user has been selected already and shows an error alert if true     
                        if(this.selectedRecipient.length == 0) {
                            this.selectedRecipient.push(recipient);
                        } else {
                            let valObj = this.selectedRecipient.filter(function(elem){
                                if(elem.id == recipient.id) return elem.id;
                            });

                            if(valObj.length > 0){
                                toastr['error']('User added already', "error");
                            } else {
                                this.selectedRecipient.push(recipient);
                            }
                        }
                        this.recipients = [];       
                });   
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
            .finally(() => {
              this.createMessage = false;
            })
      }
    },

    //  function to fetch all level 2, level 3 agents or all schools under crownbirth
    fetchAgentCategory(cat){
      if (cat == 'all'){
        this.createMessage = true;
        axios
            .post(this.$route("agent.mail.all_category"), this.form)
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    if(recipient.name == undefined){
                      Object.assign(recipient, {name: recipient.tenant_name});
                    }
                    if(recipient.email == undefined){
                      Object.assign(recipient, {email: recipient.admin_email});
                    }
                    // checks if the user has been selected already and shows an error alert if true     
                        if(this.selectedRecipient.length == 0) {
                            this.selectedRecipient.push(recipient);
                        } else {
                            let valObj = this.selectedRecipient.filter(function(elem){
                                if(elem.id == recipient.id) return elem.id;
                            });

                            if(valObj.length > 0){
                                toastr['error']('User added already', "error");
                            } else {
                                this.selectedRecipient.push(recipient);
                            }
                        }
                        this.recipients = [];       
                });   
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
            .finally(() => {
              this.createMessage = false;
            })
      }
    },
    // function to search recipients to be added to class (returns 5 at a time)
    searchRecipient(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.mail.users");
        axios
            .post(uri, this.form)
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    if(recipient.name == undefined){
                        Object.assign(recipient, { name: recipient.tenant_name});
                    }      
                    if(recipient.email == undefined){
                      Object.assign(recipient, {email: recipient.admin_email});
                    }       
                });    
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
          this.recipients = [];
    },
    // function to search recipients to be added to class on pressing Enter key (returns 1 at a time)
    searchedRecipient(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.mail.searched_users");
        axios
            .post(uri, this.form)
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    if(recipient.name == undefined){
                        Object.assign(recipient, { name: recipient.tenant_name});
                    }      
                    if(recipient.email == undefined){
                      Object.assign(recipient, {email: recipient.admin_email});
                    }       
                });    
      
                // checks if the user has been selected already and shows an error alert if true
                if (res.data[0]){
                    if(this.selectedRecipient.length == 0) {
                        this.selectedRecipient.push(res.data[0]);
                    } else {
                        let valObj = this.selectedRecipient.filter(function(elem){
                            if(elem.id == res.data[0].id) return elem.id;
                        });

                        if(valObj.length > 0){
                            toastr['error']('User added already', "error");
                        } else {
                            this.selectedRecipient.push(res.data[0]);
                        }
                    }
                }
                this.form.receiver = '';
                this.recipients = [];
                this.loading = false
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
    },
    
    //  function to add the selected recipient to the recipients array
    setCurrRecipient(data){
        if(this.selectedRecipient.length == 0) {
            this.selectedRecipient.push(data);
        } else {
            // checks if the user has been selected already and shows an error alert if true
            let valObj = this.selectedRecipient.filter(function(elem){
                if(elem.id == data.id) return elem.id;
            });

            if(valObj.length > 0){
                toastr['error']('User added already', "error");
            } else {
                this.selectedRecipient.push(data);
            }
        }
        this.recipients = [];
        this.form.receiver = '';
    },
    
    //  function to remove a recipient from the recipients array
    removeRecipient(id){
      this.selectedRecipient.splice(id, 1)
    },
    // function to pass selected user / set of users to the server for saving 
    saveSelections(){
        this.createMessage = true;
        axios
            .post(this.$route("agent.mail.save"),
            {
                subject: this.form.subject,
                message: this.form.content,
                receivers: this.selectedRecipient
            })        
            .then((res) => {
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.recipients = [];
                this.$emit('message-added', res.data);
                this.closeMe()
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
              this.createMessage = false;
            })
    },
    closeMe() {
      this.my_modal.hide("create-message");
    },
  },
  mounted(){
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
</style>