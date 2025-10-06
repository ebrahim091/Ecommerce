@extends('layouts.dashboard')

@section('title', 'تعديل الملف الشخصي')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">الملف الشخصي</li>
@endsection

@section('content')
<div class="container">
    <h4 class="mb-4">تعديل الملف الشخصي</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('dashboard.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>الاسم الأول</label>
                <input type="text" name="first_name" value="{{ old('first_name', $profile->first_name) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>الاسم الأخير</label>
                <input type="text" name="last_name" value="{{ old('last_name', $profile->last_name) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>تاريخ الميلاد</label>
                <input type="date" name="birthday" value="{{ old('birthday', $profile->birthday) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>النوع</label>
                <select name="gender" class="form-control">
                    <option value="">اختر</option>
                    <option value="male" {{ old('gender', $profile->gender) == 'male' ? 'selected' : '' }}>ذكر</option>
                    <option value="female" {{ old('gender', $profile->gender) == 'female' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>العنوان</label>
                <input type="text" name="street_address" value="{{ old('street_address', $profile->street_address) }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>المدينة</label>
                <input type="text" name="city" value="{{ old('city', $profile->city) }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>المحافظة</label>
                <input type="text" name="state" value="{{ old('state', $profile->state) }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>الرمز البريدي</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $profile->postal_code) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>الدولة</label>
                <input type="text" name="country" value="{{ old('country', $profile->country) }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>اللغة</label>
                <input type="text" name="locale" value="{{ old('locale', $profile->locale ?? 'ar') }}" class="form-control">
            </div>
        </div>

        <button class="btn btn-primary">حفظ</button>
    </form>
</div>
@endsection
