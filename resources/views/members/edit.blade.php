
@extends('layout')

@section('title', 'Edit Profile')

@section('content')

<style>
    .edit-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .back-link {
        display: inline-block;
        color: #6941c6;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .edit-banner {
        background: linear-gradient(135deg, #28164d, #6941c6);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 25px;
    }

    .edit-banner h1 {
        color: white;
        margin: 0 0 10px;
        font-size: 30px;
    }

    .edit-banner p {
        color: #e5d9ff;
        margin: 0;
    }

    .edit-card {
        background: white;
        border: 1px solid #e8e0f3;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(40, 22, 77, .06);
    }

    .photo-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .edit-photo {
        width: 145px;
        height: 145px;
        object-fit: cover;
        border-radius: 22px;
        border: 4px solid #ffd447;
    }

    .edit-placeholder {
        width: 145px;
        height: 145px;
        border-radius: 22px;
        border: 4px solid #ffd447;
        background: #eee6ff;
        color: #6941c6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        font-weight: bold;
    }

    .edit-card .upload-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #6941c6;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
    }

    .edit-card .upload-button:hover {
        background: #28164d;
    }

    .edit-card #photo {
        display: none;
    }

    .photo-section small {
        color: #888;
        font-size: 12px;
    }

    .edit-divider {
        border: 0;
        border-top: 1px solid #eee8f5;
        margin: 25px 0;
    }

    .form-title {
        color: #28164d;
        font-size: 18px;
        margin: 0 0 20px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .edit-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 18px;
        min-width: 0;
    }

    .edit-field label {
        font-size: 13px;
        font-weight: bold;
        color: #28164d;
    }

    .edit-field input,
    .edit-field textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #ddd5eb;
        border-radius: 10px;
        background: #faf9fd;
        font-size: 14px;
        font-family: inherit;
        color: #28164d;
        outline: none;
        transition: .2s;
    }

    .edit-field input:focus,
    .edit-field textarea:focus {
        border-color: #6941c6;
        box-shadow: 0 0 0 3px #eee6ff;
        background: white;
    }

    .edit-field textarea {
        min-height: 120px;
        resize: vertical;
    }

    .edit-field label i {
        color: #6941c6;
        margin-right: 5px;
    }

    .edit-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }

    .save-profile {
        flex: 1;
        background: #ffd447;
        color: #28164d;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
    }

    .save-profile:hover {
        background: #f5c52c;
        color: #28164d;
    }

    .cancel-profile {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px 25px;
        border: 1px solid #ddd5eb;
        border-radius: 10px;
        text-decoration: none;
        color: #6941c6;
        font-size: 14px;
        font-weight: bold;
    }

    .cancel-profile:hover {
        background: #eee6ff;
    }

    .edit-error {
        background: #ffe5e5;
        color: #b91c1c;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 12px;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .edit-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .edit-card {
            padding: 20px;
        }

        .edit-banner h1 {
            font-size: 25px;
        }

        .edit-actions {
            flex-direction: column;
        }
    }
</style>


