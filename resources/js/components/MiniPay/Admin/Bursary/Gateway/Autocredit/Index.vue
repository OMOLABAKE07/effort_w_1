<template></template>

<script src="http://autocredit.cc/js/autocredit3.js"></script>
<script>
export default {
  methods: {
    payWithAutocredit() {
      var handler = PayDirect.invoice({
        public_key: "PUB_DEMO_AC5F192BBDEDBDC",
        order_id: this.trans_id,
        customer: {
          first_name: this.fname,
          last_name: this.lname,
          email: this.email,
          phone: this.phone_no,
        },
        due_date: "12/30/2016",
        fee_bearer: "client",
        items: [
          {
            item: "Demo Payment",
            unit_cost: this.amount,
          },
        ],
        callback: function (response) {
          return (location.href =
            this.page.app.url +
            "/subscription_transaction/response?transref=" +
            response.reference_code);
        },
        onClose: function () {
          console.log("Window Closed.");
          return (location.href =
            this.page.app.url +
            "/subscription_transaction/response?transref=" +
            response.reference_code);
        },
      });
      handler.openIframe();
    },
  },
  created() {
    this.payWithAutocredit();
  },
};
</script>