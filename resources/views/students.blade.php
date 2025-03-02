@include('common.header', ['title' => 'Student List'])

<style type="text/css">
    .table{
        width: 50%; 
        border: 1px solid gray;
    }

    .table th,td{
        border: 1px solid gray;    
        padding: 8px;
    }
</style>

<div class="container">
    <div class="row">
        <h1>All Students</h1>
        <a href="/add-student">Add Student</a>
 
        <table class="table">
            <tr>
                <th>Name</th>
                <th>Father Name</th>
                <th>Address</th>
                <th></th>
                <th></th>
            </tr>

            @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->father_name }}</td>
                    <td>{{ $student->address }}</td>
                    <td>
                        <a href="/edit-student/{{$student->id}}">Edit</a>
                    </td>
                    <td>
                        <a href="/delete-student/{{$student->id}}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

@include('common.footer')