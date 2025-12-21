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
        style="width: 320px; right: 0; left: auto;">
        <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
            <span class="fw-bold small ps-2">Notifications</span>
            <button onclick="clearAllNotifications(event)" class="btn btn-link btn-sm text-decoration-none p-0 pe-2"
                style="font-size: 0.75rem;">
                Mark all as read
            </button>
        </div>
        <div id="notification-items-container" style="max-height: 300px; overflow-y: auto;">
            @include('partials.notification')
        </div>
    </div>
</div>
