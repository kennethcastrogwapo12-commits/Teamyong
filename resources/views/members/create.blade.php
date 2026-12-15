
@extends('layout')

@section('title', 'Add Member')

@section('content')

<style>
    .create-container {
        max-width: 850px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        color: #6941c6;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .create-banner {
        background: linear-gradient(135deg, #28164d, #6941c6);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 25px;
    }

    .create-banner h1 {
        color: white;
        margin: 0 0 10px;
        font-size: 30px;
    }

    .create-banner p {
        color: #e5d9ff;
        margin: 0;
    }

    .create-card {
        background: white;
        padding: 30px;
        border: 1px solid #e8e0f3;
        border-radius: 22px;
        box-shadow: 0 5px 20px rgba(40, 22, 77, .06);
    }

    .photo-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .photo-placeholder,
    .photo-preview {
        width: 145px;
        height: 145px;
        border: 4px solid #ffd447;
        border-radius: 22px;
        object-fit: cover;
    }

    .photo-placeholder {
        background: #eee6ff;
        color: #6941c6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
    }

    .create-card .upload-button {
        background: #6941c6;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
    }

    .upload-button:hover {
        background: #28164d;
    }

    #photo {
        display: none;
    }

    .photo-section small {
        color: #888;
        font-size: 12px;
    }

    .create-divider {
        border: 0;
        border-top: 1px solid #eee8f5;
        margin: 25px 0;
    }

    .form-title {
        color: #28164d;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .create-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .create-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 18px;
        min-width: 0;
    }

    .create-field label {
        color: #28164d;
        font-size: 13px;
        font-weight: bold;
    }

    .create-field input,
    .create-field textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #ddd5eb;
        border-radius: 10px;
        background: #faf9fd;
        color: #28164d;
        font-family: inherit;
        font-size: 14px;
        outline: none;
    }

    .create-field input:focus,
    .create-field textarea:focus {
        border-color: #6941c6;
        box-shadow: 0 0 0 3px #eee6ff;
        background: white;
    }

    .create-field textarea {
        min-height: 120px;
        resize: vertical;
    }

    .create-field label i {
        color: #6941c6;
        margin-right: 5px;
    }

    .create-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }

    .save-member {
        flex: 1;
        background: #ffd447;
        color: #28164d;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    }

    .save-member:hover {
        background: #f5c52c;
        color: #28164d;
    }

    .cancel-member {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px 25px;
        border: 1px solid #ddd5eb;
        border-radius: 10px;
        text-decoration: none;
        color: #6941c6;
        font-weight: bold;
        font-size: 14px;
    }

    .cancel-member:hover {
        background: #eee6ff;
    }

    .create-error {
        background: #ffe5e5;
        color: #b91c1c;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 12px;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .create-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .create-card {
            padding: 20px;
        }

        .create-actions {
            flex-direction: column;
        }

        .create-banner h1 {
            font-size: 25px;
        }
    }
</style>

<div class="create-container">

    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to About Us
    </a>

    <section class="create-banner">
        <h1>Add New Member</h1>
        <p>Create a new profile for your team member.</p>
    </section>

    <article class="create-card">

        @foreach($errors->all() as $error)
            <div class="create-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $error }}
            </div>
        @endforeach

        <form method="POST"
              action="{{ route('members.store') }}"
              enctype="multipart/form-data">

            @csrf

            <!-- PROFILE PICTURE -->

            <div class="photo-section">

                <div id="photoPlaceholder" class="photo-placeholder">
                    <i class="fa-solid fa-user"></i>
                </div>

                <img id="photoPreview"
                     class="photo-preview"
                     alt="Profile picture preview"
                     style="display: none;">

                <label for="photo" class="upload-button">
                    <i class="fa-solid fa-camera"></i>
                    Upload Profile Picture
                </label>

                <input id="photo"
                       name="photo"
                       type="file"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewPhoto(event)">

                <small>Accepted formats: JPG, PNG and WEBP</small>

            </div>

            <hr class="create-divider">

            <!-- PERSONAL INFORMATION -->

            <h2 class="form-title">
                <i class="fa-solid fa-user"></i>
                Personal Information
            </h2>

            <div class="create-field">
                <label for="fullname">Full Name</label>

                <input id="fullname"
                       name="fullname"
                       type="text"
                       value="{{ old('fullname') }}"
                       placeholder="Enter full name"
                       required>
            </div>

            <div class="create-grid">

                <div class="create-field">
                    <label for="position">Position</label>

                    <input id="position"
                           name="position"
                           type="text"
                           value="{{ old('position') }}"
                           placeholder="Group Leader or Member"
                           required>
                </div>

                <div class="create-field">
                    <label for="course">Course</label>

                    <input id="course"
                           name="course"
                           type="text"
                           value="{{ old('course') }}"
                           placeholder="BS Information Technology"
                           required>
                </div>

            </div>

            <div class="create-field">
                <label for="email">Email (Optional)</label>

                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       placeholder="example@gmail.com">
            </div>

            <div class="create-field">
                <label for="bio">Biography / Short Introduction</label>

                <textarea id="bio"
                          name="bio"
                          placeholder="Write a short introduction...">{{ old('bio') }}</textarea>
            </div>

            <hr class="create-divider">

            <!-- SOCIAL MEDIA LINKS -->

            <h2 class="form-title">
                <i class="fa-solid fa-link"></i>
                Social Media Links
            </h2>

            <div class="create-field">
                <label for="facebook_url">
                    <i class="fa-brands fa-facebook"></i>
                    Facebook URL
                </label>

                <input id="facebook_url"
                       name="facebook_url"
                       type="url"
                       value="{{ old('facebook_url') }}"
                       placeholder="https://www.facebook.com/username">
            </div>

            <div class="create-field">
                <label for="github_url">
                    <i class="fa-brands fa-github"></i>
                    GitHub URL
                </label>

                <input id="github_url"
                       name="github_url"
                       type="url"
                       value="{{ old('github_url') }}"
                       placeholder="https://github.com/username">
            </div>

            <div class="create-field">
                <label for="linkedin_url">
                    <i class="fa-brands fa-linkedin"></i>
                    LinkedIn URL
                </label>

                <input id="linkedin_url"
                       name="linkedin_url"
                       type="url"
                       value="{{ old('linkedin_url') }}"
                       placeholder="https://www.linkedin.com/in/username">
            </div>

            <!-- ACTION BUTTONS -->

            <div class="create-actions">

                <button type="submit" class="save-member">
                    <i class="fa-solid fa-user-plus"></i>
                    Save Member
                </button>

                <a href="{{ route('dashboard') }}"
                   class="cancel-member">
                    Cancel
                </a>

            </div>

        </form>

    </article>

</div>

<!-- IMAGE PREVIEW -->

<script>
    function previewPhoto(event) {
        const file = event.target.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG or WEBP image.');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            const preview = document.getElementById('photoPreview');

            preview.src = e.target.result;
            preview.style.display = 'block';

            document.getElementById('photoPlaceholder')
                .style.display = 'none';
        };

        reader.readAsDataURL(file);
    }
</script>

@endsection
