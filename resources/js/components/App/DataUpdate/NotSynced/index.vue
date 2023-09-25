<template>
  <div>
      <div class="card-body"> 
          <div class="alert alert-info">
              <p>
                  This is where you update your student Biodata as well as student class.  Please find
                  the <strong>make request button below</strong> to create a new request.
              </p>
              <p>
                  <strong>Note:</strong> Student record have to be done singularly but bulk payment can be made for them all.
              </p>
          </div>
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
                        List of student records that are yet to be updated
                    </div>
                    <div
                        class="btn-actions-pane-right actions-icon-btn"
                    >
                    <button type="button" class="btn btn-success btn-sm" @click="$bvModal.show('data-update')">Make Request</button>
                    <button type="button" class="btn btn-info btn-sm" @click="$bvModal.show('make-payment');user_id=false">Make Payment</button>
                    <button type="button" class="btn btn-dark btn-sm" @click="$bvModal.show('payment-history');">View Transaction</button>
                        
                        
                    </div>
                </div>
               <div class="card-body">
                    <div class="table-responsive-sm" v-if="records.data.length">
                        <table class="table table-bordered table-sm table-striped table-hover">
                            <thead>
                                <tr>
                                <th width="2%">#</th>
                                <th>Original Data</th>
                                <!-- <th width="45%">Edited Data</th> -->
                                <th> Paid </th>
                                <th >Action</th>
                                </tr>
                            </thead>
                            <tbody >
                                <tr v-for="(stu, index) in records.data" :key="index">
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
                                    <!-- <td style="vertical-align: middle;">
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
                                        
                                    </td> -->
                                    <td style="vertical-align: middle;">
                                        <span class="badge" :class="{
                                            'badge-danger' : stu.has_paid=='no',
                                            'badge-success' : stu.has_paid=='yes',
                                        }">
                                            {{stu.has_paid}}
                                        </span>
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <div v-if="stu.has_paid=='no' ">
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="btn btn-danger"
                                                @click="
                                                $bvModal.show('make-payment')
                                                user_id=stu.userid
                                                "
                                            >
                                            
                                                <span class="text-white"><strong>Make payment</strong></span>
                                            </button>
                                        </div>
                                        <div
                                            v-if="stu.has_paid=='yes'"
                                        >
                                        <button
                                            type="button"
                                            tabindex="0"
                                           class="btn btn-success"
                                            @click="$bvModal.show('make-request');current=stu"
                                        >
                                        
                                            <span>Change Data</span>
                                        </button>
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
    <b-modal size="lg" id="make-request" title="Change Biodata " hide-footer>
        <Create :my_modal="$bvModal" :sub_sch_type="sub_sch_type" @added="fetchData"  :current="current"   />
    </b-modal>
     <b-modal size="lg" id="data-update" title="Make a new request " hide-footer>
        <ChangeData :my_modal="$bvModal" :sub_sch_type="sub_sch_type" @added="fetchData"  :current="current"   />
    </b-modal>
     <b-modal size="lg" id="data-update-edit" title="Edit student record " hide-footer>
        <Edit :my_modal="$bvModal" :sub_sch_type="sub_sch_type" @updated="fetchData"  :user="current"   />
    </b-modal>
    <b-modal size="lg" id="make-payment" title="Make payment " hide-footer>
        <MakePayment :my_modal="$bvModal" @updated="fetchData"  :user_id="user_id"   />
    </b-modal>
    <b-modal size="lg" id="payment-history" title="Payment history " hide-footer>
        <PaymentHistory :my_modal="$bvModal" @created="fetchData"    />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Pagination from "@/AppLayouts/Components/Pagination.vue";

import Create from './Partials/Create';
import ChangeData from './Partials/ChangeData';
import Edit from './Partials/Edit';
import MakePayment from './Partials/MakePayment';
import PaymentHistory from './Partials/PaymentHistory';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

export default {
    props:['session', 'sessionActive'],
    components: {
        Pagination,
        'font-awesome-icon': FontAwesomeIcon,
        VueElementLoading,Create,Edit,MakePayment,PaymentHistory,ChangeData,
    },
    data() {
        return {
        records: {data:[]},
        current: {},
        filters: {},
        loading:false,
        user_id:false,
        schoolcode:'',
        sub_sch_type:'',
        }
    },
    methods:{
        // method to get the next page of items
        getNextPage(k) {
            this.currentLink =k;
            this.getData(this.filters, k)

        },
        fetchData(){
            this.loading = true;
             
            axios
            .post("/ogsera/data_update/paginated", {not_synced:true})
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
        persistUpdateToOgsera(data) {
            data.webhook_url=this.$page.app.url +'/data_update/auto_update';
            data.reference_id= data.id;
            this.$swal({
                icon: "warning",
                title: "Persist  Update to OGSERA",
                text: "Are you sure you want to Perform this operation ? ",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes i agree",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.loading = true;
                    let payload={...data}
                    axios
                    .post(this.getOgseraUrl("/api/edutams/data_update/create/"+this.schoolcode), payload)
                    .then((res) => {
                        toastr.success("Action  sucessful")
                        this.changeStudentStatus(data.id)
                        // setTimeout(() => {
                        //     this.$swal("Success", "Your request for Biodata and change of class\
                        //     for this student record has been sent to OGSERA. Please visit the next tab to track your request status", "success");
                            
                        // }, 1000);
                    })
                    .catch((err) => {
                        if(err.response.status==500) {
                            this.$swal("Error", "Unable to process request, please try again later", "error");
                            return ;
                        }
                        if(err.response.status==405) {
                            this.$swal("Error", err.response.data, "error");
                            return ;
                        }
                        this.$swal("Error", "Something went wrong", "error");
                        // this.loading=false;

                    })
                    .finally(() => {
                        // this.loading = false;
                    });
                } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                
                }
            });
        },
        changeStudentStatus(id) {
            this.loading=true;
            axios
            .get(`/ogsera/data_update/change_status_to_synced/${id}`)
            .then((res) => {
                this.loading=false;

               this.$swal("Success", "Your request for Biodata and change of class\
                    for this student record has been sent to OGSERA. Please visit the next tab to track your request status", 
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
            this.sub_sch_type=res.data.sub_sch_type;
            
        })

    }
}
</script>

<style>

</style>