<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
   <form action="{{route('employee.update', $employee->id)}}" method="post" enctype="multipart/form-data">
@csrf
@method('PUT')
    <div class="container">
        <div class="form-control">
        <label for="">Name</label>
        <input type="text" name="name" value="{{old('name', $employee->name)}}" placeholder="Enter your name">
        </div>
        <div class="form-control">
        <label for="">Email</label>
        <input type="email" name="email" value="{{old('email', $employee->email)}}" placeholder="Enter your email">
        </div>
        <div class="form-control">
        <label for="">phone</label>
        <input type="number" name="phone" value="{{old('phone', $employee->phone)}}" placeholder="Enter your phone">
        </div>
        <div class="form-control">
        <label for="">Address</label>
        <textarea name="address" id="" cols="30" rows="10">{{old('address', $employee->address)}}</textarea>
        </div>
        <div class="form-control">
        <label for="">New Image</label>
        <input type="file" name="image" id="">
        </div>

        Current image :<img src="{{asset('storage/'. $employee->image)}}" alt="">
        <div class="form-control">
        <label for="">Date of birth</label>
        <input type="date" value="{{old('date_of_birth', $employee->date_of_birth)}}" name="date_of_birth" id="">
        </div>

        <div class="form-control">
        <label for="">Status</label>
        <select name="status"  id="">
            <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </div>
        <br>
        <input type="submit" value="Submit">
    </div>


</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
