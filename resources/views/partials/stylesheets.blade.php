<link rel="shortcut icon" href="{{ asset('public') }}/favicon.ico" type="image/x-icon">
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous"> -->
<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.3.3-dist/css') }}/bootstrap.min.css"/>

<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>
<!-- <link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/bootstrap-icons.css"/> -->

<!-- https://github.com/lipis/flag-icons -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css"> -->
<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/flag-icons.min.css"/>

<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/3.0.2-css-buttons.semanticui.css"/>

<!-- <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/> -->
<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/responsive.bootstrap5.css"/>

<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/odometer-theme-default.css"/>

<!-- <link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.min.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap_datepicker.css"/> -->

<!-- <link rel="stylesheet" href="https://cdn.datatables.net/2.0.2/css/dataTables-2.0.2.bootstrap5.css"/> -->

<style type="text/css">
.spacer{
    width:100%;
    border:2px solid rgba(255,255,255,0.2);
    margin:0;
    box-sizing: border-box;
}
.myContainer{
    height: 80vh;
    width:100%;
    margin-left:auto;
    margin-right:auto;
}
.background-color-added{
    background: transparent;
    color: darkgray;
    padding: 8px 18px;
    border-color: white;
    position: relative;
    z-index: 2;
}
.pulse-alert {
    animation: pulse 1s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}
</style>

<style>
    shadow_text {
      color: white;
      text-shadow: 2px 2px 4px #000000;
      font-family: "Monotype Corsiva";
      font-size: 2em; /* 40px/16=2.5em */
    }

    a, u {
        /*Remove the underline for anchors-links*/
        text-decoration: none;
        color: #a8a7a7;
    }

    a:hover {
        color: darkgrey;
        /*font-size: 18px;*/
    }

    ul {
        list-style: none; /*Remove the dot (bullet point) from <li> elements*/
        padding: 0;
        margin: 0;
    }

</style>