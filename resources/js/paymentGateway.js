function auto_credit(data) {
    let items = []
    data.forEach(d => {
        var person = {
            item: d['paymentname']['name'],
            unit_cost: d['instValue'],
            revenue_head_code: d['paymentname']['rev_code'],
        }
        items.push(person);
    });
    var trans_id = data[0]['bulk_orderid'];
    var handler = PayDirect.invoice({
        public_key: data[0]['pub_key'],
        order_id: trans_id,
        customer: {
            first_name: data[0]['fname'],
            last_name: data[0]['lname'],
            email: data[0]['admin_email'],
            phone: data[0]['admin_phone'],
        },
        fee_bearer: items.lenght > 1 ? data[0]['bulk_fee_bearer'] : data[0]['paymentname']['fee_bearer'] ? data[0]['paymentname']['fee_bearer'] : "client",
        items: items,
        callback: function(response) {
            axios
                .get("/bursary/confirm/cardpay?transref=" + trans_id + "&user_id=" + data[0]['user_id'])
                .then((response) => {
                    eventBus.$emit("PaymentSuccess", { data: response });
                })
                .catch((error) => {
                    eventBus.$emit("PaymentFailed", { data: error });
                });
        },
        onClose: function() {
            console.log("Window Closed.");
        },
    });
    handler.openIframe();
}


function xpress_pay(data, hash) {

    const publicKey =  data[0]['pub_key']; //'XPPUBK-08a28e12b1687744ff075578f80fcd92-X' //;

    const transactionId = data[0]['bulk_orderid'];
    const userId = data[0]['user_id'];
    var email = data[0]['admin_email'];
    const body = {
        "publicKey": publicKey,
        "logoURL": "https://api.elasticemail.com/userfile/5d028e25-bd86-4559-b7c2-31e5870bbbf9/accessnew.jpg",
        "transactionId": transactionId,
        "amount": data[0]['instValue'],
        "currency": "NGN",
        "country": "NG",
        "email": email,
        "phoneNumber": data[0]['admin_phone'],
        "firstName": data[0]['fname'],
        "lastName": data[0]['lname'],
        "hash": hash,
        "callbackUrl": data[0]['base_url']+"/bursary/confirm/cardpay?transref=" + transactionId + "&user_id=" + userId

    };
    // console.log(body);
    xpressPayonlineSetup(body);
}

module.exports = { auto_credit, xpress_pay }
