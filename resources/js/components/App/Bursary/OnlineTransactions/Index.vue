<template>
<div>

    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <!-- now you see me? -->
         <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Online Transactions    &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche"
                      :placement="'right'"
                      title="Payment Schedule"
                      triggers="hover focus"
                      :content="'Allows you to check all transactions made online'">
            </b-popover>
          </div>
          <!-- <div class="btn-actions-pane-right">
            <button class="btn btn-md btn-focus float-right" type="button" @click="$bvModal.show('add-paynamet')">
              <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
                <span>Add Payment Name</span>
            </button>
          </div> -->
        </div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
          <div class="card-body">
            <div class="row">
              <div class="col-md-5"></div>
              <div class="col-md-4"></div>
              <div class="col-md-3">
                <div class="card mb-3 widget-content" style="height:80px">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">Total Amount</div>
                      <!-- <div class="widget-subheading">Homework</div> -->
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers text-success">
                        <span> 0 </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
          <div>
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="3%">#</th>
                <th width="11%">Name of Fee</th>
                <th>Amount</th>
                <th>Bank Name</th>
                <th>Account No.</th>
                <th>Paid By </th>
                <th>Date/Time Paid</th>
                <th>Phone No.</th>
                <!-- <th width="5%">Status</th> -->
                <!-- <th>Bursary Pay Category</th> -->
                <!-- <th width="5%">Action</th> -->
              </tr>
            </thead>
            <tbody>
              <tr v-for="(tr, index) in transaction_data.data" :key="tr.id">
                <td>
                  {{ index + 1 }}
                </td>
                <td>
                  <!-- {{ JSON.parse(tr.items)}} -->
                  <span v-for="(feeName, i) in  JSON.parse(tr.items)" :key="i" class="m-2 badge badge-success badge-pill">
                    {{feeName.item + ' ' +  ' ₦'+feeName.unit_cost}}
                  </span>
                </td>
                 <td>
                  {{ '₦'+ tr.amount}}
                </td>
                <td>
                  {{ tr.merchant.bank_slug}}
                </td>
                <td>
                  {{ tr.customer.acc_number}}
                </td>
                <td>
                  {{ tr.customer.first_name +' '+tr.customer.last_name }}
                </td>
                <td>
                  {{ tr.date_paid}}
                </td>
                <td>
                  {{ tr.customer.phone}}
                </td>
              </tr>
            </tbody>
          </table>
          <div  class="text-right card-footer table-responsive">
            <pagination
              :links="transaction_data.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div>
        </div>
        </div>
      </div>

    </div>

</div>
</template>

<script>
import Main from '@/AppLayouts/Wrappers/baseLayout';
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/AppLayouts/Components/Pagination";


export default {
    name: "OnlineTransactions",
    // props: ['data'],
    components: {
        PageTitle,
        VueElementLoading,
        Spinner,
        Pagination,

    },
    layout: (h, page) => h(Main, [page]),
    data () {
    return {
      loading: false,
      heading: "Online Transactions",
      subheading:"Manage Online Transactions",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    transaction_data: {},
    
  }},
    methods: {
      getAPIdata(page=1){
           this.loading = true;
           if(page != 1){
             page = page.split('=')[1]
           }
          axios
              .get('/bursary/getAllTransaction?page='+page)
              .then((res) => {
                console.log(res.data);
                 this.transaction_data= res.data.transactions;
                console.log(this.transaction_data);

                 var links = [{url:null, label:"Previous", active:false}];
                 var page_url = this.transaction_data.first_page_url.slice(0, -1)
                 for (var i = 1; i <= this.transaction_data.last_page; i++){
                    var active = (i==page)? true : false;
                    if(i == this.transaction_data.last_page){
                       links.push({url:page_url+i, label:"Next", active:false})
                    }else{
                      links.push({url:page_url+i, label:i, active:active})
                    }
                 }
                 this.transaction_data.links = links
                //  console.log(this.transaction_data)
                 
                   
              })
              .catch((err) => {
              })
              .finally(() => {
                this.loading = false;
              });
        },

        getNextPage(k) {
              this.getAPIdata(k);
        },
    },
        

    mounted:function(){
        this.getAPIdata();
    },
};
</script>
