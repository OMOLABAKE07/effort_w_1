@component('mail::message')
# Introduction

The body of your message.

@component('mail::button', ['url' => ''])
Button Text
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
<div bgcolor="#F4F4F2">
        <p>Dear @Ahmed Abdulkareem and @Digital Solutions</p>
        <p>Your customer has requested a business loan on <a href="https://edutams.net/wema.">https://edutams.net/wema.</a>Please see details of the request below:</p>
        <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF">
           <thead>
             <tr>
                <th style="text-align: left;">Loan Details</th>
             </tr>
             <!-- <td class="h5 center blue pb30" style="">Verification Code is779405 </td> -->
           </thead>
        <tbody>
                <tr>
                    <td class="p30-15" style="padding: 70px 30px 70px 30px;">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tbody>
                              @if($details["bank_name"] == '')
                                <tr>
                                    <td>Wema Business Account No:</td>
                                    <td>{{$details["wema_business_account_no"]}}</td>
                                </tr>
                                @endif
                                @if($details["bank_name"] == '')
                                <tr>
                                    <td>Wema Branch Close To You:</td>
                                    <td>{{$details["wema_business_account_no"]}}</td>
                                </tr>
                                @endif
                               @if($details["bank_name"] != '')
                                <tr>
                                    <td>Account Number:</td>
                                    <td>{{$details["bank_account_number"]}}</td>
                                </tr>
                                @endif
                                @if($details["bank_name"] != '')
                                <tr>
                                    <td>Account Name: </td>
                                    <td>{{$details["wema_business_account_no"]}}</td>
                                </tr>
                                @endif
                                @if($details["bank_name"] != '')
                                    <tr>
                                        <td>Bank:</td>
                                        <td>{{$details["bank_name"]}}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>Account Number: </td>
                                    <td>{{$details["bank_account_number"]}}</td>
                                </tr>
                                <tr>
                                    <td>Phone Number: </td>
                                    <td>{{$details["head_of_school_phone_no"]}}</td>
                                </tr>
                                <tr>
                                    <td>Number of years in business: </td>
                                    <td>{{$details["number_of_year_in_operation"]}}</td>
                                </tr>
                                <tr>
                                    <td>Line of Bussiness:</td>
                                    <td>{{$details["bank_account_number"]}}</td>
                                </tr>
                                <tr>
                                    <td>Loan Amount: </td>
                                    <td>NGN {{$details["loan_request"]}}</td>
                                </tr>
                                <tr>
                                    <td>Repayment Plan: </td>
                                    <td>{{$details["repayment_plan"]}}</td>
                                </tr>
                                <tr>
                                    <td>Loan Purpose: </td>
                                    <td>{{$details["loan_purpose"]}}</td>
                                </tr>
                                <tr>
                                    <td>Date Requested: </td>
                                    <td>{{$details["request_date"]}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>




    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#e8ebef">
        <tbody>
            <tr>
                <td align="center" valign="top" class="container" style="padding: 10px 5px;">
                    <!-- Container -->
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                <td align="center">
                                    <table width="650" border="0" cellspacing="0" cellpadding="0">
                                        <tbody>
                                            <tr>
                                                <td  bgcolor="#ffffff" style="width: 650px; min-width: 650px; font-size: 0pt; line-height: 0pt; padding: 0; margin: 0; font-weight: normal;">
                                                    <!-- Intro -->
                                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                        <tbody>
                                                            <tr>
                                                                <td style="padding: 70px 30px 70px 30px;">
                                                                    <table width="100%" class="t">
                                                                        <tbody>
                                                                            @if($details["bank_name"] == '')
                                                                            <tr>
                                                                                <td>Wema Business Account No:</td>
                                                                                <td>{{$details["wema_business_account_no"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] == '')
                                                                            <tr>
                                                                                <td>Wema Branch Close To You:</td>
                                                                                <td>{{$details["wema_business_account_no"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td>Account Number:</td>
                                                                                <td>{{$details["bank_account_number"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td>Account Name: </td>
                                                                                <td>{{$details["wema_business_account_no"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td class="text">Bank:</td>
                                                                                <td class="text">{{$details["bank_name"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            <tr>
                                                                                <td class="text">Account Number: </td>
                                                                                <td>{{$details["bank_account_number"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Phone Number: </td>
                                                                                <td class="text">{{$details["head_of_school_phone_no"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Number of years in business: </td>
                                                                                <td class="text">{{$details["number_of_year_in_operation"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Line of Bussiness:</td>
                                                                                <td class="text">{{$details["bank_account_number"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Loan Amount: </td>
                                                                                <td class="text">NGN {{$details["loan_request"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="color: black;" class="text">Repayment Plan: </td>
                                                                                <td class="text">{{$details["repayment_plan"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Loan Purpose: </td>
                                                                                <td class="text">{{$details["loan_purpose"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text">Date Requested: </td>
                                                                                <td class="text">{{$details["request_date"]}}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                        <!-- <tbody>
                                                                            <tr>
                                                                                <td class="h2 center pb10" style="color: #000000; font-family: 'Ubuntu', Arial,sans-serif; font-size: 50px; line-height: 60px; text-align: center; padding-bottom: 10px;">Password Reset</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="h5 center blue pb30" style="font-family: 'Ubuntu', Arial,sans-serif; font-size: 20px; line-height: 26px; text-align: center; color: #2e57ae; padding-bottom: 30px;">Verification Code is779405 </td>
                                                                            </tr> 

                                                                        </tbody> -->
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <!-- END Intro -->
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!-- END Container -->
                </td>
            </tr>
        </tbody>
    </table>