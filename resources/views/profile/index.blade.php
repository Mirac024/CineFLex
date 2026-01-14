@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="profile-container">
    @if(!empty($user))
        <h1>Hi Welcome to your Profile</h1>
    @else
        <h1>doesn't look like you have anything here :/ go back to home page!</h1>
    @endif
    @if(empty($user))
        <p class="profile-empty">No user.</p>
    @else
        <div class="profile-card">
            <div class="profile-row">
                <span class="label">Email</span>
                <span class="value">{{ $user->email }}</span>
            </div>

            <div class="profile-row">
                <span class="label">First name</span>
                <span class="value">{{ $user->first_name }}</span>
            </div>

            @if(!empty($user->middle_name))
                <div class="profile-row">
                    <span class="label">Middle name</span>
                    <span class="value">{{ $user->middle_name }}</span>
                </div>
            @endif

            <div class="profile-row">
                <span class="label">Last name</span>
                <span class="value">{{ $user->last_name }}</span>
            </div>

            <div class="profile-row">
                <span class="label">Phone</span>
                <span class="value">{{ $user->phone_number }}</span>
            </div>
        </div>
    @endif
</div>

