@include('common.header', ['title' => 'Edit Student'])

<div class="container">
    <div class="row">
        <div class="form-container">
            <h1 class="form-title">Add Student</h1>

            <form class="user-form"  method="POST" action="/update-student/{{$studentData->id}}">
                @csrf
                <div class="form-group">
                    <label for="name">Enter Student Name</label>
                    <input class="form-control" type="text" name="name" id="name" value="@if(old('name')){{old('name')}}@else{{ $studentData->name }}@endif" />
                    @error('name')<span class="invalid-message">{{$message}}</span>@endif
                </div>

                <div class="form-group">
                    <label for="father_name">Enter Father's Name</label>
                    <input class="form-control" type="text" name="father_name" id="father_name"  value="@if(old('name')){{old('father_name')}}@else{{ $studentData->father_name }}@endif" />
                    @error('father_name') <span class="invalid-message">{{$message}}</span> @endif
                </div>

                <div class="form-group">
                    <label for="address">Enter Your Address:</label>
                    <input class="form-control" type="text" name="address" id="address" value="@if(old('name')){{old('address')}}@else{{ $studentData->address }}@endif" />
                    @error('address') <span class="invalid-message">{{$message}}</span>@endif
                </div>

                <div class="form-group">
                    <input class="form-control" type="submit" name="submit" value="Submit" />
                </div>

            </form>
        </div>
    </div>
</div>

@include('common.footer')