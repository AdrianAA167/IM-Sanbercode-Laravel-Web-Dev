@extends('layouts.app')

@section('title', 'Register - SEODash')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">Register</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('demo.welcome') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="first_name" class="form-label">First name:</label>
                        <input type="text" class="form-control" name="first_name" id="first_name" value="{{ old('first_name') }}">
                    </div>

                    <div class="mb-4">
                        <label for="last_name" class="form-label">Last name:</label>
                        <input type="text" class="form-control" name="last_name" id="last_name" value="{{ old('last_name') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Gender:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="Male">
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" id="other_gender" value="Other">
                            <label class="form-check-label" for="other_gender">Other</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="nationality" class="form-label">Nationality:</label>
                        <select name="nationality" id="nationality" class="form-select" style="max-width: 250px;">
                            <option value="Indonesian">Indonesian</option>
                            <option value="Malaysian">Malaysian</option>
                            <option value="Singaporean">Singaporean</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Language Spoken:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="languages[]" id="lang_id" value="Bahasa Indonesia">
                            <label class="form-check-label" for="lang_id">Bahasa Indonesia</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="languages[]" id="lang_en" value="English">
                            <label class="form-check-label" for="lang_en">English</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="languages[]" id="lang_other" value="Other">
                            <label class="form-check-label" for="lang_other">Other</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="5">{{ old('bio') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Sign Up</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
