 <!DOCTYPE html>
 <html>

 <head>
     <meta charset="utf-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

     @production
     <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
     @endproduction

     <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900">
     <link rel="shortcut icon" href="{{ global_asset('images/favicon.ico') }}" />
     <link rel="stylesheet" href="/floatingwpp/floating-wpp.min.css">
     <link href='https://fonts.googleapis.com/css?family=Nunito:400,700,800,900' rel='stylesheet'>
     <link href='https://fonts.googleapis.com/css?family=Rubik:400,500,600,700,800,900' rel='stylesheet'>
     <link href='https://fonts.googleapis.com/css?family=Inter:400,500,600,700,800,900' rel='stylesheet'>
     <link href='https://fonts.googleapis.com/css?family=Work Sans:400,500,600,700,800,900' rel='stylesheet'>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <link rel="stylesheet" href="{{ global_asset('wema-css/style.css') }}">
     <script>
         window.MathJax = {
             MathML: {
                 extensions: ["mml3.js", "content-mathml.js"]
             }
         };
     </script>
     <script type="text/javascript" async src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.0/MathJax.js?config=MML_HTMLorMML"></script>
     <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
     <script src="https://use.fontawesome.com/9a9605d31f.js"></script>
     <script src="https://live.skoolpay.ng/inline-js/skoolpay.js"></script>
     <meta name="csrf-token" content="{{ csrf_token() }}">
     @routes
     <!-- <link href="{{ global_asset('/css/nprogress.css') }}" rel="stylesheet" /> -->
     <link href="{{ mix('/css/app.css') }}" rel="stylesheet" />
     <script src="{{ mix('/js/app.js') }}" defer></script>
     <script src="{{env('AUTO_CREDIT_URL', 'https://tamspay.ng/js/autocredit-standard.js')}}"></script>
     {{-- xpress --}}
     <script src="https://cdnjs.cloudflare.com/ajax/libs/js-sha256/0.9.0/sha256.js"></script>
     <script src="{{env('XPRESS_PAY_URL', 'https://plugins.xpresspayonline.com/js/plugin.js')}}"></script>
     <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
     <script src="{{ global_asset('/floatingwpp/floating-wpp.js') }}" defer></script>
     <script src="{{ global_asset('/ckeditor/ckeditor.js') }}"></script>

 </head>

 <body>

     @inertia


 </body>

 </html>