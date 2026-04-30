<div class="row mb-3">
    <ul class="nav nav-lb-tab border-bottom-0">
        <li class="nav-item {{ Route::is('student.manage-account') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('student.manage-account') }}">Change Email</a>
        </li>
        <li class="nav-item {{ Route::is('student.change-password') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('student.change-password') }}">Change Password</a>
        </li>
    </ul>
</div>
