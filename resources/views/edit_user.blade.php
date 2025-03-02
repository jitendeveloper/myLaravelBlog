@include('common.header', ['title' => 'Edit User'])

<div class="container">
    <div class="row">
        <div class="form-container">
            <h1 class="form-title">Update User Form</h1>
            <form class="user-form" action="/update-user/{{ $userData->id }}" method="post">

                @csrf
                <div class="form-group">
                    <label for="name">Enter Your Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="@if(old('name')){{old('name')}}@else{{$userData->name}}@endif" />
                    @error('name')
                        <span class="invalid-message">{{ $message }}</span>
                    @enderror           
                </div>
                
                <div class="form-group">
                    <label for="email">Enter Your Email</label>
                    <input type="text" name="email" id="email" class="form-control @error('email') is-invalid @endif" value="@if(old('email')){{ old('email') }}@else{{$userData->email}}@endif"  />
                    @error('email') <span class="invalid-message">{{$message}}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="mobile_number">Enter Your Email</label>
                    <input type="text" name="mobile_number" id="mobile_number" class="form-control @error('mobile_number') is-invalid @endif" value="@if(old('mobile_number')){{ old('mobile_number') }}@else{{$userData->mobile_number}}@endif"  />
                    @error('mobile_number') <span class="invalid-message">{{$message}}</span> @enderror
                </div>
            
                <div class="form-group">
                    <label for="address">Enter Your Mobile Number:</label>
                    <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @endif" value="@if(old('address')){{ old('address')}}@else {{$userData->address}} @endif" />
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