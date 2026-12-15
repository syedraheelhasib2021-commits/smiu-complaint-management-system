"use strict";

document.addEventListener("DOMContentLoaded", function () {

    const body = document.body;
    const sidebar = document.getElementById("dashboardSidebar");
    const toggle = document.getElementById("sidebarToggle");
    const overlay = document.getElementById("sidebarOverlay");
    const closeButton = document.getElementById("sidebarClose");

    const mobileScreen = window.matchMedia(
        "(max-width: 991.98px)"
    );

    function updateSidebar() {

        if (!sidebar || !toggle) {
            return;
        }

        const mobile = mobileScreen.matches;

        const expanded = mobile
            ? body.classList.contains("sidebar-mobile-open")
            : !body.classList.contains("sidebar-collapsed");

        toggle.setAttribute(
            "aria-expanded",
            String(expanded)
        );

        sidebar.inert = mobile && !expanded;
    }

    function closeMobileSidebar(restoreFocus = false) {

        body.classList.remove("sidebar-mobile-open");

        updateSidebar();

        if (restoreFocus && toggle) {
            toggle.focus();
        }
    }

    if (sidebar && toggle) {

        toggle.addEventListener("click", function () {

            if (mobileScreen.matches) {

                body.classList.toggle(
                    "sidebar-mobile-open"
                );

            } else {

                body.classList.toggle(
                    "sidebar-collapsed"
                );

            }

            updateSidebar();

            if (
                mobileScreen.matches
                && body.classList.contains("sidebar-mobile-open")
                && closeButton
            ) {
                closeButton.focus();
            }
        });

        if (overlay) {

            overlay.addEventListener("click", function () {
                closeMobileSidebar(true);
            });
        }

        if (closeButton) {

            closeButton.addEventListener("click", function () {
                closeMobileSidebar(true);
            });
        }

        document.addEventListener("keydown", function (event) {

            if (
                event.key === "Escape"
                && body.classList.contains("sidebar-mobile-open")
            ) {

                closeMobileSidebar(true);
            }
        });

        mobileScreen.addEventListener("change", function () {

            body.classList.remove("sidebar-mobile-open");
            body.classList.remove("sidebar-collapsed");

            updateSidebar();
        });

        updateSidebar();
    }

    /*
     * Forms marked with data-confirm use the
     * reusable Bootstrap confirmation modal.
     */

    const modalElement = document.getElementById(
        "confirmationModal"
    );

    if (modalElement && window.bootstrap) {

        const modal = bootstrap.Modal.getOrCreateInstance(
            modalElement
        );

        const message = document.getElementById(
            "confirmationMessage"
        );

        const confirmButton = document.getElementById(
            "confirmationConfirm"
        );

        let pendingForm = null;
        let pendingSubmitter = null;

        document.querySelectorAll(
            "form[data-confirm]"
        ).forEach(function (form) {

            form.addEventListener("submit", function (event) {

                if (form.dataset.confirmed === "true") {
                    delete form.dataset.confirmed;
                    return;
                }

                event.preventDefault();

                pendingForm = form;
                pendingSubmitter = event.submitter;

                message.textContent =
                    form.dataset.confirm
                    || "Are you sure you want to continue?";

                modal.show();
            });
        });

        confirmButton.addEventListener("click", function () {

            const form = pendingForm;
            const submitter = pendingSubmitter;

            if (!form) {
                return;
            }

            pendingForm = null;
            pendingSubmitter = null;

            modal.hide();

            if (form.reportValidity()) {

                form.dataset.confirmed = "true";

                if (submitter) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            }
        });

        modalElement.addEventListener(
            "hidden.bs.modal",
            function () {
                pendingForm = null;
                pendingSubmitter = null;
            }
        );
    }
});