@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<h4 class="mb-3">School Settings</h4>

<form method="POST" action="{{ route('admin.settings.update') }}" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">School Name</label>
        <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $siteName) }}" required>
        <div class="form-text">This name will appear across the public site and admin panel.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Footer Tagline</label>
        <textarea name="footer_tagline" class="form-control" rows="2" required>{{ old('footer_tagline', $footerTagline) }}</textarea>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Footer Address</label>
            <input type="text" name="footer_address" class="form-control" value="{{ old('footer_address', $footerAddress) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Footer Phone</label>
            <input type="text" name="footer_phone" class="form-control" value="{{ old('footer_phone', $footerPhone) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Footer Email</label>
            <input type="email" name="footer_email" class="form-control" value="{{ old('footer_email', $footerEmail) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Footer Hours</label>
            <input type="text" name="footer_hours" class="form-control" value="{{ old('footer_hours', $footerHours) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Instagram URL</label>
            <input type="text" name="footer_instagram" class="form-control" value="{{ old('footer_instagram', $footerInstagram) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Facebook URL</label>
            <input type="text" name="footer_facebook" class="form-control" value="{{ old('footer_facebook', $footerFacebook) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">YouTube URL</label>
            <input type="text" name="footer_youtube" class="form-control" value="{{ old('footer_youtube', $footerYoutube) }}" required>
        </div>
    </div>
    <div class="mt-3 mb-3">
        <label class="form-label">Footer Copyright</label>
        <input type="text" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $footerCopyright) }}" required>
    </div>
    <button class="btn btn-primary" type="submit">Save Changes</button>
</form>
@endsection
