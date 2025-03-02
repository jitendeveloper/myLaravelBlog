@include('common.header', ['title' => 'User List'])

<div class="container">
	<div class="row">
		<div class="user-list">
			<h1 style="float:left;">User List User</h1>
			
			<a style="float:right;" class="link-button" href="/add-user"> Add New User </a>

			<table border="1" class="user-table">
				<tr>
					<th>Name</th>
					<th>Email</th>
					<th>Mobile</th>
					<th>Address</th>
					<th></th>
					<th></th>
				</tr>

				@foreach($userList as $user)
					<tr>
						<td>{{$user->name}}</td>
						<td>{{$user->email}}</td>
						<td>{{$user->mobile_number}}</td>
						<td>{{$user->address}}</td>
						<td>
							<a href="/edit-user/{{ $user->id }}">Edit</a>
						</td>
						<td>
							<a href="/delete-user/{{$user->id}}">Delete</a>
						</td>
					</tr>
				@endforeach
			</table>

			
		</div>
	</div>
</div>



@include('common.footer')