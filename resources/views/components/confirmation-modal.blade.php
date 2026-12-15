<div class="modal fade"
     id="confirmationModal"
     tabindex="-1"
     aria-labelledby="confirmationTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h2 class="modal-title h5"
                    id="confirmationTitle">

                    Confirm Action

                </h2>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <div class="d-flex align-items-start gap-3">

                    <span class="feature-icon icon-warning">

                        <i class="bi bi-exclamation-triangle"></i>

                    </span>

                    <p class="mb-0"
                       id="confirmationMessage">

                        Are you sure you want to continue?

                    </p>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">

                    Cancel

                </button>

                <button type="button"
                        class="btn btn-danger"
                        id="confirmationConfirm">

                    Confirm

                </button>

            </div>

        </div>

    </div>

</div>