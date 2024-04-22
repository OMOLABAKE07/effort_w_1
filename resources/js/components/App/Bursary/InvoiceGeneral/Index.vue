<template>
    <div class="container"><!--  -->
       <div class="card">
       <div class="card-body">
           <!-- creating page for generating invoice 04/15/2024 -->
           <div class="container card bodyColor">
               <div class="container">
                       <div class="row  ">
                           <div class="col-md-3"><h1>LOGO</h1></div>
                           <div class="col-md-9">

                               <p><b><span class="potter" >THE POTTER MODEL SCHOOL</span> <br>
                               <span class="plot">Plot 5, Block Viii off conference Avenue,</span> <br>
                               <span class="gra">GRA, ijebu-ode, Ogun-State, Nigeria</span></b></p>

                           </div>

                       </div>
                   </div>
           </div>
           <div class="text-center mt-3"><h1><b>2023/2024 First Term Invoice</b></h1></div>

           <!-- learner details, info and invoice number -->
           <div class="container">
               <div class="row">
                   <div class="col-md-4">
                       <h3><b>Learner Details</b></h3>
                       <h4>Akindehin Isiaka</h4>
                       <h4>Class: JSS3</h4>
                   </div>

                   <div class="col-md-4"></div>
                   <div class="col-md-4">
                       <h3><b>Invoice Number:</b> 12345</h3>
                       <h4><b>Issue Date:</b>  May 2 2023</h4>
                       <h4><b>Due Date:  </b>    May 2 2023</h4>
                       <h4><b>Balance Due:</b> 185,000</h4>
                   </div>
               </div>
           </div>
    <!-- for the button above the table -->
          <div class="container">
           <div class="row">
               <div class="col-md-6">
                   <button type="button" class="btn btn-primary btn-lg"><b>PROCEED TO PAY</b></button>
                   <button type="button" class="btn btn-secondary btn-lg"><b>PRINT INVOICE</b></button>
               </div>
               <div class="col-md-4"></div>
               <div class="col-md-2">
                <button type="button" class="btn btn-primary btn-lg"><b>UPDATE INVOICE</b></button>
               </div>
           </div>
          </div>

   <!-- the table  -->
   <table class="table text-center">
     <thead>
       <tr>
         <th scope="col"><b>PAYMENT TYPE</b></th>
         <th scope="col"><b>PAYMENT ITEMS</b></th>
         <th scope="col"><b>PAYABLE</b></th>
         <th scope="col"><b>PAID</b></th>
         <th scope="col"><b>BALANCE</b></th>
       </tr>
     </thead>
     <tbody>
       <tr>
         <th rowspan="2" scope="row" class="sideWord">Arrears</th>
         <td>NIL</td>
         <td></td>
         <td></td>
         <td></td>
       </tr>
       <tr>
         <td>NIL 2</td>
         <td></td>
         <td></td>
         <td></td>
       </tr>

       <!-- for the compulsory payment rows and colums and first total -->
       <tr>
         <th rowspan="5" scope="row" class="sideWord">COMPULSORY <br> PAYMENTS</th>
         <td>Tuition fee</td>
         <td>NIL</td>
         <td>NIL</td>
         <td>100,000</td>
       </tr>
       <tr>
         <td>School Portal</td>
         <td>NIL 3</td>
         <td>NIL 3</td>
         <td>5000</td>
       </tr>
       <tr>
         <td>School Uniform </td>
         <td>NIL 4</td>
         <td>NIL 4</td>
         <td>30,000</td>
       </tr>
       <tr>
         <td>Text Book</td>
         <td>NIL 5</td>
         <td>NIL 5</td>
         <td>50,000</td>
       </tr>

       <tr>
         <td>XXX</td>
         <td>XXX</td>
         <td><b>TOTAL</b></td>
         <td><b>185,000</b></td>
       </tr>
   <!--  -->
       <tr>
         <th rowspan="6" scope="row" class="sideWord">OPTIONAL  <br> PAYMENTS</th>
         <td><b>XXX</b></td>
         <td></td>
         <td></td>
         <td></td>
       </tr>
       <tr>
         <td>Lesson fee</td>
         <td></td>
         <td></td>
         <td>20,000</td>
       </tr>
       <tr>
         <td>Transportation</td>
         <td></td>
         <td></td>
         <td>20,000</td>
       </tr>

       <tr>
         <td></td>
         <td></td>
         <td><b>TOTAL</b></td>
         <td><b>40,000</b></td>
       </tr>
     </tbody>
   </table>

   <!-- for the second table -->
   <table class="table text-center">
       <thead>
           <tr>
               <th scope="col"><b>ARREAR OUTSTANDING</b></th>
               <th scope="col"><b>TOTAL(compulsory) <br>BALANCE DUE</b></th>
           </tr>
       </thead>
       <tbody>
           <tr>
               <td><b>NIL</b></td>
               <td><b>NIL</b></td>
           </tr>
       </tbody>
   </table>

   <!-- last card of the page -->

   <div class="card lastCard">
     <div class="card-body">
       <div class="row">
           <div class="col-md-4">
               <h3><b>ISSUED BY:</b></h3>
               <h4>The Potter's</h4>
               <h4>Model School</h4>
           </div>

           <div class="col-md-8 d-flex justify-content-center align-items-center">
               <h2><b>Make Payment Via School Portal</b></h2>
           </div>
       </div>
     </div>
   </div>

   <!-- button after the last card -->

         <div class="container">
           <div class="row">
               <div class="col-md-2">
                <button type="button" class="btn btn-primary btn-lg"><b>UPDATE INVOICE</b></button>
               </div>
               <div class="col-md-4"></div>
               <div class="col-md-6  text-md-right">
                   <button type="button" class="btn btn-primary btn-lg"><b>PROCEED TO PAY</b></button>
                   <button type="button" class="btn btn-secondary btn-lg"><b>PRINT INVOICE</b></button>
               </div>
           </div>
          </div>

       </div>
     </div>
     </div>



   </template>





   <script>
   import Main from "@/AppLayouts/Wrappers/baseLayout";
   import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
   import Pagination from "@/AppLayouts/Components/Pagination.vue";
   import VueElementLoading from "vue-element-loading";
   import toastr from "toastr";
   import swal from "sweetalert";
   import { library } from "@fortawesome/fontawesome-svg-core";
   import VuePerfectScrollbar from "vue-perfect-scrollbar";
   import Spinner from "vue-spinkit";
   import {
     faTrashAlt,
     faCheck,
     faCalendarAlt,
     faAngleDown,
     faAngleUp,
     faTh,
     faQrcode,
     faCog,
           faBusinessTime,
           faSearch,
           faStar
   } from "@fortawesome/free-solid-svg-icons";
   import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

   library.add(
     faTrashAlt,
     faCheck,
     faAngleDown,
     faAngleUp,
     faTh,
     faCalendarAlt,
     faQrcode,
      faCog,
           faBusinessTime,
           faSearch,
           faStar
   );

   export default {
       components: {
           PageTitle,
           VuePerfectScrollbar,
           Pagination,
           Spinner,
           VueElementLoading,
           'font-awesome-icon': FontAwesomeIcon,

       },
       metaInfo() {
           return {
           title: "EDUTAMS - Chat management"
           };
       },
       mounted() {

       },

       layout: (h, page) => h(Main, [page]),

       data: function() {
           return {
               loading: false,
               icon: "vsm-icon pe-7s-share",
               search: '',
               heading: 'Chats',
               subheading: 'This where to manage all Agent Chats',
               isMobileOpen: false,
               users: Object,
               receiver_user: null,
               user_name:  null,
               clickStatus: false,
               messages: [],
               user:null,
               chatBtn: false,
               showCheckBox: null,
               trashButton: false,
               cancelStatus: null,
               isChecked: null
           };
       },
       methods: {





       }
   }
   //Pusher.logToConsole=true;
   </script>

   <style scoped>
   /* this will affect the first card that carry the school name and logo */
    .bodyColor{
       background-color: #a4acb442;
   }

   .potter{
       font-size: 25px;
       line-height: 1px;
       word-spacing: 10px;
   }

   .plot, .gra{
       font-size: 18px;
   }


   /* for the first table */
   table, thead, th, td {
     border: 2px solid black;
     border-collapse: collapse;
   }

   /* last card */
   .lastCard{
       background-color: #a4acb442;
   }


   /* this will affect the word or text on the left side of the table */
   .sideWord{
       font-size: 20px;
       align-content: center;
   }

   /* for the second table , and it also take effect on the first table*/
   table thead tr th{
       border: 3px solid black;
       border-collapse: collapse;
   }

   </style>
