document.addEventListener("DOMContentLoaded", function () {
    const notiBtnContainer = document.getElementById("notification-btn-container");
    const notificationBtn = document.getElementById("notification-btn");
    const btnRead = document.getElementById("read");
    const btnUnread = document.getElementById("unread");
    const unreadNotifications = document.getElementById("notification-container");
    const readNotifications = document.getElementById("read-notifications-container");

    // Asegurar que el botón de notificaciones existe antes de agregar eventos
    if (notificationBtn) {
        notificationBtn.addEventListener("click", function (event) {
            event.stopPropagation(); // Evita que el click se propague y cierre inmediatamente
            notiBtnContainer.classList.toggle("show");
        });

        document.addEventListener("click", function (event) {
            if (!notiBtnContainer.contains(event.target) && event.target !== notificationBtn) {
                notiBtnContainer.classList.remove("show");
            }
        });
    }

    // Cambiar entre "No Leídas" y "Leídas"
    if (btnRead && btnUnread) {
        btnRead.addEventListener("click", function () {
            readNotifications.classList.add("show2");
            readNotifications.classList.remove("unshow");

            unreadNotifications.classList.add("unshow");
            unreadNotifications.classList.remove("show2");

            btnUnread.classList.remove("active-option");
            btnRead.classList.add("active-option");
        });

        btnUnread.addEventListener("click", function () {
            readNotifications.classList.add("unshow");
            readNotifications.classList.remove("show2");

            unreadNotifications.classList.add("show2");
            unreadNotifications.classList.remove("unshow");

            btnUnread.classList.add("active-option");
            btnRead.classList.remove("active-option");
        });
    }

    // Marcar notificación como leída al hacer clic
    document.querySelectorAll(".notification-item").forEach((item) => {
        item.addEventListener("click", () => {
            const notificationId = item.getAttribute("data-id");
            const notificationUrl = item.getAttribute("data-url");
            markAsRead(notificationId, notificationUrl);
        });
    });

    function markAsRead(notificationId, url) {
        url = url.replace(/\\/g, "");
        fetch("/notificaciones/" + notificationId + "/leida", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").getAttribute("content"),
            },
        }).finally(() => {
            window.location.href = url;
        });
    }
});

