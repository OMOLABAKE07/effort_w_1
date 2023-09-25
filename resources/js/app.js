/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');



var sprintf = require('sprintf-js').sprintf,
    vsprintf = require('sprintf-js').vsprintf;

import Vue from 'vue';
import './plugins/vuetify';
import EngNotification from './Notification/lang/eng';
import FreNotification from './Notification/lang/fre';
import { InertiaApp } from '@inertiajs/inertia-vue';
import VueMeta from 'vue-meta';
import BootstrapVue from "bootstrap-vue";
import VueSweetalert2 from 'vue-sweetalert2';
import VueChatScroll from 'vue-chat-scroll';
import VueMask from 'v-mask';
import { Form, HasError, AlertError } from 'vform';
import VueHtmlToPaper from 'vue-html-to-paper';
import VueCookies from 'vue-cookies';
import { InertiaProgress } from '@inertiajs/progress';
import VueCountdownTimer from 'vuejs-countdown-timer';
import 'vue-toastification/dist/index.css'
import Toast from 'vue-toastification';
Vue.use(VueCountdownTimer);

// import VueKatex from 'vue-katex';
// import 'katex/dist/katex.min.css';
// import 'katex/dist/contrib/mhchem.js'
// import VueMathjax from 'vue-mathjax'
// Vue.use(VueMathjax)
// Vue.use(VueKatex);

// Parameters for the vue html-to-aer
const options = {
    name: "_blank",
    specs: ["fullscreen=yes", "titlebar=no", "scrollbars=no"],
    styles: [
        "https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css",
        "https://unpkg.com/kidlat-css/css/kidlat.css",
    ]
};
const paymentGateway = require('./paymentGateway');

Vue.use(InertiaApp);
Vue.use(BootstrapVue);
Vue.use(VueSweetalert2);
Vue.use(VueChatScroll);
Vue.use(VueMask);
Vue.use(Toast)
window.Form = Form;
Vue.component(HasError.name, HasError);
Vue.component(AlertError.name, AlertError);
Vue.use(VueCookies);
Vue.use(VueHtmlToPaper, options);
Vue.use(require('vue-moment'));

InertiaProgress.init({
    // The delay after which the progress bar will
    // appear during navigation, in milliseconds.
    // Just testing my github repo and issue 
    delay: 250,

    // The color of the progress bar.
    color: '#fbc2eb', //'#29d',

    // Whether to include the default NProgress styles.
    includeCSS: true,

    // Whether the NProgress spinner will be shown.
    showSpinner: true,
});

// set default config
Vue.$cookies.config('30d');

window.eventBus = new Vue();


Vue.use(VueMeta, {
    refreshOnceOnNavigation: true
})
var th_val = ['', 'thousand', 'million', 'billion', 'trillion'];
// System for uncomment this line for Number of English
// var th_val = ['','thousand','million', 'milliard','billion'];

var dg_val = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
var tn_val = ['ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
var tw_val = ['twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

Vue.mixin({
    methods: {
        validationError(field) {
            if (this.$page.errors.hasOwnProperty(field)) {
                return this.$page.errors[field][0];
            }
            return null
        },
        getOgseraUrl(url){
            // return `http://edu_moest.test${url}`;
            return `https://ogsera.ogunstate.gov.ng${url}`;
        },
        agentHasPermission(perm) {
            let status = false;
            window._.forEach(JSON.parse(this.$page.auth.user.permissions), function(value) {
                if (perm == value) {
                    status = true;
                }
            });
            return status;
        },
        userHasPermission(perm) {
            let status = false;
            window._.forEach(this.$page.auth.permissions, function(value) {
                if (perm == value.name) {
                    status = true;
                }
            });
            return status;
        },
        userHasRole(role) {
            let status = false;
            window._.forEach(this.$page.auth.roles, function(value) {
                if (role == value) {
                    status = true;
                }
            });
            return status;
        },

        makePayment(gatewayname, data, hash = null) {
            switch (gatewayname) {
                case 'auto_credit':
                    paymentGateway.auto_credit(data)
                    break;
                case 'xpress_pay':
                    paymentGateway.xpress_pay(data, hash)
                    break;
                default:
                    paymentGateway.auto_credit(data)
            }
        },

        // this function gets message from the language file
        getMessage(messageKey, replace = []) {
            // this is to get the language file we are actually talking t
            var lang = this.$page.app.lang
            switch (lang) {
                case "eng":
                    var notify = EngNotification.notifications[messageKey];
                    break;

                case "fre":
                    var notify = FreNotification.notifications[messageKey];
                    break;

                default:
                    break;
            }

            // this is to  check if the message key actually exist
            if (notify == undefined)
                return "language Key Not Found"

            // this returns the string and replace with the parameters
            var data = vsprintf(notify, replace);
            return data;
        },
        // System for American Numbering
        toWordsconver(s) {
            if (s == 0) {
                return 'Zero'
            }
            s = s.toString();
            s = s.replace(/[\, ]/g, '');
            if (s != parseFloat(s))
                return 'not a number ';
            var x_val = s.indexOf('.');
            if (x_val == -1)
                x_val = s.length;
            if (x_val > 15)
                return 'too big';
            var n_val = s.split('');
            var str_val = '';
            var sk_val = 0;
            for (var i = 0; i < x_val; i++) {
                if ((x_val - i) % 3 == 2) {
                    if (n_val[i] == '1') {
                        str_val += tn_val[Number(n_val[i + 1])] + ' ';
                        i++;
                        sk_val = 1;
                    } else if (n_val[i] != 0) {
                        str_val += tw_val[n_val[i] - 2] + ' ';
                        sk_val = 1;
                    }
                } else if (n_val[i] != 0) {
                    str_val += dg_val[n_val[i]] + ' ';
                    if ((x_val - i) % 3 == 0)
                        str_val += 'hundred ';
                    sk_val = 1;
                }
                if ((x_val - i) % 3 == 1) {
                    if (sk_val)
                        str_val += th_val[(x_val - i - 1) / 3] + ' ';
                    sk_val = 0;
                }
            }
            if (x_val != s.length) {
                var y_val = s.length;
                str_val += 'point ';
                for (var i = x_val + 1; i < y_val; i++)
                    str_val += dg_val[n_val[i]] + ' ';
            }
            return str_val.replace(/\s+/g, ' ');
        }
    },
});

Vue.prototype.$route = (...args) => route(...args).url()


const app = document.getElementById('app')
export const bus = new Vue();
new Vue({
    render: h => h(InertiaApp, {
        props: {
            initialPage: JSON.parse(app.dataset.page),
            resolveComponent: name =>
                import (`./components/${name}`).then(module => module.default),
        },
    })
}).$mount(app)
