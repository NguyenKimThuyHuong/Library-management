{{--
    Scripts Partial - Common JavaScript for user views
    This is included by master.blade.php
--}}

<!-- Notification Toggle -->
<script>
    const notificationReadUrl = "{{ route('notification.read', ['id' => '__ID__']) }}";
    
    function toggleNotifications() {
        const popup = document.getElementById("notificationPopup");
        popup.classList.toggle("active");

        // Mark notifications as read
        document.querySelectorAll('.notification-item.unread').forEach(item => {
            const id = item.dataset.id;
            fetch(notificationReadUrl.replace('__ID__', id), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(() => {
                item.classList.remove('unread');
            });
        });
    }
</script>

<!-- User Popup Toggle -->
<script>
    function togglePopup() {
        const popup = document.getElementById("userPopup");
        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }

    window.onclick = function(event) {
        // Close user popup when clicking outside
        if (!event.target.closest('.user-box') && !event.target.closest('#userPopup')) {
            document.getElementById("userPopup").style.display = "none";
        }
        // Close notification popup when clicking outside
        if (!event.target.closest('.notification-icon') && !event.target.closest('#notificationPopup')) {
            document.getElementById("notificationPopup")?.classList.remove("active");
        }
    }
</script>

<!-- Common Styles for popups -->
<style>
    /* Notification Popup */
    .notification-popup {
        display: none;
        position: absolute;
        top: 60px;
        right: 80px;
        width: 320px;
        max-height: 450px;
        overflow-y: auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        padding: 15px;
        z-index: 999;
        transition: all 0.3s ease;
    }

    .notification-popup.active {
        display: block;
    }

    .notification-popup .popup-header {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        border-radius: 15px;
        border-bottom: 1px solid #d1d5db;
        padding-bottom: 8px;
        text-align: center;
        color: #333;
    }

    .notification-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .notification-item {
        padding: 10px 12px;
        border-radius: 10px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        line-height: 1.4;
        background-color: #fff;
        margin-bottom: 8px;
        transition: background 0.2s ease;
    }

    .notification-item.unread {
        background-color: #fdf6e3;
        font-weight: 600;
    }

    .notification-item small {
        display: block;
        color: #555;
        font-size: 12px;
        margin-top: 2px;
    }

    .notification-item .time {
        display: block;
        color: #999;
        font-size: 11px;
        margin-top: 4px;
    }

    .notification-item:hover {
        background-color: #f5f5f5;
        cursor: default;
    }

    .no-noti {
        text-align: center;
        color: #777;
        padding: 20px 0;
        font-size: 14px;
    }

    /* Logout Button */
    .popup-item.logout-btn {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        cursor: pointer;
        padding-top: 22px;
        padding-bottom: 22px;
        border-color: #ffffffff;
        background-color: #fecdcdff;
        width: 100%;
        border: none;
    }

    .popup-item.logout-btn .icon-popup img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }

    .popup-item.logout-btn strong {
        color: red;
        font-size: 18px;
        font-weight: 700;
        display: block;
        margin-bottom: 2px;
    }

    .popup-item.logout-btn p {
        color: red;
        margin-top: 2px;
        font-size: 14px;
    }

    .popup-item.logout-btn:hover {
        background-color: #ffe1e1ff;
        transform: translateY(-1px);
    }

    /* Status Badge Styles */
    .status-badge-wrapper {
        position: relative;
    }
    
    .status-badge--returned { color: #22c55e; }
    .status-badge--borrowed { color: #3b82f6; }
    .status-badge--pending { color: #f59e0b; }
    .status-badge--late { color: #ef4444; }
    .status-badge--overdue { color: #dc2626; }
    .status-badge--remaining { color: #10b981; }
</style>
