<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->
<script src="{{ url('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<script src="{{ url('public/quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table -->
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/2.0.8-js-dataTables.semanticui.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js/reports') }}/3.0.2-js-buttons.print.min.js"></script>

<script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.js"></script>

<script type="text/javascript" >

    $('#example').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '8%', targets: 0 }] //the width of an column (e.g. 1 is first one)

});
</script>

@yield('javascript')