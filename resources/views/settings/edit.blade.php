@extends('layouts.app')

@section('content')

<title>{{ __('general.Settings') }}</title>

@if(Auth::user()->role == 'Admin')
  @include('settings.edit_admin')
@else
  
@endif

@stop


@section('javascript')

    <script type="text/javascript">
        $('#exampleUserTable').DataTable({
            layout: {
              topStart: {
                  buttons: ['copy', 'csv', 'excel', 'print']
              }
            },
            scrollX: true,
            responsive: true,
            //columnDefs: [{ width: '8%', targets: 0 }] //the width of an column (e.g. 1 is first one)

        });
    </script>

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('user.mass_destroy') }}';
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.edit-user-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const email = btn.dataset.email;
                    const url = btn.dataset.url;

                    // We avoid deleting the default accounts
                    if (email === 'admin@admin.com' || email === 'user@admin.com') {
                        alert('Editing the main admin account is not allowed.');
                        return;
                    }

                    fetch(url)
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('userModalContent').innerHTML = html;
                            new bootstrap.Modal(document.getElementById('userModalTable')).show();
                        });
                });
            });
        });
    </script>

@endsection