<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
   <form action="{{route('employee.store')}}" method="post" enctype="multipart/form-data">
@csrf
    <div class="container">
        <div class="form-control">
        <label for="">Name</label>
        <input type="text" name="name" placeholder="Enter your name">
        </div>
        <div class="form-control">
        <label for="">Email</label>
        <input type="email" name="email" placeholder="Enter your email">
        </div>
        <div class="form-control">
        <label for="">phone</label>
        <input type="number" name="phone" placeholder="Enter your phone">
        </div>
        <div class="form-control">
        <label for="">Address</label>
        <textarea name="address" id="" cols="30" rows="10"></textarea>
        </div>
        <div class="form-control">
        <label for="">Image</label>
        <input type="file" name="image" id="">
        </div>

        <div class="form-control">
        <label for="">Date of birth</label>
        <input type="date" name="date_of_birth" id="">
        </div>

        <div class="form-control">
        <label for="">Status</label>
        <select name="status" id="">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </div>
        <input type="submit" value="Submit">
    </div>


</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
