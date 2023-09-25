<template>
   <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
        <VueElementLoading
        :active="loading2"
        spinner="line-scale"
        color="var(--primary)"
        text="Running transaction requery..."
        />
    <form @submit.prevent="save" enctype="multipart/form-data" >
        <div class="card-body shadow-none">
        <div class="alert alert-info "  >
            <p class="mb-1">Placement transaction history for {{activeSession.sesname}} </p>
            
            <!-- <div class="text-right">
                <button class="btn btn-success" type="button" @click="makePayment()">Make payment</button>
            </div> -->
        </div>
        <div class="row mb-3" >
    
            <div class="col-md-4 mb-2 ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Transaction status</span>
                    </div>
                    <select name="" id="" v-model="filters.status" class="form-control" @change="fetchStudents(currentLink)">
                        <option value="">select</option>
                        <option value="failed">Failed</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4 mb-2 ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Search</span>
                    </div>
                    <input type="text" v-model="filters.search" @input="fetchStudents(currentLink)" placeholder="Bulk transaction id"  class="form-control">
                </div>
            </div>
        </div>
        <div class="table-responsive-sm"  >
        <table class="table table-bordered table-sm table-striped table-hover">
        <thead>
            <tr>
                <th width="2%">#</th>
                <th >Bulk Transaction ID</th>
                <th >Description </th>
                <th>Total Users</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody v-if="data.data.length">
            <tr v-for="(stu, index) in data.data" :key="index">
                <td>{{ index + 1 }}</td>
                <td>
                    {{stu.bulk_transaction_id}} 
                </td>
                <td>
                    {{stu.trans_desc}} 
                </td>
                <td>
                    {{stu.total_users}} 
                </td>
                <td>
                    {{stu.total_amount}} 
                </td>
                <td class="text-center">
                <span 
                    class="badge"
                    :class="{
                        'badge-danger': stu.trans_status =='failed',
                        'badge-warning': stu.trans_status =='pending',
                        'badge-success': stu.trans_status =='approved',
                    }"
                >
                    {{stu.trans_status}}
                </span>
                </td>
                <td>
                    <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                        >
                            <span slot="button-content">
                            <font-awesome-icon icon="th" />
                            </span>
                            <div v-if="stu.trans_status!='approved'">
                                <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="requeryTransaction(stu.bulk_transaction_id)"
                                >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span class="text-danger"><strong>Requery</strong></span>
                                </button>
                            </div>
                                <div v-else>
                                <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span class=""><strong>Print</strong></span>
                                </button> -->
                            </div>
                        </b-dropdown>
                    </div>
                    
                </td>
            </tr>
        </tbody>
        </table>
        </div>
        <div class="alert alert-info shadow-sm" v-if="data.data.length==0">
        <h4>No records found</h4>
        </div>
        <div class="">
            <pagination :links="data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
        </div>
        </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <!-- <button class="btn btn-success px-3" type="button"  v-if="data.length" @click="requeryTransaction()">Requery</button> -->

        <!-- <button  type="submit" class="btn btn-primary btn-sm" >Create</button> -->
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import Pagination from "@/AppLayouts/Components/Pagination.vue";

export default {
    components:{
        VueElementLoading,'font-awesome-icon': FontAwesomeIcon,Pagination
    },
    props:['my_modal', 'activeSession'],
    data(){
        return {
            loading:false,
            loading2:false,
            form:{},
            studentIds:[],
            data:{data:[]},
            price:1000,
            trans_data:[],
            current:{},
            currentLink:false,
            filters:{status:''}
        }
    },
    computed:{
        allStudentIds() {
            return this.data.data.map(el => el.user_id);
        },
        
    },
    methods:{
        fetchStudents(url){
            this.loading=true;
            let uri = url?  url : "/ogsera/placement/transaction/not-successful"

            axios.post(uri, {session: this.activeSession.id, filters: this.filters})
            .then(res => {
                this.data=res.data;
                this.loading=false;

            }).catch(err => {
                this.loading=false;
                toastr.error('Unable to fetch data please try again')
                
            }).finally(() => {
                this.loading=false;

            })
        },
       
        getNextPage(k) {
            this.currentLink =k;
            this.fetchStudents(k)

        },
        setValue(d){
            if(d.target.checked) this.studentIds=this.data.map(el => el.user_id)
            else {
                this.studentIds=[]
            };
        },
        
        requeryTransaction(id) {
            this.$swal({
                icon:'warning',
                title: 'Requery Transaction',
                text: 'Are you sure you want to perform this operation?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes Continue!',
                cancelButtonText: 'No, Exit!',
                cancelButtonColor: '#d92550',
                showCloseButton: true,
                showLoaderOnConfirm: true
            }).then((result) => {
                if(result.value) {
                    this.loading2 = true;
                    
                    axios
                    .post("/ogsera/placement/transaction/create/response?transref=" + id)
                    .then((response) => {
                        toastr["success"]("Operation succesful", "success"); 
                        this.$emit('created');
                        this.loading2 = false;

                        this.fetchStudents(this.currentLink)

                    })
                    .catch((error) => {
                        this.loading2 = false;
                        toastr["error"]("Payment not succesful, something went wrong", "error"); 
                    }).finally(()=>  this.loading2 = false);
                    
                } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info')
                }
            })
            
                
        },
        closeMe(){
            this.my_modal.hide("placemet-payment-requery");
        },
    },
    mounted(){
       
        this.fetchStudents(this.currentLink)
    }
}
</script>

<style>
    .tyle {
        height:18px !important;
        width:18px !important;
    }
    .b {
        font-size: 18px !important;
    }
</style>