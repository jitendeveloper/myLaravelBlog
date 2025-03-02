@include('common.header', ['title' => 'Add Student'])

<script src="{{ asset('assets/js/jquery.min.js') }}" ></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.validate.min.js')  }}"></script>

<div class="container">
    <div class="row">
        <div class="form-container">
            <h1 class="form-title">Add Student</h1>

            <form id="studentForm"  class="user-form" method="POST" action="/add-student">
                @csrf
                <div class="form-group">
                    <label for="name">Enter Student Name</label>
                    <input class="form-control" type="text" name="name" id="name" value="{{old('name')}}" required />
                    @error('name')<span class="invalid-message">{{$message}}</span>@endif
                </div>

                <div class="form-group">
                    <label for="father_name">Enter Father's Name</label>
                    <input class="form-control" type="text" name="father_name" id="father_name" value="{{ old('father_name')}}" required/>
                    @error('father_name') <span class="invalid-message">{{$message}}</span> @endif
                </div>

                <div class="form-group">
                    <label for="address">Enter Your Address:</label>
                    <input class="form-control" type="text" name="address" id="address" value="{{old('address')}}" required/>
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


<script>
    function validateForm(){
        let name = document.querySelector('#name').value;
        console.log(name);
        if(name == ''){
            alert('Please enter your name');
            document.getElementById('name').focus();
            return false;
        }
    }

    $(document).ready(function(){
        alert('ready');

        $('#studentForm').validate();
    });
</script>