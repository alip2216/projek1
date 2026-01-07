@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 space-y-6">

    {{-- Update Profile Form --}}
    @include('profile.partials.update-profile-information-form')

    {{-- Update Password Form --}}
    @include('profile.partials.update-password-form')

    {{-- Delete User Form --}}
    @include('profile.partials.delete-user-form')

</div>
@endsection
