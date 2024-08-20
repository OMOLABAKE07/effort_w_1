<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"> -->
    <!-- <link rel="stylesheet" href="bootstrap.css"> -->

</head>

<style>
body{
    background-color: #f9f9ef;
    margin: 0;
    padding: 0;
    box-sizing: border-box;

}
.container-fluid{
    background-image: url(https://ik.imagekit.io/edx82gwzy/Onboarding%20Certificate%20For%20Schools%20.png?updatedAt=1710495443166);
    background-size: cover;
    background-repeat: no-repeat;
    height: 100vh;
    position: relative !important;


}

.content{
    font-weight: 700;
    padding: 30 30px 0 30px;
    font-size: 20px;
    text-align: justify;
}

.content h4{
    text-align: center;
    font-weight: 900 !important;
}

.all-P p{
    line-height: 1.5 !important;
    margin-bottom: 10px !important;
    margin-top: 10px !important;
    font-size: 18px;
}

.school-details li {
    font-size: 18px;
}

.qr-code {
    width: 100px;
    margin: 0px auto;
    text-align: center;
  }

  .qr-code img {
    width: 120%;
  }


ul{
    list-style: none;
    font-weight: 700;
    line-height: 40px;
    padding-left: 10px;
}
#my-date {
   /*display: flex !important;*/
   justify-content: space-between !important;
   padding-top: 30px !important;
   padding-left: 10px !important;
   padding-right: 10px !important;
}

.datess {
    text-align: center !important;
    display: block !important;
}

table {
    width: 100%;
}

#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
  margin-top: 11px;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 6px;
  font-size: 13px
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 6px;
  padding-bottom: 6px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}

@media print {
  .content {
    font-weight: 700 !important;
    padding-top: 200px !important;
    font-size: 20px !important;
    text-align: justify !important;
  }
  #my-date {
    /*padding-top: 40px !important;*/

}

}
.datess {
    /* padding-top: 10px; */
    /* position: absolute !important; */
    color: white !important;

    padding-right: 80px !important;

}
.d-flex {
    display: flex !important;
}

.ml-2 {
    margin-left: 10px;
}




</style>

<body>
   <div class="container-fluid">
        <div id="my-date" >
            <table>
                <tr>
                    <td><b>Our Ref: PL.570/</b></td>
                    <td><div style="text-align: right !important; margin-"><b>Date:</b> {{$date}}</div></td>
                </tr>
            </table>
        </div>
       <div class="content">
            <div class="all-P" style="padding-top: 0px;">
                <p style="margin-bottom: 5px !important"><b>The Director,</b></p>
                <p><b>{{$schoolcategory}}</b></p>
            </div>
            <h4 style="font-weight: bold">SCHOOL ONBOARDING CERTIFICATE</h4>
            <div>

                <ul class="school-details">
                    <li class="mb-0"><b>Name of School:</b> {{$school_name}}</li>
                    <li class="mb-0"><b>Location/Address:</b> {{$school_address}}</li>
                    <li class="mb-0"><b>LGA:</b> {{$school_lga}}</li>
                    <li class="mb-0"><b>OGSERA Code:</b> {{$school_code}}</li>
                </ul>

                <div class="all-P">
                    <p>has been onboarded on MOEST portal in compliance with the directive of the Ministry on the actualization of its digitalization drive.</p>
                    <p>The School has onboarded her learners and successfully generated Learner's Identification Number as well synchronized same to the portal.</p>
                    <p>Kindly proceed on the consideration for Provisional Approval to operate as Private School in the State</p>
                </div>

                <div class="all-p d-flex" >
                    @if($studentcount)
                        <table class="ml-2" id="customers">
                            <tr>
                                @foreach ($studentcount as $value)
                                    <th>{{$value->name}}</th>
                                @endforeach
                                <th>Total</th>
                                <th>Teachers</th>
                            </tr>
                            <tr>
                                @foreach ($studentcount as $value)
                                    <td>{{$value->count}}</td>
                                @endforeach
                                <td>{{$total_students}}</td>
                                <td>{{$teachers_count}}</td>
                            </tr>
                        </table>
                    @endif
                </div>

                <div class="all-p" style="margin-top: 10px">
                    <p>Many thanks.</p>
                </div>
                <div class="all-p" style="margin-top: 10px">
                    <p style="margin-bottom: 2px !important; font-size: 16px">Akindele, O. S. (Mr)</p>
                    <p style="margin-bottom: 2px !important; font-size: 16px">DE, PRS</p>
                </div>
            </div>

            <div class="qr-code">
                <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/api/verify_cert/{{$school_code}}&amp;size=100x100" alt="img logo" height="200px" width="200px">
            </div>

        </div>

   </div>
</body>
</html>
