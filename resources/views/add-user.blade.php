@include('common.header', ['title' => 'User List'])

<div class="container">
	<div class="row">
		<div class="form-container">
			<h1 class="form-title">User Entry Form</h1>

			@if(Session('success'))
				<h3 class="success">{{Session('success')}}</h3>
			@endif

			@if(Session('error'))
				<h3 class="error">{{Session('error')}}</h3>
			@endif

			@if($errors->any())
				<div class="validation-error">
					<ul>
						@foreach($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<form class="user-form" action="/add-user" method="post">

				@csrf
				<div class="form-group">
					<label for="name">Enter Your Name</label>
					<input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" />
					@error('name')
						<span class="invalid-message">{{ $message }}</span>
					@enderror			
				</div>
				
				<div class="form-group">
					<label for="email">Enter Your Email</label>
					<input type="text" name="email" id="email" class="form-control @error('email') is-invalid @endif" value="{{ old('email') }}"  />
					@error('email') <span class="invalid-message">{{$message}}</span> @enderror
				</div>

				<div class="form-group">
					<label for="mobile_number">Enter Your Mobile Number:</label>
					<input type="number" name="mobile_number" id="mobile_number" class="form-control @error('mobile_number') is-invalid @endif" value="{{ old('mobile_number') }}"  />
					@error('mobile_number') <span class="invalid-message"> {{$message}}@enderror
				</div>

				<div class="form-group">
					<label for="address">Enter Your Address:</label>
					<input type="text" name="address" id="address" class="form-control @error('address') is-invalid @endif" value="{{ old('address') }}" />
					@error('address') <spane class="invalid-message">{{$message}}</spane> @enderror
				</div>

				<div class="form-group">
					<input type="submit" value="Submit Form" name="submit" class="form-control">
				</div>

			</form>
		</div>
	</div>
</div>
@include('common.footer')