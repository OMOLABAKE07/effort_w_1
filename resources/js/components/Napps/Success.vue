<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <div class="align-center">
            <center>
              <img :src="'/images/tams@2x.png'" width="150px" alt />
            </center>
          </div>
          <div class="modal-dialog w-400 mx-auto">
            <div class="modal-content">
              <div class="modal-body">
                <div class="h5 modal-title text-center">
                  <h4 class="mt-2">
                    <div> <h2 class="text-success font-italic">Congratulations !!!</h2></div>
                  </h4>
                </div>
                 <div class="card">
                    <div class="card-body">
                        <h3 class="font-italic font-weight-bold text-uppercase text-center ">{{ school.tenant_name }}</h3>
                        <div class="text-center">
                           <div class="alert alert-info">
                               A School account has been created for you on the EDUTAMS Platform.
                               also a welcome email has been sent to you
                           </div>
                            <i>Your school Infomation is listed below</i>
                            <p class="text-center">
                               <b>School Name</b>: {{school.tenant_name}}<br/>
                               <b>School URL</b>: https://{{school.domains[0].domain}}<br/>
                            
                               <b>Administrator Name </b>: {{school.admin_lname}} {{school.admin_fname}}<br/>
                               <b>Administrator E-mail </b>: {{school.admin_email}}<br/>
                               <b>Administrator Phone </b>: {{school.admin_phone}}
                            </p>
                        </div>

                        <div class="text-center" v-if="!transaction">
                           <div class="alert alert-warning">
                               Click on the Pay Now button below to complete your Subscription
                           </div>
                            <b-button type="button" @click="makePayment()" ariant="primary" size="lg"><i class="fa fa-money"></i> Pay Now</b-button>
                        </div>

                        <div class="my-3 text-center" v-else>
                            <div class="alert alert-warning">
                               Click on the Login button below to complete your School Setup
                           </div>
                            <inertia-link class="btn btn-sm btn-primary" :href="'https://'+school.domains[0].domain">
                                  <i class="fa fa-money"></i> Login
                            </inertia-link>
                        </div>
                    </div>
                </div>
              </div>
              <div class="modal-footer clearfix">
                <div class="float-right">
                  <b-button type="button" @click="back()" ariant="primary" size="lg">   <i class="fa fa-money"></i> Back to form</b-button>
                </div>
              </div>
            </div>
          </div>
          <div
            class="text-center text-white opacity-8 mt-3"
          >Copyright &copy; EDUTAMS {{ new Date().getFullYear() }}</div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import Layout from "@/AgentLayouts/Wrappers/pagesLayout";
export default {
    props : {
        school : {},
        transaction : {}
    },
  data() {
    return {
        
    };
  },
  // Using a render function
  layout: (h, page) => h(Layout, [page]),

  methods: {
    makePayment() {
       axios
        .post("/napps/pay", this.school)
        .then((res) => {
            this.payWithAutocredit(res.data);
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    payWithAutocredit(data) {
            var handler = PayDirect.invoice({
            "key": "PUB_DEMO_AC614C7A8214F08",
            "orderid" : data.trans_id,
            "customer": {
                "first_name": this.school.admin_fname,
                "last_name": this.school.admin_lname,
                "email": this.school.admin_email,
                "phone": this.school.admin_phone
            },
            "due_date": data.created_at,
            "fee_bearer": "client",
            "revenue_id": data.revenue_id,
            "items": [
                {
                "item": "Demo Payment",
                "unit_cost": data.amount,
                }
            ],
            callback: function(response) {
                console.log(response);
                location.href ='/napps/callback/'+response.reference_code;
            },
            onClose: function() {
                console.log('Window Closed.');
                location.href ='/index.php';
            }
            });
            handler.openIframe();
        },
    back() {
      
      this.$inertia.post(
        "/agent/make-payment",
        {},
        {
          replace: false,
          preserveState: true,
          preserveScroll: false,
          only: []
        }
      );
    },
  }
};
</script>

<style scoped>
</style>
