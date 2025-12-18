<div class="dropdown position-relative me-3">
    <button class="btn btn-primary position-relative" type="button" id="notificationButton"
        onclick="toggleNotifications()">
        <i class="bi bi-bell-fill"></i>
    </button>
    <div id="notification-list" class="dropdown-menu dropdown-menu-end shadow"
        style="width: 320px; max-height: 400px; overflow-y: auto;">
        <div class="p-4 text-center">
            <div class="spinner-border spinner-border-sm text-secondary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>