<div class="edit-container">

    <!-- BACK BUTTON -->

    <a href="{{ route('dashboard') }}" class="back-link">

        <i class="fa-solid fa-arrow-left"></i>
        Back to About Us

    </a>


    <!-- HEADER -->

    <section class="edit-banner">

        <h1>Edit Member Profile</h1>

        <p>Update your personal information and profile picture.</p>

    </section>


    <article class="edit-card">

        <!-- VALIDATION ERRORS -->

        @foreach($errors->all() as $error)

            <div class="edit-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                {{ $error }}

            </div>

        @endforeach


        <!-- EDIT FORM -->

        <form
            enctype="multipart/form-data"
            method="POST"
            action="{{ route('members.update', $member) }}"
        >

            @csrf
            @method('PUT')


            <!-- PROFILE PICTURE -->

            <div class="photo-section">

                @if($member->photo_path)

                    <img
                        id="photoPreview"
                        class="edit-photo"
                        src="{{ asset('storage/' . $member->photo_path) }}"
                        alt="{{ $member->fullname }}"
                    >

                @else

                    <div id="photoPlaceholder"
                         class="edit-placeholder">

                        {{ strtoupper(substr($member->fullname, 0, 1)) }}

                    </div>

                    <img
                        id="photoPreview"
                        class="edit-photo"
                        alt="Profile picture preview"
                        style="display: none;"
                    >

                @endif


                <label for="photo" class="upload-button">

                    <i class="fa-solid fa-camera"></i>

                    Change Profile Picture

                </label>

                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="previewPhoto(event)"
                >

                <small>Accepted formats: JPG, PNG and WEBP</small>

            </div>


            <hr class="edit-divider">


            <!-- PERSONAL INFORMATION -->

            <h2 class="form-title">

                <i class="fa-solid fa-user"></i>

                Personal Information

            </h2>


            <div class="edit-field">

                <label for="fullname">Full Name</label>

                <input
                    id="fullname"
                    name="fullname"
                    type="text"
                    value="{{ old('fullname', $member->fullname) }}"
                    placeholder="Enter full name"
                    required
                >

            </div>


            <div class="edit-grid">

                <div class="edit-field">

                    <label for="position">Position</label>

                    <input
                        id="position"
                        name="position"
                        type="text"
                        value="{{ old('position', $member->position) }}"
                        placeholder="Group Leader or Member"
                        required
                    >

                </div>


                <div class="edit-field">

                    <label for="course">Course</label>

                    <input
                        id="course"
                        name="course"
                        type="text"
                        value="{{ old('course', $member->course) }}"
                        placeholder="BS Information Technology"
                        required
                    >

                </div>

            </div>


            <div class="edit-field">

                <label for="email">Email (Optional)</label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $member->email) }}"
                    placeholder="example@gmail.com"
                >

            </div>


            <div class="edit-field">

                <label for="bio">Biography / Short Introduction</label>

                <textarea
                    id="bio"
                    name="bio"
                    placeholder="Write a short introduction about yourself..."
                >{{ old('bio', $member->bio) }}</textarea>

            </div>


            <hr class="edit-divider">


            <!-- SOCIAL MEDIA LINKS -->

            <h2 class="form-title">

                <i class="fa-solid fa-link"></i>

                Social Media Links

            </h2>


            <div class="edit-field">

                <label for="facebook_url">

                    <i class="fa-brands fa-facebook"></i>
                    Facebook URL

                </label>

                <input
                    id="facebook_url"
                    name="facebook_url"
                    type="url"
                    value="{{ old('facebook_url', $member->facebook_url) }}"
                    placeholder="https://www.facebook.com/username"
                >

            </div>


            <div class="edit-field">

                <label for="github_url">

                    <i class="fa-brands fa-github"></i>
                    GitHub URL

                </label>

                <input
                    id="github_url"
                    name="github_url"
                    type="url"
                    value="{{ old('github_url', $member->github_url) }}"
                    placeholder="https://github.com/username"
                >

            </div>


            <div class="edit-field">

                <label for="linkedin_url">

                    <i class="fa-brands fa-linkedin"></i>
                    LinkedIn URL

                </label>

                <input
                    id="linkedin_url"
                    name="linkedin_url"
                    type="url"
                    value="{{ old('linkedin_url', $member->linkedin_url) }}"
                    placeholder="https://www.linkedin.com/in/username"
                >

            </div>


            <!-- SAVE AND CANCEL BUTTONS -->

            <div class="edit-actions">

                <button type="submit" class="save-profile">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Changes

                </button>

                <a href="{{ route('dashboard') }}"
                   class="cancel-profile">

                    Cancel

                </a>

            </div>

        </form>

    </article>

</div>


<!-- PROFILE PICTURE PREVIEW -->

<script>
    function previewPhoto(event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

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

            const placeholder = document.getElementById('photoPlaceholder');

            preview.src = e.target.result;

            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }

        };

        reader.readAsDataURL(file);

    }
</script>

@endsection
