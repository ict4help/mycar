@if(count($errors) > 0)
	@foreach($errors->all() as $error)
		<div class="alert alert-danger">
			{{$error}}
		</div>
	@endforeach
@endif

@if(session('success'))
	<div class="alert alert-success">
		{{session('success')}}
	</div>
	
@endif

@if(session('error'))
	<div class="alert alert-danger">
		{{session('error')}}
	</div>
	
@endif

@if(session('errorhigh'))
	<div class="container alert alert-danger"><br><br><br>
		{{session('errorhigh')}}
	</div>
	
@endif

@if(count($errors))
	<div class="alert alert-danger">
			{{session('error')}}
	</div>
	
@endif