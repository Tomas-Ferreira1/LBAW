<div class="dropdown position-relative me-3">
    <button class="btn btn-primary position-relative" type="button" id="notificationButton"
        onclick="toggleNotifications()">
        <i class="bi bi-bell-fill"></i>
        <div id="notification-badge"
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none"
            style="font-size: 0.6rem;">
            0
        </div>
    </button>
    <div id="notification-list" class="dropdown-menu dropdown-menu-end shadow"
        style="width: 320px; max-height: 400px; right: 0; left: auto;">
    </div>
</div>
