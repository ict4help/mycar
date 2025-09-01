<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> -->
<script src="{{ url('public/quickadmin/bootstrap-5.3.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<!-- <script src="{{ url('public/quickadmin/bootstrap-5.2.3-dist/js') }}/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js" integrity="sha512-LsnSViqQyaXpD4mBBdRYeP6sRwJiJveh2ZIbW41EBrNmKxgr/LFZIiWT6yr+nycvhvauz8c2nYMhrP80YhG7Cw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->

<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ url('public/quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<script src="{{ url('public/quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table -->
<script src="{{ url('public/quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<script src="{{ url('public/quickadmin/js') }}/charts.js"></script>

<script src="{{ url('public/quickadmin/js') }}/odometer.min.js"></script>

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

<!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.0.2/js/dataTables-2.0.2.js"></script>
<script src="https://cdn.datatables.net/2.0.2/js/dataTables-2.0.2.bootstrap5.js"></script> -->

@yield('javascript')
@yield('javascripts')
@yield('js')
@yield('scripts')

<script>
    window._token = '{{ csrf_token() }}';
    window.route_mass_crud_entries_destroy = '{{ route('cargarage.mass_destroy') }}';
</script>

<script type="text/javascript" >

    $('#example').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 100, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    //order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)
    // { responsivePriority: 1, targets: 0 }, // Keep first column
    // { responsivePriority: 2, targets: -1 } // Keep last column (actions)

});
</script>