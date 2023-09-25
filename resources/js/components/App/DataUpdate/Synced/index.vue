<template>
  <div>
      <div class="card-body"> 
          <!-- <div class="alert alert-info">
              <p>
                  This is where you update your student Biodata as well as student class.  Please find
                  the <strong>make request button below</strong> to create a new request.
              </p>
          </div> -->
          <!-- <div class="text-right">
          </div>              -->
        <div class="row mt-3 mb-3">
            <div class="col-12">
                <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
            />
           <div class="card">
                <div class="card-header-tab card-header">
                    <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                    <!-- <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i> -->
                        <!-- List of student records that are yet to be updated -->
                    </div>
                    <!-- <div
                        class="btn-actions-pane-right actions-icon-btn"
                    >
                    <button type="button" class="btn btn-success btn-sm" @click="$bvModal.show('make-request')">Make Request</button>
                    <button type="button" class="btn btn-info btn-sm" @click="$bvModal.show('make-payment');user_id=false">Make Payment</button>
                    <button type="button" class="btn btn-dark btn-sm" @click="$bvModal.show('payment-history');">View Transaction</button>
                        
                        
                    </div> -->
                </div>
               <div class="card-body">
                    <div class="table-responsive-sm" v-if="records.data.length">
                        <table class="table table-bordered table-sm table-striped table-hover">
                            <thead>
                                <tr>
                                <th width="2%">#</th>
                                <th width="45%">Original Data</th>
                                <th width="45%">Edited Data</th>
                                <th>  Status </th>
                                <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody v-for="(stu, index) in records.data" :key="index">
                                <tr>
                                    <td style="vertical-align: middle;">{{ index + 1 }}</td>
                                   <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                <img
                                                    width="42"
                                                    height="50"
                                                    :src="stu.initial_data.userRecords.image"
                                                    alt=""
                                                    class="rounded"
                                                />
                                                </div>
                                                <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                        {{ stu.initial_data.userRecords.lname + " " + stu.initial_data.userRecords.fname + " " + stu.initial_data.userRecords.mname }}
                                                    </div>
                                                    <div class="widget-subheading">
                                                        {{ stu.initial_data.userRecords.sex }} {{ stu.initial_data.userRecords.dob }}
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <p class="mb-0" v-if="stu.initial_data.userRecords.lga !=null"><b>Lga </b>{{ stu.initial_data.userRecords.lga.state.stname + ' - ' +stu.initial_data.userRecords.lga.lganame }} </p>
                                                        <p class="mb-0"  v-else><b>Lga: </b>Not set </p>
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <b>Religion:</b> {{ stu.initial_data.userRecords.religion !=null ? stu.initial_data.userRecords.religion : 'Not set' }} 
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <b>Class name:</b> {{ stu.initial_data.userRecords.class_name }} 
                                                    </div>
                                                    <div class="widget-subheading" >
                                                        <b>Request date:</b> {{stu.created_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}} 
                                                    </div>
                                                </div>
                                                <div class="widget-content-right" v-if="stu.initial_data.userRecords.userid">
                                                    <div class="badge badge-danger">{{ stu.initial_data.userRecords.userid }}</div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        
                                    </td>
                                    <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                <img
                                                    width="42"
                                                    height="50"
                                                    :src="stu.image"
                                                    alt=""
                                                    class="rounded"
                                                />
                                                </div>
                                                <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                        {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                                                    </div>
                                                    <div class="widget-subheading">
                                                        {{ stu.sex }} {{ stu.dob }}
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <p class="mb-0" v-if="stu.lga !=null"><b>Lga </b>{{stu.lga.state.stname + ' - '+ stu.lga.lganame }} </p>
                                                        <p class="mb-0"  v-else><b>Lga: </b>Not set </p>
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <b>Religion:</b> {{ stu.religion !=null ? stu.religion : 'Not set' }} 
                                                    </div>
                                                    <div class="widget-subheading mb-1" >
                                                        <b>Class name:</b> {{ stu.class_name }} 
                                                    </div>
                                                    <div class="widget-subheading " >
                                                        <b>Last edit:</b> {{stu.updated_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}} 
                                                    </div>
                                                </div>
                                                <div class="widget-content-right" v-if="stu.userid">
                                                    <div class="badge badge-danger">{{ stu.userid }}</div>
                                                    
                                                </div>
                                                
                                            </div>
                                        </div>
                                        
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <span class="badge" :class="{
                                            'badge-danger' : stu.ogsera_status=='declined',
                                            'badge-success' : stu.ogsera_status=='approved',
                                            'badge-info' : stu.ogsera_status=='processing',
                                        }">
                                            {{stu.ogsera_status}}
                                        </span>
                                        <p v-if="stu.ogsera_status=='declined'" @click="$bvModal.show('declineMessage'); currentData=stu" class="text-info " style="text-decoration:underline;cursor:pointer">View Reason</p>
                                    </td>
                                     <td style="vertical-align: middle;">
                                        <div class="btn-actions-pane-right actions-icon-btn">
                                        <b-dropdown
                                            toggle-class="btn-icon btn-icon-only"
                                            variant="link"
                                            right
                                        >
                                            <span slot="button-content">
                                            <font-awesome-icon icon="th" />
                                            </span>
                                            <div v-if="stu.ogsera_status=='processing'">
                                                <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="check_status(stu)"
                                                >
                                                    <i class="dropdown-icon lnr-inbox"></i>
                                                    <span >Check status.</span>
                                                </button>
                                            </div>
                                            
                                        </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info shadow-sm" v-else>
                        <h4>No records found</h4>
                    </div>
               </div>
           </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <pagination :links="records.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
    </div>
    <!-- Modals -->
    <b-modal size="lg" id="make-request" title="Make a new request " hide-footer>
        <Create :my_modal="$bvModal" @added="fetchData"  :current="current"   />
    </b-modal>
    <b-modal  id="declineMessage" title="Decline message ">
        <div class="card">
            <div class="card-body">
                <h1 style="font-size: 1.2rem;line-height: 27px;">Your Biodata update and change of class request has been declined by the Ministry of Education.</h1>
                    <strong>Reason for declination is stated below</strong>
                <div class="alert alert-danger">
                    <p>
                        {{currentData.declination_message}}
                        <!-- Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sint, debitis? -->
                    </p>
                </div>
            </div>
        </div>
    </b-modal>
    
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Pagination from "@/AppLayouts/Components/Pagination.vue";

