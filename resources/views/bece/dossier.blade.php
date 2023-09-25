<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ogsera Dossier</title>
    <style>
        .wrapper{
            padding:20px;
            page-break-after: always;
            /* margin-top:50px; */
        }
        .flex-container {
            display: flex;
            width: 100% !important;
            font-size: 13px;
            position: relative;
        }
        .half-width{
            width: 50% !important;
        }
        .image-width{
            width: 17% !important;
            height: 120px;
            /* line-height: 75px; */
        }
        .image-widths{
            width: 16% !important;
            border: 1px solid black !important;
            height: 120px;
            /* line-height: 75px; */
        }
        .bold{
            font-weight: bold;
        }
        .header-font{
            font-size: 17px;
            font-weight: bold;
        }.text-center{
            text-align: center;
            justify-content: center;
        }.m{
            margin: 20px;
        }
        #table-id {
            border-collapse: collapse;
            width: 100%;
        }#table-id td, #table-id th {
            border: 1px solid #ddd;
            padding: 3px;
        }
        table {
            width: 100%;
        }
    
        .text-left{
            text-align: left !important;
        }
        .stamp-wrapper{
            position: absolute;
            bottom: 0;
            right: 40%;
            margin-bottom: 30px;
        }
        .bordered{
            width: 20% !important;
        }
        .padding{
            font-size: 13px !important;
            /* background-color: red; */
            padding: 0px !important;
            /* padding:5px; */
        }
        .margin-bottom{margin-bottom:10px;}
        footer {page-break-after: always;}
        .line{height: 5px !important; color: white !important;}
        .p-2{
            padding:20px !important;
        }
        /* .stamp{
            position: absolute;
            bottom: 0px;
            
        } */
       
    </style>
</head>
<body>
    @foreach($data['registrations'] as $reg)
    <div class="wrapper">
        <div class="container">
            <!-- header begin -->
            <div class="row">
                <h4 class="text-center header-font">OGUN STATE OF NIGERIA</h4>
            </div>

            <div class="row">
                <div>
                    <table>
                        <tr>
                            <td style="padding-left:50px;">
                                <span class="header-font">MINISTRY OF EDUCATION,</span>
                            </td>
                            <td>
                            <img width="90"
                                src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635591356/vuowlqitoazfixtwsbdr.jpg"
                                alt="Student image"
                            />
                            </td>
                            <td>
                            <span class="header-font">SCIENCE & TECHNOLOGY ABEOKUTA.</span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div style="margin-top:3px;margin-bottom:15px;">
                    <h4 class="text-center m">{{$data['session']}} BASIC EDUCATION CERTIFICATION RESULT</h4>
                </div>
                <table>
                    <tr>
                        <td class="bordered">
                            <div class="image-width">
                                <img height="120" src="{{$reg['image']}}" alt="image">
                            </div>
                        </td>
                        <td class="padding">
                            <div>
                                <span class="bold margin-bottom">SCHOOL NAME:</span> 
                                {{$data['school']['school_name']}}
                                <span class="bold">({{$data['school']['school_code']}})</span>
                            </div>
                            <div class="line">.</div>
                            <span class="half-width"><span class="bold">BECE NO:</span> {{$reg['applicant_no']}}</span> 
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <span class="half-width"><span class="bold" >LIN:</span> <br> {{$reg['learner_id']}}</span>
                            
                            <br>
                            <div class="line">.</div>
                            <span class=""> <span class="bold" style="text-transform: capitalize;">LEARNER NAME:</span> {{$reg['lname'].' '.$reg['fname'].' '.$reg['mname']}}</span>
                            <div class="line">.</div>
                            <div>
                            <span class="half-width"><span class="bold"> GENDER:</span> {{$reg['gender']}}</span>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <span class="half-width"><span class="bold" >DOB:</span> {{$reg['dob']}}</span>
                            </div>
                        </td>
                        <td class="bordered">
                        <?php
                            $app_num = $reg['applicant_no'];
                            $route = "https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/api/verify_dossier/".$app_num;
                            echo "<img height='100' width='100' src='".$route."' alt='QRCode'>";
                        ?>
                        </td>
                    </tr>
                </table>
            </div>
            <!-- header end -->
            
            <table style="margin:35px 60px 0 60px;" id="table-id">
                <thead>
                    <tr>
                        <th class="text-left p-2">Subject</th>
                        <th class="text-left p-2">Grade</th>
                        <th class="text-left p-2">Remark</th>
                    </tr>
                </thead>
             
                @foreach($reg['results'] as $subject)
                <tbody>
                    <tr>
                    @if($subject['score']['grade'] !='-'){
                        <td class="p-2">{{$subject['subject_code']=="YOR"?"YORUBA":$subject['subject_name']}}</td>
                        <td class="p-2">{{$subject['score']['grade']}}</td>
                        <td class="p-2" >
                            {{$subject['score']['remark']}}
                        </td>
                    }
                    @endif
                    </tr>
                </tbody>
                @endforeach
            </table>
            
        </div>
        <!-- <div class="stamp-wrapper"> -->
        <div height="80px" style="margin-top:80px; padding-top:250px !important;">
            <table>
                <tr>
                    <td style="padding-left:550px;"height="100px;">
                        <img style="width:90px; margin-top:30px !important;"
                            src="{{$data['school']['stamp']}}"
                            alt="Stamp image"
                        />
                    </td>
                </tr>
            </table>
        </div>
        <!-- </div> -->
        <!-- style="margin-top:30px; padding-top:400px !important;" -->
        <div height="100px" style="margin-top:120px; padding-top:400px !important;">
            <table>
                <tr>
                    <td style="padding-left:530px;">
                        <img style="width:150px; margin-top:50px !important; height:150px !important;"
                        src="https://res.cloudinary.com/tamss/image/upload/v1660918079/Powered_by__ysanoc.jpg"
                            alt="EDUTAMS logo"
                        />
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <html-separator/>
    @endforeach
</body>
</html>
