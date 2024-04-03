<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <title>Document</title>
</head>
<style>
    body {
        margin: 0;
        padding: 0;
    }

    .all {
        width: 80%;
    }
</style>

<body>

    <div class="container">
        <div class="all  mb-5">
            <div>
                <div class="pt-5">
                    <p>Dear Parent</p>
                </div>
                {{-- <p class="p-1">{{$parentMail['fname']}} {{$parentMail['lname']}} Result for the first Term 2023/2024 Academic --}}
                    Session</p>
                <p class="p-1 ">Download Result here:</p>
                {{-- <a href="#">https//ademolabadmus-Result-jss2.potters-college.net/{{$parentMail['reg_id']}}</a> --}}
                <div class="p-1 mt-5 mb-4">
                    <p>You can login to the School portal to download your child Result</p>
                </div>
                <div class="p-1">
                    <p>Regards, <br /></p>
                    <p>Potter's Model College</p>
                </div>
                <a href="#">https//potters-college.edutams.net</a>
            </div>
        </div>
    </div>
</body>

</html>