import Create from './Partials/Create';

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

export default {
    
    components: {
        Pagination,
        'font-awesome-icon': FontAwesomeIcon,
        VueElementLoading,Create,
    },
    data() {
        return {
        records: {data:[]},
        current: {},
        filters: {},
        loading:false,
        user_id:false,
        currentData:{}
        }
    },
    methods:{
        // method to get the next page of items
        getNextPage(k) {
            this.currentLink =k;
            this.fetchData(this.filters, k)

        },
        fetchData(){
            this.loading = true;
             
            axios
            .post("/ogsera/data_update/paginated")
            .then((res) => {
                this.records=res.data;
            })
            .catch((err) => {
                this.$swal("Error", "Error", "error");
                this.loading=false;

            })
            .finally(() => {
                this.loading = false;
            });
        },
        
        check_status(data) {
            this.loading=true;
            axios
            .get(this.getOgseraUrl(`/api/edutams/data_update/check_status/${this.schoolcode}/${data.id}`))
            .then((res) => {
                
                this.aupdateLocalRecord(res.data, data)
                
            })
            .catch((err) => {
                this.loading=false;

                if(err.response.status==500) {
                    this.$swal("Error", "Unable to process request, please try again later", "error");
                    return ;
                }
                this.$swal("Error", "Something went wrong", "error");

            })
            .finally(() => {
                this.loading = false;
            });
        },
        aupdateLocalRecord(d, data) {
            axios
            .put(`/ogsera/data_update/update_local_record/${data.id}`, d)
            .then((res) => {
                this.loading=false;
                
               this.$swal("Success", "Action successful", 
                "success");
                this.fetchData()
            })
            .catch((err) => {
                this.loading=false;

                if(err.response.status==500) {
                    this.$swal("Error", "Unable to process request, please try again later", "error");
                    return ;
                }
                this.$swal("Error", "Something went wrong", "error");

            })
            .finally(() => {
                this.loading = false;
            });
        }
        
    },
    mounted(){
        this.fetchData()
         axios
        .get('/dashboard/admin/subSchool')
        .then((res) => {
            this.schoolcode = res.data.school_state_code ?? this.$page.tenant.school_code;
            
        })
    }
}
</script>

<style>

</style>