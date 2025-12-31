@php
    

@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>

    
</head>
<body class="bg-[#000c18] flex flex-col min-h-screen justify-center items-center">

    {{-- @if(session('success'))
    <div class="bg-green-500 text-white p-4 rounded mb-4 w-1/3 text-center">
        <script>alert("{{session('success')}}")</script>
        {{session('success')}}
    </div>
    @endif

    @if($errors->any())
    @foreach($errors->all() as $error)
    <div class="bg-red-500 text-white p-4 rounded mb-4 w-1/3 text-center">
        {{$error}}
    </div>
    @endforeach
    @endif --}}

    <form action="{{route('user.data')}}" method="POST" class="flex flex-col gap-4 w-1/3 mx-auto mt-10 bg-gray-200 p-8 rounded-[1em] shadow-xl" enctype="multipart/form-data">
        @csrf
        <div>
        <h1 class="text-2xl font-bold text-center"><u>Student Registration Form</u></h1>
        </div>

       <div>
        <label for="name">Name </label>
        <input type="text" name="name" value="{{old('name')}}" id="name" class="border border-gray-400 rounded p-1 w-full">
       </div>

       <div>
        <label for="email">Email </label>
        <input type="email" name="email" value="{{old('email')}}" id="email" class="border border-gray-400 rounded p-1 w-full">
       </div>

       <div>
        <label for="phone">Phone </label>
        <input type="tel" name="phone" value="{{old('phone')}}" id="phone" class="border border-gray-400 rounded p-1 w-full">
       </div>

       <div class="flex gap-3 justify-center items-center">
        <label for="gender">Gender </label>
        <input type="radio" name="gender"  id="gender"  value="male" class="border border-gray-400 rounded ">Male
        <input type="radio" name="gender" id="gender" value="female" class="border border-gray-400 rounded ">Female
       </div>

       <div class="">
        <label for="course">Course </label>
        <select name="course" id="course" value="{{old('course')}}" class="border border-gray-400 rounded p-1 w-full">
            <option value="" selected>Not Selected</option>
            <option value="BCA" >BCA</option>
            <option value="BBA">BBA</option>
            <option value="BBM">BBM</option>
            <option value="MCA">MCA</option>
            <option value="MBA">MBA</option>
        </select>
       </div>

       <div>
        <label for="img">Photo </label>
        <input type="file" name="img" value="{{old('img')}}" id="img" class="border border-gray-400 rounded p-1 w-full">
       </div>

       <div>
        <button type="submit" class="bg-indigo-600 w-full rounded-lg p-2 font-bold text-2xl text-white">Register</button>
       </div>
    </form>
</body>
</html>