@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-3">Add Gift</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('gifts.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Photo (optional)</label>
                            <input type="file" class="form-control" name="photos[]" accept="image/*" capture="environment" multiple>
                            <div class="form-text">On mobile, this opens the camera. You can select multiple.</div>
                        </div>

                        <div class="mb-3">
                            <div class="form-label">Or use desktop webcam</div>
                            <div class="d-flex gap-2 align-items-center mb-2">
                                <button type="button" id="startCamera" class="btn btn-outline-secondary btn-sm">Start Camera</button>
                                <button type="button" id="takePhoto" class="btn btn-outline-primary btn-sm" disabled>Take Photo</button>
                                <button type="button" id="stopCamera" class="btn btn-outline-danger btn-sm" disabled>Stop</button>
                            </div>
                            <div class="row g-2 align-items-start">
                                <div class="col-md-6">
                                    <select id="cameraSelect" class="form-select form-select-sm mb-2" aria-label="Camera"></select>
                                    <video id="video" autoplay playsinline class="w-100 border rounded" style="max-height:280px; background:#000"></video>
                                </div>
                                <div class="col-md-6">
                                    <canvas id="canvas" class="d-none"></canvas>
                                    <div id="previewList" class="d-flex flex-wrap gap-2"></div>
                                </div>
                            </div>
                            <div id="photoDataContainer"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Guest name</label>
                            <input type="text" class="form-control" name="guest_name" value="{{ old('guest_name') }}">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">USD amount</label>
                                <input type="number" step="0.01" class="form-control" name="usd_amount" value="{{ old('usd_amount') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">KHR amount</label>
                                <input type="number" step="1" class="form-control" name="khr_amount" value="{{ old('khr_amount') }}">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Source</label>
                            <select class="form-select" name="source" required>
                                @foreach (['Cash','Bank'] as $option)
                                    <option value="{{ $option }}" @selected(old('source')===$option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Other (optional)</label>
                            <input type="text" class="form-control" name="other" value="{{ old('other') }}">
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="stayOnCreate" name="stay_on_create">
                                <label class="form-check-label" for="stayOnCreate">
                                    Stay on create page after adding gift
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('gifts.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const startBtn = document.getElementById('startCamera');
    const takeBtn = document.getElementById('takePhoto');
    const stopBtn = document.getElementById('stopCamera');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const previewList = document.getElementById('previewList');
    const cameraSelect = document.getElementById('cameraSelect');
    const photoDataContainer = document.getElementById('photoDataContainer');
    let stream = null;
    let currentDeviceId = null;

    async function listCameras() {
        const devices = await navigator.mediaDevices.enumerateDevices();
        const videos = devices.filter(d => d.kind === 'videoinput');
        cameraSelect.innerHTML = '';
        videos.forEach((d, i) => {
            const opt = document.createElement('option');
            opt.value = d.deviceId;
            opt.text = d.label || `Camera ${i+1}`;
            cameraSelect.appendChild(opt);
        });
        if (videos.length) currentDeviceId = videos[0].deviceId;
    }

    async function startCamera(){
        try {
            if (!currentDeviceId) await listCameras();
            const constraints = currentDeviceId ? { video: { deviceId: { exact: currentDeviceId } }, audio: false } : { video: true, audio: false };
            stream = await navigator.mediaDevices.getUserMedia(constraints);
            video.srcObject = stream;
            takeBtn.disabled = false;
            stopBtn.disabled = false;
            await listCameras();
        } catch (e) {
            alert('Camera access failed: ' + e.message);
        }
    }

    function stopCamera(){
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            stream = null;
        }
        takeBtn.disabled = true;
        stopBtn.disabled = true;
    }

    function takePhoto(){
        const width = video.videoWidth;
        const height = video.videoHeight;
        if (!width || !height) return;
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, width, height);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
        // add preview thumb
        const img = document.createElement('img');
        img.src = dataUrl;
        img.className = 'img-thumbnail';
        img.style.maxWidth = '120px';
        previewList.appendChild(img);
        // add hidden input for submission
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'photo_data[]';
        input.value = dataUrl;
        photoDataContainer.appendChild(input);
    }

    startBtn?.addEventListener('click', startCamera);
    takeBtn?.addEventListener('click', takePhoto);
    stopBtn?.addEventListener('click', stopCamera);
    cameraSelect?.addEventListener('change', (e) => { currentDeviceId = e.target.value; if (stream) { stopCamera(); startCamera(); } });

    window.addEventListener('beforeunload', stopCamera);
})();

// Handle stay on create toggle
document.addEventListener('DOMContentLoaded', function() {
    const stayOnCreateToggle = document.getElementById('stayOnCreate');
    const form = document.querySelector('form');

    // Helper functions for localStorage with fallback to cookies
    function setPreference(value) {
        try {
            localStorage.setItem('stayOnCreate', value);
        } catch (e) {
            // Fallback to cookie if localStorage fails
            document.cookie = `stayOnCreate=${value}; path=/; max-age=31536000`; // 1 year
        }
    }

    function getPreference() {
        try {
            return localStorage.getItem('stayOnCreate');
        } catch (e) {
            // Fallback to cookie if localStorage fails
            const cookies = document.cookie.split(';');
            for (let cookie of cookies) {
                const [name, value] = cookie.trim().split('=');
                if (name === 'stayOnCreate') {
                    return value;
                }
            }
            return null;
        }
    }

    // Load saved preference
    const savedPreference = getPreference();
    if (savedPreference === 'true') {
        stayOnCreateToggle.checked = true;
        console.log('Stay on create preference loaded: ON');
    } else {
        console.log('Stay on create preference loaded: OFF');
    }

    // Save preference when toggled
    stayOnCreateToggle.addEventListener('change', function() {
        const value = this.checked.toString();
        setPreference(value);
        console.log('Stay on create preference saved:', value);
    });

    // Clear form if staying on create page (after successful submission)
    @if(session('success') && request()->is('gifts/create'))
        // Save the current toggle state before resetting
        const currentToggleState = stayOnCreateToggle.checked;

        form.reset();

        // Restore the toggle state after reset
        stayOnCreateToggle.checked = currentToggleState;

        // Clear any preview images
        const previewList = document.getElementById('previewList');
        if (previewList) {
            previewList.innerHTML = '';
        }
        const photoDataContainer = document.getElementById('photoDataContainer');
        if (photoDataContainer) {
            photoDataContainer.innerHTML = '';
        }
    @endif
});
</script>
@endpush


