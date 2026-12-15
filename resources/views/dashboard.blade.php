
@extends('layout')

@section('title', 'About Us')

@section('content')

<style>
    .team-banner {
        background: linear-gradient(135deg, #28164d, #6941c6);
        color: white;
        padding: 45px 20px;
        border-radius: 22px;
        text-align: center;
        margin-bottom: 30px;
    }

    .team-banner small {
        color: #ffd447;
        letter-spacing: 3px;
        font-weight: bold;
    }

    .team-banner h1 {
        font-size: 38px;
        margin: 15px 0;
        color: white;
    }

    .team-banner p {
        color: #e5d9ff;
    }

    .team-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .team-heading h2 {
        color: #28164d;
        margin: 0;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .profile-card {
        background: white;
        padding: 25px;
        border-radius: 22px;
        border: 1px solid #e8e0f3;
        box-shadow: 0 5px 18px rgba(40, 22, 77, .06);
        transition: .3s;
        display: flex;
        flex-direction: column;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(40, 22, 77, .12);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .profile-photo {
        width: 110px;
        height: 110px;
        border-radius: 18px;
        object-fit: cover;
        border: 3px solid #ffd447;
        flex-shrink: 0;
    }

    .profile-placeholder {
        width: 110px;
        height: 110px;
        background: #eee6ff;
        color: #6941c6;
        border-radius: 18px;
        border: 3px solid #ffd447;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
        flex-shrink: 0;
    }

    .profile-info {
        min-width: 0;
    }

    .profile-info h2 {
        font-size: 21px;
        color: #28164d;
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .profile-role {
        color: #6941c6;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .profile-course {
        color: #777;
        font-size: 13px;
        margin-top: 8px;
    }

    .profile-bio {
        color: #625b70;
        font-size: 14px;
        line-height: 1.7;
        margin: 20px 0;
        overflow-wrap: anywhere;
        flex-grow: 1;
    }

    .profile-divider {
        border: 0;
        border-top: 1px solid #eee8f5;
        margin: 20px 0;
        width: 100%;
    }

    .social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .social-links a {
        flex: 1;
        text-align: center;
        padding: 11px;
        border-radius: 9px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        font-weight: bold;
        background: #6941c6;
        transition: .3s;
    }

    .social-links a:hover {
        background: #28164d;
    }

    .social-links small {
        color: #888;
    }

    .profile-actions {
        display: flex;
        align-items: stretch;
        gap: 10px;
        margin-top: 20px;
    }

    .profile-actions form {
        margin: 0;
        padding: 0;
        display: flex;
    }

    .manage-profile {
        flex: 1;
        background: #ffd447;
        color: #28164d;
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        font-weight: bold;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .3s;
    }

    .manage-profile:hover {
        background: #f5c52c;
        color: #28164d;
    }

    .delete-profile {
        background: #ffe5e5;
        color: #c83232;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .delete-profile:hover {
        background: #c83232;
        color: white;
    }

    .manage-team {
        background: #6941c6;
        color: white;
        padding: 12px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        font-size: 13px;
        transition: .3s;
    }

    .manage-team:hover {
        background: #28164d;
        color: white;
    }

    .team-footer {
        text-align: center;
        color: #888;
        font-size: 13px;
        margin-top: 35px;
    }

    .empty-members {
        grid-column: 1 / -1;
        text-align: center;
        background: white;
        padding: 40px;
        border-radius: 18px;
        color: #888;
    }

    @media (max-width: 900px) {
        .team-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }

        .team-banner h1 {
            font-size: 28px;
        }

        .team-heading {
            flex-wrap: wrap;
            gap: 12px;
        }

        .profile-card {
            padding: 18px;
        }

        .delete-profile {
            padding: 12px;
        }
    }
</style>

<!-- TEAM BANNER -->

<section class="team-banner">

    <small>ITM 112 × FREE ELEC 104</small>

    <h1>Meet Our Team</h1>

    <p>Different individuals. One shared goal.</p>

    <p>Teamyong · BS Information Technology</p>

</section>


<!-- SECTION HEADING -->

<div class="team-heading">

    <h2>About Our Members</h2>

    <a href="{{ route('members.create') }}" class="manage-team">

        <i class="fa-solid fa-user-plus"></i>
        Add Member

    </a>

</div>


<!-- MEMBER PROFILE CARDS -->

<div class="team-grid">

    @forelse($members as $member)

        <div class="profile-card">

            <!-- PROFILE PICTURE AND INFORMATION -->

            <div class="profile-header">

                @if($member->photo_path)

                    <img
                        src="{{ asset('storage/' . $member->photo_path) }}"
                        class="profile-photo"
                        alt="{{ $member->fullname }}"
                    >

                @else

                    <div class="profile-placeholder">

                        {{ strtoupper(substr($member->fullname, 0, 1)) }}

                    </div>

                @endif

                <div class="profile-info">

                    <h2>{{ $member->fullname }}</h2>

                    <div class="profile-role">

                        {{ $member->position }}

                    </div>

                    <div class="profile-course">

                        <i class="fa-solid fa-graduation-cap"></i>

                        {{ $member->course ?? 'BS Information Technology' }}

                    </div>

                </div>

            </div>


            <!-- BIOGRAPHY -->

            <div class="profile-bio">

                {{ $member->bio ?: 'No introduction added yet.' }}

            </div>

            <hr class="profile-divider">


            <!-- SOCIAL MEDIA LINKS -->

            <div class="social-links">

                @if($member->facebook_url)

                    <a href="{{ $member->facebook_url }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        <i class="fa-brands fa-facebook"></i>
                        Facebook

                    </a>

                @endif


                @if($member->github_url)

                    <a href="{{ $member->github_url }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        <i class="fa-brands fa-github"></i>
                        GitHub

                    </a>

                @endif


                @if($member->linkedin_url)

                    <a href="{{ $member->linkedin_url }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        <i class="fa-brands fa-linkedin"></i>
                        LinkedIn

                    </a>

                @endif


                @if(!$member->facebook_url && !$member->github_url && !$member->linkedin_url)

                    <small>No social links added yet.</small>

                @endif

            </div>


            <!-- EDIT AND DELETE BUTTONS -->

            <div class="profile-actions">

                <!-- EDIT PROFILE -->

                <a href="{{ route('members.edit', $member->id) }}"
                   class="manage-profile">

                    <i class="fa-solid fa-pen-to-square"></i>

                    Edit Profile

                </a>


                <!-- DELETE MEMBER -->

                <form
                    action="{{ route('members.destroy', $member->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this member?');"
                >

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-profile">

                        <i class="fa-solid fa-trash"></i>

                        Delete

                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="empty-members">

            <i class="fa-solid fa-users"></i>

            <h3>No members found.</h3>

            <p>Click Add Member to create a new profile.</p>

        </div>

    @endforelse

</div>


<!-- FOOTER -->

<div class="team-footer">

    Teamyong © 2026 · ITM 112 & Free Elective 104

</div>

@endsection
