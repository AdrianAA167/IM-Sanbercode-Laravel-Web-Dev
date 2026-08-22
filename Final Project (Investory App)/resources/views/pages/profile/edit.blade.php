@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">My Profile</h4>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4 pb-2" style="border-bottom: 0.5px solid var(--ie-border);">
                    <div class="profile-field-view">
                        <div class="label">Nama akun</div>
                        <div>{{ auth()->user()->name }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Email</div>
                        <div>{{ auth()->user()->email }}</div>
                    </div>
                    <div class="profile-field-view" style="border-bottom: none;">
                        <div class="label">Role</div>
                        <div>{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                </div>

                @php
                    $languages = old('languages', $profile->languages ?? []);
                    $startInEdit = $errors->any() || !$profile;
                @endphp

                <div id="profileView" style="{{ $startInEdit ? 'display:none;' : '' }}">
                    <div class="profile-field-view">
                        <div class="label">First name</div>
                        <div>{{ $profile->first_name ?? '-' }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Last name</div>
                        <div>{{ $profile->last_name ?? '-' }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Gender</div>
                        <div>{{ $profile->gender ?? '-' }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Nationality</div>
                        <div>{{ $profile->nationality ?? '-' }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Language spoken</div>
                        <div>{{ $profile && $profile->languages ? implode(', ', $profile->languages) : '-' }}</div>
                    </div>
                    <div class="profile-field-view">
                        <div class="label">Age</div>
                        <div>{{ $profile->age ?? '-' }}</div>
                    </div>
                    <div class="profile-field-view" style="border-bottom: none;">
                        <div class="label">Bio</div>
                        <div>{{ $profile->bio ?? '-' }}</div>
                    </div>

                    <button type="button" class="btn btn-primary mt-4" id="btnEditProfile">Edit</button>
                </div>

                <form id="profileEditForm" action="{{ route('profile.update') }}" method="POST"
                      style="{{ $startInEdit ? '' : 'display:none;' }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="first_name" class="form-label">First name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control"
                               value="{{ old('first_name', $profile->first_name ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label for="last_name" class="form-label">Last name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control"
                               value="{{ old('last_name', $profile->last_name ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Gender</label>
                        @php $genderOld = old('gender', $profile->gender ?? ''); @endphp
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="gender_male" value="Male" {{ $genderOld === 'Male' ? 'checked' : '' }}>
                            <label class="form-check-label" for="gender_male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="gender_female" value="Female" {{ $genderOld === 'Female' ? 'checked' : '' }}>
                            <label class="form-check-label" for="gender_female">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="gender_other" value="Other" {{ $genderOld === 'Other' ? 'checked' : '' }}>
                            <label class="form-check-label" for="gender_other">Other</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="nationality" class="form-label">Nationality</label>
                        <select name="nationality" id="nationality" class="form-select" style="max-width: 250px;">
                            @foreach (['Indonesian', 'Malaysian', 'Singaporean', 'Other'] as $opt)
                                <option value="{{ $opt }}" {{ old('nationality', $profile->nationality ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Language spoken</label>
                        @foreach (['Bahasa Indonesia', 'English', 'Other'] as $lang)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="languages[]" id="lang_{{ Str::slug($lang) }}"
                                       value="{{ $lang }}" {{ in_array($lang, $languages ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="lang_{{ Str::slug($lang) }}">{{ $lang }}</label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" name="age" id="age" class="form-control" style="max-width: 200px;"
                               value="{{ old('age', $profile->age ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="4">{{ old('bio', $profile->bio ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    @if ($profile)
                        <button type="button" class="btn btn-secondary" id="btnCancelProfile">Batal</button>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
  var btnEdit = document.getElementById('btnEditProfile');
  var btnCancel = document.getElementById('btnCancelProfile');
  var viewBlock = document.getElementById('profileView');
  var editForm = document.getElementById('profileEditForm');

  if (btnEdit) {
    btnEdit.addEventListener('click', function () {
      viewBlock.style.display = 'none';
      editForm.style.display = '';
    });
  }
  if (btnCancel) {
    btnCancel.addEventListener('click', function () {
      editForm.style.display = 'none';
      viewBlock.style.display = '';
    });
  }
</script>
@endsection
