<template>
<div>

    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

         <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
          <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-cash icon-gradient bg-plum-plate mr-2 "></i>
            Settlements  &nbsp;
            <b-badge href="#" variant="info" id="sche" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover target="sche"
                      :placement="'right'"
                      title="Payment Schedule"
                      triggers="hover focus"
                      :content="'Allows you to check all settlements made'">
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
            <div>
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="3%">#</th>
                <th>Settlement Name</th>
                <th>Amount</th>
                <th>Date Paid</th>
                <th>Status </th>
                <!-- <th>Phone No.</th> -->
                <!-- <th width="5%">Status</th> -->
                <!-- <th>Bursary Pay Category</th> -->
                <!-- <th width="5%">Action</th> -->
              </tr>
            </thead>
            <tbody>
              <tr v-for="(ss, index) in settlement_data.data" :key="ss.id">
                <td>
                  {{ index + 1 }}
                </td>
                <td>
                    <span class="badge badge-success badge-pill">
                      {{ss.customer_name}}
                    </span>
                </td>
                 <td>
                  {{ '₦'+ ss.amount}}
                </td>
                <td>
                  {{ss.date_paid}}
                </td>
                <td>
                  {{ss.status}}
                </td>
              </tr>
            </tbody>
          </table>
          <div  class="text-right card-footer table-responsive">
            <pagination
              :links="settlement_data.links"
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
    name: "Settlements",
    props: ['data'],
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
      heading: "Settlements",
      subheading:"Manage Online Settlements",
      icon: "vsm-icon pe-7s-cash icon-gradient bg-tempting-azure",
      slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    settlement_data: {},
  }},
    methods: {
        //  getAPIdata(){
        //    this.loading = true;
        //   axios
        //       .get('/bursary/getAllSettlements')
        //       .then((res) => {
        //          this.settlement_data= res.data;
        //          console.log(this.settlement_data);
                   
        //       })
        //       .catch((err) => {
        //       })
        //       .finally(() => {
        //         this.loading = false;
        //       });
        // },

        getAPIdata(page=1){
           this.loading = true;
           if(page != 1){
             page = page.split('=')[1]
           }
          axios
              .get('/bursary/getAllSettlements?page='+page)
              .then((res) => {
                 this.settlement_data= res.data;

                 var links = [{url:null, label:"Previous", active:false}];
                 var page_url = this.settlement_data.first_page_url.slice(0, -1)
                 for (var i = 1; i <= this.settlement_data.last_page; i++){
                    var active = (i==page)? true : false;
                    if(i == this.settlement_data.last_page){
                       links.push({url:page_url+i, label:"Next", active:false})
                    }else{
                      links.push({url:page_url+i, label:i, active:active})
                    }
                 }
                 this.settlement_data.links = links
                 console.log(this.settlement_data)
                 
                   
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
