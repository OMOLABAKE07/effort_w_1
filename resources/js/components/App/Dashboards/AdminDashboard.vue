<template>
    <div>
        <div class="row">
            <div :class="subscription && subscription.status != 'active' || !sub_error ? 'col-md-12' : 'col-md-12'">
                <div class="card mb-3 shadow-lg">

                    <div class="row p-4" v-if="subscription && (subscription.my_plans.plan_id != 22 && subscription.my_plans.plan_id != 29
                && subscription.my_plans.plan_id != 30 && subscription.my_plans.plan_id != 31 && subscription.my_plans.plan_id != 32
                && subscription.my_plans.plan_id != 33)">
                        <a href="/academics/scheme-of-work"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Set
                            Scheme of Work</a>
                        <a href="/result/admin/setup"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Set
                            Grade & Promotion</a>
                        <a href="/academics/class"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Manage
                            Class Arm</a>
                        <a href="/registration/student_registration"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Student
                            Registration</a>
                        <a href="/bursary"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Manage
                            Bursary</a>
                        <a href="/admission"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Manage
                            Admission</a>
                        <a href="/allocation/class_teacher"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Set
                            Class Teacher</a>
                        <a href="/allocation/subject_teacher"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Set
                            Subject Teacher</a>
                        <a href="/attendance/take_attendance"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Take
                            Attendance</a>
                        <!-- <a href="/live_class" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Schedule Live Class</a> -->
                        <!-- <a href="/quiz/admin/library" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Create Online Quiz</a> -->
                        <!-- <a href="/quiz/admin/learning" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Create Lesson Note</a> -->
                        <!-- <a href="/homework/homework-list" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-sm ml-2 mb-2">Set Home Work</a> -->
                        <a href="/result/admin/uploads"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Upload
                            Scores</a>
                        <a href="/result/client/reportsheet"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Report
                            Card</a>
                        <a href="/result/broadsheet"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Broadsheet</a>
                        <a href="/result/summarysheet"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Summary
                            Sheet</a>
                        <!-- <a href="/bursary/settlements" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-2 mb-2">Settlements</a> -->
                        <!-- <a href="/bursary/onlineTransaction" class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-success btn-lg ml-2 mb-2">Online Transactions</a> -->
                        <a v-if="$page.tenant.state == 27 && (subSchool.sub_sch_type == 2 || subSchool.sub_sch_type == 4) && (subscription && (subscription.my_plans.plan_id != 29 || subscription.my_plans.plan_id != 30))"
                            href="/bece"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-lg ml-2 mb-2">
                            BECE Application
                        </a>

                    </div>
                    <div class="row p-4" v-else>
                        <a href="/academics/class"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Manage
                            Class Arm</a>
                        <a href="/registration/student_registration"
                            class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">Student
                            Registration</a>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-5" v-if="(subscription && subscription.status != 'active') || !sub_error">

                <div class="row">
                    <div :class="{
                'col-md-6': subscription && subscription.status != 'active' && !sub_error,
                'col-md-12': sub_error && (subscription && subscription.status != 'active')
            }" v-if="subscription && subscription.status != 'active'">
                        <div class="card shadow-md mb-2">
                            <div class="card-body pt-3">
                                <div class="card-header-title text-center text-capitalize mx-auto font-weight-normal">
                                    <h3 style="font-size:15px; font-weight: 900;">Subscription Due</h3>
                                </div>
                                <div class="pb-2">
                                    <span style="color:#4367b6; font-size: 12px; font-weight: 700;"> Wema Account
                                        No:</span>
                                    <span style="color:#c97947; font-weight: 900; font-size: 14px;">{{
                sub_details?.account_number
            }}</span>
                                </div>
                                <div class="d-flex">
                                    <span style="font-weight:900; font-size: 12px;">Amount:</span>
                                    <span style="font-weight:700; font-size: 14px;"
                                        class="ml-auto text-right text-info">
                                        ₦{{ Number(subscription.amount).toLocaleString() }}
                                    </span>
                                </div>
                                <div class="d-flex">
                                    <span style="font-weight:900; font-size: 12px;">Charges:</span>
                                    <span style="font-weight:700; font-size: 14px;"
                                        class="ml-auto text-right text-info">
                                        ₦{{ Number(subscription_charge).toLocaleString() }}
                                    </span>
                                </div>
                                <div class="d-flex">
                                    <span style="font-weight:900; font-size: 12px;">Total:</span>
                                    <span style="font-weight:700; font-size: 14px;"
                                        class="ml-auto text-right text-info">
                                        ₦{{ Number(Number(subscription_charge) +
                Number(subscription.amount)).toLocaleString() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div :class="{
                'col-md-6': subscription && subscription.status != 'active' && !sub_error,
                'col-md-12': !sub_error && (subscription && subscription.status == 'active')
            }" v-if="!sub_error">
                        <div class="card shadow-md mb-2">

                            <div class="card-body pt-3">
                                <div
                                    class="card-header-title text-center text-capitalize mx-auto font-weight-normal pb-3">
                                    <h3 style="font-size:15px; font-weight: 900;">Amount in Wallet</h3>
                                </div>
                                <div class="text-center">
                                    <span style="font-weight:900; font-size: 17px;" class="p-0 pr-2 ">₦{{ sub_details ?
                Number(sub_details.balance).toLocaleString() : '-' }}</span>
                                </div>
                                <div class="text-center mt-4 mb-2">
                                    <inertia-link href="subscription" class="btn px-2  text-white"
                                        style="font-size:12px; font-weight: 700; background-color: #981d87;"
                                        v-if="subscription && subscription.status != 'active'">
                                        Proceed to payment
                                    </inertia-link>
                                    <a href="https://helpdesk.wedu.net/" target="_blank"
                                        class="btn px-2 text-white wema_color" style="font-size:12px; font-weight: 700;"
                                        v-else>
                                        Contact Support
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

        <div class="row">
            <div class="col-md-7 mb-2">
                <div class="row">

                    <div class="col-md-7"
                        v-if="$page.tenant.state == 27 && (subSchool.sub_sch_type == 2 || subSchool.sub_sch_type == 4)">
                        <div class="card shadow-lg p-3 mb-2">
                            <div class="card-header">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                                    <i class="header-icon fa fa-user-plus"></i>
                                    <strong>Search Student</strong>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <select class="form-control custom-select" v-model="search_type">
                                            <option value="Payment">Payment</option>
                                            <option value="Result">Result</option>
                                            <option value="Profile">Profile</option>
                                        </select>
                                    </div>
                                    <div class="input-group col-md-8">
                                        <input type="text" autocomplete="off" class="form-control mb-1"
                                            placeholder="Student's Name or ID" @keyup="searchUser" v-model="query">
                                        <div class="panel-footer bg-light mt-5" v-if="users.length"
                                            style="position:absolute; z-index:1000;">
                                            <ul class="list-group">
                                                <li v-for="user in users" :key="user.id" class="list-group-item"
                                                    id="hover" @click="setCurrUser(user.id)" style="cursor:pointer">
                                                    {{ ' ' + ' ' + user.fullname + ' ' + ' - ' + ' ' + '(' +
                user.user_id +
                ')' }}
                                                </li>

                                            </ul>
                                        </div>
                                        <!-- <button class="btn btn-success" type="button" id="button-addon2">Search</button> -->
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="col-md-7" v-else>
                        <div class="card shadow-lg p-3 mb-2">
                            <div class="card-header">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                                    <i class="header-icon fa fa-user-plus"></i>
                                    <strong>Search Student</strong>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <select class="form-control custom-select" v-model="search_type">
                                            <option value="Payment">Payment</option>
                                            <option value="Result">Result</option>
                                            <option value="Profile">Profile</option>
                                        </select>
                                    </div>
                                    <div class="input-group col-md-8">
                                        <input type="text" autocomplete="off" class="form-control mb-1"
                                            placeholder="Student's Name or ID" @keyup="searchUser" v-model="query">
                                        <div class="panel-footer bg-light mt-5" v-if="users.length"
                                            style="position:absolute; z-index:1000;">
                                            <ul class="list-group">
                                                <li v-for="user in users" :key="user.id" class="list-group-item"
                                                    id="hover" @click="setCurrUser(user.id)" style="cursor:pointer">
                                                    {{ ' ' + ' ' + user.fullname + ' ' + ' - ' + ' ' + '(' +
                user.user_id +
                ')' }}
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- <button class="btn btn-success" type="button" id="button-addon2">Search</button> -->
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- <div class="col-md-5" v-if="$page.tenant.state == 27 && (subSchool.sub_sch_type == 2 || subSchool.sub_sch_type == 4) && (subscription && (subscription.my_plans.plan_id != 29 || subscription.my_plans.plan_id != 30)) " >
                        <div class="card shadow-lg p-3 mb-2">

                            <div class="card-body pt-3" style="height:120px;">
                                <div class="row pt-4  justify-content-center" style="height:60px;">
                                <a href="/bece" class="btn btn-success p-3" type="button">BECE APPLICATION</a>
                                </div>
                            </div>

                        </div>
                    </div> -->
                    <div class="col-md-5">
                        <div class="card shadow-md mb-2">
                            <div class="card-header">
                                <div class="card-header-title font-size-sm text-capitalize font-weight-normal">
                                    <i class="header-icon fa fa-line-chart font-size-md mr-2"></i>
                                    <strong style="font-size:10px">{{ session.session.sesname + ' ' +
                session.term.term_name }} School Statistics</strong>
                                </div>
                            </div>
                            <div class="card-body py-2">
                                <div class="table-responsive-sm">
                                    <table class="table table-sm table-striped table-hover mb-2">
                                        <tbody>
                                            <tr>
                                                <td style="background:#981d87; color:white; font-size:10px"> Total
                                                    Student</td>
                                                <td>
                                                    <inertia-link href="/user_management/students"
                                                        style="text-decoration:none;" class="text-dark">
                                                        <span class="ml-5 text-center" style="font-size:11px">
                                                            {{ user.student }}</span>
                                                    </inertia-link>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td style="background:#981d87; color:white; font-size:10px"> Total Staff
                                                </td>
                                                <inertia-link href="/user_management/staff"
                                                    style="text-decoration:none;" class="text-dark">
                                                    <span class="ml-5 text-center" style="font-size:11px">
                                                        {{ user.staff }}</span>
                                                </inertia-link>

                                            </tr>
                                            <tr>
                                                <td style="background:#981d87; color:white; font-size:10px"> Total
                                                    Parent</td>
                                                <inertia-link href="/user_management/parents"
                                                    style="text-decoration:none;" class="text-dark">
                                                    <span class="ml-5 text-center" style="font-size:11px">
                                                        {{ user.parent }}</span>
                                                </inertia-link>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <b-card title="Enrolment Analysis by Class" class="main-card  shadow-lg mb-2">
                    <!-- <BarChart :admClass="admClassCountAll"/> -->
                    <ColumnExample :admClassCountAll="admClassCountAll" />
                </b-card>

                <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-cloud mr-2"></i>
                            <strong>{{ session.session.sesname + ' ' + session.term.term_name }} Class
                                Engagements</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <table class="table table-sm  table-hover table-responsive-sm">
                            <tbody>
                                <tr>
                                    <td>
                                        <inertia-link href="/quiz/admin/library" style="text-decoration:none;"
                                            class="text-dark">
                                            <strong style="font-size:16px"> Quiz : </strong> <span class="ml-2"
                                                style="font-size:20px"> {{ stats.totalQuiz }}</span>
                                        </inertia-link>
                                    </td>
                                    <td>
                                        <inertia-link href="/quiz/admin/learning" style="text-decoration:none;"
                                            class="text-dark">
                                            <strong style="font-size:16px"> Lesson Notes : </strong> <span class="ml-2"
                                                style="font-size:20px"> {{ stats.totalLessonnote }}</span>
                                        </inertia-link>
                                    </td>
                                    <td>
                                        <inertia-link href="/homework/homework-list" style="text-decoration:none;"
                                            class="text-dark">
                                            <strong style="font-size:16px"> Home Work : </strong> <span class="ml-2"
                                                style="font-size:20px"> {{ stats.totalHomework }}</span>
                                        </inertia-link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <hr>
                    </div>

                </div>

                <!-- <div class="main-card mb-2 card shadow-lg">
                    <div class="card-body"><h5 class="card-title">Yearly Income Report</h5>
                        <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                            <adminChart></adminChart>
                        </div>
                    </div>
                </div> -->

                <b-row>
                    <b-col lg="12">
                        <div class="row">
                            <b-col md="6">
                                <b-card
                                    :title="session.session.sesname + ' ' + session.term.term_name + ' Fees Breakdown'"
                                    class="main-card mb-3">
                                    <SessionChart v-if="session.id != ''" :sessionTermID="session.id" :key="session.id">
                                    </SessionChart>
                                </b-card>
                            </b-col>
                            <b-col md="6">
                                <b-card v-if="selected_year != ''"
                                    :title="'Year ' + selected_year + '  Fee Distribution'" class="main-card mb-3">
                                    <yearChart v-if="session.id != ''" :selected_year="selected_year" :key="session.id">
                                    </yearChart>
                                </b-card>
                            </b-col>
                        </div>
                    </b-col>
                </b-row>

            </div>

            <div class="col-md-5 mb-2">
                <!-- <div class="card shadow-lg mb-2">
                        <div class="card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                                <i class="header-icon fa fa-bar-chart mr-2"></i>
                                <strong>{{session.session.sesname + ' ' + session.term.term_name}} School Statistics</strong>
                            </div>
                        </div>
                        <div class="card-body container">
                            <table class="table table-sm  table-hover table-responsive-sm">
                                <tbody>
                                <tr>
                                    <td>
                                        <inertia-link href="/user_management/students" style="text-decoration:none;" class="text-dark">
                                            <strong style="font-size:16px"> Total Student </strong> <br><span class="ml-5 text-center" style="font-size:20px"> {{user.student}}</span>
                                        </inertia-link>
                                    </td>
                                    <td>
                                        <inertia-link href="/user_management/staff" style="text-decoration:none;" class="text-dark">
                                            <strong style="font-size:16px"> Total Staff  </strong> <br><span class="ml-5 text-center" style="font-size:20px"> {{user.staff}}</span>
                                        </inertia-link>
                                    </td>
                                    <td>
                                        <inertia-link href="/user_management/parents" style="text-decoration:none;" class="text-dark">
                                            <strong style="font-size:16px"> Total Parents </strong> <br> <span class="ml-5 text-center" style="font-size:20px"> {{user.parent}}</span>
                                        </inertia-link>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <hr>
                        </div>

                    </div> -->
                <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-line-chart mr-2"></i>
                            <strong>{{ session.session.sesname }} Settlements</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <table class="table table-sm table-striped table-hover table-responsive-sm">
                            <thead style="background:#981d87; color:white;">
                                <th width="20%">{{ session.session.sesname }} </th>
                                <th>Settlements </th>
                                <th>No. of Transactions </th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="background:#981d87; color:white;"> Today</td>
                                    <td> <strong> 0.00 </strong> </td>
                                    <td> <strong> 0 </strong> </td>
                                </tr>
                                <tr>
                                    <td style="background:#981d87; color:white;"> This Week </td>
                                    <td> <strong> 0.00 </strong> </td>
                                    <td> <strong> 0 </strong> </td>
                                </tr>
                                <tr>
                                    <td style="background:#981d87; color:white;"> This Month </td>
                                    <td> <strong> 0.00 </strong> </td>
                                    <td> <strong> 0 </strong> </td>
                                </tr>
                                <tr>
                                    <td style="background:#981d87; color:white;"> This Year </td>
                                    <td> <strong> 0.00 </strong> </td>
                                    <td> <strong> 0 </strong> </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class=""
                                            v-if="subscription && (subscription.my_plans.plan_id != 22 && subscription.my_plans.plan_id != 29 && subscription.my_plans.plan_id != 30)">
                                            <inertia-link href="bursary/settlements2"
                                                class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">view
                                                Setttlement</inertia-link>
                                        </div>
                                    </td>
                                    <td>
                                        <div class=""
                                            v-if="subscription && (subscription.my_plans.plan_id != 22 && subscription.my_plans.plan_id != 29 && subscription.my_plans.plan_id != 30)">
                                            <inertia-link href="bursary/onlineTransaction2"
                                                class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">view
                                                Transaction</inertia-link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>

                <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-line-chart mr-2"></i>
                            <strong>{{ session.session.sesname }} Session Payment Details</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <table class="table table-sm table-striped table-hover table-responsive-sm">
                            <thead style="background:#981d87; color:white;">
                                <th width="20%">{{ session.session.sesname }} </th>
                                <th>Min. Expected </th>
                                <th>Actual Income </th>
                                <th>Balance </th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="background:#981d87; color:white;"> First Term</td>
                                    <td> <strong>{{ stats.first_term_expected }} </strong> </td>
                                    <td> <strong> {{ stats.first_paid_amount }}</strong> </td>
                                    <td> <strong> {{ stats.first_owe_amount }}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="background:#981d87; color:white;"> Second </td>
                                    <td> <strong>{{ stats.second_term_expected }} </strong> </td>
                                    <td> <strong> {{ stats.second_paid_amount }}</strong> </td>
                                    <td> <strong> {{ stats.second_owe_amount }}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="background:#981d87; color:white;"> Third Term</td>
                                    <td> <strong>{{ stats.third_term_expected }} </strong> </td>
                                    <td> <strong> {{ stats.third_paid_amount }}</strong> </td>
                                    <td> <strong> {{ stats.third_owe_amount }}</strong> </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="text-center"
                            v-if="subscription && (subscription.my_plans.plan_id != 22 && subscription.my_plans.plan_id != 29 && subscription.my_plans.plan_id != 30)">
                            <a href="/bursary/overview"
                                class="btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm ml-2 mb-2">View
                                Payment List</a>
                        </div>
                    </div>

                </div>

                <div class="card shadow-lg mb-2">
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                            <i class="header-icon fa fa-hourglass mr-2"></i>
                            <strong>Recent Activities</strong>
                        </div>
                    </div>
                    <div class="card-body container">
                        <div class="header-dots ml-2" v-if="activities.data != ''">
                            <div class="scroll-gradient">
                                <div
                                    class="vertical-without-time vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                    <div class="vertical-timeline-item vertical-timeline-element"
                                        v-for="(activity, index) in activities.data" :key="index">
                                        <div><span class="vertical-timeline-element-icon bounce-in">
                                                <i class="badge badge-dot badge-dot-xl badge-primary"
                                                    :class="{ 'badge-primary': index % 3 === 0, 'badge-alternate': index % 2 !== 0 }"></i>
                                            </span>
                                            <div class="vertical-timeline-element-content bounce-in">
                                                <h6 class="timeline-title">
                                                    <span class="text-primary">
                                                        <inertia-link style="width: 100% !important"
                                                            :id="'user' + index"
                                                            :href="$route('app.profile', { id: activity.causer_id })"
                                                            class="profile">{{ activity.fullname }}</inertia-link>
                                                        <!-- tool tip -->
                                                        <b-popover :target="'user' + index" :placement="'right'"
                                                            title="Click to go to User's Profile"
                                                            triggers="hover focus"></b-popover>
                                                    </span>
                                                    {{ activity.description }}
                                                </h6>
                                                <p> <span class="text-primary"
                                                        :class="{ 'text-primary': index % 3 === 0, 'text-alternate': index % 2 !== 0 }">
                                                        {{ activity.my_updated_at }}</span></p><span
                                                    class="vertical-timeline-element-date"></span>
                                            </div>
                                            <div v-if="activity.properties.length != 0">
                                                <!-- <button
                                                        type="button"
                                                        class="dropdown-item"
                                                        @click="setCurrent(activity); $bvModal.show('activityDetails')"
                                                    >
                                                        <i class="pe-7s-info icon-gradient bg-happy-itmeo ml-3 mr-1"></i>
                                                        <span class="">View Details</span>
                                                    </button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-block text-center card-footer"
                            v-if="subscription && (subscription.my_plans.plan_id != 22 && subscription.my_plans.plan_id != 29 && subscription.my_plans.plan_id != 30)">
                            <button
                                class=" btn-icon btn-hover-shine btn-shadow btn-dashed btn btn-outline-primary btn-sm"
                                @click="activityLog">View more</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- <div v-if="term_ended !== null" class="modalDashboard">
            <b-modal class="custom-modal" v-model="showSessTermModal" hide-footer :no-close-on-backdrop="true"
                hide-header :hide-header-close="true">
                <div class="popup">
                    <div class="justify-content-center alert show text-center" role="alert" id="alert">
                        <div class="align-items-center mt-4">
                            <i class="fa fa-times-circle-o" aria-hidden="true" @click="dismiss"></i>

                            <div class="px-md-5 pt-md-3">
                                <h3>Your {{ previous_term.term_name + ' for ' + previous_session.sesname }} session has
                                    ended !!!</h3>
                                <p class="text-info">You need to create {{ next_term.term_name }} for {{
                next_session.sesname }} session</p>
                                <div>
                                    <inertia-link href="/academics/session-term-week"
                                        class="btn btn-primary text-white">Create Term</inertia-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </b-modal>
        </div> -->

        <div v-if="subscription === null" class="subscription_popup">
            <b-modal class="custom-modal" v-model="showModal" hide-footer :no-close-on-backdrop="true" hide-header
                :hide-header-close="true">
                <div class="popup">
                    <div class="justify-content-center alert show text-center" role="alert" id="alert">
                        <div class="align-items-center mt-4">
                            <i class="fa fa-times-circle-o" aria-hidden="true" @click="dismiss"></i>
                            <div class="px-md-5 pt-md-3">
                                <h3>Your School Portal is active for {{ previous_term.term_name + ' ' +
                                    previous_session.sesname }} session</h3>
                                <p class="text-info">You need to subscribe for your active session-term</p>
                                <div>
                                    <inertia-link href="/subscription" class="btn btn-primary text-white">Subscribe
                                        Now</inertia-link>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </b-modal>
        </div>
    </div>
    <!-- </div> -->
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Trend from "vuetrend";
import BarChart from './BarChart.js'
import adminChart from './adminChart.js';
import { Inertia } from '@inertiajs/inertia';
import SessionChart from "../Bursary/PayOverview/SessionChart";
import yearChart from "../Bursary/PayOverview/yearChart";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
import ColumnExample from './ColumnExample'

export default {
    name: 'AdminDashboard',
    props: {
        user: Object,
    },
    components: {
        VuePerfectScrollbar,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        adminChart,
        BarChart,
        ColumnExample,
        SessionChart,
        yearChart
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            Loading: false,
            paidAmount: '',
            paid: '',
            owing: '',
            expectedIncome: '',
            oweAmount: '',
            totalApplication: '',
            approvedApplication: '',
            pendingApplication: '',
            session: {},
            admClassCountAll: {},
            activities: [],
            stats: {},
            users: [],
            query: '',
            search_type: 'Payment',
            subSchool: {},
            subscription: null,
            showPopup: false,
            showModal: true,
            sessionTerm: '',
            // term_ended: null,
            next_term: '',
            next_session: '',
            previous_term: '',
            previous_session: '',
            sub_details: "",
            sub_error: "",
            subscription_charge: this.$page.app.subscription_charge,
            selected_year: '',
            showSessTermModal: false
        }
    },

    methods: {
        subscriptionDetails() {
            this.subLoading = true
            axios
                .get(this.$route('subscriptionAccountDetails'))
                .then((res) => {
                    this.sub_details = res.data.data;
                    this.sub_error = res.data.error;

                })

                .finally(() => {
                    this.subLoading = false;
                });
        },
        // endedTerm() {
        //     axios
        //         .get(this.$route("app.activeterm"))
        //         .then(res => {
        //             if (res.data.session) {
        //                 this.term_ended = res.data.term_ended
        //                 if (this.term_ended) {
        //                     this.showSessTermModal = true
        //                 }
        //             }
        //         });
        // },
        dismiss() {
            this.showPopup = false;
            this.showModal = false
            this.showSessTermModal = false
        },
        getData() {
            this.Loading = true;
            axios
                .get('/dashboard/admin/data')
                .then((res) => {
                    this.session = res.data.session;
                    this.paid = res.data.paid;
                    this.owing = res.data.owing;
                    this.paidAmount = res.data.paidAmount;
                    this.expectedIncome = res.data.expectedIncome;
                    this.oweAmount = res.data.oweAmount;
                    this.approvedApplication = res.data.approvedApplication;
                    this.totalApplication = res.data.totalApplication;
                    this.pendingApplication = res.data.pendingApplication;
                    this.stats = res.data;

                    let split_array = this.session.session.sesname.split('/');
                    this.selected_year = split_array[1];
                })
                .catch((err) => {
                    //   swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

        checkSchoolSubscription() {
            this.loading = true;
            let uri = '/subscription/check';
            axios.get(uri)
                .then((res) => {
                    this.subscription = res.data ? res.data : null;
                })
                .catch((err) => {
                })
                .finally(() => {
                    this.loading = false
                })
        },

        getSubSchool() {
            this.Loading = true;
            axios
                .get('/dashboard/admin/subSchool')
                .then((res) => {
                    this.subSchool = res.data;
                })

                .finally(() => {
                    this.Loading = false;
                });
        },
        //  function to get all class count bar chart display
        getAdmitedClassCountAll(filters = null, url = false) {
            this.Loading = true;
            let uri = url ? url : this.$route("app.admission.report.overview.dashboard");
            axios
                .post(uri, {})
                .then((res) => {
                    // console.log(32);
                    this.admClassCountAll = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },

        //function to get all activities
        getAllActivities(url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("activitylog.get");
            axios
                .get(uri)
                .then((res) => {
                    this.activities = res.data;
                    this.activities.data.forEach(activity => {
                        if (activity.mname == null) {
                            Object.assign(activity, { fullname: activity.lname + '   ' + activity.fname })
                        } else {
                            Object.assign(activity, { fullname: activity.lname + ' ' + activity.fname + '  ' + activity.mname })
                        }
                        this.loading = false;
                    })

                })
                .catch((err) => {
                    //   swal("Error", this.getMessage("fetchError", ['Activities']), "error");
                })
                .finally(() => {
                    // this.POSloading = false;
                });
        },
        //get user activity
        activityLog() {
            Inertia.visit('/activitylog/')
        },
        // function to search user (returns 5 at a time)
        searchUser(filters = null, url = false) {
            // this.loading = true;
            let uri = url ? url : this.$route("registration.search_student");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    this.users = res.data;
                    // this.loading = false;
                    this.users.forEach(user => {
                        if (user.mname == null) {
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname });
                        } else {
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname });
                        }
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['User']), "error");
                })
            this.users = [];
        },

        // function to query DB based on the user selected
        setCurrUser(data) {
            if (data !== 0 && this.search_type) {
                if (this.search_type === 'Payment') {
                    Inertia.visit('/bursary/payment/history/' + data, { data: { type: 'admin_search' } });
                } else if (this.search_type === 'Result') {
                    Inertia.visit('/result/client/reportsheet/' + data + '/' + this.session.id);
                } else if (this.search_type === 'Profile') {
                    Inertia.visit('/app/profile/' + data);
                }
            }
        },
    },
    mounted: function () {
        setTimeout(() => {
            this.showPopup = true;
        }, 5000);

        this.getData();
        this.getAllActivities();
        this.getSubSchool();
        this.checkSchoolSubscription();
        // this.endedTerm();
        //   this.subscriptionDetails();
    },
    beforeCreate() {
        this.Loading = true;
        axios
            .get(this.$route('session.getNextTerm'))
            .then((res) => {
                this.next_term = res.data.next_term;
                this.next_session = res.data.next_session;
                this.previous_term = res.data.previous_term;
                this.previous_session = res.data.previous_session;
            })

            .finally(() => {
                this.Loading = false;
            });
    },
    created() {
        this.getAdmitedClassCountAll();
    },
};
</script>

<style scoped>
::v-deep .modal-backdrop {
    background-color: rgba(0, 0, 0, 0.794) !important;
}

::v-deep .modal-content {
    /* border: 1px solid rgba(0, 0, 0, 0.2) !important; */
    border-radius: 3rem !important;
    background-color: #e2f0d9 !important;
}

::v-deep .modal-body {
    padding: 0 !important;
}

::v-deep .modal-dialog {
    margin-top: 9rem !important;
}

#alert {
    padding: 0 !important;
}

.popup .alert h3 {
    font-weight: 700;
    font-size: 18px;
    color: black;
}

.popup .alert p {
    font-weight: 500;
    font-size: 15px;
    color: black;
}

.popup .align-items-center {
    position: relative;
}

.popup .alert a {
    font-style: italic;
    font-size: 14px;
    color: #0963b1;
    font-weight: 700;
    text-decoration: none;
}

.popup .fa-times-circle-o {
    font-size: 2rem;
    cursor: pointer;
    color: #28a745;
    font-weight: 300;
    position: absolute;
    right: 10px;
    top: -16px;
}

.popup .alert i:hover {
    color: #28a745;
}

.wema_color {
    background-color: #981d87;
}
</style>
