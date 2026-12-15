
@extends('layout')

@section('title', 'Manage Members')

@section('content')

<style>
    .members-banner {
        background: linear-gradient(135deg, #28164d, #6941c6);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 25px;
    }

    .members-banner h1 {
        color: white;
        margin: 0 0 10px;
        font-size: 30px;
    }

    .members-banner p {
        color: #e5d9ff;
        margin: 0;
    }

    .members-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .members-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        margin: 0;
    }

    .members-search input {
        width: 100%;
        max-width: 350px;
        padding: 12px 15px;
        border: 1px solid #ddd5eb;
        border-radius: 10px;
        background: white;
        outline: none;
    }

    .members-search input:focus {
        border-color: #6941c6;
    }

    .search-button,
    .add-member-button {
        padding: 12px 18px;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .search-button {
        background: #6941c6;
        color: white;
    }

    .add-member-button {
        background: #ffd447;
        color: #28164d;
    }

    .clear-search {
        color: #6941c6;
        font-size: 13px;
        text-decoration: none;
    }

    .members-card {
        background: white;
        border: 1px solid #e8e0f3;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(40, 22, 77, .06);
    }

    .members-card h2 {
        color: #28164d;
        font-size: 20px;
        margin: 0 0 20px;
    }

    .member-count {
        background: #eee6ff;
        color: #6941c6;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .members-table-wrap {
        overflow-x: auto;
    }

    .members-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .members-table th {
        background: #28164d;
        color: white;
        text-align: left;
        padding: 16px;
        font-size: 13px;
    }

    .members-table td {
        padding: 18px 16px;
        border-bottom: 1px solid #eee8f5;
        font-size: 13px;
        vertical-align: middle;
    }

    .members-table tbody tr:hover {
        background: #faf8ff;
    }

    .member-person {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .member-photo,
    .member-placeholder {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        border: 2px solid #ffd447;
        object-fit: cover;
        flex-shrink: 0;
    }

    .member-placeholder {
        background: #eee6ff;
        color: #6941c6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: bold;
    }

    .member-name {
        color: #28164d;
        font-size: 14px;
        font-weight: bold;
    }

    .member-bio {
        color: #888;
        font-size: 12px;
        margin: 5px 0;
        max-width: 240px;
        overflow-wrap: anywhere;
    }

    .member-role {
        display: inline-block;
        background: #eee6ff;
        color: #6941c6;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }

    .member-socials {
        display: flex;
        gap: 10px;
        margin-top: 8px;
    }

    .member-socials a {
        color: #6941c6;
        font-size: 16px;
        text-decoration: none;
    }

    .member-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .member-actions form {
        margin: 0;
        padding: 0;
    }

    .edit-member-button,
    .delete-member-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
    }

    .edit-member-button {
        background: #ffd447;
        color: #28164d;
    }

    .delete-member-button {
        background: #ffe5e5;
        color: #c83232;
    }

    .edit-member-button:hover {
        background: #f5c52c;
    }

    .delete-member-button:hover {
        background: #c83232;
        color: white;
    }

    .members-empty {
        text-align: center;
        color: #888;
        padding: 40px !important;
    }

    .members-summary {
        color: #888;
        font-size: 12px;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .members-card {
            padding: 15px;
        }

        .members-search {
            width: 100%;
            flex-wrap: wrap;
        }

        .members-search input {
            max-width: none;
            flex: 1;
            min-width: 130px;
        }

        .members-banner h1 {
            font-size: 25px;
        }
    }
</style>

<!-- PAGE HEADER -->

<section class="members-banner">
    <h1>Manage Members</h1>
    <p>Manage and update your team members in one place.</p>
</section>

<!-- SEARCH AND ADD MEMBER -->

<div class="members-toolbar">

    <form class="members-search"
          method="GET"
          action="{{ route('members.index') }}">

        <input type="text"
               name="q"
               value="{{ $q ?? '' }}"
               aria-label="Search members"
               placeholder="Search by name...">

        <button type="submit" class="search-button">
            <i class="fa-solid fa-magnifying-glass"></i>
            Search
        </button>

        @if(!empty($q))
            <a href="{{ route('members.index') }}" class="clear-search">
                Clear
            </a>
        @endif

    </form>

    <a href="{{ route('members.create') }}" class="add-member-button">
        <i class="fa-solid fa-user-plus"></i>
        Add Member
    </a>

</div>

<!-- MEMBERS TABLE -->

<article class="members-card">

    <h2>
        Team Members
        <span class="member-count">{{ $members->count() }}</span>
    </h2>

    <div class="members-table-wrap">

        <table class="members-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Position</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($members as $member)

                    <tr>

                        <td>{{ $member->id }}</td>

                        <!-- MEMBER INFORMATION -->

                        <td>
                            <div class="member-person">

                                @if($member->photo_path)

                                    <img class="member-photo"
                                         src="{{ asset('storage/' . $member->photo_path) }}"
                                         alt="{{ $member->fullname }}">

                                @else

                                    <div class="member-placeholder">
                                        {{ strtoupper(substr($member->fullname, 0, 1)) }}
                                    </div>

                                @endif

                                <div>

                                    <div class="member-name">
                                        {{ $member->fullname }}
                                    </div>

                                    <p class="member-bio">
                                        {{ $member->bio ?: 'No introduction yet.' }}
                                    </p>

                                    <div class="member-socials">

                                        @foreach(['facebook', 'github', 'linkedin'] as $social)

                                            @if($member->{$social . '_url'})

                                                <a href="{{ $member->{$social . '_url'} }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   aria-label="{{ ucfirst($social) }}"
                                                   title="{{ ucfirst($social) }}">

                                                    <i class="fa-brands fa-{{ $social }}"></i>

                                                </a>

                                            @endif

                                        @endforeach

                                    </div>

                                </div>

                            </div>
                        </td>

                        <td>
                            <span class="member-role">
                                {{ $member->position }}
                            </span>
                        </td>

                        <td>{{ $member->course ?? 'Not specified' }}</td>

                        <td>{{ $member->email ?? '—' }}</td>

                        <!-- ACTION BUTTONS -->

                        <td>

                            <div class="member-actions">

                                <a href="{{ route('members.edit', $member) }}"
                                   class="edit-member-button">

                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Edit

                                </a>

                                <form method="POST"
                                      action="{{ route('members.destroy', $member) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this member?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-member-button">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="members-empty">

                            <i class="fa-solid fa-users"></i>

                            <h3>No members found.</h3>

                            <p>Try another search or add a new member.</p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="members-summary">
        Showing {{ $members->count() }} member(s)
    </div>

</article>

@endsection
