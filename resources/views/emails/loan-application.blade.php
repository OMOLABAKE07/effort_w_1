<!-- <h4>{{ print_r($details)}}</h4> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    body {
        padding: 20px;
        font-family: 'Arial, Helvetica, sans-serif';
        font-size: 14px;
    }
</style>

<body>
    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#e8ebef">
        <tbody>
            <tr>
                <td align="center" valign="top" class="container" style="padding: 10px 5px;">
                    <!-- Container -->
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                <td align="center">
                                    <table width="650" border="0" cellspacing="0" cellpadding="0" style="padding: 20px">
                                        <tbody>
                                            <tr>
                                                <td bgcolor="#ffffff" style="width: 650px; min-width: 650px; font-size: 0pt; line-height: 0pt; padding: 0; margin: 0; font-weight: normal;">
                                                    <!-- Intro -->
                                                    <div style="padding: 40px 20px 2px;">
                                                        <p style="color: #000000;text-align: left; font-size: 12px">Dear <b>@Ahmed Abdulkareem</b> and <b>@Digital Solutions</b>
                                                        </p>
                                                        <p style="color: #000000;text-align: left; font-size: 12px">Your customer has requested a business loan on <a href="https://edutams.net/wema">https://edutams.net/wema.</a> Please see details of the request below</p>
                                                        <p style="color: #000000;text-align: left; font-size: 12px; font-weight: 900">Application Details</p>
                                                    </div>
                                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                        <!-- the reason i write this inline css was that seems not to work on internal... -->
                                                        <tbody>
                                                            <tr>
                                                                <td style="padding: 0 20px 0;">
                                                                    <table width="100%" class="t">
                                                                        <tbody>
                                                                            @if($details["bank_name"] == '')
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Wema Business Account No:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["wema_business_account_no"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Wema Branch Close To You:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["wema_branch_close_to_you"]}}</td>
                                                                            </tr>
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Account Number:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["bank_account_number"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Account Name: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["bank_account_name"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            @if($details["bank_name"] != '')
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Bank:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["bank_name"]}}</td>
                                                                            </tr>
                                                                            @endif
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">BVN:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["bvn"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Line of Business:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">School</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">School Registered?</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["registered_relevant_school"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Number of years in business: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["number_of_year_in_operation"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222;">Head of School's fullname: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["head_of_school_fullname"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Head of School email: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["head_of_school_email"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222;">Head of School's phone number: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["head_of_school_phone_no"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">School Address: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["school_address"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Loan Amount: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">₦{{number_format($details["loan_request"])}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222" class="text">Repayment Plan: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["repayment_plan"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Loan Purpose: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["loan_purpose"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Date Requested: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$details["request_date"]}}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="color: #000000;font-size: 11px;text-align: left;padding: 30px 20px 5px;">Kindly follow up on the customer's application.
                                                        Regards
                                                    </p>
                                                    <p style="color: #000000;font-size: 11px;text-align: left;padding: 0 20px 20px;">Best regards</p>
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
</body>

</html>
<!-- <td class="h5 center blue pb30" style="font-family: 'Ubuntu', Arial,sans-serif; font-size: 20px; line-height: 26px; text-align: center; color: #2e57ae; padding-bottom: 30px;">Verification Code is779405 </td> -->