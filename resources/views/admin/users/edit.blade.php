@extends('layouts.admin')

@section('content')
    <h1>Sửa User</h1>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ $user->name }}" required><br><br>
        <input type="email" name="email" value="{{ $user->email }}" required><br><br>
        <select name="role">
            @foreach($roles as $role)
                <option value="{{ $role->name }}" @if($user->hasRole($role->name)) selected @endif>{{ $role->name }}</option>
            @endforeach
        </select><br><br>
        <button type="submit">Cập nhật</button>
    </form>
@endsection
