<template>
    <div class="main-card card">
      <VueElementLoading :active="EditPlanLoading" spinner="line-scale" color="var(--primary)" />
        <div class="scroll-area-lg">
            <div class="table-responsive-sm table-responsive">
            <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
            />
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                    <th width="5%">#</th>
                    <th>Name</th>
                    <th>Amount Paid</th>
                    <th>Transaction Date/Time</th>
                </tr>
                </thead>
                <tbody>
                    <tr v-for="(bc, index) in transactions_breakdown" :key="bc.id">
                        <td>{{ index+1  }}</td>
                        <td>{{ bc.name}}</td>
                        <td>{{ bc.amount}}</td>
                        <td>{{ bc.trans_date}}</td>
                    </tr> 
                </tbody>
            </table>
            </div>
        </div>
        
    </div>
  </template>
  
  <script>
  import toastr from "toastr";
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  import VueElementLoading from "vue-element-loading";
  export default {
    
    name: "Breakdown",
    props:['bc'],
    components: {
      VuePerfectScrollbar,
      VueElementLoading
    },
    data: () => ({
        loading: false,
        form:new Form( {
            display_name: "",
            price:"",
            plan_id:"",
            id: "",
        }),
        EditPlanLoading : false,
        transactions_breakdown:"",
        bece_applicant_details:"",

    }),
    methods: {
  
        get_bece_transaction_breakdown(bc){
      // console.log(bc);

        this.loading = true;
        axios({
               method: 'post',
               url: this.$route("agent.get_bece_transactions_breakdown",{tenant_id:bc.tenant_id, bulk_id:bc.bulk_transaction_id})    
             })
          .then((res) => {
            this.transactions_breakdown = res.data.applicant_details;
            this.bece_applicant_details = res.data.transaction_details;
            console.log(this.transactions_breakdown, 11111);
            console.log(this.bece_applicant_details, 22222);
           
          })
          .catch((err) => {
            swal("Error", "Unable to fetch transaction record");
          })
          .finally(() => {
            this.loading = false;
          });
      },
     updatePlan() {
        this.EditPlanLoading = true;
        // let data = new FormData();
        // data.append("display_name", this.plan_details.display_name);
        // data.append("price", this.plan_details.price);
        // data.append("plan_id", this.plan_details.plan_id);
        // data.append("id", this.plan_details.id);
  
  
        axios
          .post("/agent/my_plan/update", this.form)
          .then((data) => {
              this.$swal(
                "Done",
                this.getMessage('editSuccess', ['Plan']),
                "success"
              );
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: []
              });
          }).catch((error) => {
            this.$swal("Error", error.response.data.message, "error");
            this.EditPlanLoading  = false;
          });
  
      },
  
  
      closeMe() {
        this.my_modal.hide("edit-plan");
      }
    },
  
    mounted: function() {
        this.get_bece_transaction_breakdown(this.bc)
    }
  };
  </script>
  
  <style scoped>
  </style>
  